<?php
    include_once("./script/enTeteIndex.php");
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>Cocktails</title>
        <link rel="icon" type="image/x-icon" href="photos/images/favicon.ico"/>
        <link rel="stylesheet" href="./style/stylesheet.css" type="text/css" media="screen"/>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <meta name="author" content="Legrand Thomas, Nefnaf Nadir, Baranski Alexis"/>
    </head>

    <body>
    <header>
            <div>
                <a href="./index.php?p=accueil&navigation=navigation">Navigation</a>
                <a href="./index.php?p=accueil&favori=favori">Recettes Favoris</a>
            </div>
            <div>
                <form action="index.php?p=accueil" method="post">
                    <label for="recherche">Recherche&nbsp;:</label>
                    <input type="text" name="recherche" id="recherche" required="required" placeholder="Saississez une recherche" title="+ (ou rien) pour un aliment souhaité, - pour un aliment non souhaité, &quot;&quot; pour un aliment composé de plusieurs mots."/>
                    <input type="submit" name="submitRecherche" value=""/>
                </form>
            </div>
            <div>
                <?php
                    if (isset($_SESSION['user'])) { //Si l'utilisateur est connecté, alors on affiche un bouton pour accéder à son profil ainsi que pour se déconnecter
                        ?>
                        <p><strong><?php echo $_SESSION['user'];?></strong></p>
                        <a href="index.php?p=profil">Profil</a>
                        <a href="index.php?p=deconnexion">Se déconnecter</a>
                        <?php
                    }
                    else { //Sinon, on affiche un formulaire pour qu'il puisse se connecter
                        ?>
                        <form action="#" method="post">
                            <input type="text" name="login" id="login" required="required" placeholder="Login" title="Seulement des chiffres, minuscules et majuscules non accentués"/>
                            <input type="password" name="password" id="password" placeholder="Mot de passe" required="required"/>
                            <input type="submit" name="submit" value="Connexion"/>
                            <a href="index.php?p=inscription">Inscription</a>
                        </form>
                        <?php
                    }
                ?>
            </div>
    </header>
    <main>
        <?php
            $file = "./include/".$_GET['p'].".php"; //On récupère le fichier nommé par la variable p
            if (file_exists($file)) { //Si ce fichier existe, on l'inclut à la page
                include($file);
            }
            else { //Sinon, on affiche une erreur
                ?>
                <p><strong>Erreur 404&nbsp;:</strong> Fichier introuvable</p>
                <?php
            }
        ?>
    </main>
    </body>
</html>