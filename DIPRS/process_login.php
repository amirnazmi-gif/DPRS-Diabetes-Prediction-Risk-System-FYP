<?php
/**
 * DIPRS - Diabetes Risk Prediction System
 * Centralized Authentication & Session Ingestion Controller
 * @author Undergraduate FYP Project
 * @version 3.5 (Unified Session Matrix)
 */

session_start();
include('db_config.php');

if (isset($_POST['login_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Password mentah dari form
    $role = $_POST['role'];

    // Tentukan table mana nak cari
    $table = ($role == 'admin') ? 'Admin' : 'User';
    $id_field = ($role == 'admin') ? 'AdminID' : 'UserID';

    // 1. Cari user berdasarkan Username sahaja dulu
    $sql = "SELECT * FROM $table WHERE Username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        // 2. VERIFIKASI: Bandingkan password mentah dengan hash dalam database
        if (password_verify($password, $row['Password'])) {
            
            // Login Berjaya! Simpan Session Induk Peranan
            $_SESSION['role'] = $role;
            $_SESSION['username'] = $row['Username'];
            
            if ($role == 'admin') {
                // FIX EFFECT: Set kan kedua-dua session ID supaya sistem keselamatan admin lepas!
                $_SESSION['admin_id'] = $row['AdminID'];
                $_SESSION['user_id']  = $row['AdminID']; // Sebagai kunci universal pengawal keselamatan
                
                header("Location: admin/dashboard.php");
            } else {
                $_SESSION['user_id'] = $row['UserID'];
                header("Location: user/dashboard.php");
            }
            exit();

        } else {
            // Password salah
            echo "<script>alert('Password salah!'); window.location='login.php';</script>";
        }
    } else {
        // Username tak wujud
        echo "<script>alert('Username tidak dijumpai!'); window.location='login.php';</script>";
    }
}
?>