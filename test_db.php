<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "PHP is working!<br>";

require_once __DIR__ . "/../config/db.php";

echo "Congratulations! ApnaGhar database connected successfully!";
