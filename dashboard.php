<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {

    header("Location: auth.php");
    exit;
}

if (isset($_GET['hapus']) && $_SESSION['nama'] == "admin") {

    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>

        table{
            border-collapse:collapse;
        }

        th,td{
            border:1px solid black;
            padding:10px;
        }

    </style>

</head>
<body>

<div class="container">

<h1>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h1>

<a href="logout.php">
    <button>Logout</button>
</a>

<hr>

<?php if ($_SESSION['nama'] == "admin") { ?>

<h2>Menu Admin: Kelola Pengguna</h2>

<table>

    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Aksi</th>
    </tr>

    <?php

    $query = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");

    while($data = mysqli_fetch_assoc($query)){

    ?>

    <tr>

        <td><?php echo $data['id']; ?></td>

        <td><?php echo $data['nama']; ?></td>

        <td>

    <button onclick="window.location.href='edit.php?id=<?php echo $data['id']; ?>'">
        Edit
    </button>

    <button onclick="window.location.href='dashboard.php?hapus=<?php echo $data['id']; ?>'">
        Hapus
    </button>

</td>

    </tr>

    <?php } ?>

</table>

<?php } ?>

</div>

</body>
</html>