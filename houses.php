<?php 
require_once 'config/database_connexion.php';
$id = $_GET['categorie'];

if($id=='maisons'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='maison'");
}
elseif($id=='appartements'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='appartement'");
}
elseif($id=='studios'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='studio'");
}
elseif($id=='cabanes'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='cabane'");
}
elseif($id=='chalets'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='chalet'");
}
elseif($id=='bungalows'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='bungalow'");
}
elseif($id=='villas'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='villa'");
}
elseif($id=='maisons-de-ville'){
    $req = $db->prepare("SELECT * FROM logement WHERE categorie='maisons-de-ville'");
}
elseif($id=='Logements'){
    $req = $db->prepare("SELECT * FROM logement ORDER BY id ASC");
}
else{
    $req = $db->prepare("SELECT * FROM logement ORDER BY id ASC");
}

$req->execute();
$data = $req->fetchAll(PDO::FETCH_OBJ);
$Logement = $data;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweethome</title>
    <!--Css links-->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/houses.css" rel="stylesheet">
    
    <!--Bootstrap CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <!-- Toaster link--> 
    <script src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
</head>
<body>
    <!-- ======= Header inclusion ======= -->
    <?php include "inc/header.php" ?>

    <!-- ======= Contents ======= -->
    <div class="container house-container">
        <div class="row">
            <div class="col-md-8 house-cards">
            <?php 
                if(isset($_POST['chercher']) && $id=='maisons'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='maison' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='appartements'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='appartement' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='studios'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='studio' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='cabanes'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='cabane' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='chalets'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='chalet' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='bungalows'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='bungalow' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='villas'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='villa' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='maisons-de-ville'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE categorie='maison-de-ville' AND nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }elseif(isset($_POST['chercher']) && $id=='Logements'){
                    $nb_personnes = $_POST['nb_personnes'];
                    $nb_pieces = $_POST['nb_pieces'];

                    $req = $db->prepare("SELECT * FROM logement WHERE nb_personnes='$nb_personnes' OR nb_pieces='$nb_pieces'");
                    $req->execute();
                    $resultat = $req->rowCount();
                    if($req){
                        if($resultat > 0){
                            $data = $req->fetchAll(PDO::FETCH_OBJ);
                            foreach($data as $d){
                                ?>
                                <div class="card mb-3 house-cards-content">
                                    <div class="row g-0">
                                        <div class="col-md-5">
                                            <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_1 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_2 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_3 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_4 ?>" alt="">
                                                    </div>
                                                    <div class="carousel-item active">
                                                    <img src="<?= $d->photo_5 ?>" alt="">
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
                                        </div>
                                        <div class="col-md-7">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= __($d->categorie) ?></h5>
                                                <p class="card-text"><?= __($d->description) ?></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_pieces ?> <?= __('chambres')?></small></p>
                                                <p class="card-text"><small class="text-muted"><?= $d->nb_personnes ?> <?= __('personnes')?></small></p>
                                                <h6 class="card-title"><?= $d->loyer ?>€/<?= __('nuit')?></h6>
                                            </div>
                                            <div class="card-body">
                                            <a href="reserver.php?logement=<?= $d->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>
                                            <a href="house-details.php?logement=<?= $d->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-circle-fill "></i>
                                    <svg width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                    <h5 class="mt-1">
                                        Pas de logement trouvé !
                                    </h5>
                                </div>
                            <?php
                        }
                    }
                
                }
                else{
                    foreach ($Logement as $logement) {
                        ?>
                            <div class="card mb-3 house-cards-content">
                                <div class="row g-0">
                                    <div class="col-md-5">
                                        <div  class="carousel slide carousel-fade" data-bs-ride="carousel">
                                            <div class="carousel-inner">
                                                <div class="carousel-item active">
                                                <img src="<?= $logement->photo_1 ?>" alt="">
                                                </div>
                                                <div class="carousel-item active">
                                                <img src="<?= $logement->photo_2 ?>" alt="">
                                                </div>
                                                <div class="carousel-item active">
                                                <img src="<?= $logement->photo_3 ?>" alt="">
                                                </div>
                                                <div class="carousel-item active">
                                                <img src="<?= $logement->photo_4 ?>" alt="">
                                                </div>
                                                <div class="carousel-item active">
                                                <img src="<?= $logement->photo_5 ?>" alt="">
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
                                    </div>
                                    <div class="col-md-7">
                                        <div class="card-body">
                                            <h5 class="card-title"><?= __($logement->categorie) ?></h5>
                                            <p class="card-text"><?= __($logement->description) ?></p>
                                            <p class="card-text"><small class="text-muted"><?= $logement->nb_pieces ?> <?= __('chambres')?></small></p>
                                            <p class="card-text"><small class="text-muted"><?= $logement->nb_personnes ?> <?= __('personnes')?></small></p>
                                            <h6 class="card-title"><?= $logement->loyer ?>€/<?= __('nuit')?></h6>
                                        </div>
                                        <div class="card-body">
                                        <a href="reserver.php?logement=<?= $logement->id ?>"><span class="btn btn-primary rounded-pill"><?= __('reserver')?></span></a>

                                        <a href="house-details.php?logement=<?= $logement->id;?>"><span class="btn btn-primary rounded-pill"><?= __('voir détails')?></span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                    }
                }
            ?>
            </div>

            <div class="col-md-4 house-map">
                <form action="" method="post">
                    <div class="card house-map-content">
                        <div class="card-body inside-card">
                            <h4 class="card-title text-center"><?= __('Filtrer')?></h4>
                            <div class="card inside-card-one">
                                <div class="card-body">
                                    <h5><?= __('personnes et chambres')?></h5>
                                    <div class="card-elements">
                                        <span class="mt-3"><?= __('nombre de personne') ?></span>
                                        <input type="number" name="nb_personnes" class="form-control" value="<?php if(isset($_POST['nb_personnes'])){ echo htmlentities($_POST['nb_personnes']);} ?>">
                                    </div>
                                    <div class="card-elements">
                                        <span class="mt-3"><?= __('nombre de chambre') ?></span>
                                        <input type="number" name="nb_pieces" class="form-control" value="<?php if(isset($_POST['nb_pieces'])){ echo htmlentities($_POST['nb_pieces']);} ?>">
                                    </div>
                                </div>
                            </div>
                            <input class="btn btn-primary" name="chercher" type="submit" value="<?= __('chercher') ?>">
                        </div>
                    </div>
                </form>
            </div>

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