<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Scholarship — UniConnect</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f0f4f8; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

    <!-- Wrapper Table -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0f4f8; padding: 40px 0;">
        <tr>
            <td align="center">

                <!-- Main Card -->
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #059669, #10b981); padding: 30px 40px; text-align: center;">
                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="font-size: 28px; color: #ffffff; padding-right: 10px;">🎓</td>
                                    <td style="font-size: 24px; font-weight: 700; color: #ffffff; letter-spacing: 1px;">UniConnect</td>
                                </tr>
                            </table>
                            <p style="color: rgba(255,255,255,0.85); font-size: 13px; margin: 8px 0 0; letter-spacing: 0.5px;">New Scholarship Opportunity Alert</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">

                            <!-- Greeting -->
                            <h1 style="color: #065f46; font-size: 22px; margin: 0 0 8px; font-weight: 700;">Hey {{ $studentName }}, a new scholarship just dropped! 🚀</h1>
                            <p style="color: #6b7280; font-size: 14px; margin: 0 0 28px; line-height: 1.6;">
                                A new funding opportunity has been added to the UniConnect platform that may match your profile. Don't miss the deadline!
                            </p>

                            <!-- Scholarship Details Card -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0fdf4; border-radius: 12px; border-left: 4px solid #10b981; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 24px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding-bottom: 8px;">
                                                    <span style="color: #9ca3af; font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Scholarship Title</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <h2 style="color: #047857; font-size: 18px; margin: 0; font-weight: 700;">{{ $scholarship->title }}</h2>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Info Grid -->
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="50%" style="padding: 8px 0; vertical-align: top;">
                                                    <span style="color: #9ca3af; font-size: 11px; text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">💰 Award Amount</span>
                                                    <span style="color: #059669; font-size: 22px; font-weight: 800;">${{ number_format($scholarship->amount) }}</span>
                                                </td>
                                                <td width="50%" style="padding: 8px 0; vertical-align: top;">
                                                    <span style="color: #9ca3af; font-size: 11px; text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">📅 Deadline</span>
                                                    <span style="color: #dc2626; font-size: 16px; font-weight: 700;">{{ \Carbon\Carbon::parse($scholarship->deadline)->format('M d, Y') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="50%" style="padding: 12px 0 0; vertical-align: top;">
                                                    <span style="color: #9ca3af; font-size: 11px; text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">🏫 University</span>
                                                    <span style="color: #374151; font-size: 14px; font-weight: 600;">{{ $scholarship->university->name ?? 'N/A' }}</span>
                                                </td>
                                                <td width="50%" style="padding: 12px 0 0; vertical-align: top;">
                                                    <span style="color: #9ca3af; font-size: 11px; text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px;">🎓 Degree Level</span>
                                                    <span style="display: inline-block; background-color: #dbeafe; color: #1d4ed8; font-size: 12px; padding: 4px 12px; border-radius: 99px; font-weight: 600;">{{ $scholarship->degree_level ?? 'All Levels' }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Eligibility Preview -->
                            @if($scholarship->eligibility_criteria)
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #fffbeb; border-radius: 12px; border-left: 4px solid #f59e0b; margin-bottom: 28px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <span style="color: #92400e; font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">📋 Eligibility Snapshot</span>
                                        <p style="color: #78350f; font-size: 13px; margin: 8px 0 0; line-height: 1.6;">
                                            {{ \Illuminate\Support\Str::limit($scholarship->eligibility_criteria, 200) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            @endif

                            <!-- CTA Buttons -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding-bottom: 12px;">
                                        <a href="{{ route('scholarships.show', $scholarship->scholarship_id) }}" style="display: inline-block; background: linear-gradient(135deg, #059669, #10b981); color: #ffffff; text-decoration: none; padding: 14px 36px; border-radius: 99px; font-weight: 700; font-size: 14px; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);">
                                            View Scholarship Details →
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('scholarships.eligibility') }}" style="display: inline-block; color: #6b7280; text-decoration: none; padding: 10px 24px; font-weight: 600; font-size: 13px;">
                                            Check My Eligibility Score
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 24px 40px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="color: #9ca3af; font-size: 12px; margin: 0 0 4px;">
                                You're receiving this because you're registered as a Student on UniConnect.
                            </p>
                            <p style="color: #d1d5db; font-size: 11px; margin: 0;">
                                © {{ date('Y') }} UniConnect — Sukkur IBA University Final Year Project
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
