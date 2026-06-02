
<?php

include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tab_id      = $_POST['tab_id'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $sort_order  = $_POST['sort_order'];

    $imageName = '';

    // Upload Image
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $uploadDir = '../uploads/';

        // Create uploads folder if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = pathinfo(
            $_FILES['image']['name'],
            PATHINFO_EXTENSION
        );

        $imageName = time() . '_' . rand(1000,9999) . '.' . $extension;

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $uploadDir . $imageName
        );
    }

    $stmt = $conn->prepare(
        "INSERT INTO slides
        (
            tab_id,
            title,
            description,
            image,
            sort_order
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?
        )"
    );

    $stmt->bind_param(
        "isssi",
        $tab_id,
        $title,
        $description,
        $imageName,
        $sort_order
    );

    if ($stmt->execute()) {

        header("Location: slides.php?success=1");
        exit;

    } else {

        echo "Error: " . $stmt->error;

    }

} else {

    header("Location: slides.php");
    exit;

}

