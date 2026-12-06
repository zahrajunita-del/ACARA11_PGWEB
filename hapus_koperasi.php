
<?php

header("Content-Type: application/json; charset=UTF-8");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once "koneksi.php";

try {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception("Metode request tidak valid.");
    }

    $id = $_POST["id"] ?? "";

    if ($id === "" || !ctype_digit((string)$id)) {
        throw new Exception("ID koperasi tidak valid.");
    }

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM koperasi WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {

        echo json_encode([
            "status" => "success",
            "pesan" => "Data koperasi berhasil dihapus."
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "pesan" => "Data koperasi tidak ditemukan."
        ]);

    }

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
