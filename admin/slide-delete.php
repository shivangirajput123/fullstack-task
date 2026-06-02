
<?php

include '../config/db.php';

$id = $_GET['id'];

// Get image name first
$stmt = $conn->prepare(
    "SELECT image
     FROM slides
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$slide = $result->fetch_assoc();

// Delete image file
if(
    !empty($slide['image']) &&
    file_exists(
        "../uploads/" . $slide['image']
    )
){
    unlink(
        "../uploads/" . $slide['image']
    );
}

// Delete record
$stmt = $conn->prepare(
    "DELETE FROM slides
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: slides.php");
exit;
