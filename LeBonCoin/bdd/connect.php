<?php

try {
    $db = new PDO("mysql:host=localhost;dbname=projetrestaurant", "root","",array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    //echo "Sucess";
} catch (PDOException $e) {
    print "Erreur !: " . $e->getMessage()."<br/>";
    die;
}

?>