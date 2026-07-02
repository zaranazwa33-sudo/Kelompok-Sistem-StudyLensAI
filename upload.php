<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['upload'])) {

    $judul = $_POST['judul'];
    $file = $_FILES['pdf'];

    $namaFile = time() . "_" . basename($file['name']);
    $tujuan = "uploads/" . $namaFile;

    if (move_uploaded_file($file['tmp_name'], $tujuan)) {

        $user_id = $_SESSION['id'];

        mysqli_query($conn, "INSERT INTO pdf(user_id, judul, file_pdf)
        VALUES('$user_id','$judul','$namaFile')");

        echo "<script>alert('PDF berhasil diupload!');</script>";
    } else {
        echo "<script>alert('Upload gagal!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Upload PDF</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>Upload Materi PDF</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Judul Materi</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Pilih File PDF</label>
            <input type="file" name="pdf" class="form-control" accept=".pdf" required>
        </div>

        <button type="submit" name="upload" class="btn btn-primary">
            Upload
        </button>

    </form>

    <hr class="my-5">

    <h3>Daftar Materi PDF</h3>

    <table class="table table-bordered table-striped mt-3">

        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>File</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php

        $no = 1;

        $data = mysqli_query(
            $conn,
            "SELECT * FROM pdf 
            WHERE user_id='".$_SESSION['id']."' 
            ORDER BY id DESC"
        );

        while($d = mysqli_fetch_array($data)){

        ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $d['judul']; ?></td>

                <td>
                    <a href="uploads/<?= $d['file_pdf']; ?>" target="_blank">
                        📄 Lihat PDF
                    </a>
                </td>

                <td><?= $d['created_at']; ?></td>

                <td>

                    <a href="summary.php?id=<?= $d['id']; ?>"
                    class="btn btn-success btn-sm">
                    🤖 Ringkas
                    </a>

                    <a href="quiz.php?id=<?= $d['id']; ?>"
                    class="btn btn-warning btn-sm">
                    📝 Quiz
                    </a>

                    <a href="chatbot.php?id=<?= $d['id']; ?>"
                    class="btn btn-info btn-sm">
                    💬 AI Chat
                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>