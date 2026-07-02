<?php
include "config/koneksi.php";

if(isset($_POST['register'])){

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Email sudah digunakan!');</script>";
    }else{

        $sql = "INSERT INTO users (nama, email, password)
        VALUES ('$nama', '$email', '$password')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
        alert('Registrasi berhasil!');
        window.location='login.php';
        </script>";
    } else {
        die("Error: " . mysqli_error($conn));
    }

        echo "<script>
        alert('Registrasi berhasil!');
        window.location='login.php';
        </script>";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register StudyLens AI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-5">

<div class="card shadow p-4">

<h2 class="text-center mb-4">Daftar Akun</h2>

<form method="POST">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary w-100" name="register">
Daftar
</button>

</form>

<div class="text-center mt-3">
Sudah punya akun?
<a href="login.php">Login</a>
</div>

</div>

</div>

</div>

</div>

</body>
</html>