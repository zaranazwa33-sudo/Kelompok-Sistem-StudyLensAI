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

$query = mysqli_query($conn, "SELECT * FROM pdf WHERE id='$id'");

if(mysqli_num_rows($query)==0){
    die("Data tidak ditemukan.");
}

$pdf = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>AI Summary</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>🤖 AI Summary</h2>

<hr>

<div class="card">

<div class="card-body">

<h4><?= $pdf['judul']; ?></h4>

<p>
<b>Nama File :</b><br>

<?= $pdf['file_pdf']; ?>

</p>

<a href="uploads/<?= $pdf['file_pdf']; ?>" target="_blank" class="btn btn-primary">

📄 Lihat PDF

</a>

</div>

</div>

<div class="card mt-4">

<div class="card-header">

Hasil Ringkasan AI

</div>

<div class="card-body">

<p>

<?php

$q = mysqli_query($conn,
"SELECT hasil
FROM summary
WHERE pdf_id='$id'
LIMIT 1");

if($q && mysqli_num_rows($q)>0){

    $s = mysqli_fetch_assoc($q);

    echo "<div class='alert alert-success'>";
    echo nl2br(htmlspecialchars($s['hasil']));
    echo "</div>";

}else{

    echo "<div class='alert alert-warning'>";
    echo "Belum ada ringkasan. Klik <b>Generate Ringkasan</b> terlebih dahulu.";
    echo "</div>";

}

?>

</p>

<a href="generate_summary.php?id=<?= $pdf['id']; ?>"
class="btn btn-success">

🤖 Generate Ringkasan

</a>

</div>

</div>

<br>

<a href="upload.php" class="btn btn-secondary">

← Kembali

</a>

</div>

</body>

</html>