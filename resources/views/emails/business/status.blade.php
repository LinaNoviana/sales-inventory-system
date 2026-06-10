<!DOCTYPE html>
<html>
<head>
    <title>Account Status - Archipelago Jaya Nusantara</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="color: #1a1210;">Archipelago Jaya Nusantara</h2>
    </div>

    <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px;">
        <p>Dear <strong>{{ $user->name }}</strong> ({{ $user->business_name }}),</p>

        @if($status === 'approved')
            <p style="color: #28a745; font-size: 18px; font-weight: bold;">Congratulations! Your business account has been APPROVED.</p>
            <p>You can now log in to your account and explore our premium coffee catalog.</p>
            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ route('customer.login') }}" style="background-color: #f59e0b; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold;">Login Now</a>
            </p>
        @else
            <p style="color: #dc3545; font-size: 18px; font-weight: bold;">Account Registration Rejected</p>
            <p>Unfortunately, your request for a business account has been rejected by our administration team.</p>
            
            @if($reason)
                <div style="background-color: #fee2e2; border-left: 4px solid #ef4444; padding: 10px 15px; margin: 20px 0;">
                    <p style="margin: 0;"><strong>Reason:</strong> {{ $reason }}</p>
                </div>
            @endif

            <p>If you believe this was a mistake, please contact our support team.</p>
        @endif
    </div>

    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; font-size: 12px; color: #666; text-align: center;">
        <p>This is an automated message, please do not reply directly to this email.</p>
        <p>&copy; {{ date('Y') }} Archipelago Jaya Nusantara. All rights reserved.</p>
    </div>

</body>
</html>
