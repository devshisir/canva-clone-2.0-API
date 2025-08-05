<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Your Email Address</title>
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
        .button {
            display: inline-block;
            padding: 15px 30px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #0056b3;
        }
        .verification-icon {
            text-align: center;
            margin: 20px 0;
        }
        .verification-icon div {
            display: inline-block;
            width: 60px;
            height: 60px;
            background-color: #007bff;
            border-radius: 50%;
            line-height: 60px;
            color: white;
            font-size: 30px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            padding: 20px 0;
            border-top: 1px solid #eee;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
        .warning {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #ffc107;
        }
        .link-text {
            word-break: break-all;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') }}</h1>
            <h2>Verify Your Email Address</h2>
        </div>
        
        <div class="content">
            <div class="verification-icon">
                <div>✉</div>
            </div>
            
            <p>Hello {{ $user->name }},</p>
            
            <p>Thank you for registering with {{ config('app.name') }}! To complete your registration and start using your account, please verify your email address by clicking the button below:</p>
            
            <div style="text-align: center;">
                <a href="{{ $verificationUrl }}" class="button">Verify Email Address</a>
            </div>
            
            <p>If the button above doesn't work, you can copy and paste the following link into your browser:</p>
            <div class="link-text">
                {{ $verificationUrl }}
            </div>
            
            <div class="warning">
                <p><strong>Important:</strong></p>
                <ul>
                    <li>This verification link will expire in 60 minutes</li>
                    <li>If you didn't create an account, please ignore this email</li>
                    <li>For security reasons, please don't share this link with anyone</li>
                </ul>
            </div>
            
            <p>Once your email is verified, you'll be able to:</p>
            <ul>
                <li>Access all features of your account</li>
                <li>Receive important notifications</li>
                <li>Reset your password if needed</li>
            </ul>
            
            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
            
            <p>Welcome to {{ config('app.name') }}!</p>
            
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