<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { padding: 30px 20px; background-color: #ffffff; border: 1px solid #eeeeee; }
        .footer { text-align: center; padding: 20px; font-size: 0.8em; color: #777; }
        .button { display: inline-block; padding: 10px 20px; background-color: #D97706; color: #ffffff !important; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Email Address Updated</h2>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $user->business_name ? $user->business_name : $user->name }}</strong>,</p>
            
            <p>This is a notification that the email address associated with your Archipelago Jaya Nusantara business account has been updated by an administrator.</p>
            
            <p><strong>Previous Email:</strong> {{ $oldEmail }}<br>
            <strong>New Email:</strong> {{ $user->email }}</p>
            
            <p>Please use your new email address to log in to your account moving forward.</p>

            <center>
                <a href="{{ route('customer.login') }}" class="button">Log In Now</a>
            </center>

            <p style="margin-top: 30px;">If you did not request this change, please contact our support team immediately.</p>
            
            <p>Best regards,<br>The Archipelago Team</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Archipelago Jaya Nusantara. All rights reserved.
        </div>
    </div>
</body>
</html>
