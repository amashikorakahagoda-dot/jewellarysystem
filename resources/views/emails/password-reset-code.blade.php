<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Code</title>
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #1c1f2a 0%, #2a2e3b 100%);
            color: #FFD700;
            text-align: center;
            padding: 30px;
        }
        .logo {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 10px 0;
            font-size: 28px;
            font-weight: 600;
        }
        .header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
            text-align: center;
            color: #333;
        }
        .content h2 {
            color: #1c1f2a;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 600;
        }
        .content p {
            margin-bottom: 15px;
            font-size: 16px;
            color: #555;
        }
        .code-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 3px solid #FFD700;
            border-radius: 10px;
            padding: 25px 20px;
            margin: 30px 0;
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 8px;
            color: #1c1f2a;
            font-family: 'Courier New', monospace;
            box-shadow: 0 2px 10px rgba(255, 215, 0, 0.2);
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 500;
        }
        .footer {
            background: #f8f9fa;
            padding: 25px 20px;
            text-align: center;
            font-size: 14px;
            color: #6c757d;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 5px 0;
        }
        .security-note {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        @media (max-width: 600px) {
            .container {
                margin: 10px;
                border-radius: 8px;
            }
            .header {
                padding: 20px;
            }
            .content {
                padding: 30px 20px;
            }
            .code-box {
                font-size: 28px;
                letter-spacing: 4px;
                padding: 20px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">💎</div>
            <h1>Luxury Gems System</h1>
            <p>Admin Password Reset Request</p>
        </div>
        
        <div class="content">
            <h2>Hello, {{ $userName }}!</h2>
            <p>You requested to reset your password for your Luxury Gems System admin account.</p>
            <p>Please use the following 6-digit verification code to continue:</p>
            
            <div class="code-box">
                {{ $code }}
            </div>
            
            <div class="warning">
                <strong>⏰ This code will expire in 15 minutes</strong>
            </div>
            
            <div class="security-note">
                <strong>Security Notice:</strong><br>
                • This code is for one-time use only<br>
                • Never share this code with anyone<br>
                • If you didn't request this reset, please contact support immediately<br>
                • The reset process must be completed within 15 minutes
            </div>
            
            <p>If you didn't request this password reset, please ignore this email or contact our support team for assistance.</p>
        </div>
        
        <div class="footer">
            <p><strong>© 2025 Luxury Gems System. All rights reserved.</strong></p>
            <p>This is an automated email, please do not reply to this message.</p>
            <p>For support, please contact your system administrator.</p>
        </div>
    </div>
</body>
</html>