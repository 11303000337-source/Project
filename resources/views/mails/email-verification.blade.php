<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .content {
            padding: 30px 20px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .greeting strong {
            color: #667eea;
        }
        .verification-box {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .verification-text {
            color: #555;
            margin-bottom: 15px;
        }
        .verify-button {
            display: inline-block;
            background-color: #667eea;
            color: white;
            padding: 14px 40px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            margin: 15px 0;
            text-align: center;
        }
        .verify-button:hover {
            background-color: #764ba2;
        }
        .token-info {
            background-color: #f0f0f0;
            padding: 12px;
            border-radius: 4px;
            font-size: 12px;
            margin-top: 15px;
            color: #666;
            word-break: break-all;
        }
        .token-label {
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }
        .warning-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #856404;
            font-size: 14px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #e0e0e0;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
        .expiry-note {
            color: #d9534f;
            font-weight: 600;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>✉️ Verify Your Email</h1>
            <p>Complete your account setup</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Greeting -->
            <div class="greeting">
                Hi <strong>{{ $userName }}</strong>,
            </div>

            <p>
                Thank you for signing up! To activate your account and start using our platform, please verify your email address by clicking the button below:
            </p>

            <!-- Verification Box -->
            <div class="verification-box">
                <div class="verification-text">
                    <strong>Your account is almost ready!</strong><br>
                    Click the button below to verify your email and unlock full access to:
                </div>
                <ul style="margin: 10px 0; color: #555; padding-left: 20px;">
                    <li>Browse and shop from our thrifting collection</li>
                    <li>Place and track orders</li>
                    <li>Manage your account</li>
                    <li>Access your wishlist</li>
                </ul>

                <!-- Verify Button -->
                <div style="text-align: center;">
                    <a href="{{ $verificationUrl }}" class="verify-button">VERIFY EMAIL</a>
                </div>

                <!-- Token Info -->
                <div class="token-info">
                    <span class="token-label">Or copy this verification code:</span>
                    {{ $verificationToken }}
                </div>

                <div class="expiry-note">
                    ⏱️ This link expires in 24 hours
                </div>
            </div>

            <!-- Security Warning -->
            <div class="warning-box">
                <strong>🔒 Didn't sign up?</strong><br>
                If you didn't create this account, please ignore this email or contact our support team.
            </div>

            <!-- Closing Message -->
            <p style="margin-top: 20px;">
                If the button above doesn't work, copy and paste this link into your browser:<br>
                <code style="background: #f0f0f0; padding: 2px 6px; border-radius: 3px; word-break: break-all;">{{ $verificationUrl }}</code>
            </p>

            <p style="margin-top: 20px;">
                Best regards,<br>
                <strong>The Thrifting Platform Team</strong>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                © {{ date('Y') }} Thrifting Platform. All rights reserved.<br>
                <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a>
            </p>
            <p style="margin-top: 10px; color: #999;">
                This is an automated notification. Please do not reply to this email.
            </p>
        </div>
    </div>
</body>
</html>
