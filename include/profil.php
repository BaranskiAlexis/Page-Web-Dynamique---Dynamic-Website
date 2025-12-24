<?php
    require_once("./script/enTeteProfil.php");
?>

<div class="page-connexion">
    <h1>Mon profil</h1>

    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>?p=profil">
        <p>Login&nbsp;: <strong><?php echo htmlspecialchars($json[$_SESSION['user']]['login']); ?></strong><br>(Le login ne peut pas être modifié)</p>

        <label for="nom">Nom&nbsp;:</label>
        <input type="text" name="nom" id="nom" value="<?php echo htmlspecialchars($json[$_SESSION['user']]['nom']); ?>"/>

        <label for="prenom">Prenom&nbsp;:</label>
        <input type="text" name="prenom" id="prenom" value="<?php echo htmlspecialchars($json[$_SESSION['user']]['prenom']); ?>"/>

        <p>Sexe&nbsp;:</p>
        <input type="radio" name="sexe" id="H" value="H" <?php if ($json[$_SESSION['user']]['sexe'] == "H") echo 'checked="checked"'; ?>/> <label for="H">H</label>
        <input type="radio" name="sexe" id="F" value="F" <?php if ($json[$_SESSION['user']]['sexe'] == "F") echo 'checked="checked"'; ?>/> <label for="F">F</label>

        <label for="date">Date de naissance&nbsp;:</label>
        <input type="date" name="date" id="date" value="<?php echo htmlspecialchars($json[$_SESSION['user']]['dateNaissance']); ?>"/>

        <input type="submit" name="submitInscription" value="Changer les informations"/>
    </form>

    <?php
        if (isset($erreurs) && count($erreurs) > 0)  { //Si jamais il y a des erreurs, on les affiche sous la forme d'une liste
            echo "<ul>";
            foreach ($erreurs as $e) {
                echo "<li>$e</li>";
            }
            echo "</ul>";
        }
        elseif (isset($erreurs) && count($erreurs) == 0)  {
            echo "<p>Informations mises à jour</p>";
        }
    ?>

    <a href="index.php">Retour à l'accueil</a>
</div>