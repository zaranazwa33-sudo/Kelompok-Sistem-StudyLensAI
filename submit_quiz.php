<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
$pdf_id = $_POST['pdf_id'];

$benar = 0;
$total = 0;

// Ambil semua soal berdasarkan PDF
$data = mysqli_query($conn, "SELECT * FROM quiz WHERE pdf_id='$pdf_id'");

while($soal = mysqli_fetch_assoc($data)){

    $total++;

    $jawaban_user = $_POST['jawaban'.$soal['id']] ?? "";

    if($jawaban_user == $soal['jawaban_benar']){
        $benar++;
    }

}

// Hitung nilai
if($total > 0){
    $nilai = round(($benar / $total) * 100);
}else{
    $nilai = 0;
}

// Simpan nilai ke database
mysqli_query($conn, "
INSERT INTO hasil_quiz(user_id,pdf_id,nilai)
VALUES('$user_id','$pdf_id','$nilai')
");

// Tampilkan hasil
echo "<script>
alert('Quiz selesai!\\n\\nJawaban Benar : $benar dari $total\\nNilai Anda : $nilai');
window.location='dashboard.php';
</script>";
?>