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

if (mysqli_num_rows($query) == 0) {
    die("Data PDF tidak ditemukan.");
}

$pdf = mysqli_fetch_assoc($query);
if(isset($_POST['kirim'])){

    $pertanyaan = mysqli_real_escape_string($conn,$_POST['pertanyaan']);

    mysqli_query($conn,
    "INSERT INTO chat(pdf_id,user_id,pertanyaan,jawaban)
    VALUES('$id','".$_SESSION['id']."','$pertanyaan',
    'Jawaban AI akan muncul setelah API aktif.')");

    header("Location: chatbot.php?id=".$id);
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>AI Chat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.chat-box{
height:400px;
overflow-y:auto;
border:1px solid #ddd;
padding:15px;
border-radius:10px;
background:#f8f9fa;
}

.user{
text-align:right;
margin-bottom:15px;
}

.ai{
text-align:left;
margin-bottom:15px;
}

</style>

</head>

<body>

<?php

$q = mysqli_query($conn,
"SELECT * FROM chat
WHERE pdf_id='$id'
ORDER BY id ASC");

while($c=mysqli_fetch_assoc($q)){

?>

<div class="user">

<div class="alert alert-success">

<?= $c['pertanyaan']; ?>

</div>

</div>

<div class="ai">

<div class="alert alert-primary">

<?= nl2br($c['jawaban']); ?>

</div>

</div>

<?php } ?>

</div>

</div>

<form method="POST">

<div class="input-group">

<input
type="text"
name="pertanyaan"
class="form-control"
placeholder="Tanyakan sesuatu..."
required>

<button
type="submit"
name="kirim"
class="btn btn-primary">

Kirim

</button>

</div>

</form>

<br>

<a href="upload.php"
class="btn btn-secondary">

← Kembali

</a>

</div>

</body>

</html>