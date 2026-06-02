
<?php

include '../config/db.php';
include 'header.php';

?>

<div class="container py-5">

    <!-- Add Slide Card -->

    <div class="card shadow border-0">

        <div class="card-header bg-success text-white">

            <h3 class="mb-0">
                Manage Slides
            </h3>

        </div>

        <div class="card-body">

            <form action="slide-save.php"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Select Tab
                        </label>

                        <select
                            name="tab_id"
                            class="form-select"
                            required>

                            <option value="">
                                Select Tab
                            </option>

                            <?php

                            $tabs = $conn->query(
                                "SELECT * FROM tabs ORDER BY title ASC"
                            );

                            while($tab = $tabs->fetch_assoc()) {

                            ?>

                                <option
                                    value="<?= $tab['id']; ?>">

                                    <?= htmlspecialchars($tab['title']); ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Slide Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Enter Slide Title"
                            required>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea
                        name="description"
                        rows="4"
                        class="form-control"
                        placeholder="Enter Description"></textarea>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Upload Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Sort Order
                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            class="form-control"
                            value="0">

                    </div>

                </div>

                <button
                    type="submit"
                    class="btn btn-success">

                    Save Slide

                </button>

            </form>

        </div>

    </div>

    <!-- Listing -->

    <div class="card shadow border-0 mt-4">

        <div class="card-header">

            <h5 class="mb-0">
                Slide Listing
            </h5>

        </div>

        <div class="card-body">

            <table
                class="table table-hover align-middle">

                <thead>

                <tr>

                    <th>ID</th>

                    <th>Tab</th>

                    <th>Image</th>

                    <th>Title</th>

                    <th>Description</th>

                    <th>Order</th>

                    <th width="220">
                        Actions
                    </th>

                </tr>

                </thead>

                <tbody>

                <?php

                $slides = $conn->query(
                    "SELECT
                        slides.*,
                        tabs.title AS tab_title
                     FROM slides
                     INNER JOIN tabs
                     ON tabs.id = slides.tab_id
                     ORDER BY slides.sort_order ASC"
                );

                if($slides->num_rows > 0){

                    while($slide = $slides->fetch_assoc()){

                ?>

                    <tr>

                        <td>
                            <?= $slide['id']; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($slide['tab_title']); ?>
                        </td>

                        <td>

                            <img
                                src="../uploads/<?= $slide['image']; ?>"
                                width="80"
                                height="80"
                                style="
                                    object-fit:cover;
                                    border-radius:10px;
                                ">

                        </td>

                        <td>
                            <?= htmlspecialchars($slide['title']); ?>
                        </td>

                        <td>

                            <?= substr(
                                strip_tags($slide['description']),
                                0,
                                50
                            ); ?>

                        </td>

                        <td>
                            <?= $slide['sort_order']; ?>
                        </td>

                        <td>

                            <a
                                href="slide-edit.php?id=<?= $slide['id']; ?>"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <a
                                href="slide-delete.php?id=<?= $slide['id']; ?>"
                                class="btn btn-danger btn-sm delete-btn">

                                Delete

                            </a>

                        </td>

                    </tr>

                <?php

                    }

                }else{

                ?>

                    <tr>

                        <td
                            colspan="7"
                            class="text-center">

                            No Slides Found

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

document
.querySelectorAll('.delete-btn')
.forEach(function(btn){

    btn.addEventListener(
        'click',
        function(e){

            if(
                !confirm(
                    'Are you sure you want to delete this slide?'
                )
            ){
                e.preventDefault();
            }

        }
    );

});

</script>

<?php include 'footer.php'; ?>

