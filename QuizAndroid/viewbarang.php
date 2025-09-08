<?php
error_reporting(0);
include("db_koneksi.php");

// array hasil JSON
$response = array();

// tampilkan semua data dari tabel myorder
$result = mysqli_query($db, "SELECT * FROM barang21410100005") or die(mysqli_error($db));

if (mysqli_num_rows($result) > 0) {
    $response["barang"] = array();
    
    while ($row = mysqli_fetch_array($result)) {
        // temp user array
        $item = array();
        $item["id"] = $row["id"];
        $item["nama"] = $row["nama"];
        $item["harga"] = $row["harga"];
        $item["stock"] = $row["stock"];
        // masukan hasil query ke dalam array 
        array_push($response["barang"], $item);
    }
    $response["success"] = 1;
} else {
    // tidak ada order
    $response["success"] = 0;
    $response["message"] = "No items found";
}

// mengembalikan hasil sebagai JSON
echo json_encode($response);
?>