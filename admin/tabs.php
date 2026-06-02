

<?php

include '../config/db.php';

$result = $conn->query(
    "SELECT * FROM tabs ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Tabs</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background:#f5f7fb;
        }

        .card{
            border-radius:16px;
        }

        .form-control{
            height:50px;
            border-radius:10px;
        }

        .btn{
            border-radius:10px;
        }

        .table tbody tr:hover{
            background:#f8f9fa;
        }

    </style>

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand">
            Fullstack Task
        </a>

        <div class="navbar-nav">

            <a class="nav-link" href="tabs.php">
                Tabs
            </a>

            <a class="nav-link" href="slides.php">
                Slides
            </a>

        </div>

    </div>
</nav>


<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <!-- Add Tab Card -->

            <div class="card shadow border-0">

                <div class="card-header bg-primary text-white">

                    <h3 class="mb-0">
                        Manage Tabs
                    </h3>

                </div>

                <div class="card-body">

                    <form action="tab-save.php"
                          method="POST">

                        <div class="row">

                            <div class="col-md-10">

                                <label class="form-label">
                                    Tab Title
                                </label>

                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    placeholder="Enter tab title"
                                    required>

                            </div>

                            <div class="col-md-2 d-flex align-items-end">

                                <button
                                    type="submit"
                                    class="btn btn-primary w-100">

                                    Save

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- Listing Card -->

            <div class="card shadow border-0 mt-4">

                <div class="card-header">

                    <h5 class="mb-0">
                        Tab Listing
                    </h5>

                </div>

                <div class="card-body">

                    <table
                        class="table table-hover align-middle">

                        <thead>

                        <tr>

                            <th>ID</th>

                            <th>Title</th>

                            <th width="220">
                                Actions
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        <?php if($result->num_rows > 0): ?>

                            <?php while($row = $result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?= $row['id']; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['title']); ?>
                                    </td>

                                    <td>

                                        <a
                                            href="edit-tab.php?id=<?= $row['id']; ?>"
                                            class="btn btn-warning btn-sm">

                                            <i class="bi bi-pencil-square"></i>
                                            Edit

                                        </a>

                                        <a
                                            href="tab-delete.php?id=<?= $row['id']; ?>"
                                            class="btn btn-danger btn-sm delete-btn">

                                            <i class="bi bi-trash"></i>
                                            Delete

                                        </a>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="3"
                                    class="text-center">

                                    No Tabs Found

                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).on(
    'click',
    '.delete-btn',
    function(e){

        if(
            !confirm(
                'Are you sure you want to delete this tab?'
            )
        ){
            e.preventDefault();
        }

    }
);

</script>

</body>
</html>

