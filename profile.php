<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Profil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>👤 Profil Pengguna</h2>

<hr>

<table class="table">

<tr>
<th>Nama</th>
<td><?php echo $_SESSION['nama']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $_SESSION['email']; ?></td>
</tr>

</table>

<a href="dashboard.php" class="btn btn-primary">
Dashboard
</a>

</div>

</body>
</html>