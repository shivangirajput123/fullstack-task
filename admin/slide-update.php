
<?php

include '../config/db.php';

$id          = $_POST['id'];
$tab_id      = $_POST['tab_id'];
$title       = $_POST['title'];
$description = $_POST['description'];
$sort_order  = $_POST['sort_order'];

// Get old image
$stmt = $conn->prepare(
    "SELECT image
     FROM slides
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$slide = $result->fetch_assoc();

$imageName = $slide['image'];

// New image uploaded
if(
    isset($_FILES['image']) &&
    $_FILES['image']['error'] == 0
){

    // Delete old image
    if(
        file_exists(
            "../uploads/" .
            $slide['image']
        )
    ){
        unlink(
            "../uploads/" .
            $slide['image']
        );
    }

    $extension = pathinfo(
        $_FILES['image']['name'],
        PATHINFO_EXTENSION
    );

    $imageName =
        time() .
        "_" .
        rand(1000,9999) .
        "." .
        $extension;

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "../uploads/" . $imageName
    );
}

$stmt = $conn->prepare(
    "UPDATE slides
     SET
        tab_id = ?,
        title = ?,
        description = ?,
        image = ?,
        sort_order = ?
     WHERE id = ?"
);

$stmt->bind_param(
    "isssii",
    $tab_id,
    $title,
    $description,
    $imageName,
    $sort_order,
    $id
);

$stmt->execute();

header("Location: slides.php");
exit;
