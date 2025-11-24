
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweethome</title>
    <!--Css links-->
    <link href="assets/css/style.css" rel="stylesheet">

    <!--Bootstrap CSS link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <!-- Toaster link--> 
    <script src="http://code.jquery.com/jquery-1.9.1.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
</head>
<body>
    <!-- Header inclusion -->
    <?php include "inc/header.php";?>
    
    <!-- Welcome picture start -->
    <div class="container-fluid position-relative p-0">
        <div class="container-fluid py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-2 text-light text-bold mb-3 animated slideInDown"><?= __('un toit pour vos prochaines vacances') ?></h1>
                        <!-- Booking section -->
                            <div id="booking" class="section">
                                <div class="section-center">
                                    <div class="container">
                                        <div class="row">
                                            <div class="booking-form">
                                                <form>
                                                    <div class="row no-margin">
                                                        <div class="col-md-12">
                                                            <div class="row no-margin">
                                                                <div class="col-md-1"></div>
                                                                <div class="col-md-3" style="margin-right: 15px;">
                                                                    <div class="form-group">
                                                                        <span class="form-label"><?= __('Arrivée') ?></span>
                                                                        <input class="form-control" type="date">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group" style="margin-right: 15px;">
                                                                        <span class="form-label"><?= __('Départ') ?></span>
                                                                        <input class="form-control" type="date">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group" style="margin-right: 15px;">
                                                                        <span class="form-label"><?= __('Nombre de chambre') ?></span>
                                                                        <input type="number" class="form-control" value="0">
                                                                        <span class="select-arrow"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <div class="form-group" style="margin-right: 15px;">
                                                                        <span class="form-label"><?= __('Nombre de personne') ?></span>
                                                                        <input type="number" class="form-control" value="0">
                                                                        <span class="select-arrow"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-1"></div>
                                                            </div>
                                                        </div>
                                
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <form action="" method="post">
                                <a href="houses.php?categorie=Logements" class="btn btn-primary rounded-pill py-2 px-4 booking-btn"><?= __('Rechercher') ?></a>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Welcome picture end -->

    <!-- Destination start -->
    <div class="container-xxl py-5 destination">
        <div class="container">
            <div class="text-center">
                <h3><?= __('Reserver des locations selon vos critères') ?></h3>
            </div>
            <div class="row g-3">
                <div class="col-lg-7 col-md-6">
                    <div class="row g-3">
                        <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="assets/img/best-holiday-destination-2.jpg" alt="">
                                <div class="bg-white text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2"><?= __('à la plage') ?></div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="assets/img/more-than-3.jpg" alt="">
                                <div class="bg-white text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2"><?= __('plus de trois chambres') ?></div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="assets/img/home-with-pool.jpg" alt="">
                                <div class="bg-light text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2"><?= __('avec piscine') ?></div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                    <a class="position-relative d-block h-100 overflow-hidden" href="">
                        <img class="img-fluid position-absolute w-100 h-100" src="assets/img/rustic-modern-house.jpg" alt="" style="object-fit: cover;">
                        <div class="bg-white text-primary fw-bold position-absolute bottom-0 end-0 m-3 py-1 px-2"><?= __('dans les bois') ?></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Destination end -->

    <!-- Carousel start -->
    <div class="text-center">
        <h3 class=""><?= __('Trouver la location de votre choix') ?></h3>
    </div>
    <div class="carouselContainer">
        <div class="wrapper">
            <i id="left" class="bi bi-arrow-left"></i>
            <ul class="carousel">
                <a href="houses.php?categorie=maisons">
                    <li class="card">
                    <div class="img"><img src="assets/img/houses.jpg" alt="img" draggable="false"></div>
                    <h2><?= __('Maisons')?></h2>
                    <span><?= __('voir maisons')?></span>
                    </li>
                </a>
                <a href="houses.php?categorie=appartements">
                    <li class="card">
                    <div class="img"><img src="assets/img/apartments.png" alt="img" draggable="false"></div>
                    <h2><?= __('Appartements')?></h2>
                    <span><?= __('voir appartements')?></span>
                    </li>
                </a>
                <a href="houses.php?categorie=studios">
                    <li class="card">
                    <div class="img"><img src="assets/img/studios.jpg" alt="img" draggable="false"></div>
                    <h2><?= __('Studios')?></h2>
                    <span><?= __('voir studios')?></span>
                    </li>
                </a>
                <a href="houses.php?categorie=cabanes">
                    <li class="card">
                    <div class="img"><img src="assets/img/cabins.jpg" alt="img" draggable="false"></div>
                    <h2><?= __('Cabanes')?></h2>
                    <span><?= __('voir cabanes')?></span>
                    </li>
                </a>
                <a href="houses.php?categorie=chalets">
                    <li class="card">
                    <div class="img"><img src="assets/img/cottages.jpg" alt="img" draggable="false"></div>
                    <h2><?= __('Chalets')?></h2>
                    <span><?= __('voir chalets')?></span>
                    </li>
                </a>
                <a href="houses.php?categorie=bungalows">
                    <li class="card">
                    <div class="img"><img src="assets/img/bungalows.jpg" alt="img" draggable="false"></div>
                    <h2><?= __('Bungalows')?></h2>
                    <span><?= __('voir bungalows')?></span>
                    </li>
                </a>
                <a href="houses.php?categorie=villas">
                    <li class="card">
                    <div class="img"><img src="assets/img/Villas.jpg" alt="img" draggable="false"></div>
                    <h2><?= __('Villas')?></h2>
                    <span><?= __('voir villas')?></span>
                    </li>
                </a>
                <a href="houses.php?categorie=maisons-de-ville">
                    <li class="card">
                    <div class="img"><img src="assets/img/townhouse.jpg" alt="img" draggable="false"></div>
                    <h2><?= __('Maisons de ville')?></h2>
                    <span><?= __('voir maisons de ville')?></span>
                    </li>
                </a>
            </ul>
            <i id="right" class="bi bi-arrow-right"></i>
        </div>
    </div>
    <!-- Carousel end -->

    <!-- Footer inclusion -->
    <?php include "inc/footer.php" ?>

    
    <!--Bootstrap Java Script link-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
</body>
</html>
