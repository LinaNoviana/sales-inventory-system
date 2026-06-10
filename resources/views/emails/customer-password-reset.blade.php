<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Archipelago</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:'Segoe UI',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc;padding:40px 0;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#f59e0b 0%,#ea580c 100%);padding:36px 40px;text-align:center;">
                            <h1 style="margin:0;color:#ffffff;font-size:26px;font-weight:700;letter-spacing:-0.5px;">🔑 Reset Your Password</h1>
                            <p style="margin:8px 0 0;color:rgba(255,255,255,0.85);font-size:14px;">Archipelago Jaya Nusantara – Customer Portal</p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding:40px;">
                            <p style="margin:0 0 16px;font-size:16px;color:#374151;line-height:1.6;">
                                Hello, <strong>{{ $customerName }}</strong>!
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;color:#6b7280;line-height:1.6;">
                                We received a request to reset the password for your Archipelago customer account. Click the button below to set a new password:
                            </p>

                            <div style="text-align:center;margin:32px 0;">
                                <a href="{{ $resetUrl }}"
                                   style="display:inline-block;background:linear-gradient(135deg,#f59e0b 0%,#ea580c 100%);color:#ffffff;text-decoration:none;font-size:15px;font-weight:600;padding:14px 36px;border-radius:8px;letter-spacing:0.3px;">
                                    Reset Password
                                </a>
                            </div>

                            <p style="margin:0 0 12px;font-size:13px;color:#9ca3af;line-height:1.5;">
                                If the button doesn't work, copy and paste this link into your browser:
                            </p>
                            <p style="margin:0 0 28px;word-break:break-all;">
                                <a href="{{ $resetUrl }}" style="font-size:13px;color:#ea580c;">{{ $resetUrl }}</a>
                            </p>

                            <div style="background:#fef3c7;border-left:4px solid #f59e0b;border-radius:6px;padding:14px 16px;margin-bottom:24px;">
                                <p style="margin:0;font-size:13px;color:#92400e;line-height:1.5;">
                                    ⏰ This link will expire in <strong>60 minutes</strong>. If you didn't request a password reset, please ignore this email — your account is safe.
                                </p>
                            </div>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background:#f9fafb;padding:24px 40px;border-top:1px solid #e5e7eb;text-align:center;">
                            <p style="margin:0;font-size:12px;color:#9ca3af;">
                                © {{ date('Y') }} Archipelago Jaya Nusantara. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
