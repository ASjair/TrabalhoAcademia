<?php
session_start();

if (!isset($_SESSION['idusuario'])) {
    header("Location: principal.php");
    exit;
}
?>
