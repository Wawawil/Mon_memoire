<?php 

require_once 'config/database_connexion.php';

$req = $db->prepare("SELECT * FROM logement WHERE id='$_GET[logement]'");
$req->execute();
$data = $req->fetchAll(PDO::FETCH_OBJ);
$logement = $data;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweethome</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="mode-payement.css">

    <!--Bootstrap CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <!-- Toaster link--> 
    <script src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
    <style>
      .reservation-buttons{
        display: flex;
        flex-direction: row;
      }
      .reservation-buttons input{
        margin-right: 30px;
        margin-top: 17px;
        height:40px;
      }
    </style>
</head>
<body>
<!-- Header inclusion -->
<?php include "inc/header.php" ?>

<?php
  foreach($logement as $log){
    ?>
      <form action="" method="post">
        <div class="row" style="margin-top:100px;">
            <div class="col-md-3 col-sm-3"></div>
            <div class="col-md-6 col-sm-6  card">
              <div class="card-body">
                <h4 class="card-title text-center">Récapitulatif de la réservation</h4>
                <h5 class="card-subtitle mt-5 mb-3">logement</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?= $log->description ?></h6>
                <h5 class="card-subtitle mt-3 mb-3">Nombre de chambre</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?= $log->nb_pieces ?></h6>
                <h5 class="card-subtitle mt-3 mb-3">Nombre de personne</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?= $log->nb_personnes ?></h6>
                <h5 class="card-subtitle mt-3 mb-3">loyer</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?= $log->loyer ?>€/nuit</h6>
                <hr>
                <h5 class="card-subtitle mt-3 mb-3">Votre nom</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?php echo $_SESSION['mon_nom'];?></h6>
                <h5 class="card-subtitle mt-3 mb-3">Votre adresse</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?php echo $_SESSION['mon_email'];?></h6>
                <h5 class="card-subtitle mt-3 mb-3">Date d'arrivé</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?php echo $_SESSION['date_arrive'];?></h6>
                <h5 class="card-subtitle mt-3 mb-3">Date de départ</h5>
                <h6 class="card-subtitle mb-4 text-muted"><?php echo $_SESSION['date_depart'];?></h6>
                <h5 class="card-subtitle mt-3 mb-3">Durée du séjour</h5>
                <h6 class="card-subtitle mt-3 mb-3"><?php echo $_SESSION["dure_sejour"]->format('%a jour(s)'); ?></h6>
                <?php
                  
                ?>

                <div class="reservation-buttons">
                  <a href="reserver.php?logement=<?= $log->id ?>"><input type="button" class="btn btn-danger" value="<?= __('annuler')?>" name="annuler"></a>
                  <div id="payer-maintenant" class="mt-3" name="payement"></div>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-3"></div>
          </div>
      </form>
    <?php
  }

?>

<!-- Footer inclusion -->
<?php include "inc/footer.php" ?>
  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
<!--Bootstrap Java Script link-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
<script async
    src="https://pay.google.com/gp/p/js/pay.js"
    onload = "onGooglePayLoaded()">
</script>
<script>
/**
 * Google Payment Script
 */
const tokenizationSpec = {
  type: 'PAYMENT_GATEWAY',
  parameters: {
    gateway: 'example',
    gatewayMerchantId: 'gatewayMerchantId',
  }
};

const cardPaymentMethod = {
  type: 'CARD',
  tokenizationSpecification: tokenizationSpec,
  parameters: {
    allowedCardNetworks: ['VISA','MASTERCARD'],
    allowedAuthMethods: ['PAN_ONLY','CRYPTOGRAM_3DS'],
    billingAddressRequired: true,
    billingAddressParameters: {
        format: 'FULL',
        phoneNumberRequired: true
    }
  }
};

const googlePayConfiguration = {
  apiVersion: 2,
  apiVersionMinor: 0,
  allowedPaymentMethods: [cardPaymentMethod],
};

let googlePayClient;

function onGooglePayLoaded(){
  googlePayClient = new google.payments.api.PaymentsClient({
    environment: 'TEST',
  });

  googlePayClient.isReadyToPay(googlePayConfiguration)
    .then(response => {
      if(response.result){
        createAnAddButton();
      }else {
        // L'utilisateur actuel ne peut utiliser Google Pay.
        // Proposer un autre moyen de payement.

      }
  })
  .catch(error => console.error('isReadyToPay error: ', error));
}


function createAnAddButton() {
  const googlePayButton = googlePayClient.createButton({
    onClick: onGooglePayButtonClicked,
  });

  document.getElementById('payer-maintenant').appendChild(googlePayButton);
}

function onGooglePayButtonClicked() {
  const paymentDataRequest = { ...googlePayConfiguration};
  paymentDataRequest.merchantInfo = {
    merchantId: 'BCR2DN4TULDLJSQE',
    merchantName: 'sweethome house seller',
  };

  paymentDataRequest.transactionInfo = {
    totalPriceStatus: 'FINAL',
    totalPrice: '1',
    currencyCode: 'EUR',
    countryCode: 'FR',
  };

  googlePayClient.loadPaymentData(paymentDataRequest)
    .then(paymentData => processPaymentData(paymentData))
    .catch(error => console.error('loadPaymentData error: ', error));
}

function processPaymentData(paymentData) {
  fetch(ordersEndpointUrl, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: paymentData
  })
}
</script>
</body>
</html>