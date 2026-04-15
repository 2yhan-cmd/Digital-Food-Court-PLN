<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h2>Halo!</h2>
    <p>Kami menerima permintaan untuk mereset password akun Food Court PLN Anda.</p>
    <p>Silakan klik tombol di bawah ini untuk mengatur ulang password Anda:</p>
    <a href="{{ route('password.reset', ['token' => $token, 'email' => $email]) }}" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">Reset Password</a>
    <p>Link ini akan kadaluarsa dalam 60 menit.</p>
    <p>Jika Anda tidak merasa merequest reset password, abaikan email ini.</p>
    <br>
    <p>Terima kasih,<br>Food Court PLN</p>
</body>
</html>
