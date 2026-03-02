<?php
if(isset($_POST['table']))
{
    require_once(dirname(__FILE__)."/../bdd/connect.php");
    
    $req = $db->prepare("INSERT INTO tables (idTable,capacite,categorie) 
    VALUE (:idTable, :capacite, :categorie)");
     
    
    $req->bindParam(":idTable", $_POST['idTable']);
    $req->bindParam(":capacite", $_POST['capacite']);
    $req->bindParam(":categorie", $_POST['categorie']);
    $req->execute(); 

    header("location:../interne/table/table.php");
    
}