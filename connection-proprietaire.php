<?php session_start(); ?>
<?php require 'languages/lang.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Sweethome-connection</title>
  <!-- CSS link -->
  <link rel="stylesheet" href="assets/css/connection.css">

 <!-- Fontawesome --> 
  <link href="https://fonts.googleapis.com/css?family=Karla:400,700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/241614a9e9.js" crossorigin="anonymous"></script>

  <!--Bootstrap CSS-->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
  <!-- Toaster link--> 
  <script src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
</head>
<body>

<?php

/* Database connection */
include 'config/database_connexion.php';
global $db;

/* Users connection */
if(isset($_POST['login'])){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if(!empty($nom) && !empty($email) && !empty($password)){
        $request = $db->prepare("select * from proprietaire where email=:email");
        $request->execute(['email'=>$email]);
        $result = $request->fetch();

        if($result == true){
            if(password_verify($password, $result['password'])){
              $_SESSION['nom_connection_proprietaire'] = $nom;
              $_SESSION['email_connection_proprietaire'] = $email;
              $_SESSION['password_connection_proprietaire'] = $password;
              header("Location: http://localhost/projects/mon_memoire/admin/dashboard.php");
              die();
            }else{
              echo ("<script>toastr.error('Mot de passe incorrect !')</script>");
            }
        }else{
          echo ("<script>toastr.warning('Compte inexistant !')</script>");
        }
    }
}

?>
  <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
    <div class="container">
      <div class="card login-card">
        <div class="row no-gutters">
          <div class="col-md-5">
            <img src="assets/img/login-picture-1.jpg" alt="login" class="login-card-img">
          </div>
          <div class="col-md-7">
            <div class="card-body">
                <p class="h3"><?= __('Bienvenue') ?></p>
                <p class="login-card-description text-muted"><?= __('connecter vous à votre espace proprietaire') ?></p>
                <!-- Login form (start) -->
                <form action="" method="post">
                    <div class="form-group">
                    <label for="email" class="sr-only">Nom</label>
                    <input type="text" name="nom" id="email" class="form-control" placeholder="<?= __('nom') ?>" required>
                    </div>
                    <div class="form-group">
                    <label for="email" class="sr-only">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="<?= __('Adresse e-mail') ?>" required>
                    </div>
                    <div class="form-group mb-4">
                    <label for="password" class="sr-only">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="<?= __('Mot de passe') ?>" required>
                    </div>
                    <input type="submit" name="login" id="login" class="btn btn-block login-btn mb-4" value="<?= __('Connection') ?>">
                </form>
                    <!-- Login form (end) -->
                <a href="#!" class="forgot-password-link"><?= __('Mot de passe oublié ?') ?></a>
                <p class="login-card-footer-text"><?= __("Vous n'avez pas de compte ?") ?><a href="inscription.php" class="text-reset ml-2"><?= __("Inscrivez-vous ici") ?></a></p>
                <nav class="login-card-footer-nav">
                    <a href="#!"><?= __("Termes d'utilisation.") ?></a>
                    <a href="#!"><?= __("Politique de confidentialité") ?></a>
                </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
  </body>
</html>
