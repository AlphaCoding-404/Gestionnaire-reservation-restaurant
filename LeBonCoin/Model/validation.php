<?php
 require_once(dirname(__FILE__)."../../bdd/connect.php"); 
$idPersonnel = $_POST['idPersonnel'];
$validations = 'Valider';

if(isset($_POST['confirmer']))
{
    $nb_modif = $db->prepare('UPDATE personnel SET validations=:validations  WHERE idPersonnel =:idPersonnel');
    $nb_modif->execute(array(
        'validations'=>$validations,
        'idPersonnel'=>$idPersonnel
    ));

   //nouvelle valeur à modifier
    
    if($nb_modif)
        {
            header("location:../interne/paiement/paiement.php");
        }
    else
    {
         echo"Erreur";
    }
}

if(isset($_POST['refuser']))
{
    $validations = 'refuser';
    $nb_modif = $db->prepare('UPDATE personnel SET validations=:validations  WHERE idPersonnel =:idPersonnel');
    $nb_modif->execute(array(
        'validations'=>$validations,
        'idPersonnel'=>$idPersonnel
    ));

   //nouvelle valeur à modifier
    
    if($nb_modif)
        {
            header("location:../interne/paiement/paiement.php");
        }
    else
    {
         echo"Erreur";
    }
}