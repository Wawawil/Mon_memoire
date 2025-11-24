<?php 

require_once 'config/database_connexion.php';

$req = $db->prepare("SELECT * FROM logement WHERE id='$_GET[logement]'");
$req->execute();
$data = $req->fetchAll(PDO::FETCH_OBJ);
$row = $data;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweethome</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <!--Bootstrap CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <style>
        .house-details-container {
            box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 8px;
            padding: 10px;
            margin-top: 120px;
        }
        .house-details-row{
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            height: 330px;
            margin-top: 30px;
        }
        .house-image img{
            width: 100%;
            height: 350px;
        }
        .house-description{
            box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 8px;

            border: none;      
        }
        .house-presentation{
            padding: 20px;
        }
    </style>
</head>
<body>
<!-- Header inclusion -->
<?php include "inc/header.php" ?>

<div class="container house-details-container">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <div class="row house-details-row">
                <div class="col-md-6 house-image">
                <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <?php
                        foreach($row as $r){
                            ?>
                                <div class="carousel-inner">
                                        <div class="carousel-item active">
                                        <img src="<?= $r->photo_1 ?>" alt="">
                                        </div>
                                        <div class="carousel-item active">
                                        <img src="<?= $r->photo_2 ?>" alt="">
                                        </div>
                                        <div class="carousel-item active">
                                        <img src="<?= $r->photo_3 ?>" alt="">
                                        </div>
                                        <div class="carousel-item active">
                                        <img src="<?= $r->photo_4 ?>" alt="">
                                        </div>
                                        <div class="carousel-item active">
                                        <img src="<?= $r->photo_5 ?>" alt="">
                                        </div>
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            <?php
                        }
                    ?>
                </div>
                <div class="col-md-5 card house-description">
                    <?php
                        foreach($row as $r){
                            ?>
                                <div class="card-body">
                                    <h4 class="card-title text-center"><?= __($r->categorie) ?></h4>
                                    <div class="card-body">
                                        <p class="card-text"><?= __($r->description) ?></p>
                                        <p class="card-text"><small class="text-muted"><?= $r->nb_pieces ?> <?= __('chambres')?></small></p>
                                        <p class="card-text"><small class="text-muted"><?= $r->nb_personnes ?> <?= __('personnes')?></small></p>
                                        <h6 class="card-title"><?= $r->loyer ?>€/<?= __('nuit')?></h6>
                                    </div>
                                    <a href="reserver.php?logement=<?= $r->id ?>" style="text-decoration:none;">
                                    <div class="d-grid">
                                        <input type="submit" value="<?= __('reserver')?>" class="btn btn-primary">
                                    </div>
                                    </a>
                                </div>
                           <?php
                        }
                    ?>
                </div>
            </div>
            <div class="row mt-5 house-presentation-row">
                <div class="col-md-12 mt-4 house-presentation">
                    <div>
                        <h4>Présentation du logement</h4>
                        <p><?= $r->presentation ?></p>
                    </div>
                    <div>
                        <h4>Politique</h4>
                        <p><?= $r->politique ?></p>
                    </div>
                    <div>
                        <h4>Equipements</h4>
                        <p><?= $r->equipements ?></p>
                    </div>
                    <div>
                        <h4>Hote</h4>
                        <div style="display:flex;flex-direction:row;">
                            <p><img src="<?= $r->hote_img ?>" style="width:60px;" class="img-thumbnail"></p>
                            <p style="margin-left:20px;"><?= $r->hote ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-1"></div>

    </div>
</div>

<!-- Footer inclusion -->
<?php include "inc/footer.php" ?>

<!--Bootstrap Java Script link-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
<!-- Main JS File -->
<script src="assets/js/main.js"></script>
</body>
</html>