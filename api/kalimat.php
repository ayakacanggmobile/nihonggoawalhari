<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

include '../config/koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];

if($method == 'GET'){

    $sql = "SELECT * FROM kalimat ORDER BY id DESC";

    if(isset($_GET['level'])){
        $level = mysqli_real_escape_string($conn,$_GET['level']);
        $sql = "SELECT * FROM kalimat
                WHERE level='$level'
                ORDER BY id DESC";
    }

    $result = mysqli_query($conn,$sql);

    $data = [];

    while($row = mysqli_fetch_assoc($result)){
        $data[] = $row;
    }

    echo json_encode([
        "status"=>"success",
        "total_data"=>count($data),
        "data"=>$data
    ]);
}
?>