<?php
 require_once(dirname(__FILE__)."../../bdd/connect.php"); 
$idReservation = $_POST['idReservation'];
$dateReservation = $_POST['dateReservation'];
$heureReservation = $_POST['heureReservation'];
$numeroBancaire = $_POST['numeroBancaire'];
$montant = $_POST['montant'];
$mdp = $_POST['mdp'];
$messageC = $_POST['messageC'];
$idClient = $_POST['idClient'];
$idTable = $_POST['idTable'];



if(isset($_POST['modifier']))
{
    $nb_modif = $db->prepare('UPDATE reservation SET dateReservation=:dateReservation, 
                                                heureReservation=:heureReservation, 
                                                numeroBancaire=:numeroBancaire, 
                                                montant=:montant,
                                                mdp=:mdp,
                                                messageC=:messageC,
                                                idTable=:idTable,
                                                idClient=:idClient
                                                WHERE idReservation =:idReservation');
    $nb_modif->execute(array(
        'dateReservation'=>$dateReservation,
        'heureReservation'=>$heureReservation,
        'numeroBancaire'=>$numeroBancaire,
        'montant'=>$montant,
        'mdp'=>$mdp,
        'messageC'=>$messageC,
        'idTable'=>$idTable,
        'idClient'=>$idClient,
        'idRerservation'=>$idReservation
    ));

   //nouvelle valeur à modifier
    
    if($nb_modif)
        {
            header("location:../interne/reservation/reservation.php");
        }
    else
    {
         echo"Erreur";
    }
}