<?php
require_once(dirname(__FILE__)."../../bdd/connect.php");
$idReservation = $_POST['idReservation'];

if(isset($_POST['supprimer']))
{
    $nb_modif = $db->prepare('DELETE FROM reservation WHERE idReservation =:idReservation');
    $nb_modif->execute(array(
        'idReservation'=>$idReservation
    ));

    if($nb_modif)
        {
            header("location:../interne/reservation/reservation.php");
        }
    else
    {
         echo"Erreur";
    }
}