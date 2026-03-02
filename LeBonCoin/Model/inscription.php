<?php
if(isset($_POST['inscription']))
{
    require_once(dirname(__FILE__)."/../bdd/connect.php");
    
    $req = $db->prepare("INSERT INTO client (idClient,nomClient,prenomClient,statut,telephoneClient,email) 
    VALUE (:idClient, :nomClient, :prenomClient, :statut, :telephoneClient, :email)");
     
    
    $req->bindParam(":idClient", $_POST['idClient']);
    $req->bindParam(":nomClient", $_POST['nomClient']);
    $req->bindParam(":prenomClient", $_POST['prenomClient']);
    $req->bindParam(":statut", $_POST['statut']);
    $req->bindParam(":telephoneClient", $_POST['telephoneClient']);
    $req->bindParam(":email", $_POST['email']);
    $req->execute(); 

    header("location:../index.php");
    
}
if(isset($_POST['ajouter']))
{
    require_once(dirname(__FILE__)."/../bdd/connect.php");
    
    $req = $db->prepare("INSERT INTO client (idClient,nomClient,prenomClient,statut,telephoneClient,email) 
    VALUE (:idClient, :nomClient, :prenomClient, :statut, :telephoneClient, :email)");
     
    
    $req->bindParam(":idClient", $_POST['idClient']);
    $req->bindParam(":nomClient", $_POST['nomClient']);
    $req->bindParam(":prenomClient", $_POST['prenomClient']);
    $req->bindParam(":statut", $_POST['statut']);
    $req->bindParam(":telephoneClient", $_POST['telephoneClient']);
    $req->bindParam(":email", $_POST['email']);
    $req->execute(); 

    header("location:../interne/clients/clients.php");
    
}