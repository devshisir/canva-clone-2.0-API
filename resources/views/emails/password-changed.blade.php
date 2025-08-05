<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Password Changed Successfully</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #007bff;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 28px;
        }
        .header h2 {
            color: #333;
            margin: 10px 0 0 0;
            font-size: 20px;
            font-weight: normal;
        }
        .content {
            padding: 20px 0;
            color: #333;
        }
        .content p {
            margin: 15px 0;
            font-size: 16px;
        }
        .success-icon {
            text-align: center;
            margin: 20px 0;
        }
        .success-icon div {
            display: inline-block;
            width: 60px;
            height: 60px;
            background-color: #28a745;
            border-radius: 50%;
            line-height: 60px;
            color: white;
            font-size: 30px;
            font-weight: bold;
        }
        .security-tips {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .security-tips h3 {
            color: #007bff;
            margin-top: 0;
        }
        .security-tips ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .security-tips li {
            margin: 5px 0;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid #eee;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
        .contact-info {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') }}</h1>
            <h2>Password Changed Successfully</h2>
        </div>
        
        <div class="content">
            <div class="success-icon">
                <div>✓</div>
            </div>
            
            <p>Hello {{ $user->name ?? 'User' }},</p>
            
            <p><strong>Your password has been changed successfully!</strong></p>
            
            <p>This email confirms that your account password was recently updated on {{ now()->format('F j, Y \a\t g:i A') }}.</p>
            
            <div class="security-tips">
                <h3>Security Tips:</h3>
                <ul>
                    <li>Keep your password secure and don't share it with anyone</li>
                    <li>Use a strong, unique password for your account</li>
                    <li>Enable two-factor authentication if available</li>
                    <li>Regularly update your password for better security</li>
                </ul>
            </div>
            
            <div class="contact-info">
                <p><strong>Didn't make this change?</strong></p>
                <p>If you didn't request this password change, please contact our support team immediately. Your account security is important to us.</p>
            </div>
            
            <p>Thank you for using {{ config('app.name') }}!</p>
            
            <p>Best regards,<br>
            The {{ config('app.name') }} Team</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>