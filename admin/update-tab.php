<?php include 'header.php'; ?>

<?php

include '../config/db.php';

$id = $_POST['id'];
$title = $_POST['title'];

$stmt = $conn->prepare(
    "UPDATE tabs
     SET title = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "si",
    $title,
    $id
);

$stmt->execute();

header("Location: tabs.php");
exit;
