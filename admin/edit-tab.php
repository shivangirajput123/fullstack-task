<?php include 'header.php'; ?>

<?php

include '../config/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM tabs WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

$tab = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tab</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>Edit Tab</h2>

    <form action="update-tab.php" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= $tab['id']; ?>"
        >

        <div class="mb-3">

            <label>Title</label>

            <input
                type="text"
                name="title"
                value="<?= htmlspecialchars($tab['title']); ?>"
                class="form-control"
                required
            >

        </div>

        <button class="btn btn-success">
            Update
        </button>

    </form>

</div>

</body>
</html>
