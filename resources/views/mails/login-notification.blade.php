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
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #555;
            width: 40%;
        }
        .info-value {
            color: #333;
            word-break: break-word;
            width: 60%;
            text-align: right;
        }
        .warning-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #856404;
        }
        .warning-box strong {
            display: block;
            margin-bottom: 8px;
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
        .button {
            display: inline-block;
            background-color: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
            text-align: center;
        }
        .button:hover {
            background-color: #764ba2;
        }
        .role-badge {
            display: inline-block;
            background-color: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>🔐 Login Notification</h1>
            <p>Your account has been accessed</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Greeting -->
            <div class="greeting">
                Hi <strong>{{ $userName }}</strong>,
            </div>

            <p>
                This is to inform you that your account was just accessed successfully. Below are the details of this login:
            </p>

            <!-- Login Information Box -->
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Login Time:</span>
                    <span class="info-value">{{ $loginTime }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Account Role:</span>
                    <span class="info-value">
                        <span class="role-badge">{{ ucfirst(str_replace('_', ' ', $role)) }}</span>
                    </span>
                </div>
                @if($ipAddress)
                <div class="info-row">
                    <span class="info-label">IP Address:</span>
                    <span class="info-value">{{ $ipAddress }}</span>
                </div>
                @endif
                @if($userAgent)
                <div class="info-row">
                    <span class="info-label">Device:</span>
                    <span class="info-value" style="font-size: 12px;">{{ $userAgent }}</span>
                </div>
                @endif
            </div>

            <!-- Security Warning -->
            <div class="warning-box">
                <strong>⚠️ Security Reminder</strong>
                <p>If you did not authorize this login or don't recognize the information above, please secure your account immediately by changing your password or contacting our support team.</p>
            </div>

            <!-- Action Button -->
            <div style="text-align: center;">
                <a href="{{ $accountUrl }}" class="button">View Your Account</a>
            </div>

            <!-- Closing Message -->
            <p style="margin-top: 20px;">
                Thank you for using our platform. If you have any questions or concerns, please don't hesitate to reach out to our support team.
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
