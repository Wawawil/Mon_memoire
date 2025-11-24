<?php
session_start();
require_once 'vendor/autoload.php';
require_once 'config/googleAuth.php';

//Reset OAuth access token
$google_client->revokeToken();

//Destroy entire session data.
session_destroy();

//redirect page to index.php
header('location:index.php');

?>