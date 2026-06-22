<?php
require 'config.php';

function require_login() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function require_admin() {
    require_login();
    if ($_SESSION["role"] !== "admin") {
        die("Accès réservé à l'admin.");
    }
}

function require_staff_or_admin() {
    require_login();
    if (!in_array($_SESSION["role"], ["admin", "staff"])) {
        die("Accès refusé.");
    }
}
