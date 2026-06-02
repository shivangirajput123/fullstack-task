
<?php

include_once dirname(__DIR__) . '/config/db.php';

if(isset($_POST['tab_id'])){
    $tabId = $_POST['tab_id'];
}else{
    $tabId = $tabId ?? 1;
}

$slides = $conn->query(
    "SELECT *
     FROM slides
     WHERE tab_id = $tabId
     ORDER BY sort_order ASC"
);

?>

<div class="content-slider">

<?php while($slide = $slides->fetch_assoc()){ ?>

<div class="content-slide">

    <h3>
        <?= $slide['title']; ?>
    </h3>

    <p>
        <?= $slide['description']; ?>
    </p>

</div>

<?php } ?>

</div>

<div class="image-slider">

<?php

$slides->data_seek(0);

while($slide = $slides->fetch_assoc()){

?>

<div>

    <img
        src="uploads/<?= $slide['image']; ?>">

</div>

<?php } ?>

</div>
