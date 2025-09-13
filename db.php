<?php
require 'vendor/autoload.php'; // composer generated

$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$collection = $mongoClient->blood_donor->hospitals; // database.collection
?>
