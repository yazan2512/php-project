<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
include 'config.php';

$id = $_GET['id'];
$conn->query("UPDATE leaves SET status='Rejected' WHERE id=$id");
header("Location: leaves.php");
exit;
