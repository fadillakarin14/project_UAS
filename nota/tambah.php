<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['login'])){
  header("Location: ../auth/login.php");
}

if(isset($_POST['simpan'])){
  mysqli_query($conn,"INSERT INTO nota VALUES(
    NULL,
    '$_POST[tanggal]',
    '$_POST[pelanggan]',
    '$_POST[keterangan]',
    '$_POST[total]'
  )");
  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Nota | SakuraNote</title>
<style>
body{
  margin:0;
  min-height:100vh;
  font-family:'Segoe UI', sans-serif;
  background:
    linear-gradient(rgba(255,182,193,0.7),rgba(255,240,245,0.9)),
    url("https://img.freepik.com/free-photo/minimalist-flower-illustration_23-2151905380.jpg?semt=ais_hybrid&w=740&q=80");
  background-size:cover;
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

/* CARD FORM */
.form-box{
  max-width:500px;
  margin:auto;
  background:#fff;
  padding:30px;
  border-radius:25px;
  box-shadow:0 10px 25px rgba(255,182,193,0.5);
}

.form-box h2{
  text-align:center;
  color:#d63384;
  margin-top:0;
}

label{
  font-weight:bold;
  color:#b03060;
}

input, textarea{
  width:100%;
  padding:10px;
  margin:8px 0 18px;
  border-radius:12px;
  border:1px solid #ffc0cb;
  outline:none;
}

input:focus, textarea:focus{
  border-color:#ff69b4;
}

/* BUTTON */
.btn{
  width:100%;
  background:#ff69b4;
  color:white;
  padding:12px;
  border:none;
  border-radius:18px;
  font-size:16px;
  cursor:pointer;
  transition:0.3s;
}

.btn:hover{
  background:#ff1493;
}

.back{
  display:block;
  text-align:center;
  margin-top:15px;
  text-decoration:none;
  color:#d63384;
  font-weight:bold;
}
</style>
</head>

<body>

<div class="navbar">
  <h2>🌸 SakuraNote</h2>
  <div>
    <a href="index.php">Data Nota</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</div>

<div class="container">

  <div class="form-box">
    <h2>🌸 Tambah Nota</h2>

    <form method="post">
      <label>Tanggal</label>
      <input type="date" name="tanggal" required>

      <label>Nama Pelanggan</label>
      <input type="text" name="pelanggan" placeholder="Nama Pelanggan" required>

      <label>Keterangan</label>
      <textarea name="keterangan" placeholder="Catatan tambahan..."></textarea>

      <label>Total (Rp)</label>
      <input type="number" name="total" placeholder="Contoh: 50000" required>

      <button name="simpan" class="btn">Simpan Nota</button>
    </form>

    <a href="index.php" class="back">← Kembali ke Data Nota</a>
  </div>

</div>

</body>
</html>
