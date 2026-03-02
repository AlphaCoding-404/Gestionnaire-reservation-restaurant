<?php
     require_once(dirname(__FILE__)."/../../bdd/connect.php");
        $compte=0;   
        $result = $db->query('SELECT * FROM tables');
if($result)
{
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard LBC</title>
    <link rel="stylesheet" href="../../externe/css/again.css">
    <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap"
        rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="/externe/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../../externe/css/dataTables.css">


</head>

<body>
    <!-- - #HEADER-->
    <header class="header" data-header>
        <div class="contenu">
            <nav class="navbar active" data-navbar>

                <button class="close-btn" aria-label="close menu" data-nav-toggler>
                    <ion-icon name="close-outline" aria-hidden="true"></ion-icon>

                </button>

                <a href="#" class="logo">
                    <img src="../../externe/images/image-removebg-preview.png" width="230" height="50" alt="Hhome">
                </a>

                <ul class="navbar-list">

                    <li class="navbar-item">
                        <a href="../../interne/dashboard/dashboard.php" class=" navbar-link hover-underline ">
                            <div class="separatorLosange"></div>
                            <span class="span">Dashboard</span>
                        </a>
                    </li>

                    <li class="navbar-item">
                        <a href="../../interne/table/table.php" class="navbar-link hover-underline active">
                            <div class="separatorLosange"></div>

                            <span class="span">Tables</span>
                        </a>
                    </li>

                    <li class="navbar-item">
                        <a href="../../interne/reservation/reservation.php" class="navbar-link hover-underline ">
                            <div class="separatorLosange"></div>

                            <span class="span">Reservations</span>
                        </a>
                    </li>
                    <li class="navbar-item">
                        <a href="../../interne/clients/clients.php" class="navbar-link hover-underline ">
                            <div class="separatorLosange"></div>

                            <span class="span">Clients</span>
                        </a>
                    </li>

                    <li class="navbar-item">
                        <a href="../../interne/paiement/paiement.php" class="navbar-link hover-underline">
                            <div class="separatorLosange"></div>

                            <span class="span">Personnels</span>
                        </a>
                    </li>
                </ul>
                <ul class="side-menu">
                    <li>
                        <a href="../../interne/connexion/login.php" class="logout headline-14">
                            <i class='bx bx-log-out'></i>
                            Déconnexion
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="content">
        <main>
            <div class="GrandTitre headline-2 ">
                <div class="left "> <!-- - titreH-->
                    <h2>Liste des tables </h2>
                    <div class="section-subtitle"></div>
                </div>

            </div>

            <div class="bottom-data">
                <div class="orders">


                    <!--***************************FIN MODAL AJOUT*********************-->

                    <table id="datatable">
                        <thead> <button type="button" class="btn btn-outline-success " style="float: right; " data-bs-toggle="modal" data-bs-target="#ajout">
                                <i class='bx bx-message-alt-add' style=' font-size: 25px;'></i>
                            </button>


                            <!-- Modal Ajout******************************************************-->
                            <div class="modal fade" id="ajout" tabindex="-1" aria-labelledby="exampleModalLabel4" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">

                                            <h1 class="modal-title headline-modal" id="exampleModalLabel4"> Ajouter une table</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <br>
                                        <form class="row g-3" method="POST" action="../../Model/ajouter_table.php">
                                            <div class="modal-body">
                                            <div class="col-md-12"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-suit-diamond" viewBox="0 0 16 16">
                                                            <path d="M8.384 1.226a.463.463 0 0 0-.768 0l-4.56 6.468a.54.54 0 0 0 0 .612l4.56 6.469a.463.463 0 0 0 .768 0l4.56-6.469a.54.54 0 0 0 0-.612zM6.848.613a1.39 1.39 0 0 1 2.304 0l4.56 6.468a1.61 1.61 0 0 1 0 1.838l-4.56 6.468a1.39 1.39 0 0 1-2.304 0L2.288 8.92a1.61 1.61 0 0 1 0-1.838z" />
                                                        </svg>

                                                        <label for="idTable" class="form-label">ID Table</label>
                                                        <input type="number" class="form-control"  name="idTable" required>
                                                    </div>

                                                <div class="col-md-12"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-suit-diamond" viewBox="0 0 16 16">
                                                        <path d="M8.384 1.226a.463.463 0 0 0-.768 0l-4.56 6.468a.54.54 0 0 0 0 .612l4.56 6.469a.463.463 0 0 0 .768 0l4.56-6.469a.54.54 0 0 0 0-.612zM6.848.613a1.39 1.39 0 0 1 2.304 0l4.56 6.468a1.61 1.61 0 0 1 0 1.838l-4.56 6.468a1.39 1.39 0 0 1-2.304 0L2.288 8.92a1.61 1.61 0 0 1 0-1.838z" />
                                                    </svg>
                                                    <label for="capacite" class="form-label">Capacité</label>
                                                    <input type="number" class="form-control"  name="capacite"  required>
                                                </div>
        
                                                    <div class="col-md-12">
                                                        <div class="col-md-12"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-suit-diamond-fill" viewBox="0 0 16 16">
                                                                <path d="M2.45 7.4 7.2 1.067a1 1 0 0 1 1.6 0L13.55 7.4a1 1 0 0 1 0 1.2L8.8 14.933a1 1 0 0 1-1.6 0L2.45 8.6a1 1 0 0 1 0-1.2" />
                                                            </svg>
                                                            <label for="categorie" class="form-label">Catégorie</label>
                                                            <input type="text" name="categorie" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" name="table" style=' font-size: 18px;' class="btn btn-success">Ajouter</button>
                                                    </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <tr>
                                <th>ID</th>
                                <th>capacité</th>
                                <th>catégorie</th>
                                <th>Actions</th>


                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            while($donnee=$result->fetch())
                            {
                                $compte = $compte + 1;
                            ?>
                            <tr>
                                <td><?php echo $donnee['idTable'];?></td>
                                <td><?php echo $donnee['capacite'];?></td>
                                <td><?php echo $donnee['categorie'];?></td>

                                <td>
                                    <button type="button" class="btn btn-outline-LBC " data-bs-toggle="modal" data-bs-target="#modification<?php echo $compte;?>">
                                        <i class='bx bx-edit-alt' style=' font-size: 24px;'></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-grenat" data-bs-toggle="modal" data-bs-target="#supprimer<?php echo $compte;?>">
                                        <i class='bx bx-trash' style='  font-size: 24px;'></i>
                                    </button>
                                </td>
                            </tr>
                           
                            <!--********** Modal Modification**********************************-->
                            <div class="modal fade" id="modification<?php echo $compte;?>" tabindex="-1" aria-labelledby="exampleModalLabel4" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title headline-modal" id="exampleModalLabel4">Modification</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <br>
                                        <form class="row g-3" method="POST" action="../../Model/modification_table.php">
                                            <div class="modal-body">
                                                <!-- Pour recuperer l'id_outil utiliser pour la modification-->
                                                <input type="number" name="idTable" value="<?php echo $donnee['idTable'];?>" hidden>

                                                <div class="col-md-12"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-suit-diamond" viewBox="0 0 16 16">
                                                        <path d="M8.384 1.226a.463.463 0 0 0-.768 0l-4.56 6.468a.54.54 0 0 0 0 .612l4.56 6.469a.463.463 0 0 0 .768 0l4.56-6.469a.54.54 0 0 0 0-.612zM6.848.613a1.39 1.39 0 0 1 2.304 0l4.56 6.468a1.61 1.61 0 0 1 0 1.838l-4.56 6.468a1.39 1.39 0 0 1-2.304 0L2.288 8.92a1.61 1.61 0 0 1 0-1.838z" />
                                                    </svg>
                                                    <label for="categorie" class="form-label">Catégorie</label>
                                                    <input type="text" class="form-control"  name="categorie" value="<?php echo $donnee['categorie'];?>" required>
                                                </div>
                                    
                            
                                                <div class="col-md-12"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-suit-diamond-fill" viewBox="0 0 16 16">
                                                        <path d="M2.45 7.4 7.2 1.067a1 1 0 0 1 1.6 0L13.55 7.4a1 1 0 0 1 0 1.2L8.8 14.933a1 1 0 0 1-1.6 0L2.45 8.6a1 1 0 0 1 0-1.2" />
                                                    </svg>
                                                    <label for="capacite" class="form-label">Capacité</label>
                                                    <input type="number" class="form-control"  name="capacite" value="<?php echo $donnee['capacite'];?>" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit"  name="modifier"style=' font-size: 18px;' class="btn btn-success">Modifier</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Suppression-->
                            <div class="modal fade" id="supprimer<?php echo $compte;?>" tabindex="-1" aria-labelledby="exampleModalLabel5" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title headline-modal" id="exampleModalLabel5">Suppression</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="../../Model/suppression_table.php" method="POST">
                                            <div class="modal-body">
                                                <!-- Pour recuperer l'id_outil utiliser pour la modification-->
                                                <input type="number" name="idTable" value="<?php echo $donnee['idTable'];?>" hidden>

                                                Voulez vous vraiment supprimer cette table?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="supprimer" style=' font-size: 18px;' class="btn btn-danger">Supprimer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php
                                 }
                            ?>
                        </tbody>
                    </table>
                    
                </div>
            </div>
        </main>
        <?php
}
else
{
     echo"La liste d'inscription est encore vide";
}
    ?>
    </div>
    <script src="../../externe/bootstrap-5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="../../externe/bootstrap-5.3.3/jquery-3.7.1.min.js"></script>
    <script src="../../externe/js/dataTables.js"></script><!-- *****le jquery passe tjr avant le datatable okkkkk**************************-->
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable();
        });
    </script>
    <script src="/index.js"></script>
</body>

</html>