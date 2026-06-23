<?php
session_start();

// 1. TETAPAN DATABASE
$host = "localhost";
$db_user = "root"; 
$db_pass = "";     
$db_name = "db_fyp"; // TUKAR IKUT NAMA DATABASE AWAK

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. TANGKAP DATA DARI BORANG
if (isset($_POST['register_btn'])) {
    
    // Tarik data dan bersihkan (SQL Injection prevention)
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // 3. SEMAK PASSWORD
    if ($password !== $confirm_password) {
        echo "<script>alert('Ralat: Password dan Confirm Password tidak sepadan!'); window.location.href='register.php';</script>";
        exit();
    }

    // 4. SEMAK KALAU USERNAME ATAU EMAIL DAH WUJUD
    // Kita tak nak ada 2 user guna username atau email yang sama
    $check_user = "SELECT * FROM user WHERE Username='$username' OR Email='$email'";
    $result = $conn->query($check_user);

    if ($result->num_rows > 0) {
        echo "<script>alert('Ralat: Username atau Email telah didaftarkan. Sila guna yang lain.'); window.location.href='register.php';</script>";
        exit();
    }

    // 5. HASHING PASSWORD
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 6. MASUKKAN DATA KE DALAM DATABASE
    // Perhatikan ejaan Username, Password, Email, FullName tu sama macam dalam gambar DB
    $insert_query = "INSERT INTO user (Username, Password, Email, FullName) 
                     VALUES ('$username', '$hashed_password', '$email', '$fullname')";

    if ($conn->query($insert_query) === TRUE) {
        echo "<script>alert('Pendaftaran Berjaya! Sila log masuk.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Ralat sistem: " . $conn->error . "'); window.location.href='register.php';</script>";
    }
}

$conn->close();
?>