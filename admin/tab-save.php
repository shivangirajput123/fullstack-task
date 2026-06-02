

<?php

include '../config/db.php';

$title = $_POST['title'];

$stmt = $conn->prepare(
    "INSERT INTO tabs(title)
     VALUES(?)"
);

$stmt->bind_param(
    "s",
    $title
);

$stmt->execute();

header("Location: tabs.php");