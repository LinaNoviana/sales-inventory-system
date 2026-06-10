<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    /**
     * Tampilkan halaman registrasi customer.
     */
    public function showRegister()
    {
        // Jika sudah login, langsung ke shop
        if (session('customer_user_id')) {
            return redirect()->route('shop');
        }
        return view('customer.auth.register');
    }

    /**
     * Proses registrasi customer baru.
     */
    public function register(Request $request)
    {
        $role = $request->input('role', 'personal'); // 'personal' or 'business'

        // Validasi dasar
        $rules = [
            'role'       => 'required|in:personal,business',
            'name'       => 'required|string|max:70',
            'email'      => 'required|email|unique:customers,customer_email',
            'password'   => 'required|min:6|confirmed',
            'phone_code' => 'required|string|max:4',
            'phone'      => 'required|string|max:14',
            'address'    => 'required|string|max:500',
            'country'    => 'required|string|max:50',
            'city'       => 'required|string|max:50',
        ];

        // Validasi tambahan untuk business
        if ($role === 'business') {
            $rules['business_name'] = 'required|string|max:70';
            $rules['npwp']          = 'required|file|mimes:pdf,jpg,jpeg,png|max:2048';
        }

        $validated = $request->validate($rules);

        // Upload NPWP jika ada
        $npwpPath = null;
        if ($role === 'business' && $request->hasFile('npwp')) {
            $file = $request->file('npwp');
            $filename = time() . '_' . $file->getClientOriginalName();
            $npwpPath = $file->storeAs('npwp', $filename, 'public');
        }

        // Simpan user baru
        $user = Customer::create([
            'customer_name'          => $validated['name'],
            'customer_email'         => $validated['email'],
            'customer_password'      => Hash::make($validated['password']),
            'customer_type'          => $role,
            'customer_status'        => $role === 'business' ? 'pending' : 'created',
            'customer_phone_number' => $validated['phone'],
            'customer_phone_code'    => $validated['phone_code'],
            'customer_address'       => $validated['address'],
            'customer_country'       => $validated['country'],
            'customer_city'          => $validated['city'],
            'customer_business_name' => $role === 'business' ? ($validated['business_name'] ?? null) : null,
            'customer_npwp'          => $npwpPath,
        ]);

        // Auto login setelah register (Hanya untuk personal)
        if ($role === 'personal') {
            session([
                'customer_user_id'   => $user->customer_id,
                'customer_role'      => $user->type,
                'customer_name'      => $user->name,
                'customer_business'  => $user->business_name,
            ]);

            return redirect()->route('shop')->with('success', 'Account created successfully! Welcome to Archipelago.')
                                            ->with('just_registered', true);
        } else {
            // Untuk Business, arahkan ke login dengan pesan menunggu
            return redirect()->route('customer.login')->with('success', 'Registration successful! Your business account is pending admin approval. You will receive an email with the result.');
        }
    }

    /**
     * Tampilkan halaman login customer.
     */
    public function showLogin()
    {
        if (session('customer_user_id')) {
            return redirect()->route('shop');
        }
        return view('customer.auth.login');
    }

    /**
     * Proses login customer.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = Customer::where('customer_email', $request->email)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password.');
        }

        // Cek status Approval untuk Business (atau siapapun yang pynya status)
        if ($user->status === 'pending') {
            return back()->with('error', 'Your account is pending admin approval. Please wait.');
        } elseif ($user->status === 'rejected') {
            return back()->with('error', 'Your account registration was rejected. Please contact support.');
        }

        session([
            'customer_user_id'   => $user->customer_id,
            'customer_role'      => $user->type,
            'customer_name'      => $user->name,
            'customer_business'  => $user->business_name,
        ]);

        if ($request->has('remember')) {
            \Illuminate\Support\Facades\Cookie::queue('customer_remember_token', $user->customer_id, 60 * 24 * 30);
        }

        return redirect()->route('shop')->with('success', 'Welcome back, ' . $user->name . '!')
                                        ->with('just_logged_in', true);
    }

    /**
     * Logout customer.
     */
    public function logout(Request $request)
    {
        session()->forget(['customer_user_id', 'customer_role', 'customer_name', 'customer_business']);
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::forget('customer_remember_token'));
        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
    /**
     * Tampilkan halaman profil customer.
     */
    public function showProfile()
    {
        \App\Models\Order::autoCancelUnpaidOrders();
        
        if (!session('customer_user_id')) {
            return redirect()->route('customer.login');
        }

        $user = Customer::findOrFail(session('customer_user_id'));
        return view('customer.profile', compact('user'));
    }

    /**
     * Proses update profil customer.
     */
    public function updateProfile(Request $request)
    {
        if (!session('customer_user_id')) {
            return redirect()->route('customer.login');
        }

        $user = Customer::findOrFail(session('customer_user_id'));

        // Base rules for all
        $rules = [
            'phone'   => 'required|string|max:14|unique:customers,customer_phone_number,' . $user->customer_id . ',customer_id',
            'address' => 'required|string|max:500',
            'photo'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        if ($user->type === 'personal') {
            $rules['name'] = 'required|string|max:70';
        }

        $validated = $request->validate($rules);

        // Update fields
        $user->phone = $validated['phone'];
        $user->address = $validated['address'];

        if ($request->hasFile('photo')) {
            $uploadDir = public_path('uploads/customer_profiles');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $file = $request->file('photo');
            $filename = 'customer_' . $user->customer_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $user->photo = 'uploads/customer_profiles/' . $filename;
        }

        if ($user->type === 'personal') {
            $user->name = $validated['name'];
            
            // Update session so header reflects new name
            session(['customer_name' => $user->name]);
        }

        $user->save();

        return redirect()->route('customer.profile')->with('success', 'Profile updated successfully.');
    }
    /**
     * Tampilkan halaman forgot password customer.
     */
    public function showForgotPassword()
    {
        if (session('customer_user_id')) {
            return redirect()->route('shop');
        }
        return view('customer.auth.forgot-password');
    }

    /**
     * Kirim link reset password ke email customer.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $customer = Customer::where('customer_email', $request->email)->first();

        if (!$customer) {
            return back()->with('error', 'No account found with that email address.');
        }

        $token = \Illuminate\Support\Str::random(64);

        \Illuminate\Support\Facades\DB::table('customer_password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );

        $resetUrl = url('/customer/reset-password/' . $token . '?email=' . urlencode($request->email));

        \Illuminate\Support\Facades\Mail::send(
            'emails.customer-password-reset',
            ['customerName' => $customer->name, 'resetUrl' => $resetUrl],
            function ($message) use ($request) {
                $message->to($request->email);
                $message->subject('Reset Your Archipelago Password');
            }
        );

        return back()->with('status', 'We have emailed you a password reset link! Please check your inbox.');
    }

    /**
     * Tampilkan halaman reset password customer.
     */
    public function showResetPassword(string $token, Request $request)
    {
        return view('customer.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Proses reset password customer.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = \Illuminate\Support\Facades\DB::table('customer_password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$record) {
            return back()->with('error', 'This password reset link is invalid or has expired.');
        }

        // Link expires after 60 minutes
        if (\Carbon\Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            \Illuminate\Support\Facades\DB::table('customer_password_resets')->where('email', $request->email)->delete();
            return back()->with('error', 'This password reset link has expired. Please request a new one.');
        }

        $customer = Customer::where('customer_email', $request->email)->first();

        if (!$customer) {
            return back()->with('error', 'No account found with that email address.');
        }

        $customer->customer_password = Hash::make($request->password);
        $customer->save();

        \Illuminate\Support\Facades\DB::table('customer_password_resets')->where('email', $request->email)->delete();

        return redirect()->route('customer.login')
            ->with('success', 'Your password has been reset successfully! You can now log in with your new password.');
    }
}
