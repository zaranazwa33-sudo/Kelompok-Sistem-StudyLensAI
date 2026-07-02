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

if (mysqli_num_rows($query) == 0) {
    die("Data PDF tidak ditemukan.");
}

$pdf = mysqli_fetch_assoc($query);

$file = "uploads/" . $pdf['file_pdf'];

if (!file_exists($file)) {
    die("File PDF tidak ditemukan.");
}

$parser = new Parser();
$pdfData = $parser->parseFile($file);

$text = trim($pdfData->getText());

if (empty($text)) {
    $summary = "Isi PDF tidak dapat dibaca.";
} else {

    $text = preg_replace('/\s+/', ' ', $text);

    $summary = substr($text, 0, 1200);

    if (strlen($text) > 1200) {
        $summary .= "...";
    }
}

$cek = mysqli_query($conn, "SELECT * FROM summary WHERE pdf_id='$id'");

if (mysqli_num_rows($cek) > 0) {

    mysqli_query(
        $conn,
        "UPDATE summary SET hasil='" . mysqli_real_escape_string($conn, $summary) . "'
        WHERE pdf_id='$id'"
    );

} else {

    mysqli_query(
        $conn,
        "INSERT INTO summary(pdf_id,hasil)
        VALUES('$id','" . mysqli_real_escape_string($conn, $summary) . "')"
    );

}

header("Location: summary.php?id=".$id);
exit();
   