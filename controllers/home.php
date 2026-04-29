<?php
loadView('home');

    $config = require basePath('config/db.php');

    $db = new Database($config);
    
    $listings = $db->Query("SELECT * FROM listings")->fetchAll();
    inspect($listings);
?>