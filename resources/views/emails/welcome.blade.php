<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to UniConnect</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f7fa;
            color: #333333;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .header {
            background-color: #4F46E5;
            padding: 40px 20px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .content {
            padding: 40px 30px;
            line-height: 1.6;
        }
        .welcome-text {
            font-size: 18px;
            color: #4b5563;
        }
        .highlight {
            color: #4F46E5;
            font-weight: bold;
        }
        .cta-button {
            display: inline-block;
            margin-top: 25px;
            margin-bottom: 15px;
            padding: 14px 28px;
            background-color: #4F46E5;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            text-align: center;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to UniConnect!</h1>
        </div>
        <div class="content">
            <p class="welcome-text">Hi {{ $user->name }},</p>
            <p>We are absolutely thrilled to welcome you to the UniConnect community. Your journey toward incredible educational opportunities begins here.</p>
            <p>With your new account, you now have exclusive access to a curated database of <span class="highlight">over 12,000 scholarships</span> globally, unparalleled mentorship, and detailed university program insights.</p>
            <p>Ready to explore?</p>
            <div style="text-align: center;">
                <a href="{{ url('/dashboard') }}" class="cta-button">Go to Dashboard</a>
            </div>
            <p style="margin-top: 30px;">Best regards,<br>The UniConnect Team</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} UniConnect. All rights reserved.
        </div>
    </div>
</body>
</html>
