<?php
require_once(dirname(__FILE__)."../../bdd/connect.php");
$idClient = $_POST['idClient'];

if(isset($_POST['supprimer']))
{
    $nb_modif = $db->prepare('DELETE FROM client WHERE idClient =:idClient');
    $nb_modif->execute(array(
        'idClient'=>$idClient
    ));
    
    if($nb_modif)
        {
            header("location:../interne/clients/clients.php");
        }
    else
    {
         echo"Erreur";
    }
}
