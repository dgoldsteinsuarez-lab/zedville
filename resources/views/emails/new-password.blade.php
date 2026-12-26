<!DOCTYPE html>
{{-- The link to choose a new password (App\Providers\AuthServiceProvider), in the language it was asked in. Plain and without pictures: it gets through more filters. --}}
<html lang="{{ app()->getLocale() }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ __('login.reset.mail_subject') }}</title></head>
<body style="margin:0;padding:24px 12px;background:#EAF7F2;font-family:Verdana,Arial,sans-serif;color:#0F2A22;">
    <div style="max-width:480px;margin:0 auto;padding:28px 28px 24px;background:#ffffff;border-radius:16px;">
        <p style="margin:0 0 20px;font-size:20px;font-weight:bold;color:#00805F;">Zedville</p>
        <p style="margin:0 0 10px;font-size:18px;font-weight:bold;">{{ __('login.reset.mail_hello', ['name' => $name]) }}</p>
        <p style="margin:0 0 22px;font-size:16px;line-height:1.5;">{{ __('login.reset.mail_text') }}</p>
        <p style="margin:0 0 24px;"><a href="{{ $link }}" style="display:inline-block;padding:14px 24px;border-radius:12px;background:#00805F;color:#ffffff;font-size:16px;font-weight:bold;text-decoration:none;">{{ __('login.reset.mail_button') }}</a></p>
        <p style="margin:0;font-size:14px;line-height:1.5;color:#44564F;">{{ __('login.reset.mail_end') }}</p>
    </div>
</body>
</html>
