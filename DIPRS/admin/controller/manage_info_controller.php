<?php
session_start();

require_once '../db_config.php';

// FUNGSI UPDATE INFO
if (isset($_POST['update_info_btn'])) {
    $new_info = mysqli_real_escape_string($conn, $_POST['health_info']);
    $update_query = "UPDATE health_info SET info_text='$new_info' WHERE id=1";
    
    if ($conn->query($update_query) === TRUE) {
        echo "<script>alert('Info Kesihatan berjaya dikemaskini!'); window.location.href='manage_info.php';</script>";
    } else {
        echo "<script>alert('Ralat: " . $conn->error . "');</script>";
    }
}

// AMBIL INFO SEMASA UNTUK DIPAPARKAN DALAM KOTAK TEXTAREA
$query_info = "SELECT info_text, last_updated FROM health_info WHERE id=1";
$result_info = $conn->query($query_info);
$current_info = "";
$last_update = "";

if ($result_info->num_rows > 0) {
    $row = $result_info->fetch_assoc();
    $current_info = $row['info_text'];
    $last_update = date('d M Y, h:i A', strtotime($row['last_updated']));
}
$conn->close();
?>