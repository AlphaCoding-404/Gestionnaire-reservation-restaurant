<?php
 require_once(dirname(__FILE__)."../../bdd/connect.php"); 
$idClient = $_POST['idClient'];
$nomClient = $_POST['nomClient'];
$prenomClient = $_POST['prenomClient'];
$statut = $_POST['statut'];
$email = $_POST['email'];
$contacte = $_POST['telephoneClient'];

if(isset($_POST['modifier']))
{
    $nb_modif = $db->prepare('UPDATE client SET nomClient=:nomClient, 
                                                prenomClient=:prenomClient, 
                                                statut=:statut, 
                                                email=:email, 
                                                telephoneClient=:telephoneClient
                                                WHERE idClient =:idClient');
    $nb_modif->execute(array(
        'nomClient'=>$nomClient,
        'prenomClient'=>$prenomClient,
        'statut'=>$statut,
        'email'=>$email,
        'telephoneClient'=>$contacte,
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