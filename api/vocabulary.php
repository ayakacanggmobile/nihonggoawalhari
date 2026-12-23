<?php
// 1. Header agar dianggap sebagai JSON & Mengizinkan akses dari luar (CORS)
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");

// 2. Koneksi ke Database (Perhatikan path '../config')
include '../config/koneksi.php';

// 3. Cek Metode Request (GET atau POST)
$method = $_SERVER['REQUEST_METHOD'];

// --- METHOD GET: UNTUK MENGAMBIL DATA ---
if ($method == 'GET') {
    $sql = "SELECT * FROM vocabulary ORDER BY id DESC";
    
    // Cek jika ada filter level (?level=N5)
    if (isset($_GET['level'])) {
        $lvl = mysqli_real_escape_string($conn, $_GET['level']);
        $sql = "SELECT * FROM vocabulary WHERE level = '$lvl' ORDER BY id DESC";
    }

    $result = mysqli_query($conn, $sql);
    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    // Ubah array PHP menjadi JSON
    echo json_encode([
        "status" => "success",
        "total_data" => count($data),
        "data" => $data
    ]);
}

// --- METHOD POST: UNTUK MENAMBAH DATA BARU ---
elseif ($method == 'POST') {
    // Mengambil data JSON mentah dari body request
    $json_input = file_get_contents('php://input');
    $input = json_decode($json_input, true); // Ubah JSON jadi Array PHP

    // Validasi input
    if (isset($input['hiragana']) && isset($input['arti'])) {
        $kanji    = isset($input['kanji']) ? $input['kanji'] : '';
        $hiragana = $input['hiragana'];
        $romaji   = isset($input['romaji']) ? $input['romaji'] : '';
        $arti     = $input['arti'];
        $level    = isset($input['level']) ? $input['level'] : 'N5';

        $sql = "INSERT INTO vocabulary (kanji, hiragana, romaji, arti, level) 
                VALUES ('$kanji', '$hiragana', '$romaji', '$arti', '$level')";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "message" => "Data berhasil disimpan"]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Data tidak lengkap!"]);
    }
}
?>