
<?php

include '../config/db.php';
include 'header.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT *
     FROM slides
     WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$slide = $result->fetch_assoc();

?>

<div class="container py-5">

    <div class="card shadow border-0">

        <div class="card-header bg-warning">

            <h3>
                Edit Slide
            </h3>

        </div>

        <div class="card-body">

            <form
                action="slide-update.php"
                method="POST"
                enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $slide['id']; ?>">

                <div class="mb-3">

                    <label>
                        Select Tab
                    </label>

                    <select
                        name="tab_id"
                        class="form-select"
                        required>

                        <?php

                        $tabs = $conn->query(
                            "SELECT * FROM tabs"
                        );

                        while(
                            $tab =
                            $tabs->fetch_assoc()
                        ){

                        ?>

                        <option
                            value="<?= $tab['id']; ?>"
                            <?= $tab['id'] == $slide['tab_id'] ? 'selected' : ''; ?>>

                            <?= $tab['title']; ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>
                        Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="<?= htmlspecialchars($slide['title']); ?>"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"><?= htmlspecialchars($slide['description']); ?></textarea>

                </div>

                <div class="mb-3">

                    <label>
                        Current Image
                    </label>

                    <br>

                    <img
                        src="../uploads/<?= $slide['image']; ?>"
                        width="120"
                        style="border-radius:10px;">

                </div>

                <div class="mb-3">

                    <label>
                        New Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control">

                </div>

                <div class="mb-3">

                    <label>
                        Sort Order
                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        value="<?= $slide['sort_order']; ?>"
                        class="form-control">

                </div>

                <button
                    class="btn btn-success">

                    Update Slide

                </button>

            </form>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>

