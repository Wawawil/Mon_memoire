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
        .second-card{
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