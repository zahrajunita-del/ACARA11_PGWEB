
<?php

header("Content-Type: application/json; charset=UTF-8");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once "koneksi.php";

try {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Metode request tidak valid.");
    }

    $id = $_POST["id"] ?? "";
    $nama = trim($_POST["nama_koperasi"] ?? "");
    $kecamatan = trim($_POST["kecamatan"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $longitude = $_POST["longitude"] ?? "";
    $latitude = $_POST["latitude"] ?? "";

    if (
        $nama === "" ||
        $kecamatan === "" ||
        $alamat === "" ||
        !is_numeric($longitude) ||
        !is_numeric($latitude)
    ) {
        throw new Exception("Semua data wajib diisi dengan benar.");
    }

    $longitude = (float) $longitude;
    $latitude = (float) $latitude;

    if ($id !== "") {

        $id = (int) $id;

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE koperasi
             SET nama_koperasi = ?,
                 kecamatan = ?,
                 alamat = ?,
                 longitude = ?,
                 latitude = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssddi",
            $nama,
            $kecamatan,
            $alamat,
            $longitude,
            $latitude,
            $id
        );

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO koperasi
            (nama_koperasi, kecamatan, alamat, longitude, latitude)
            VALUES (?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssdd",
            $nama,
            $kecamatan,
            $alamat,
            $longitude,
            $latitude
        );

    }

    mysqli_stmt_execute($stmt);

    echo json_encode([
        "status" => "success",
        "pesan" => $id !== ""
            ? "Data koperasi berhasil diperbarui."
            : "Data koperasi berhasil ditambahkan."
    ]);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} catch (Throwable $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "pesan" => $e->getMessage()
    ]);

}
?>
