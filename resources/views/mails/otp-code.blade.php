<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #8B4513;
        }
        h1 {
            color: #333;
            margin: 20px 0 10px 0;
            font-size: 24px;
        }
        .content {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .otp-box {
            background-color: #f0f0f0;
            border: 2px solid #8B4513;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
            border-radius: 6px;
        }
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: #8B4513;
            letter-spacing: 5px;
            font-family: 'Courier New', monospace;
        }
        .expiry-notice {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 12px;
            border-radius: 4px;
            margin: 20px 0;
            color: #856404;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .btn {
            display: inline-block;
            background-color: #8B4513;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
        }
        .warning {
            color: #d32f2f;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🪜 Thrifting Platform</div>
        </div>

        <h1>Your One-Time Password (OTP)</h1>

        <div class="content">
            <p>Hello {{ $userName }},</p>
            <p>We received a login request for your account. To secure your account, please use the following One-Time Password (OTP) to complete your login:</p>
        </div>

        <div class="otp-box">
            <div class="otp-code">{{ $otp }}</div>
        </div>

        <div class="content">
            <p><strong>Important Information:</strong></p>
            <ul>
                <li>This OTP is valid for <strong>5 minutes only</strong></li>
                <li>Do not share this code with anyone, including our team members</li>
                <li>You will need to enter this code on the OTP verification page to complete your login</li>
            </ul>
        </div>

        <div class="expiry-notice">
            ⚠️ <strong>Expires at:</strong> {{ $expiryTime }}<br>
            Please enter the code above before it expires.
        </div>

        <div class="content">
            <p>If you did not request this OTP or believe this is an error, please <span class="warning">immediately change your password</span> and contact our support team.</p>
            <p>Stay safe!<br>
            <strong>The Thrifting Platform Team</strong></p>
        </div>

        <div class="footer">
            <p>This is an automated email. Please do not reply to this message.</p>
            <p>&copy; {{ date('Y') }} Thrifting Platform. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
