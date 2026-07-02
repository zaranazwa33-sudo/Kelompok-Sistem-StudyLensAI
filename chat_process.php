<?php
session_start();
include "config/koneksi.php";

$pdf_id = $_POST['pdf_id'];
$pertanyaan = trim($_POST['pertanyaan']);

$jawaban = "Terima kasih atas pertanyaan Anda.\n\n";

$jawaban .= "Pertanyaan:\n";
$jawaban .= $pertanyaan."\n\n";

$jawaban .= "Jawaban AI (Mode Demo):\n";
$jawaban .= "Materi ini membahas konsep yang terdapat pada PDF. Pada versi berikutnya jawaban akan dihasilkan langsung oleh AI berdasarkan isi dokumen.";

mysqli_query($conn,"
INSERT INTO chat(pdf_id,pertanyaan,jawaban)
VALUES(
'$pdf_id',
'".mysqli_real_escape_string($conn,$pertanyaan)."',
'".mysqli_real_escape_string($conn,$jawaban)."'
)");

header("Location: chatbot.php?id=".$pdf_id);
exit();