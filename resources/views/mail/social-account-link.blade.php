<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('auth.social_link_subject', ['provider' => $provider, 'app' => config('app.name')]) }}</title>
</head>
<body style="margin:0;padding:24px;background:#f5f1e8;font-family:Georgia,serif;color:#2f3b2f;">
    <div style="max-width:520px;margin:0 auto;background:#fffdf7;border:1px solid #d8cfbc;border-radius:12px;padding:28px;">
        <p style="margin:0 0 16px;">{{ __('auth.social_link_greeting', ['name' => $userName]) }}</p>
        <p style="margin:0 0 20px;line-height:1.6;">{{ __('auth.social_link_intro', ['provider' => $provider, 'app' => config('app.name')]) }}</p>
        <p style="margin:0 0 20px;">
            <a href="{{ $url }}" style="display:inline-block;background:#3f5a3f;color:#fffdf7;padding:12px 20px;border-radius:8px;text-decoration:none;">{{ __('auth.social_link_action') }}</a>
        </p>
        <p style="margin:0 0 8px;font-size:13px;color:#6b6457;">{{ __('auth.social_link_expires', ['minutes' => $expiresInMinutes]) }}</p>
        <p style="margin:0;font-size:13px;color:#6b6457;">{{ __('auth.social_link_ignore') }}</p>
    </div>
</body>
</html>
