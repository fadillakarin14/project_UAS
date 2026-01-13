<?php
session_start();
include "../config/database.php";

if(isset($_POST['login'])){
  $email = $_POST['email'];
  $pass  = md5($_POST['password']);

  $q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
  $data = mysqli_fetch_assoc($q);

  if($data){
    $_SESSION['login'] = true;
    $_SESSION['nama']  = $data['nama'];
    header("Location: ../dashboard.php");
  }else{
    $error = "Email atau password salah 🌸";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login SakuraNote</title>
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

.login-box{
  background:#fff0f5;
  padding:35px;
  width:330px;
  border-radius:20px;
  box-shadow:0 10px 25px rgba(255,105,180,0.4);
  text-align:center;
}

.login-box h2{
  color:#d63384;
  margin-bottom:5px;
}

.login-box p{
  font-size:14px;
  color:#b03060;
  margin-bottom:20px;
}

.login-box input{
  width:100%;
  padding:10px;
  margin:8px 0;
  border-radius:12px;
  border:1px solid #ffc0cb;
  outline:none;
}

.login-box input:focus{
  border-color:#ff69b4;
}

.login-box button{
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

.login-box button:hover{
  background:#ff1493;
}

.login-box a{
  display:block;
  margin-top:15px;
  color:#d63384;
  text-decoration:none;
  font-size:14px;
}

.error{
  background:#ffe6ea;
  color:#c2185b;
  padding:8px;
  border-radius:10px;
  margin-bottom:10px;
  font-size:13px;
}
</style>
</head>

<body>

<div class="login-box">
  <h2>🌸 SakuraNote</h2>
  <p>Login Manajemen Nota Sakura</p>

  <?php if(isset($error)){ ?>
    <div class="error"><?= $error ?></div>
  <?php } ?>

  <form method="post">
    <input type="email" name="email" placeholder="🌸 Email" required>
    <input type="password" name="password" placeholder="🌸 Password" required>
    <button name="login">Login</button>
  </form>

  <a href="register.php">Belum punya akun? Daftar 🌸</a>
</div>

</body>
</html>
