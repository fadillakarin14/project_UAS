<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['login'])){
  header("Location: ../auth/login.php");
}

$data = mysqli_query($conn,"SELECT * FROM nota ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Nota | SakuraNote</title>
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

/* HEADER */
.header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:25px;
}

.header h2{
  color:#d63384;
}

/* BUTTON */
.btn{
  background:#ff69b4;
  color:white;
  padding:10px 18px;
  border-radius:15px;
  text-decoration:none;
  font-weight:bold;
  transition:0.3s;
}

.btn:hover{
  background:#ff1493;
}

/* TABLE */
.table-box{
  background:#fff;
  padding:25px;
  border-radius:20px;
  box-shadow:0 10px 25px rgba(255,182,193,0.5);
}

table{
  width:100%;
  border-collapse:collapse;
}

th{
  background:#ffe4ec;
  color:#c2185b;
  padding:12px;
  text-align:center;
}

td{
  padding:10px;
  text-align:center;
  border-bottom:1px solid #ffe4ec;
}

tr:hover{
  background:#fff0f5;
}

/* ACTION */
.action a{
  margin:0 5px;
  text-decoration:none;
  font-weight:bold;
}

.edit{ color:#ff69b4; }
.delete{ color:#ff1493; }
</style>
</head>

<body>

<div class="navbar">
  <h2>🌸 SakuraNote</h2>
  <div>
    <a href="../dashboard.php">Dashboard</a>
    <a href="../auth/logout.php">Logout</a>
  </div>
</div>

<div class="container">

  <div class="header">
    <h2>📄 Data Nota</h2>
    <a href="tambah.php" class="btn">+ Tambah Nota</a>
  </div>

  <div class="table-box">
    <table>
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Pelanggan</th>
        <th>Total</th>
        <th>Aksi</th>
      </tr>

      <?php $no=1; while($n=mysqli_fetch_assoc($data)){ ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $n['tanggal'] ?></td>
        <td><?= $n['pelanggan'] ?></td>
        <td>Rp <?= number_format($n['total']) ?></td>
        <td class="action">
          <a href="edit.php?id=<?= $n['id'] ?>" class="edit">Edit</a>
          <a href="hapus.php?id=<?= $n['id'] ?>" 
             onclick="return confirm('Hapus nota ini?')" 
             class="delete">Hapus</a>
        </td>
      </tr>
      <?php } ?>

    </table>
  </div>

</div>

</body>
</html>
