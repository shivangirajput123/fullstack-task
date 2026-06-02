
<?php

include 'config/db.php';

$tabs = $conn->query(
    "SELECT * FROM tabs ORDER BY id ASC"
);

$firstTab = $conn->query(
    "SELECT id
     FROM tabs
     ORDER BY id ASC
     LIMIT 1"
);

$tab = $firstTab->fetch_assoc();
$tabId = $tab['id'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Frontend</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

<style>

body{
    background:#f5f7fb;
}

.tab-item{
    cursor:pointer;
    padding:15px;
    border-bottom:1px solid #eee;
    transition:.3s;
}

.tab-item:hover,
.tab-item.active{
    background:#0d6efd;
    color:#fff;
}

.image-slider img{
    width:100%;
    aspect-ratio:1/1;
    object-fit:cover;
    border-radius:12px;
}

.content-slide{
    padding:20px;
}

.mobile-accordion{
    display:none;
}

@media(max-width:768px){

.desktop-view{
    display:none;
}

.mobile-accordion{
    display:block;
}

}

</style>

</head>

<body>

<div class="container py-5">

    <!-- Desktop -->

    <div class="desktop-view">

        <div class="row">

            <!-- Tabs -->

            <div class="col-md-3">

                <div class="card">

                    <div class="card-body p-0">

                        <?php

                        $tabs->data_seek(0);

                        while($row = $tabs->fetch_assoc()){

                        ?>

                        <div
                            class="tab-item <?= ($row['id'] == $tabId) ? 'active' : ''; ?>"
                            data-id="<?= $row['id']; ?>">

                            <?= $row['title']; ?>

                        </div>

                        <?php } ?>

                    </div>

                </div>

            </div>

            <!-- Slider -->

            <div class="col-md-5">

                <div id="contentArea">

                    <?php include 'ajax/get-slides.php'; ?>

                </div>

            </div>

            <!-- Image -->

            <div class="col-md-4">

                <div class="image-slider">

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

<script>

$(document).on(
    'click',
    '.tab-item',
    function(){

        $('.tab-item').removeClass('active');

        $(this).addClass('active');

        let tabId = $(this).data('id');

        $.ajax({

            url:'ajax/get-slides.php',

            type:'POST',

            data:{
                tab_id:tabId
            },

            success:function(res){

                $('#contentArea').html(res);

                initializeSlider();

            }

        });

    }
);

function initializeSlider(){

    $('.content-slider').slick({
        arrows:true,
        dots:false,
        asNavFor:'.image-slider'
    });

    $('.image-slider').slick({
        arrows:false,
        asNavFor:'.content-slider'
    });

}

initializeSlider();

</script>

</body>

</html>
