<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Balance Credited</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #0B2241 0%, #1a3a5c 100%);
            margin: 0;
            padding: 20px;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .email-header {
            background: linear-gradient(135deg, #FFCD00 0%, #FFE066 100%);
            padding: 40px 30px;
            text-align: center;
            color: #0B2241;
        }

        .logo {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .header-title {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
            color: #0B2241;
        }

        .header-subtitle {
            font-size: 14px;
            opacity: 0.8;
            margin: 0;
            color: #0B2241;
        }

        .email-body {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #0B2241;
            margin-bottom: 20px;
        }

        .confirmation-badge {
            background: linear-gradient(135deg, #fff3cd 0%, #fffbea 100%);
            border: 2px solid #FFCD00;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
        }

        .badge-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .badge-text {
            font-size: 18px;
            font-weight: bold;
            color: #0B2241;
            margin: 10px 0;
        }

        .badge-amount {
            font-size: 28px;
            font-weight: bold;
            color: #FFCD00;
            margin: 10px 0;
        }

        .details-section {
            background: #f8f9fa;
            border-left: 4px solid #FFCD00;
            padding: 20px;
            margin: 25px 0;
            border-radius: 4px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 12px 0;
            font-size: 14px;
        }

        .detail-label {
            color: #666;
            font-weight: 600;
        }

        .detail-value {
            color: #0B2241;
            font-weight: bold;
        }

        .action-section {
            background: #e7f3ff;
            border-left: 4px solid #0B2241;
            padding: 20px;
            margin: 25px 0;
            border-radius: 4px;
        }

        .action-title {
            font-size: 16px;
            font-weight: bold;
            color: #004085;
            margin-bottom: 12px;
        }

        .action-content {
            color: #004085;
            font-size: 14px;
            line-height: 1.8;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #FFCD00 0%, #FFB700 100%);
            color: #0B2241;
            padding: 14px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            text-align: center;
            margin: 25px 0;
            font-size: 16px;
        }

        .cta-button:hover {
            opacity: 0.9;
        }

        .center {
            text-align: center;
        }

        .next-steps {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding: 20px;
            margin: 25px 0;
            border-radius: 4px;
        }

        .next-steps-title {
            font-size: 16px;
            font-weight: bold;
            color: #155724;
            margin-bottom: 12px;
        }

        .next-steps-content {
            color: #155724;
            font-size: 14px;
            line-height: 1.8;
        }

        .next-steps-list {
            margin-left: 20px;
            color: #155724;
            font-size: 14px;
        }

        .next-steps-list li {
            margin: 8px 0;
        }

        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
            font-size: 12px;
            color: #6c757d;
        }

        .footer-text {
            margin: 8px 0;
            line-height: 1.6;
        }

        .highlight {
            background: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 13px;
            line-height: 1.6;
        }

        .congratulations {
            font-size: 18px;
            color: #28a745;
            font-weight: bold;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="logo">💰</div>
            <div class="header-title">Balance Credited!</div>
            <p class="header-subtitle">Your account balance has been successfully credited</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <p class="greeting">Hi {{ $user->name }},</p>

            <p>Excellent news! Your account balance has been <strong>successfully credited</strong>. You can now use these funds for your investment activities on the ENI Investment Platform.</p>

            <!-- Confirmation Badge -->
            <div class="confirmation-badge">
                <div class="badge-icon">✓</div>
                <div class="badge-text">Balance Credited</div>
                <div class="badge-amount">${{ number_format($amount, 2) }}</div>
                <div style="font-size: 12px; color: #666;">Transaction ID: {{ $transactionId }}</div>
            </div>

            <!-- Transaction Details -->
            <div class="details-section">
                <div class="detail-row">
                    <span class="detail-label">Transaction ID:</span>
                    <span class="detail-value">{{ $transactionId }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Credit Amount:</span>
                    <span class="detail-value">${{ number_format($amount, 2) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Credited Date:</span>
                    <span class="detail-value">{{ now()->format('M d, Y - h:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value" style="color: #28a745; font-weight: bold;">✓ COMPLETED</span>
                </div>
            </div>

            <!-- Congratulations -->
            <div class="congratulations">
                🎊 Your funds are ready to invest! 🎊
            </div>

            <p>Your account balance has been updated and is now available for investment opportunities. Visit your dashboard to explore our premium investment packages and start earning daily returns.</p>

            <!-- Next Steps -->
            <div class="next-steps">
                <div class="next-steps-title">📍 Ready to Invest?</div>
                <div class="next-steps-content">
                    <ol class="next-steps-list">
                        <li>Log in to your ENI Investment Platform account</li>
                        <li>Navigate to the Investment Packages section</li>
                        <li>Choose a package that matches your investment goals</li>
                        <li>Start earning daily interest on your investment</li>
                        <li>Monitor your earnings in real-time from your dashboard</li>
                    </ol>
                </div>
            </div>

            <!-- Info Section -->
            <div class="action-section">
                <div class="action-title">ℹ️ Important: Documentation Required</div>
                <div class="action-content">
                    <p>To maintain proper records and ensure compliance, please send your payment receipt to:</p>
                    <div style="background: #0B2241; color: #FFCD00; padding: 10px 15px; border-radius: 4px; font-weight: bold; font-family: monospace; display: inline-block; margin: 10px 0;">
                        enifuels@gmail.com
                    </div>
                    <p><strong>Include in your email:</strong></p>
                    <ul style="margin: 10px 0; padding-left: 20px;">
                        <li>Transaction ID: <strong>{{ $transactionId }}</strong></li>
                        <li>Your full name and registered email</li>
                        <li>A clear photo or scan of your payment receipt</li>
                    </ul>
                </div>
            </div>

            <!-- CTA Button -->
            <div class="center">
                <a href="{{ config('app.url') }}/dashboard" class="cta-button">Go to Your Dashboard</a>
            </div>

            <!-- Important Note -->
            <div class="highlight">
                <strong>⚠️ Important:</strong> Please send your payment receipt to enifuels@gmail.com within 24 hours of this credit. This documentation is crucial for our records and may be required for future account verification or withdrawal requests.
            </div>

            <p>If you have any questions or need assistance, please don't hesitate to contact our support team. We're here to help!</p>

            <p>
                <strong>Best regards,</strong><br>
                The ENI Investment Platform Team<br>
                <span style="color: #FFCD00; font-weight: bold;">Secure • Transparent • Profitable</span>
            </p>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-text">
                <strong>ENI Investment Platform</strong><br>
                📧 Email: enifuels@gmail.com<br>
                This is an automated email. Please do not reply directly to this message.
            </div>
            <div class="footer-text" style="margin-top: 15px; border-top: 1px solid #dee2e6; padding-top: 15px;">
                <p>You are receiving this email because funds were credited to your ENI Investment Platform account.</p>
                <p style="margin: 5px 0; font-size: 11px; opacity: 0.7;">
                    ENI Investment Platform © {{ now()->year }}. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
