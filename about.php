<!DOCTYPE html>
<html>
<head>
<title>About | SakuraNote</title>
<style>
body{
  margin:0;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:
    linear-gradient(rgba(255,182,193,0.7),rgba(255,240,245,0.9)),
    url("https://img.freepik.com/free-photo/minimalist-flower-illustration_23-2151905380.jpg?semt=ais_hybrid&w=740&q=80");
  background-size:cover;
  font-family:'Segoe UI', sans-serif;
  overflow:hidden;
}

/* ABOUT BUTTON */
.about-btn{
  background:#ff69b4;
  color:white;
  padding:18px 35px;
  font-size:20px;
  border:none;
  border-radius:25px;
  cursor:pointer;
  box-shadow:0 10px 25px rgba(255,105,180,0.6);
  transition:0.3s;
}

.about-btn:hover{
  background:#ff1493;
  transform:scale(1.05);
}

/* POPUP */
.popup{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(255,182,193,0.6);
  justify-content:center;
  align-items:center;
}

.popup-box{
  background:#fff0f5;
  padding:30px;
  width:320px;
  border-radius:25px;
  text-align:center;
  box-shadow:0 10px 25px rgba(255,105,180,0.5);
  animation:pop 0.5s ease;
}

@keyframes pop{
  from{ transform:scale(0.7); opacity:0 }
  to{ transform:scale(1); opacity:1 }
}

.popup-box h2{
  color:#d63384;
  margin-top:0;
}

.popup-box p{
  color:#b03060;
  font-size:14px;
}

.close{
  margin-top:20px;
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
  font-size:20px;
  animation:fall linear infinite;
  opacity:0.8;
}

@keyframes fall{
  0%{ transform:translateY(-50px) rotate(0deg); }
  100%{ transform:translateY(110vh) rotate(360deg); }
}
</style>
</head>

<body>

<button class="about-btn" onclick="openAbout()">🌸 About SakuraNote</button>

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
  s.style.fontSize=(Math.random()*15+15)+"px";
  document.body.appendChild(s);
}
</script>

</body>
</html>
