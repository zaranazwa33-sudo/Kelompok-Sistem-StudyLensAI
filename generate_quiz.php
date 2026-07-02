<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "config/koneksi.php";

require 'vendor/autoload.php';

use Smalot\PdfParser\Parser;

if (!isset($_GET['id'])) {
    die("ID PDF tidak ditemukan.");
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM pdf WHERE id='$id'");

if(mysqli_num_rows($query)==0){
    die("PDF tidak ditemukan.");
}

$pdf = mysqli_fetch_assoc($query);

$file = "uploads/".$pdf['file_pdf'];

if(!file_exists($file)){
    die("File PDF tidak ditemukan.");
}

$parser = new Parser();
$pdfData = $parser->parseFile($file);

$text = trim($pdfData->getText());

if(empty($text)){
    die("Isi PDF tidak dapat dibaca.");
}

// Hapus quiz lama
mysqli_query($conn,"DELETE FROM quiz WHERE pdf_id='$id'");

$daftarSoal = [
    "1. Apa topik utama dari materi ini?",
    "2. Apa tujuan pembahasan materi?",
    "3. Materi ini termasuk pembelajaran tentang apa?",
    "4. Pernyataan yang paling sesuai dengan isi materi adalah?",
    "5. Kesimpulan utama dari materi adalah?"
];

foreach($daftarSoal as $soal){

    mysqli_query($conn,"
    INSERT INTO quiz
    (pdf_id,pertanyaan,pilihan_a,pilihan_b,pilihan_c,pilihan_d,jawaban_benar)
    VALUES(
    '$id',
    '$soal',
    'Jawaban A',
    'Jawaban B',
    'Jawaban C',
    'Jawaban D',
    'A'
    )");

}

header("Location: quiz.php?id=".$id);
exit();