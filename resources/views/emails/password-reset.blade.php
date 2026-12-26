<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your CupDate Password</title>
</head>
<body style="margin:0;padding:0;background-color:#FFF7F5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#3D0C1F;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FFF7F5;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background-color:#FFFFFF;border:1px solid #EFD5DA;border-radius:20px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#3D0C1F;padding:26px 32px;text-align:center;">
                            <span style="display:inline-block;font-size:24px;font-weight:700;color:#FFFFFF;letter-spacing:-0.02em;">CupDate</span>
                            <p style="margin:6px 0 0;font-size:13px;color:#FFC9D6;">Meet Someone. Share a Coffee. Create a Connection.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <h1 style="margin:0 0 12px;font-size:22px;line-height:1.3;color:#3D0C1F;">Reset your password</h1>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#5A3846;">
                                Hi {{ $user->firstName() }},
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#5A3846;">
                                We received a request to reset the password for your CupDate account (<strong>{{ $user->email }}</strong>). Click the button below to choose a new password:
                            </p>
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 auto 24px;">
                                <tr>
                                    <td style="border-radius:999px;background-color:#D92D55;">
                                        <a href="{{ $resetUrl }}" target="_blank" rel="noopener" style="display:inline-block;padding:13px 28px;font-size:15px;font-weight:700;color:#FFFFFF;text-decoration:none;border-radius:999px;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 14px;font-size:13px;line-height:1.6;color:#75505E;">
                                This password reset link will expire in <strong>60 minutes</strong>. If you did not request a password reset, you can safely ignore this email.
                            </p>
                            <div style="margin-top:20px;padding:14px 16px;background-color:#FFF7F5;border:1px solid #EFD5DA;border-radius:12px;">
                                <p style="margin:0 0 6px;font-size:12px;font-weight:700;color:#3D0C1F;">Button not working? Copy and paste this link:</p>
                                <p style="margin:0;font-size:12px;line-height:1.5;word-break:break-all;color:#D92D55;">
                                    <a href="{{ $resetUrl }}" style="color:#D92D55;text-decoration:underline;">{{ $resetUrl }}</a>
                                </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#FFF7F5;border-top:1px solid #EFD5DA;padding:18px 32px;text-align:center;">
                            <p style="margin:0;font-size:12px;color:#75505E;">
                                &copy; {{ date('Y') }} CupDate.in · Free Coffee Dating &amp; CupTV Live Video · 18+ Only
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
