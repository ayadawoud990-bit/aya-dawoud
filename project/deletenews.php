<?php
session_start();
include 'databaseconnection.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: deletednews.php');
    exit();
}

$news_id = intval($_GET['id']);
$stmt = $conn->prepare("UPDATE new SET deleted = 1 WHERE id = ?");
$stmt->bind_param("i", $news_id);
$stmt->execute();

header('Location: deletednews.php');
exit();
?>
