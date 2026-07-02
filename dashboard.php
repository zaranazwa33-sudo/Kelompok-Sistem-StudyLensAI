<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard StudyLens AI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">

<style>

body{
background:#f5f7fb;
}

.sidebar{
width:250px;
height:100vh;
background:#1e3a8a;
position:fixed;
padding:25px;
color:white;
}

.sidebar h3{
margin-bottom:40px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin-bottom:10px;
border-radius:10px;
transition:.3s;
}

.sidebar a:hover{
background:#2563eb;
}

.content{
margin-left:270px;
padding:30px;
}

.card-menu{
border:none;
border-radius:20px;
padding:30px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.3s;
}

.card-menu:hover{
transform:translateY(-8px);
}

</style>

</head>

<body>

<div class="sidebar">

<h3>📚 StudyLens AI</h3>

<p>Halo, <b><?php echo $_SESSION['nama']; ?></b></p>

<hr>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="upload.php">📄 Upload PDF</a>
<a href="summary.php">🤖 AI Summary</a>
<a href="quiz.php">📝 AI Quiz</a>
<a href="chatbot.php">💬 AI Chat</a>
<a href="profile.php">👤 Profil</a>
<a href="logout.php">🚪 Logout</a>

</div>

<div class="content">

<h2>Selamat Datang 👋</h2>

<p>Selamat datang di sistem pembelajaran berbasis Artificial Intelligence.</p>

<div class="row mt-4">

<div class="col-md-4 mb-4">

<div class="card-menu">

<h1>📄</h1>

<h4>Upload PDF</h4>

<p>Upload materi kuliah.</p>

<a href="upload.php" class="btn btn-primary">
Buka
</a>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-menu">

<h1>🤖</h1>

<h4>AI Summary</h4>

<p>Ringkasan otomatis.</p>

<a href="summary.php" class="btn btn-success">
Buka
</a>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-menu">

<h1>📝</h1>

<h4>AI Quiz</h4>

<p>Quiz otomatis.</p>

<a href="quiz.php" class="btn btn-warning">
Buka
</a>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-menu">

<h1>💬</h1>

<h4>AI Chat</h4>

<p>Tanya AI kapan saja.</p>

<a href="chatbot.php" class="btn btn-info">
Buka
</a>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card-menu">

<h1>👤</h1>

<h4>Profil</h4>

<p>Informasi akun.</p>

<a href="profile.php" class="btn btn-dark">
Buka
</a>

</div>

</div>

</div>

</div>

</body>
</html>