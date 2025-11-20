<!DOCTYPE html>
<html>
<body>
    <h2>Email Verification</h2>
    <p>Hello {{ $user->first_name }},</p>
    <p>Click the link below to verify your email:</p>
    <a href="{{ route('verify.email', $token) }}">Verify Email</a>
    <p>This link expires in 24 hours.</p>
</body>
</html>