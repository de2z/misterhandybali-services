<!DOCTYPE html>
<html>
<head>
    <title>Email Verification Mister Handy Bali</title>
</head>
<body> 
    <h1>Hallo, {{ $user->name }}</h1>
    <p>Ini Adalah Code Untuk Verification Akun Anda, Jangan Di Perlihatkan Kepada Siapapun: <b>({{ $user->verification->code }})</b> </p>
    <p>Atau Anda Bisa Melakukan Verirfikasi Akun Melalui Link Berikut <a href="{{ url('verification/user/token' , $user->verification->token) }}">Verifikasi Akun</a></p>
    <p>Terimakasih</p>
</body>
</html> 