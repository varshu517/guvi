<?php

try {
    require_once __DIR__ . '/../vendor/autoload.php';
    
    $mongoClient = new MongoDB\Client("mongodb://localhost:27017");
    $mongoDB = $mongoClient->selectDatabase("guvi");
    $mongoCollection = $mongoDB->selectCollection("user_profiles");
} catch (Exception $e) {
    $mongoClient = null;
    $mongoDB = null;
    $mongoCollection = null;
}
?>

