<?php
 require_once(dirname(__FILE__)."../../bdd/connect.php"); 
$idTable = $_POST['idTable'];
$capacite = $_POST['capacite'];
$categorie = $_POST['categorie'];


if(isset($_POST['modifier']))
{
    $nb_modif = $db->prepare('UPDATE tables SET capacite=:capacite, 
                                                categorie=:categorie
                                                WHERE idTable =:idTable');
    $nb_modif->execute(array(
        'capacite'=>$capacite,
        'categorie'=>$categorie,
        'idTable'=>$idTable
    ));

   //nouvelle valeur à modifier
    
    if($nb_modif)
        {
            header("location:../interne/table/table.php");
        }
    else
    {
         echo"Erreur";
    }
}