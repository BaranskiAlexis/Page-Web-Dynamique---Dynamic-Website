<?php
    unset($_SESSION['user']); //En cas de déconnexion, on retire l'utilisateur de la session
    header('Location: index.php'); //Et on le redirige vers l'accueil
    exit;
?>
