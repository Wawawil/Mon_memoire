<?php

session_start();

require 'languages/lang.php';
require_once 'vendor/autoload.php';
require_once 'config/googleAuth.php';
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweethome-inscription</title>
    <link rel="stylesheet" href="assets/css/inscription.css">

    <!--Bootstrap CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

</head>
<body>

<?php

/* Database connection */
 include 'config/database_connexion.php'; 
 global $db;
 
/* Users additions */
if (isset($_POST['choix'])) {
    switch ($_POST['choix']) {
        case 'touriste':
            if(isset($_POST['login'])){
                $nom=$_POST['nom'];
                $email=$_POST['email'];
                $password=$_POST['password'];
            
                if(!empty($password)){
                    $options = [
                        'cost' => 12,
                    ];
                    $hashpassword = password_hash($password, PASSWORD_BCRYPT, $options);
                }
            
                $request = $db->prepare('select email FROM touriste WHERE email=:email');
                $request -> execute([
                    'email'=>$email
                ]);
                $result = $request->rowCount();
                if($result == 0){
                    $requeste = $db->prepare("insert into touriste (nom, email, password) values(:nom,:email,:password)");
                    $requeste -> execute([
                        'nom' => $nom,
                        'email' => $email,
                        'password' => $hashpassword
                    ]);
                    $_SESSION['nom_inscription_touriste'] = $nom;
                    $_SESSION['email_inscription_touriste'] = $email;
                    $_SESSION['password_inscription_touriste'] = $password;
                    header("Location: http://localhost/projects/Mon_memoire/index.php");
                    die();

                }else{
                    echo "<script> alert('Cet email existe déja !'); </script>";
                }
            
            }
        break;
        case 'proprietaire':
            if(isset($_POST['login'])){
                $nom=$_POST['nom'];
                $email=$_POST['email'];
                $password=$_POST['password'];
            
                if(!empty($password)){
                    $options = [
                        'cost' => 12,
                    ];
                    $hashpassword = password_hash($password, PASSWORD_BCRYPT, $options);
                }
            
                $request = $db->prepare('select email FROM proprietaire WHERE email=:email');
                $request -> execute([
                    'email'=>$email
                ]);
                $result = $request->rowCount();
                if($result == 0){
                    $requeste = $db->prepare("insert into proprietaire (nom, email, password) values(:nom,:email,:password)");
                    $requeste -> execute([
                        'nom' => $nom,
                        'email' => $email,
                        'password' => $hashpassword
                    ]);
                    $_SESSION['nom_inscription_proprietaire'] = $nom;
                    $_SESSION['email_inscription_proprietaire'] = $email;
                    $_SESSION['password_inscription_proprietaire'] = $password;
                    header("Location: http://localhost/projects/Mon_memoire/admin/dashboard.php");
                    die();
                    
                }else{
                    echo "<script> alert('Cet email existe déja !'); </script>";
                }
            
            }
        break;
        
        default:
            # code...
            break;
    }
}

?>
<div class="content">
<div class="container">
    <div class="row justify-content-center">
    <div class="col-md-6 contents mt-3 mb-3">
        <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="form-block">
                <div class="mb-4">
                <h1 class="text-center"><?= __("Créer un compte") ?></h1>
            </div>
            <form action="#" method="post">
                <div class="form-group first">
                    <p class="text-muted"><?= __("vous êtes ?") ?></p>
                    <select name="choix" id="choix" class="form-select form-select-md mb-3">
                        <option value="touriste"><?= __("touriste") ?></option>
                        <option value="proprietaire"><?= __("proprietaire") ?></option>
                    </select>
                </div>
                <div class="form-group first">
                <input type="text" name="nom" class="form-control" placeholder="<?= __("nom") ?>" required>

                </div>
                <div class="form-group first">
                <input type="text" name="email" class="form-control" placeholder="<?= __("email") ?>" required>

                </div>
                <div class="form-group first">
                <input type="password" name="password" class="form-control" placeholder="<?= __("mot de passe") ?>" required>

                </div>

                <input type="submit" name="login" value="<?= __("S'inscrire") ?>" class="btn btn-pill text-white btn-block btn-primary">

                <span class="d-block text-center my-4 text-muted"><?= __("ou continuer avec") ?></span>
                
                <div class="text-center">
                <?php
                    echo '<div align="center">'.$login_button . '</div>';
                ?>

                </div>
            </form>
            </div>
        </div>
        </div>
        
    </div>
    
    </div>
</div>
</div>
    <!--Bootstrap Java Script link-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>

</body>
</html>