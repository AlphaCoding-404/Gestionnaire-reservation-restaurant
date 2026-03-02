<?php
require_once(dirname(__FILE__)."../../bdd/connect.php");
$idTable = $_POST['idTable'];

if(isset($_POST['supprimer']))
{
    $nb_modif = $db->prepare('DELETE FROM tables WHERE idTable =:idTable');
    $nb_modif->execute(array(
        'idTable'=>$idTable
    ));

    if($nb_modif)
        {
            header("location:../interne/table/table.php");
        }
    else
    {
         echo"Erreur";
    }
}
