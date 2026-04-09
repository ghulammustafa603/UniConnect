<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Forum Reply — UniConnect</title>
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
                        <td style="background: linear-gradient(135deg, #1e3c72, #2a5298); padding: 30px 40px; text-align: center;">
                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="font-size: 28px; color: #ffffff; padding-right: 10px;">🎓</td>
                                    <td style="font-size: 24px; font-weight: 700; color: #ffffff; letter-spacing: 1px;">UniConnect</td>
                                </tr>
                            </table>
                            <p style="color: rgba(255,255,255,0.8); font-size: 13px; margin: 8px 0 0; letter-spacing: 0.5px;">Community Forum Notification</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">

                            <!-- Greeting -->
                            <h1 style="color: #1e3c72; font-size: 22px; margin: 0 0 8px; font-weight: 700;">Someone replied to your discussion! 💬</h1>
                            <p style="color: #6b7280; font-size: 14px; margin: 0 0 28px; line-height: 1.6;">
                                A community member has responded to a post you authored on the UniConnect Forum. Here are the details:
                            </p>

                            <!-- Reply Details Card -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border-radius: 12px; border-left: 4px solid #4facfe; margin-bottom: 24px;">
                                <tr>
                                    <td style="padding: 20px 24px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding-bottom: 12px;">
                                                    <span style="color: #9ca3af; font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Your Original Post</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 16px;">
                                                    <p style="color: #374151; font-size: 14px; margin: 0; line-height: 1.5; font-style: italic;">
                                                        "{{ \Illuminate\Support\Str::limit($post->content, 150) }}"
                                                    </p>
                                                    <span style="display: inline-block; margin-top: 8px; background-color: #e0e7ff; color: #4338ca; font-size: 11px; padding: 3px 10px; border-radius: 99px; font-weight: 600;">{{ $post->category }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Replier Info -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0fdf4; border-radius: 12px; border-left: 4px solid #22c55e; margin-bottom: 28px;">
                                <tr>
                                    <td style="padding: 20px 24px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding-bottom: 8px;">
                                                    <span style="color: #9ca3af; font-size: 11px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Reply From</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 12px;">
                                                    <span style="color: #166534; font-weight: 700; font-size: 16px;">{{ $replier->name }}</span>
                                                    <span style="color: #6b7280; font-size: 13px;"> ({{ $replier->role }})</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p style="color: #374151; font-size: 14px; margin: 0; line-height: 1.6; background: #ffffff; padding: 12px 16px; border-radius: 8px; border: 1px solid #e5e7eb;">
                                                        {{ $replyMessage }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('forum.show', $post->post_id) }}" style="display: inline-block; background: linear-gradient(135deg, #4facfe, #00f2fe); color: #ffffff; text-decoration: none; padding: 14px 36px; border-radius: 99px; font-weight: 700; font-size: 14px; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);">
                                            View Full Thread →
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
                                This notification was sent because you are the author of the original discussion post.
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
