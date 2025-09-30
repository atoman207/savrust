<div style="margin:0; padding:24px; background:#f6f7fb; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', 'Noto Sans JP', 'Hiragino Kaku Gothic ProN', 'Yu Gothic', Meiryo, sans-serif; color:#1e293b; line-height:1.8;">
    <div style="max-width:720px; margin:0 auto;">
        <!-- Header -->
        <div style="text-align:center; margin-bottom:16px;">
            <div style="display:inline-block; padding:8px 14px; border-radius:999px; background:linear-gradient(135deg,#c9a96e,#daa520); color:#fff; font-weight:700; letter-spacing:.05em;">SAVRUST お問い合わせ通知</div>
            <h1 style="margin:14px 0 0; font-size:20px; font-weight:800; letter-spacing:.02em;">新しいお問い合わせが届きました</h1>
            <p style="margin:6px 0 0; color:#64748b; font-size:13px;">以下の内容をご確認ください。</p>
        </div>

        <!-- Card -->
        <div style="background:#ffffff; border:1px solid #eef2f7; box-shadow:0 8px 26px rgba(16,24,40,.06); border-radius:14px; overflow:hidden;">
            <!-- Summary chips -->
            <div style="padding:14px 18px; background:linear-gradient(180deg,#fff, #fafbff); border-bottom:1px solid #eef2f7; display:flex; flex-wrap:wrap; gap:8px;">
                <span style="display:inline-block; padding:6px 10px; border-radius:999px; background:#f1f5f9; color:#0f172a; font-size:12px;">件名: <strong>{{ $subject }}</strong></span>
                <span style="display:inline-block; padding:6px 10px; border-radius:999px; background:#f1f5f9; color:#0f172a; font-size:12px;">お名前: <strong>{{ $name }}</strong></span>
                <span style="display:inline-block; padding:6px 10px; border-radius:999px; background:#f1f5f9; color:#0f172a; font-size:12px;">受信: {{ $submitted_at ?? '' }}</span>
            </div>

            <!-- Details table -->
            <table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse; width:100%; font-size:14px;">
                <tr>
                    <td style="padding:14px 18px; width:160px; color:#64748b; background:#fcfcfe; border-bottom:1px solid #eef2f7;">お名前</td>
                    <td style="padding:14px 18px; border-bottom:1px solid #eef2f7;">{{ $name }}</td>
                </tr>
                <tr>
                    <td style="padding:14px 18px; color:#64748b; background:#fcfcfe; border-bottom:1px solid #eef2f7;">電話番号</td>
                    <td style="padding:14px 18px; border-bottom:1px solid #eef2f7;">{{ $phone }}</td>
                </tr>
                <tr>
                    <td style="padding:14px 18px; color:#64748b; background:#fcfcfe; border-bottom:1px solid #eef2f7;">メールアドレス</td>
                    <td style="padding:14px 18px; border-bottom:1px solid #eef2f7;">{{ $email }}</td>
                </tr>
                <tr>
                    <td style="padding:14px 18px; color:#64748b; background:#fcfcfe; border-bottom:1px solid #eef2f7;">件名</td>
                    <td style="padding:14px 18px; border-bottom:1px solid #eef2f7;">{{ $subject }}</td>
                </tr>
                <tr>
                    <td style="padding:14px 18px; color:#64748b; background:#fcfcfe; vertical-align:top;">お問い合わせ内容</td>
                    <td style="padding:14px 18px; white-space:pre-wrap;">{{ $message }}</td>
                </tr>
            </table>

            <!-- Meta -->
            <div style="padding:12px 18px; border-top:1px dashed #e8edf5; background:#fbfcff; color:#64748b; font-size:12px;">
                <div>IP: <span style="color:#0f172a;">{{ $ip ?? '' }}</span></div>
                <div>ユーザーエージェント: <span style="color:#0f172a;">{{ $ua ?? '' }}</span></div>
            </div>
        </div>

        <!-- Footer -->
        <p style="margin:14px 4px 0; color:#94a3b8; font-size:12px; text-align:center;">このメールはサイトのお問い合わせフォームから自動送信されています。</p>
    </div>
</div>

