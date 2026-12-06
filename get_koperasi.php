
<?php

// =====================================
// MENGAMBIL DATA KOPERASI DARI MYSQL
// =====================================

header("Content-Type: application/json; charset=UTF-8");

// Memanggil koneksi database
require_once "koneksi.php";

// Mengambil data dari tabel koperasi
$query = "SELECT
            id,
            nama_koperasi,
            kecamatan,
            alamat,
            longitude,
            latitude
          FROM koperasi
          ORDER BY id ASC";

// Menjalankan query
$result = mysqli_query($conn, $query);

// Menyiapkan array data
$data = [];

// Memeriksa hasil query
if (!$result) {

    http_response_code(500);

    echo json_encode([
        "error" => mysqli_error($conn)
    ]);

    mysqli_close($conn);
    exit;

}

// Mengambil seluruh data
while ($row = mysqli_fetch_assoc($result)) {

    $data[] = $row;

}

// Mengirim data dalam format JSON
echo json_encode(
    $data,
    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
);

// Menutup koneksi
mysqli_close($conn);

?>
