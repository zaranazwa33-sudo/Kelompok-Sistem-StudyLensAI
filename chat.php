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
    die("PDF tidak ditemukan.");
}

$pdf = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AI Chat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>💬 AI Chat</h2>
    <hr>

    <div class="card mb-4">
        <div class="card-body">
            <h4><?= $pdf['judul']; ?></h4>
            <p><b>File:</b> <?= $pdf['file_pdf']; ?></p>
        </div>
    </div>

    <form action="chat_process.php" method="POST">

        <input type="hidden" name="pdf_id" value="<?= $id; ?>">

        <div class="mb-3">
            <label class="form-label">Tanyakan sesuatu tentang PDF ini</label>

            <textarea
                name="pertanyaan"
                class="form-control"
                rows="4"
                placeholder="Contoh: Apa inti dari materi ini?"
                required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Kirim ke AI
        </button>

        <a href="upload.php" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>