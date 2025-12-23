<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teller') {
    header('location: ../login');
    exit(); // Add an exit statement after header redirection
}
?>
