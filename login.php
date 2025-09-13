<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['hospital_name'];
    $pass = $_POST['password'];

    $hospital = $collection->findOne(['hospital_name' => $name, 'password' => $pass]);

    if ($hospital) {
        $_SESSION['hospital'] = $name;
        header("Location: dash.php");
    } else {
        echo "Invalid login!";
    }
}
