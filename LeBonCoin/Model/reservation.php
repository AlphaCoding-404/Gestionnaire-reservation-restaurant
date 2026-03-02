<?php
if(isset($_POST['reservation']))
{
    require_once(dirname(__FILE__)."/../bdd/connect.php");
    $nomClient=$_POST['nomClient'];
    $req=$db->prepare('SELECT idClient FROM client WHERE nomClient =:nom');
    $req->execute(array(
        'nom'=>$nomClient
    ));
    $donnee=$req->fetch();
    if($donnee)
    {
         $idClient = $donnee['idClient'];
    }
    
    $dateReservation = $_POST['dateReservation'];
    $heureReservation = $_POST['heureReservation'];
    $numeroBancaire = $_POST['numeroBancaire'];
    $montant = $_POST['montant'];
    $mdp = $_POST['dateReservation'];
    $messageC = $_POST['messageC'];
    $idTable = $_POST['idTable'];
   

    $req = $db->prepare("INSERT INTO reservation (dateReservation, heureReservation, numeroBancaire, montant, mdp, messageC,idTable,idClient) 
    VALUE (:dateReservation, :heureReservation, :numeroBancaire, :montant, :mdp, :messageC, :idTable, :idClient)");
     
    $req->execute(array(
        'dateReservation'=>$dateReservation,
        'heureReservation'=>$heureReservation,
        'numeroBancaire'=>$numeroBancaire,
        'montant'=>$montant,
        'mdp'=>$mdp,
        'messageC'=>$messageC,
        'idTable'=>$idTable,
        'idClient'=>$idClient
    )); 

    header("location:../index.php");
    
}
if(isset($_POST['ajout_reservation']))
{
    require_once(dirname(__FILE__)."/../bdd/connect.php");
    
    $dateReservation = $_POST['dateReservation'];
    $heureReservation = $_POST['heureReservation'];
    $numeroBancaire = $_POST['numeroBancaire'];
    $montant = $_POST['montant'];
    $mdp = $_POST['dateReservation'];
    $messageC = $_POST['messageC'];
    $idTable = $_POST['idTable'];
    $idClient = $_POST['idClient'];
   

    $req = $db->prepare("INSERT INTO reservation (dateReservation, heureReservation, numeroBancaire, montant, mdp, messageC,idTable,idClient) 
    VALUE (:dateReservation, :heureReservation, :numeroBancaire, :montant, :mdp, :messageC, :idTable, :idClient)");
     
    $req->execute(array(
        'dateReservation'=>$dateReservation,
        'heureReservation'=>$heureReservation,
        'numeroBancaire'=>$numeroBancaire,
        'montant'=>$montant,
        'mdp'=>$mdp,
        'messageC'=>$messageC,
        'idTable'=>$idTable,
        'idClient'=>$idClient
    )); 

    header("location:../interne/reservation/reservation.php");
    
}