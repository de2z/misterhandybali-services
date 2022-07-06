<!DOCTYPE html>
<html>
<head>
  <title>Akun Terverifikasi</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@100;400;600;700&display=swap');
    body {
      background-color: #1e1e1e;
      font-family: 'Montserrat', sans-serif;
    }
  </style>
</head>
<body> 
    <h3 style="font-size: 30; color: limegreen; font-weight: bold; text-align: center">
      {{ $res === 1 ? "Email Sekarang Terverifikasi" : "Email Sudah Terverifikasi" }}
    </h3>
</body>
</html> 