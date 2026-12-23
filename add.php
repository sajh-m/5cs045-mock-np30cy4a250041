<?php
require "connect.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
$bookID   = $_POST['bookID'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $pages = trim($_POST['pages'] ?? '');

        if ($title === '' || $pages === '') {
        header("Location: index.php");
        exit;
    }
 
    $stmt = $pdo->prepare("INSERT INTO exam_books (title, pages) VALUES (?,?)");
    $stmt->execute([$title,intval($pages)]);
 
    header("Location: index.php");
    exit;
}
header("Location: index.php");
exit;












