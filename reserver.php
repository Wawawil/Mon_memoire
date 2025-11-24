<?php 
require_once 'config/database_connexion.php';

$req = $db->prepare("SELECT * FROM logement WHERE id='$_GET[logement]'");
$req->execute();
$data = $req->fetchAll(PDO::FETCH_OBJ);
$row = $data;

$req_reservation = $db->prepare("SELECT * FROM reservation ORDER BY id_reservation ASC");
$req_reservation->execute();
$info = $req_reservation->fetchAll(PDO::FETCH_OBJ);
$reservation = $info;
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
    <!-- Toaster link--> 
    <script src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
<style>
        .house-details-container {
            box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 8px;
            padding: 20px;
            margin-top: 130px;
        }
        .house-details-row{
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }
        .house-image img{
            margin-top: 10px;
            width: 100%;
            height: 330px;
        }
        .house-description{
            box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 8px;
            padding: 20px;
        }
        .house-description .first-row{
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }
        .house-description .second-row input{
            width: 100%;
        }
        .house-description .third-row{
            display: flex;
            flex-direction: row;
            justify-content: space-between;

        }
        @media (max-width: 1200px) {
            .house-description .first-row{
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            }
            .house-description .second-row input{
                width: 100%;
            }
            .house-description .third-row{
                display: flex;
                flex-direction: column;
                justify-content: space-between;

            }
        }
    </style>
</head>
<body>

<!-- Header inclusion -->
<?php include "inc/header.php" ?>

<div class="container house-details-container">
    <div class="row">
        <div class="-md-12">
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
                                <p class="text-muted mt-3"><?= $r->description ?></p>
                                <h5 class="mt-3"><?= $r->loyer ?>€/nuit</h5>
                            <?php
                            
                        }
                    ?>
                </div>
                <div class="col-md-5 house-description">
                    <h4 class="text-center mb-4">Détails de la reservation</h4>
                    <?php
                        foreach($row as $r){
                            ?>
                                <form method="post">
                                    <div class="mb-3 first-row">
                                        <div>
                                            <h5 class="text-muted">Nom</h5>
                                            <input name="nom" class="form-control" type="text">
                                        </div>
                                        <div>
                                            <h5 class="text-muted">Numéro de téléphone</h5>
                                            <input type="tel" name="telephone" class="form-control">
                                        </div>
                                    </div>
                                    <div class="mb-3 second-row">
                                        <h5 class="text-muted">Adresse e-mail</h5>
                                        <input name="email" class="form-control" type="email">
                                    </div>
                                    <div class="mb-3 third-row">
                                        <div>
                                            <h5 class="text-muted">Arrivée</h5>
                                            <input name="arriver" class="form-control" type="date">
                                        </div>
                                        <div>
                                            <h5 class="text-muted">Départ</h5>
                                            <input name="depart" class="form-control" type="date">
                                        </div>
                                    </div>
                                    <?php
                                        if(isset($_POST['reservation'])){
                                            $nom = $_POST['nom'];
                                            $telephone = $_POST['telephone'];
                                            $email = $_POST['email'];
                                            $date_arrive = $_POST['arriver'];
                                            $date_depart = $_POST['depart'];

                                            if(empty($nom) || empty($telephone) || empty($email) || empty($date_arrive) || empty($date_depart)){
                                                ?>
                                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                        <h5><i class="bi bi-exclamation-circle-fill" style="margin-right:15px;"></i><strong>Attention !</strong></h5>
                                                        <span>Veuillez renseigner tout les champs</span>
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                    </div>
                                                <?php
                                            }
                                        }
                                    ?>
                                    <div class="d-grid mb-3">
                                        <input type="submit" name="reservation"  class="btn btn-primary mt-3 first-pay-btn" value="<?= __('Réserver maintenant')?>">
                                    </div>
                                </form>
                                <a href="payement.php?logement=<?= $r->id ?>" style="display:none;">
                                    <input type="button" class="btn btn-success" value="récupitulatif">
                                </a>
                                <?php                                 
                                    if(isset($_POST['reservation'])){
                                        $mon_nom = $_POST['nom'];
                                        $mon_telephone = $_POST['telephone'];
                                        $mon_email = $_POST['email'];
                                        $date_arrive = $_POST['arriver'];
                                        $date_depart = $_POST['depart'];

                                        $date1 = date_create($date_arrive);
                                        $date2 = date_create($date_depart);
                                        $_SESSION["dure_sejour"] = date_diff($date1,$date2);

                                        if(!empty($nom) && !empty($telephone) && !empty($email) && !empty($date_arrive) && !empty($date_depart)){
                                            $req = $db->prepare("INSERT INTO reservation (nom,telephone,email,date_arrive,date_depart) VALUES (:nom,:telephone,:email,:date_arrive,:date_depart)/*; INSERT INTO reservation (description,nb_pieces,nb_personnes,loyer) SELECT description,nb_pieces,nb_personnes,loyer FROM logement WHERE id='$_GET[logement]'*/");
                                            $req->execute([
                                                ":nom"=>$mon_nom,
                                                ":telephone"=>$mon_telephone,
                                                ":email"=>$mon_email,
                                                ":date_arrive"=>$date_arrive,
                                                ":date_depart"=>$date_depart
                                            ]);
                                            $_SESSION['mon_nom']=$mon_nom;
                                            $_SESSION['mon_email']=$mon_email;
                                            $_SESSION['date_arrive']=$date_arrive;
                                            $_SESSION['date_depart']=$date_depart;
                                            echo "<script>toastr.success('Votre réservation a été prise en compte')</script>";
                                            ?>
                                                <a class="d-grid" href="payement.php?logement=<?= $r->id ?>/reservation=<?= $nom ?>" style="text-decoration:none;">
                                                    <input type="button" class="btn btn-success" value="mode de payement">
                                                </a>
                                            <?php
                                        }
                                    }
                                ?>
    
                            <?php
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer inclusion -->
<?php include "inc/footer.php" ?>
<!-- Main JS File -->
<script src="assets/js/main.js"></script>
<!--Bootstrap Java Script link-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>
</html>