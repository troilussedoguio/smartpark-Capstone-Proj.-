<?php 
session_start();

if (!isset($_SESSION['role'])) {
   if ($_SESSION['role'] != 'admin') {
      header('location: ../login');
   }
}
?>