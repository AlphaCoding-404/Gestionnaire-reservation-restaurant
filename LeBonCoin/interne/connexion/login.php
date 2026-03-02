<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=projetrestaurant", "root","",array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    //echo "Sucess";
} catch (PDOException $e) {
    print "Erreur !: " . $e->getMessage()."<br/>";
    die;
}

if(isset($_POST['connexion'])) // si on clique sur le boutton, alors :
  {
           $req = $db->prepare("SELECT * FROM personnel WHERE nomPersonnel =:nomPersonnel AND emailPersonnel =:emailPersonnel AND mdpPersonnel =:mdpPersonnel");
           $req->bindParam(":nomPersonnel", $_POST['nomPersonnel']);
           $req->bindParam(":emailPersonnel", $_POST['emailPersonnel']);
           $req->bindParam(":mdpPersonnel", $_POST['mdpPersonnel']);
           $req->execute();
       
           $result = $req->fetch(PDO::FETCH_ASSOC);
       
           echo $result;
       $erreur = "";
       if (!$result) 
       {
           $erreur = "Nom ou adresse mail ou mot de passe incorectes !";
       }
       else
       {
           session_start();
           $_SESSION["nomPersonnel"] = $result["nomPersonnel"];
           $_SESSION["emailPersonnel"] = $result["emailPersonnel"];
           $_SESSION["mdpPersonnel"] = $result["mdpPersonnel"];
           header("location:../dashboard/dashboard.php");
       }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion Administrateur </title>
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap"
        rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../../externe/css/style.css">
    <style>
        .input-wrapper1,
        .input-wrap {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .input-wrapper1 i,
        .input-wrap i {
            position: absolute;
            left: 10px;

            transform: translateY(-50%);
            color: #fbfaf6;
        }

        .input-wrap i {
            top: 38%;
        }

        .input-wrapper1 i {
            top: 27%;

        }

        .input-information {
            padding-left: 35px;
            width: 100%;
            box-sizing: border-box;
        }
    </style>
</head>

<body>


    <section class="reservation" id="inscription">
        <div class="contenu">
            <a href="#inscription"></a>
            <div class="form reservation-form bg-black-10">

                <form action="<?=$_SERVER["PHP_SELF"]?>" method="post" class="partie-gauche">

                    <h2 class="headline-1 text-center"> Se Connecter</h2>

                    <p class="form-text text-center">
                        Veuillez entrer vos identifiants pour accéder à <a class="link">la gestion des réservations.
                        </a>
                        <?php
                        if(isset($erreur))
                            {
                                echo $erreur;
                            }
                        ?>
                    </p>

                    <div class="input-wrap">
                        <i class='bx bxs-user bx-flashing' style='color:#fbfaf6'></i>
                        <input type="text" name="nomPersonnel" placeholder=" Votre nom" autocomplete="off" class="input-information">

                    </div>
                    <div class="input-wrapper1">
                        <i class='bx bx-at bx-tada' style='color:#fbfaf6'></i>
                        <input type="text" name="emailPersonnel" placeholder=" Email" autocomplete="off"
                            class="input-information">

                    </div>
                    <div class="input-wrapper1">
                        <i class='bx bxs-lock bx-tada' style='color:#fbfaf6'></i>
                        <input type="password" name="mdpPersonnel" placeholder=" Mot de passe" autocomplete="off"
                            class="input-information">

                    </div>
                    <button type="submit" name="connexion" class="btn btn-secondary">Connexion</button>
                </form>

                <div class="partie-droite text-center" style="background-image: url('/externe/images/form-pattern.png')">

                    <a href="#" class="logo">
                        <img src="../../externe/images/ScreenLEBONCOIN-removebg-preview.png" width="300"
                            height="50" loading="" alt="">
                    </a>

                    <p class="body-1">Bienvenue sur l'interface d'administration</p>
                    <div class="separatorLosange"></div>
                </div>
            </div>

        </div>
    </section>
</body>

</html>