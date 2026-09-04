<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - Monti ERP</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; background: #f1f5f9; padding: 40px 20px; color: #1e293b; }
        .email-wrapper { max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 48px 40px; box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06); text-align: center; }
        .logo-container { width: 72px; height: 72px; margin: 0 auto 20px; background: #0f172a; border-radius: 16px; padding: 14px; display: flex; align-items: center; justify-content: center; }
        .logo-container img { width: 100%; height: 100%; object-fit: contain; }
        .header h1 { font-size: 24px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .header p { color: #64748b; font-size: 14px; }
        .header .email-display { color: #2563eb; font-weight: 600; font-size: 14px; }
        .otp-container { background: #f8fafc; border-radius: 12px; padding: 32px 24px; margin: 24px 0; border: 1px solid #e2e8f0; }
        .otp-label { font-size: 11px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 8px; }
        .otp-code { font-size: 48px; font-weight: 700; letter-spacing: 12px; color: #0f172a; font-family: 'Courier New', monospace; background: #ffffff; padding: 16px 24px; border-radius: 10px; border: 2px solid #e2e8f0; display: inline-block; }
        .otp-expiry { color: #94a3b8; font-size: 13px; margin-top: 12px; }
        .otp-expiry strong { color: #0f172a; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 24px 0; }
        .footer-text { color: #64748b; font-size: 13px; line-height: 1.7; }
        .footer-text strong { color: #0f172a; }
        .security-note { font-size: 12px; color: #94a3b8; margin-top: 16px; padding: 10px 16px; background: #f8fafc; border-radius: 8px; }
        .security-note span { color: #0f172a; font-weight: 500; }
        .footer { text-align: center; margin-top: 28px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
        .footer p { color: #94a3b8; font-size: 12px; line-height: 1.6; }
        .footer .company-name { color: #0f172a; font-weight: 600; }
        @media (max-width: 480px) {
            body { padding: 20px 12px; }
            .email-wrapper { padding: 28px 20px; border-radius: 14px; }
            .otp-code { font-size: 32px; letter-spacing: 8px; padding: 12px 16px; }
            .header h1 { font-size: 20px; }
            .logo-container { width: 60px; height: 60px; padding: 12px; }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="logo-container">
            <img src="{{ asset('images/applogo.png') }}" alt="Monti ERP" />
        </div>
        <div class="header">
            <h1>Verify Your Email</h1>
            <p>Use the code below to verify your account</p>
            <p class="email-display">{{ $email }}</p>
        </div>
        <div class="otp-container">
            <div class="otp-label">Your Verification Code</div>
            <div class="otp-code">{{ $otp }}</div>
            <div class="otp-expiry">⏱️ Expires in <strong>10 minutes</strong></div>
        </div>
        <div class="security-note">🔒 <span>Never share</span> this code with anyone</div>
        <hr class="divider">
        <div class="footer-text">
            <p>If you didn't create an account, please <strong>ignore this email</strong>.</p>
            <p style="font-size: 12px; color: #94a3b8; margin-top: 6px;">This is an automated message, do not reply.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} <span class="company-name">Monti ERP</span></p>
            <p style="font-size: 11px; color: #cbd5e1; margin-top: 4px;">Monti Textile Manufacturing Corp.</p>
        </div>
    </div>
</body>
</html>