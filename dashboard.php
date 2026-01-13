<?php
session_start();
include "config/database.php";

if(!isset($_SESSION['login'])){
  header("Location: auth/login.php");
}

$totalNota = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM nota"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard | SakuraNote</title>
<style>
body{
  margin:0;
  min-height:100vh;
  font-family:'Segoe UI', sans-serif;
  background:
    linear-gradient(rgba(255,182,193,0.7),rgba(255,240,245,0.9)),
    url("https://img.freepik.com/free-photo/minimalist-flower-illustration_23-2151905380.jpg?semt=ais_hybrid&w=740&q=80");
  background-size:cover;
  overflow:hidden;
}

/* NAVBAR */
.navbar{
  background:#ff69b4;
  padding:15px 30px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  color:white;
}

.navbar a{
  color:white;
  text-decoration:none;
  font-weight:bold;
  margin-left:15px;
}

/* CONTAINER */
.container{
  padding:40px;
}

/* WELCOME */
.welcome{
  background:#fff0f5;
  padding:25px;
  border-radius:20px;
  box-shadow:0 10px 25px rgba(255,105,180,0.4);
  margin-bottom:30px;
}

.welcome h3{
  color:#d63384;
  margin-top:0;
}

/* CARD */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:20px;
}

.card{
  background:#fff;
  padding:25px;
  border-radius:20px;
  text-align:center;
  box-shadow:0 8px 20px rgba(255,182,193,0.5);
  transition:0.3s;
}

.card:hover{
  transform:translateY(-5px);
}

.card h1{
  color:#ff1493;
  font-size:40px;
}

.card p{
  color:#b03060;
  font-weight:bold;
}

/* MENU BUTTON */
.menu{
  margin-top:30px;
}

.menu a, .about-btn{
  display:inline-block;
  background:#ff69b4;
  color:white;
  padding:12px 20px;
  border-radius:15px;
  text-decoration:none;
  margin-right:10px;
  font-weight:bold;
  cursor:pointer;
  border:none;
  transition:0.3s;
}

.menu a:hover, .about-btn:hover{
  background:#ff1493;
}

/* POPUP ABOUT */
.popup{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(255,182,193,0.6);
  justify-content:center;
  align-items:center;
  z-index:10;
}

.popup-box{
  background:#fff0f5;
  padding:30px;
  width:320px;
  border-radius:25px;
  text-align:center;
  box-shadow:0 10px 25px rgba(255,105,180,0.5);
  animation:pop 0.4s ease;
}

@keyframes pop{
  from{ transform:scale(0.7); opacity:0 }
  to{ transform:scale(1); opacity:1 }
}

.popup-box h2{
  color:#d63384;
}

.popup-box p{
  color:#b03060;
  font-size:14px;
}

.close{
  margin-top:15px;
  background:#ff69b4;
  border:none;
  color:white;
  padding:8px 18px;
  border-radius:15px;
  cursor:pointer;
}

/* SAKURA FALL */
.sakura{
  position:fixed;
  top:-50px;
  font-size:18px;
  animation:fall linear infinite;
  opacity:0.8;
}

@keyframes fall{
  to{
    transform:translateY(110vh) rotate(360deg);
  }
}
</style>
</head>

<body>

<div class="navbar">
  <h2>🌸 SakuraNote</h2>
  <div>
    Hai, <?= $_SESSION['nama'] ?> 🌸
    <a href="auth/logout.php">Logout</a>
  </div>
</div>

<div class="container">

  <div class="welcome">
    <h3>Selamat Datang di SakuraNote 🌸</h3>
    <p>Web Manajemen Nota Bertema Sakura</p>
  </div>

  <div class="cards">
    <div class="card">
      <h1><?= $totalNota ?></h1>
      <p>Total Nota</p>
    </div>

    <div class="card">
      <h1>📄</h1>
      <p>Kelola Nota</p>
    </div>

    <div class="card">
      <h1>📊</h1>
      <p>Laporan</p>
    </div>
  </div>

  <div class="menu">
    <a href="nota/index.php">📄 Data Nota</a>
    <a href="laporan/excel.php">📊 Export Excel</a>
    <a href="laporan/word.php">📑 Export Word</a>
    <button class="about-btn" onclick="openAbout()">🌸 About</button>
  </div>

</div>

<!-- POPUP ABOUT -->
<div class="popup" id="aboutPopup">
  <div class="popup-box">
    <h2>🌸 SakuraNote</h2>
    <p>
      Web Manajemen Nota<br>
      Bertema Sakura 🌸<br><br>
      Dibuat oleh:<br>
      <b>KARINA NUR FADILLA</b>
    </p>
    <button class="close" onclick="closeAbout()">Tutup</button>
  </div>
</div>

<script>
function openAbout(){
  document.getElementById("aboutPopup").style.display="flex";
}
function closeAbout(){
  document.getElementById("aboutPopup").style.display="none";
}

/* Sakura jatuh */
for(let i=0;i<25;i++){
  let s=document.createElement("div");
  s.className="sakura";
  s.innerHTML="🌸";
  s.style.left=Math.random()*100+"vw";
  s.style.animationDuration=(Math.random()*5+5)+"s";
  s.style.fontSize=(Math.random()*10+15)+"px";
  document.body.appendChild(s);
}
</script>

</body>
</html>
