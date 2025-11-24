<?php 
session_start();
include 'config/database_connexion.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweethome</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .main{
            margin-top: 100px;
        }
        .my-account-card{
            display: flex;
            justify-content: space-between;
            padding: 10px 30px;
        }
        .first-card{
            box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 8px;
        }
    </style>
    <!--Bootstrap CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
</head>
<body>
<!-- Header inclusion -->
<?php include "inc/header.php" ?>

<main class="main">
    <div class="container profile-page-container">
    <div class="row">

    <?php
        if(isset($_SESSION['user_image']) && isset($_SESSION['user_last_name'])){
            ?>
                    <?php
                        echo '
                        <div class="col-md-7">
                            <div class="card first-card" style="width: 100%;">
                                <div class="text-center p-2"><img class="img-fluid img-thumbnail" src="'.$_SESSION["user_image"].'" style="width:200px;border-radius:50%;"></div>
                                <div class="card-body">
                                    <h4 class="card-title text-muted text-center">Mon compte</h4>
                                    <div class="row mt-3" style="padding:0px 20px;">
                                        <div class="card second-card">
                                            <div class="my-account-card">
                                                <h5 class="text-muted">Nom</h5>
                                                <h5>'.$_SESSION['user_first_name'].'</h5>
                                            </div>
                                            <div class="my-account-card">
                                                <h5 class="text-muted">Email</h5>
                                                <h5>'.$_SESSION['user_email_address'].'</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="card" style="width: 100%;">
                                <div class="card-body">
                                    <h5 class="card-title">Changer mon mot de passe</h5>
                                    <div class="row mt-3">
                                        <div class="col-6">
                                            <span class="text-muted">nouveau mot de passe</span>
                                            <input type="password" class="form-control">
                                        </div>
                                        <div class="col-6">
                                            <span class="text-muted">confirmer le mot de passe</span>
                                            <input type="password" class="form-control">
                                        </div>
                                    </div>
                                    <button class="btn btn-primary mt-3">enregistrer</button>
                                </div>
                            </div>
                        </div>
                        ';
                    ?>
            <?php
        }elseif(isset($_SESSION['email_connection_touriste']) && isset($_SESSION['password_connection_touriste'])){
            echo '
                <div class="col-md-7">
                    <div class="card first-card" style="width: 100%;">
                        <div class="text-center p-2"><i class="bi bi-person-circle" style="font-size:200px;border-radius:50%;"></i></div>
                        <div class="card-body">
                            <h4 class="card-title text-muted text-center">Mon compte</h4>
                            <div class="row mt-3" style="padding:0px 20px;">
                                <div class="card second-card">
                                    <div class="my-account-card">
                                        <h5 class="text-muted">Email</h5>
                                        <h5>'.$_SESSION['email_connection_touriste'].'</h5>
                                    </div>
                                    <div class="my-account-card">
                                        <h5 class="text-muted">Mot de passe</h5>
                                        <h5>'.$_SESSION['password_connection_touriste'].'</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card" style="width: 100%;">
                        <div class="card-body">
                            <h5 class="card-title">Changer mon mot de passe</h5>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <span class="text-muted">nouveau mot de passe</span>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="col-6">
                                    <span class="text-muted">confirmer le mot de passe</span>
                                    <input type="password" class="form-control">
                                </div>
                            </div>
                            <button class="btn btn-primary mt-3">enregistrer</button>
                        </div>
                    </div>
                </div>
            ';
        }elseif(isset($_SESSION['email_inscription_touriste']) && isset($_SESSION['password_inscription_touriste'])){
            echo '
                <div class="col-md-7">
                    <div class="card first-card" style="width: 100%;">
                        <div class="text-center p-2"><i class="bi bi-person-circle" style="font-size:200px;border-radius:50%;"></i></div>
                        <div class="card-body">
                            <h4 class="card-title text-muted text-center">Mon compte</h4>
                            <div class="row mt-3" style="padding:0px 20px;">
                                <div class="card second-card">
                                    <div class="my-account-card">
                                        <h5 class="text-muted">Email</h5>
                                        <h5>'.$_SESSION['email_inscription_touriste'].'</h5>
                                    </div>
                                    <div class="my-account-card">
                                        <h5 class="text-muted">Mot de passe</h5>
                                        <h5>'.$_SESSION['password_inscription_touriste'].'</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card" style="width: 100%;">
                        <div class="card-body">
                            <h5 class="card-title">Changer mon mot de passe</h5>
                            <div class="row mt-3">
                                <div class="col-6">
                                    <span class="text-muted">nouveau mot de passe</span>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="col-6">
                                    <span class="text-muted">confirmer le mot de passe</span>
                                    <input type="password" class="form-control">
                                </div>
                            </div>
                            <button class="btn btn-primary mt-3">enregistrer</button>
                        </div>
                    </div>
                </div>
            ';
        }
    ?>
    </div>
    </div>
</main>

<!-- Footer inclusion -->
<?php include "inc/footer.php" ?>

<!--Bootstrap Java Script link-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>

</body>
</html>