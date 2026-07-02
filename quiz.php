<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID PDF tidak ditemukan.");
}

$id = $_GET['id'];

$pdf = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM pdf WHERE id='$id'"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>AI Quiz</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>📝 AI Quiz</h2>

<div class="card mt-3">

<div class="card-body">

<h4><?= $pdf['judul']; ?></h4>

<p>
Quiz akan dibuat dari materi PDF ini.
</p>

<a href="generate_quiz.php?id=<?= $pdf['id']; ?>"
class="btn btn-success">
🤖 Generate Quiz
</a>

<hr>

<form action="submit_quiz.php" method="POST">

<input type="hidden" name="pdf_id" value="<?= $id ?>">

<h4>Hasil Quiz</h4>

<?php

$q = mysqli_query($conn,
"SELECT * FROM quiz
WHERE pdf_id='$id'");

if(mysqli_num_rows($q)>0){

while($quiz=mysqli_fetch_assoc($q)){

?>

<div class="card mb-3">

<div class="card-body">

<h5><?= $quiz['pertanyaan']; ?></h5>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban<?= $quiz['id']; ?>"
value="A">

<label class="form-check-label">
<?= $quiz['pilihan_a']; ?>
</label>
</div>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban<?= $quiz['id']; ?>"
value="B">

<label class="form-check-label">
<?= $quiz['pilihan_b']; ?>
</label>
</div>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban<?= $quiz['id']; ?>"
value="C">

<label class="form-check-label">
<?= $quiz['pilihan_c']; ?>
</label>
</div>

<div class="form-check">
<input class="form-check-input"
type="radio"
name="jawaban<?= $quiz['id']; ?>"
value="D">

<label class="form-check-label">
<?= $quiz['pilihan_d']; ?>
</label>
</div>

</div>

</div>

<?php
}

}else{

echo "<div class='alert alert-warning'>
Belum ada quiz. Klik <b>Generate Quiz</b> terlebih dahulu.
</div>";

}
?>

<button type="submit" class="btn btn-primary mt-3">
✅ Selesai Quiz
</button>

</form>

<a href="upload.php" class="btn btn-secondary mt-3">
← Kembali
</a>

</div>

</div>

</div>

</body>
</html>