<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyLens AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            font-family:Arial, Helvetica, sans-serif;
            background:#f8fafc;
        }

        .navbar{
            background:#ffffff;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
        }

        .hero{
            background:linear-gradient(135deg,#4F46E5,#06B6D4);
            color:white;
            min-height:90vh;
            display:flex;
            align-items:center;
        }

        .hero h1{
            font-size:55px;
            font-weight:bold;
        }

        .hero p{
            font-size:20px;
            margin:25px 0;
        }

        .btn-custom{
            background:white;
            color:#4F46E5;
            padding:12px 30px;
            border-radius:30px;
            font-weight:bold;
            text-decoration:none;
        }

        .feature-card{
            border:none;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
            transition:.3s;
        }

        .feature-card:hover{
            transform:translateY(-8px);
        }

        footer{
            background:#1f2937;
            color:white;
            padding:20px;
            text-align:center;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand fw-bold text-primary" href="#">
📚 StudyLens AI
</a>

<div>
<a href="login.php" class="btn btn-outline-primary me-2">Login</a>
<a href="register.php" class="btn btn-primary">Daftar</a>
</div>

</div>
</nav>

<section class="hero">

<div class="container">

<div class="row align-items-center">

<div class="col-md-6">

<h1>Belajar Lebih Pintar Bersama AI</h1>

<p>
StudyLens AI membantu mahasiswa memahami materi kuliah melalui
AI Summary, AI Quiz, AI Chat, dan Upload PDF.
</p>

<a href="register.php" class="btn-custom">
Mulai Sekarang
</a>

</div>

<div class="col-md-6 text-center">

<img src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png"
width="420">

</div>

</div>

</div>

</section>

<section class="py-5">

<div class="container">

<h2 class="text-center fw-bold mb-5">
Fitur Unggulan
</h2>

<div class="row g-4">

<div class="col-md-3">

<div class="card feature-card p-4 text-center">

<h3>📄</h3>

<h5>Upload PDF</h5>

<p>
Upload materi kuliah dengan mudah.
</p>

</div>

</div>

<div class="col-md-3">

<div class="card feature-card p-4 text-center">

<h3>🤖</h3>

<h5>AI Summary</h5>

<p>
Ringkasan otomatis dari materi.
</p>

</div>

</div>

<div class="col-md-3">

<div class="card feature-card p-4 text-center">

<h3>📝</h3>

<h5>AI Quiz</h5>

<p>
Membuat soal latihan secara otomatis.
</p>

</div>

</div>

<div class="col-md-3">

<div class="card feature-card p-4 text-center">

<h3>💬</h3>

<h5>AI Chat</h5>

<p>
Bertanya kepada AI kapan saja.
</p>

</div>

</div>

</div>

</div>

</section>

<footer>

© 2026 StudyLens AI | Sistem Pembelajaran Berbasis Artificial Intelligence

</footer>

</body>
</html>