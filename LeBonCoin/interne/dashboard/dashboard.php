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
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap" rel="stylesheet">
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
                        <a href="../../interne/dashboard/dashboard.php" class=" navbar-link hover-underline active">
                            <div class="separatorLosange"></div>
                            <span class="span">Dashboard</span>
                        </a>
                    </li>

                    <li class="navbar-item">
                        <a href="../../interne/table/table.php" class="navbar-link hover-underline">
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

                            <span class="span">Personnel</span>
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
                    <h2>Tableau de bord</h2>
                    <div class="section-subtitle"></div>
                </div>

            </div>

            <!-- Insights -->
            <ul class="brief"> <!-- - RESUME-->
                <li>
                    <i class='bx bx-calendar-star' style='color:#71d26d'></i>
                    <span class="info">
                        <h3>10</h3>
                        <p>tables disponibles</p>
                    </span>
                </li>
                <li><i class='bx bx-user-plus' style='color:#bd5455'></i>
                    <span class="info">
                        <h3>40</h3>
                        <p>nombre de clients inscrits</p>
                    </span>
                </li>
                <li><i class='bx bxl-sketch' style='color:#d6bae4'></i>
                    <span class="info">
                        <h3>5</h3>
                        <p>Tables VIP reservés</p>
                    </span>
                </li>
                </li>

            </ul>


                <!-- Notifications -->
                <div class="reminders"> <!-- - NOTIFICATION-->
                    <div class="GrandTitre"> <!-- - NOTIF-->
                        <i class='bx bxs-bell-ring bx-tada bx-flip-horizontal' style='color:#c9b3d4'></i>
                        <h3>Notifications</h3>
                    
                    </div>
                </div>
                <!-- *******************************-->
            </div>

        </main>
    </div>
</body>


</html>