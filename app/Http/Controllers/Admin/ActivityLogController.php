<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::whereHas('employee', function($q) {
            $q->where('employee_role', 'admin');
        });
        
        // Cek filter tipe
        if ($request->has('type') && $request->type != 'all') {
            $type = $request->type;
            if ($type === 'Customer') {
                $query->where('logs_model_type', 'Employee');
            } else {
                $query->where('logs_model_type', $type);
            }
        }

        // Cek filter bulan
        if ($request->has('month') && $request->month != 'all') {
            $query->whereMonth('logs_created_at', $request->month);
        }

        // Cek filter tahun
        if ($request->has('year') && $request->year != 'all') {
            $query->whereYear('logs_created_at', $request->year);
        }

        // Ambil semua ID admin log yang valid secara urut waktu (asc) untuk menghitung custom ID
        $allAdminLogIds = ActivityLog::whereHas('employee', function($q) {
            $q->where('employee_role', 'admin');
        })->orderBy('logs_id', 'asc')->pluck('logs_id')->toArray();

        $logs = $query->with('employee')
            ->orderBy('logs_created_at', 'desc')
            ->get();
            
        // Melengkapi log dengan field "custom_id" secara manual 
        // karena ActivityLog tidak memiliki MorphTo 'model' setup
        foreach ($logs as $log) {
            $customId = "-";
            if ($log->logs_model_type === 'Product') {
                $product = \App\Models\Product::find($log->logs_id_target);
                if ($product) {
                    $customId = $product->product_id;
                }
            } elseif ($log->logs_model_type === 'Order') {
                $order = \App\Models\Order::find($log->logs_id_target);
                if ($order) {
                    $customId = $order->order_id;
                }
            } elseif ($log->logs_model_type === 'Employee') {
                $user = \App\Models\Employee::where('employee_id', $log->logs_id_target)->first();
                if ($user) {
                    $customId = $user->employee_name;
                }
            } elseif ($log->logs_model_type === 'Report') {
                $customId = '-';
            }
            $log->setAttribute('custom_id', $customId);

            // Set record_id berformat AD00X
            $index = array_search($log->logs_id, $allAdminLogIds);
            $log->setAttribute('record_id', 'AD' . str_pad($index + 1, 3, '0', STR_PAD_LEFT));
        }

        if ($request->has('export') && $request->export === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.activity_logs.pdf', compact('logs'))
                ->setPaper('a4', 'portrait');
            return $pdf->download('activity-log-' . now()->format('Y-m-d') . '.pdf');
        }
            
        // Return view with pagination manually or just paginate the query if not exporting
        $logs = $query->paginate(20);
        foreach ($logs as $log) {
            $customId = "-";
            if ($log->logs_model_type === 'Product') {
                $product = \App\Models\Product::find($log->logs_id_target);
                if ($product) {
                    $customId = $product->product_id;
                }
            } elseif ($log->logs_model_type === 'Order') {
                $order = \App\Models\Order::find($log->logs_id_target);
                if ($order) {
                    $customId = $order->order_id;
                }
            } elseif ($log->logs_model_type === 'Employee') {
                $user = \App\Models\Employee::where('employee_id', $log->logs_id_target)->first();
                if ($user) {
                    $customId = $user->employee_name;
                }
            } elseif ($log->logs_model_type === 'Report') {
                $customId = '-';
            }
            $log->setAttribute('custom_id', $customId);

            // Set record_id berformat AD00X
            $index = array_search($log->logs_id, $allAdminLogIds);
            $log->setAttribute('record_id', 'AD' . str_pad($index + 1, 3, '0', STR_PAD_LEFT));
        }

        $currentYear = now()->year;
        $currentMonth = now()->month;

        return view('admin.activity_logs.index', compact('logs', 'currentYear', 'currentMonth'));
    }
}
