<!DOCTYPE html>
{{-- To the mailbox itself when it is connected (App\Mail\SenderTest). --}}
<html lang="en">
<head><meta charset="utf-8"><title>Zedville can send e-mails now</title></head>
<body style="margin:0;padding:24px 12px;background:#EAF7F2;font-family:Verdana,Arial,sans-serif;color:#0F2A22;">
    <div style="max-width:480px;margin:0 auto;padding:28px;background:#ffffff;border-radius:16px;">
        <p style="margin:0 0 20px;font-size:20px;font-weight:bold;color:#00805F;">Zedville</p>
        <p style="margin:0 0 10px;font-size:18px;font-weight:bold;">It works!</p>
        <p style="margin:0;font-size:16px;line-height:1.5;">Zedville sends its e-mails from {{ $address }} now. A student who forgets the password gets a link by e-mail to choose a new one.</p>
    </div>
</body>
</html>
