

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Le Bon Coin - Reservation de table</title>
        <meta name="title" content="Le Bon Coin - reservez une table, savourez des souvenirs...">
        <meta name="description" content="LeBonCoin">


        <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">


        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap"
            rel="stylesheet">
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <link rel="stylesheet" href="./externe/css/style.css">
        <link rel="preload" as="image" href="./externe/images/ba.jpg">
        <link rel="preload" as="image" href="./externe/images/hero-slider-2.jpg">
        <link rel="preload" as="image" href="./externe/images/celebration.jpg">

    </head>

    <body id="retourEnHaut">

        <!-- - ****#PRELOADER***-->
        <div class="preload" data-preaload></div>
        <!-- ************-->

        <!-- - #TOP BAR-->
        <div class="topbar">
            <div class="contenu">

                <address class="topbar-item">
                    <div class="icon">
                        <ion-icon name="location-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">
                        Restaurant Le Bon Coin, Tahity Kely, Toamasina 501, Madagascar
                    </span>
                </address>

                <div class="separatorLosange"></div><!--forme losanges-->

                <div class="topbar-item item-2">
                    <div class="icon">
                        <ion-icon name="time-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">Heures d'ouverture: 08h:00 à 22h:00</span>
                </div>

                <a href="#" class="topbar-item link">
                    <div class="icon">
                        <ion-icon name="call-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">+261 022 00 111 00</span>
                </a>

                <div class="separatorLosange"></div>

                <a href="#" class="topbar-item link">
                    <div class="icon">
                        <ion-icon name="mail-outline" aria-hidden="true"></ion-icon>
                    </div>

                    <span class="span">LeBonCoin@restaurant.com</span>
                </a>
            </div>
        </div>

        <!-- - #HEADER-->
        <header class="header" data-header>
            <div class="contenu">

                <a href="#" class="logo">
                    <img src="./externe/images/image-removebg-preview.png" width="230" height="50" alt="Hhome">
                </a>

                <nav class="navbar" data-navbar>

                    <button class="close-btn" aria-label="close menu" data-nav-toggler>
                        <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
                        <!--X-->
                    </button>

                    <a href="#" class="logo">
                        <img src="./externe/images/image-removebg-preview.png" width="230" height="50" alt="Hhome">
                    </a>

                    <ul class="navbar-list">

                        <li class="navbar-item">
                            <a href="#Accueil" class="navbar-link hover-underline active">
                                <div class="separatorLosange"></div>

                                <span class="span">Accueil</span>
                            </a>
                        </li>

                        <li class="navbar-item">
                            <a href="#plan" class="navbar-link hover-underline">
                                <div class="separatorLosange"></div>

                                <span class="span">Plan</span>
                            </a>
                        </li>


                        <li class="navbar-item">
                            <a href="#Nostables" class="navbar-link hover-underline ">
                                <div class="separatorLosange"></div>

                                <span class="span">Nos tables</span>
                            </a>
                        </li>

                        <li class="navbar-item">
                            <a href="#contact" class="navbar-link hover-underline">
                                <div class="separatorLosange"></div>

                                <span class="span">Contact</span>
                            </a>
                        </li>
                        <li class="navbar-item">
                            <a href="#inscription" class="navbar-link hover-underline">
                                <div class="separatorLosange"></div>

                                <span class="span">S'inscrire</span>
                            </a>
                        </li>
                        <li class="navbar-item">
                            <a href="./interne/connexion/login.php" class="navbar-link hover-underline">
                                <div class="separatorLosange"></div>

                                <span class="span">Admin</span>
                            </a>
                        </li>

                    </ul>

                    <div class="text-center">
                        <p class="headline-1 navbar-title">Visitez-nous</p>

                        <address class="body-4">
                            Restaurant Le Bon Coin, Tahity Kely, <br>
                            Toamasina 501, Madagascar
                        </address>

                        <p class="body-4 navbar-text">Heures d'ouverture: 08h:00 à 22h:00</p>

                        <a href="#" class="body-4 sidebar-link">LeBonCoin@restaurant.com</a>

                        <div class="separatorLosange"></div>

                        <p class="contact">Demande de réservation</p>

                        <a href="tel:+261 022 00 111 00" class="body-1 contact-number hover-underline">
                            +260 022 00 111 00
                        </a>
                    </div>

                </nav>

                <a href="#reserverUneTable" class="btn btn-secondary">
                    <span class="text partieExterne">Réserver une table</span>

                    <span class="text partieInterne" aria-hidden="true">Réserver une table</span>
                </a>

                <!--les trois lignes pour le menu-->
                <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
                    <span class="line line-1"></span>
                    <span class="line line-2"></span>
                    <span class="line line-3"></span>
                </button>

                <div class="overlay" data-nav-toggler data-overlay></div>

            </div>
        </header>

        <main>
            <article>
                <!---============================ #HERO=============================-->
                <section class="hero text-center" aria-label="home" id="home">

                    <ul class="hero-slider" data-hero-slider>

                        <li class="slider-item active" data-hero-slider-item>

                            <div class="slider-bg">
                                <img src="./externe/images/ba.jpg" width="1880" height="950" alt="" class="img-cover">
                            </div>

                            <p class="label-2 section-subtitle slider-reveal">Site de reservation</p>

                            <h1 class="display-1 hero-title slider-reveal">
                                Bienvenue <br>
                            </h1>

                            <p class="body-2 hero-text slider-reveal">
                                Réservez votre table en quelques clics et savourez des moments gourmands.
                            </p>

                            <a href="#" class="btn btn-primary slider-reveal">
                                <span class="text partieExterne">Voir nos tables</span>

                                <span class="text partieInterne" aria-hidden="true">Voir nos tables</span>
                            </a>

                        </li>

                        <li class="slider-item" data-hero-slider-item>

                            <div class="slider-bg">
                                <img src="./externe/images/hero-slider-2.jpg" width="1880" height="950" alt=""
                                    class="img-cover">
                            </div>

                            <p class="label-2 section-subtitle slider-reveal">Saveurs Exquises</p>

                            <h1 class="display-1 hero-title slider-reveal">
                                Découvrez une expérience culinaire inoubliable. <br>

                            </h1>

                            <p class="body-2 hero-text slider-reveal">
                                Réservez maintenant et laissez-vous
                                emporter par les saveurs exquises chez Le Bon Coin.
                            </p>

                            <a href="#" class="btn btn-primary slider-reveal">
                                <span class="text partieExterne">Voir nos tables</span>

                                <span class="text partieInterne" aria-hidden="true">Voir nos tables</span>
                            </a>

                        </li>

                        <li class="slider-item" data-hero-slider-item>

                            <div class="slider-bg">
                                <img src="./externe/images/celebration.jpg" width="1880" height="950" alt=""
                                    class="img-cover">
                            </div>

                            <p class="label-2 section-subtitle slider-reveal">Moments Spéciaux</p>

                            <h1 class="display-1 hero-title slider-reveal">
                                Célébrez chaque <br>
                                moment avec nous.
                            </h1>

                            <p class="body-2 hero-text slider-reveal">
                                Réservez votre table pour une occasion spéciale et créez des souvenirs mémorables chez
                                LeBon Coin.
                            </p>

                            <a href="#" class="btn btn-primary slider-reveal">
                                <span class="text partieExterne">Voir nos tables</span>

                                <span class="text partieInterne" aria-hidden="true">Voir nos tables</span>
                            </a>

                        </li>

                    </ul>

                    <button class="slider-btn prev" aria-label="slide to previous" data-prev-btn>
                        <ion-icon name="chevron-back"></ion-icon>
                    </button>

                    <button class="slider-btn next" aria-label="slide to next" data-next-btn>
                        <ion-icon name="chevron-forward"></ion-icon>
                    </button>

                    <a href="#" class="hero-btn has-after">
                        <img src="./externe/images/hero-icon.png" width="48" height="48" alt="booking icon">

                        <span class="label-2 text-center span">Réserver une Table</span>
                    </a>

                </section>
                <!-- ========================- #NOS TABLES EIIIINNNN======================================-->

                <section class="section about text-center" aria-labelledby="about-label" id="plan">
                    <div class="contenu">

                        <div class="about-content">

                            <p class="label-2 section-subtitle" id="about-label">
                                Plan de la restauration </p>

                            <h2 class="headline-1 section-title">Explorer Le Bon Coin</h2>

                            <p class="section-text">
                                Découvrez notre plan des tables et réservez la vôtre pour une expérience culinaire
                                unique.</br>(tsisy inspiraka mintsy za ty)
                            </p>

                            <div class="contact">Réserver par appel</div>

                            <a href="tel:+261 022 00 111 00" class="body-1 contact-number hover-underline">
                                +261 022 00 111 00</a>

                            </br>
                            <div class="contact">Réserver en Ligne, cliquez en bas pour réserver votre table et
                                profiter d'un moment mémorable.</div>
                            <a href="#reserver" class="btn btn-primary">
                                <span class="text partieExterne">Réserver une table</span>

                                <span class="text partieInterne" aria-hidden="true">Réserver une table</span>
                            </a>


                        </div>

                        <figure class="about-banner">

                            <img src="./externe/images/Floor plan 2D rendering restaurant - Alberto Talens Fernández.jpg"
                                width="570" height="570">
                        </figure>


                    </div>
                </section>

                <!--======================= - #Description des tables=====================================-->
                <section class="section service bg-black-10 text-center" aria-label="service" id="Nostables">
                    <div class="contenu">

                        <p class="section-subtitle label-2">Description des Tables </p>

                        <h2 class="headline-1 section-title">Nos tables</h2>

                        <p class="section-text">
                            Découvrez notre sélection de tables et réservez celle qui vous convient.Vue Panoramique :
                            profitez d'une
                            vue imprenable. Coin Intime : Moments tranquilles et romantiques. Ambiance Conviviale :
                            Parfait pour famille et amis. Proche du Bar : Accès facile aux boissons. Dîner en Terrasse :
                            Repas en plein air avec vue. Table VIP : Expérience exclusive et personnalisée. Centre de la
                            Salle : Idéal pour les groupes.
                        </p>

                        <ul class="afficher-table">
                            <li>
                                <div class="tables">

                                    <a href="#" class="has-before">
                                        <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                                            <img src="./externe/images/normal.jpg" width="285" height="336"
                                                loading="lazy" alt="Table Standard" class="img-cover">
                                        </figure>
                                    </a>
                                    <div class="descrptionTables">
                                        <h3 class="title-4 card-title">
                                            <a href="#">Table à 4</a>
                                        </h3>
                                        <a href="#" class="btn-text hover-underline label-2">Voir plus</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="tables">
                                    <a href="#" class="has-before">
                                        <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                                            <img src="./externe/images/Lugares fondo de pantalla.jpg" width="285"
                                                height="336" loading="lazy" alt="VIP" class="img-cover">
                                        </figure>
                                    </a>

                                    <div class="descrptionTables">

                                        <h3 class="title-4 card-title">
                                            <a href="#">Table VIP</a>
                                        </h3>

                                        <a href="#" class="btn-text hover-underline label-2">Voir plus</a>
                                    </div>
                                </div>
                            </li>

                            <li>
                                <div class="tables">

                                    <a href="#" class="has-before">
                                        <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                                            <img src="./externe/images/0b7eb591-3277-46ec-af29-9e5a370c3d1b.jpg"
                                                width="285" height="336" loading="lazy" alt="Standart"
                                                class="img-cover">
                                        </figure>
                                    </a>

                                    <div class="descrptionTables">

                                        <h3 class="title-4 card-title">
                                            <a href="#">Table Standart</a>
                                        </h3>

                                        <a href="#" class="btn-text hover-underline label-2">Voir plus</a>
                                    </div>


                                </div>
                            </li>

                        </ul>

                    </div>
                </section>

                <!--============================ - #RESERVATION============================================-->

                <section class="reservation" id="reserverUneTable">
                    <div class="contenu">
                        <a href="#inscription"></a>
                        <div class="form reservation-form bg-black-10">

                            <form action="./Model/reservation.php" method="post" class="partie-gauche">

                                <h2 class="headline-1 text-center">Réservez en ligne</h2>

                                <p class="form-text text-center">
                                    Réserver par appel <a href="tel:+261 022 00 111 00" class="link">+261 022 00 111
                                        00</a>
                                    ou remplissez le formulaire de commande
                                </p>

                                <div class="input-wrapper">
                                    <input type="number" name="numeroBancaire" placeholder="Numéro Bancaire" autocomplete="off"
                                        class="input-information">

                                    <input type="number" name="montant" placeholder="Montant" autocomplete="off"
                                        class="input-information">
                                </div>

                                <div class="input-wrapper">

                                    <div class="icon-wrapper">
                                        <ion-icon name="calendar-clear-outline" aria-hidden="true"></ion-icon>

                                        <input type="date" name="dateReservation" class="input-information">

                                        <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
                                    </div>

                                    <div class="icon-wrapper">
                                        <ion-icon name="calendar-clear-outline" aria-hidden="true"></ion-icon>

                                        <input type="number" name="mdp"placeholder="Mot de passe" class="input-information">

                                        <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
                                    </div>

                                    <div class="icon-wrapper">
                                        <ion-icon name="time-outline" aria-hidden="true"></ion-icon>
                                        <select name="heureReservation" class="input-information">
                                            <option name="heureReservation"value="08h:00">08h:00</option>
                                            <option name="heureReservation"value="09h:00">09h:00</option>
                                            <option name="heureReservation"value="10h:00">10h:00</option>
                                            <option name="heureReservation"value="11h:00">11h:00</option>
                                            <option name="heureReservation"value="12h:00">12h:00</option>
                                            <option name="heureReservation"value="13h:00">13h:00</option>
                                            <option name="heureReservation"value="14h:00">14h:00</option>
                                            <option name="heureReservation"value="15h:00">15h:00</option>
                                            <option name="heureReservation"value="16h:00">16h:00</option>
                                            <option name="heureReservation"value="17h:00">17h:00</option>
                                            <option name="heureReservation"value="18h:00">18h:00</option>
                                            <option name="heureReservation"value="19h:00">19h:00</option>
                                            <option name="heureReservation"value="20h:00">20h:00</option>
                                            <option name="heureReservation"value="21h:00">21h:00</option>
                                            <option name="heureReservation"value="22h:00">22h:00</option>
                                        </select>
                                        <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
                                    </div>
                                </div>
                                <div class="input-wrapper">
                                    <input type="number" name="idTable" placeholder="Numéro de table" autocomplete="off" class="input-information">

                                    <input type="text" name="nomClient" placeholder="Votre nom" autocomplete="off" class="input-information" >
                                </div>

                                <textarea type ="text" name="messageC" placeholder="Message" autocomplete="off"
                                    class="input-information"></textarea>

                                <button type="submit" name="reservation" class="btn btn-secondary">
                                    <span class="text partieExterne">Réservez une table</span>

                                    <span class="text partieInterne" aria-hidden="true">Réservez une table</span>
                                </button>

                            </form>

                            <div class="partie-droite text-center"
                                style="background-image: url('./externe/images/form-pattern.png')">

                                <h2 class="headline-1 text-center">Contactez Nous</h2>

                                <p class="contact">Réservez par appel </p>

                                <a href="tel:+261 022 00 111 00" class="body-1 contact-number hover-underline">+261 022
                                    00 111 <i class='bx bxs-phone bx-tada bx-rotate-90' style='color:#d8c095'></i></a>

                                <div class="separatorLosange"></div>

                                <p class="contact">Localisation</p>

                                <address class="body-4">
                                    Restaurant Le Bon Coin, Tahity Kely, <br>
                                    Toamasina 501, Madagascar
                                </address>

                                <p class="contact">Heure d'ouverture</p>

                                <p class="body-4">
                                    08h:00 - 22h:00 <br>
                                    Ouvert du Lundi au Dimanche
                                </p>

                            </div>

                        </div>

                    </div>
                </section>

                <!-- - ***************************************# PIEDS DE PAGE ***FOOTER******************************************************-->
                <footer class="footer section has-bg-image text-center" style="background-color:var(--smoky-black-2) "
                    id="contact">
                    <div class="contenu">

                        <div class="footer-enhaut afficher-table">

                            <div class=" contenu-footer has-before has-after">

                                <a href="#" class="logo">
                                    <img src="./externe/images/ScreenLEBONCOIN-removebg-preview.png" width="400"
                                        height="50" loading="" alt="">
                                </a>

                                <address class="body-4">
                                    Restaurant Le Bon Coin, Tahity Kely, <br>
                                    Toamasina 501, Madagascar
                                </address>

                                <a href="mailto:LeBonCoin@restaurant.com"
                                    class="body-4 contact-link">LeBonCoin@restaurant.com</a>

                                <a href="tel:+261 022 00 111 00" class="body-4 contact-link">Réserver par appel : +261
                                    022 00 111 00</a>
                                <p class="body-4">
                                    Heure d'ouverture : 08h:00 - 22h:00
                                </p>

                                <div class="wrapper">
                                    <div class="separatorLosange"></div>
                                    <div class="separatorLosange"></div>
                                    <div class="separatorLosange"></div>
                                </div>

                                <p class="title-1">Recevez des nouvelles et des offres</p>

                                <p class="contact body-4">
                                    <a href="#inscription"> <span class="span">inscrivez-vous et obtenez 25 % de
                                            réduction.</span> <br>
                                        <span class="span  contact-number "><i
                                                class='bx bxs-chevrons-right bx-fade-left' style='color:#ece5e5'>
                                            </i>Pour s'inscrire cliquez ici !<i
                                                class='bx bxs-chevrons-left bx-fade-right'
                                                style='color:#ece5e5'></i></span></a>
                                </p>

                                <!---- <form action="" class="input-wrapper">
                                    <div class="icon-wrapper">
                                        <ion-icon name="mail-outline" aria-hidden="true"></ion-icon>

                                        <input type="email" name="adresse_email" placeholder="Votre email"
                                            autocomplete="off" class="input-information">
                                    </div>
                                    à modifier encore cette partie,la partie votre email
                                    <button type="submit" class="btn btn-secondary">
                                        <span class="text partieExterne">S'inscrire</span>

                                        <span class="text partieInterne" aria-hidden="true">S'inscrire</span>
                                    </button>-->

                                </form>


                            </div>
                            <!---->
                            <ul class="footer-liste">

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Accueil</a>
                                </li>

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Plan</a>
                                </li>

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Nos tables</a>
                                </li>

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Contact</a>
                                </li>
                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Inscription</a>
                                </li>

                            </ul>

                            <ul class="footer-liste">

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Facebook</a>
                                </li>

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Instagram</a>
                                </li>

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">Twitter</a>
                                </li>

                                <li>
                                    <a href="#" class="label-2 footer-link hover-underline">YouTube</a>
                                </li>

                            </ul>

                        </div>
                    </div>
                </footer>
                <!--============================ - #INSCRIPTION============================================-->

                <section class="reservation" id="inscription">
                    <div class="contenu">
                        <a href="#reserverUneTable"></a>
                        <div class="form reservation-form bg-black-10">

                            <form action="./Model/inscription.php" method="post" class="partie-gauche"
                                style="background-image: url('./externe/images/form-pattern.png')">

                                <h2 class="headline-1 text-center"> INSCRIPTION </h2>

                                <p class="form-text text-center">
                                    Inscrivez vous et bénéficiez d'une <a class="link">réduction de 25%
                                    </a>
                                </p>

                                <div class="input-wrapper">

                                    <input type="text" name="nomClient" placeholder="Votre nom" autocomplete="off"
                                        class="input-information" required>

                                    <input type="text" name="prenomClient" placeholder="Votre prénom" autocomplete="off"
                                        class="input-information" required>
                                </div>
                                
                                <div class="input-wrapper1">
                                    <i class='bx bx-at bx-tada' style='color:#fbfaf6'></i>
                                    <input type="text" name="statut" placeholder="Statut" autocomplete="off"
                                        class="input-information" required>

                                </div>

                                <div class="input-wrapper1">
                                    <i class='bx bxs-phone bx-flip-horizontal bx-tada' style='color:#fbfaf6'></i>
                                    <input type="number" name="telephoneClient" placeholder="numéro de téléphone" autocomplete="off"
                                        class="input-information" required>

                                </div>

                                <div class="input-wrapper1">
                                    <i class='bx bx-at bx-tada' style='color:#fbfaf6'></i>
                                    <input type="text" name="email" placeholder=" Email" autocomplete="off"
                                        class="input-information" required>

                                </div>

                                <button type="submit" name="inscription" class="btn btn-secondary">
                                    <span class="text partieExterne">S'inscrire</span>

                                    <span class="text partieInterne" aria-hidden="true">S'inscrire</span>
                                </button>

                            </form>

                            <div class="partie-droite text-center">

                                <a href="#" class="logo">
                                    <img src="./externe/images/ScreenLEBONCOIN-removebg-preview.png" width="300"
                                        height="50" loading="" alt="">
                                </a>

                                <p class="body-1">Bienvenue! <i class='bx bxs-happy-beaming bx-tada bx-rotate-90'
                                        style='color:#d8c095'></i></p>
                                <address class="body-4"> Créez votre compte en quelques étapes simples.</address>

                                <div class="separatorLosange"></div>


                            </div>
                        </div>
                    </div>
                </section>
                <!-- - #BOUTON VERS LE HAUT-->

                <a href="#retourEnHaut" class="retour-enHaut-btn active" aria-label="retour en haut"
                    data-retour-enHaut-btn>
                    <ion-icon name="chevron-up" aria-hidden="true"></ion-icon>
                </a>
                <style>
                    .input-wrapper1 {
                        position: relative;
                        display: inline-block;
                        width: 100%;
                    }

                    .input-wrapper1 i {
                        position: absolute;
                        left: 10px;
                        /* Ajustez selon la marge souhaitée */
                        top: 27%;
                        transform: translateY(-50%);
                        color: #fbfaf6;
                    }

                    .input-information {
                        padding-left: 35px;
                        /* Ajustez selon la taille de l'icône et la marge souhaitée */
                        width: 100%;
                        box-sizing: border-box;
                    }
                </style>

                <script src="./externe/js/script.js"></script>

                <!-- - ionicon link-->
                <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
                <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    </body>

</html>