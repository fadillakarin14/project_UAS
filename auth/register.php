<?php
include "../config/database.php";

if(isset($_POST['register'])){
  $nama  = $_POST['nama'];
  $email = $_POST['email'];
  $pass  = md5($_POST['password']);

  mysqli_query($conn,"INSERT INTO users VALUES(NULL,'$nama','$email','$pass')");
  header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register SakuraNote</title>
<style>
body{
  margin:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:
    linear-gradient(rgba(255,182,193,0.7),rgba(255,240,245,0.9)),
    url("https://i.pinimg.com/736x/98/1a/2b/981a2b7eb194cb84b850b688d331e3d6.jpg");
  background-size:cover;
  font-family:'Segoe UI', sans-serif;
}

.register-box{
  background:#fff0f5;
  padding:35px;
  width:350px;
  border-radius:20px;
  box-shadow:0 10px 25px rgba(255,105,180,0.4);
  text-align:center;
}

.register-box h2{
  color:#d63384;
  margin-bottom:5px;
}

.register-box p{
  font-size:14px;
  color:#b03060;
  margin-bottom:20px;
}

.register-box input{
  width:100%;
  padding:10px;
  margin:8px 0;
  border-radius:12px;
  border:1px solid #ffc0cb;
  outline:none;
}

.register-box input:focus{
  border-color:#ff69b4;
}

.register-box button{
  width:100%;
  padding:10px;
  margin-top:15px;
  border:none;
  border-radius:15px;
  background:#ff69b4;
  color:white;
  font-size:16px;
  cursor:pointer;
  transition:0.3s;
}

.register-box button:hover{
  background:#ff1493;
}

.register-box a{
  display:block;
  margin-top:15px;
  color:#d63384;
  text-decoration:none;
  font-size:14px;
}
</style>
</head>

<body>

<div class="register-box">
  <h2>🌸 SakuraNote</h2>
  <p>Registrasi Akun Baru</p>

  <form method="post">
    <input type="text" name="nama" placeholder="🌸 Nama Lengkap" required>
    <input type="email" name="email" placeholder="🌸 Email" required>
    <input type="password" name="password" placeholder="🌸 Password" required>
    <button name="register">Daftar</button>
  </form>

  <a href="login.php">Sudah punya akun? Login 🌸</a>
</div>

</body>
</html>
