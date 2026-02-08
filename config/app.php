<?php
session_start();
include "../config/connect.php";

function cekLogin() {
    if (!isset($_SESSION['nik'])) {
        header("Location: ../auth/login.php");
        exit;
    }
}