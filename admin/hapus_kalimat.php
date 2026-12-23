<?php
session_start();
include '../config/koneksi.php';

if(
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'admin'
){
    header("Location: ../login.php");
    exit;
}

$id = intval($_GET['id']);

mysqli_query(
    $conn,
    "DELETE FROM sentences WHERE id = $id"
);

header("Location: kalimat.php");
exit;
?>