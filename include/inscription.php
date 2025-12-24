<?php
    require_once("./script/enTeteInscription.php");
?>

<div class="page-connexion">
    <h1>Inscription</h1>
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>?p=inscription">
        <label for="loginInscription">Login*&nbsp;:</label>
        <input type="text" name="loginInscription" id="loginInscription" placeholder="Saisissez votre login" required="required" <?php if (isset($loginInscription)) echo htmlspecialchars($loginInscription); ?>"/>

        <label for="passwordInscription">Mot de passe*&nbsp;:</label>
        <input type="password" name="passwordInscription" id="passwordInscription" placeholder="Saisissez votre mot de passe" required="required"/>

        <label for="nom">Nom&nbsp;:</label>
        <input type="text" name="nom" id="nom" value="<?php if (isset($nom)) echo htmlspecialchars($nom); ?>"/>

        <label for="prenom">Prenom&nbsp;:</label>
        <input type="text" name="prenom" id="prenom" value="<?php if (isset($prenom)) echo htmlspecialchars($prenom); ?>"/>

        <p>Sexe&nbsp;:</p>
        <input type="radio" name="sexe" id="H"  value="H" <?php if (isset($sexe) && $sexe=="H") echo 'checked="checked"'; ?>/> <label for="H">H</label>
        <input type="radio" name="sexe" id="F" value="F" <?php if (isset($sexe) && $sexe=="F") echo 'checked="checked"'; ?>/> <label for="F">F</label>

        <label for="date">Date de naissance&nbsp;:</label>
        <input type="date" name="date" id="date" value="<?php if (isset($date)) {echo htmlspecialchars($date);} ?>"/>

        <input type="submit" name="submitInscription" value="Inscription"/>
    </form>

    <?php
        if (isset($erreurs) && count($erreurs) > 0){ //Si jamais il y a des erreurs, on les affiche sous la forme d'une liste
            echo "<ul>";
            foreach ($erreurs as $e) {
                echo "<li>$e</li>";
            }
            echo "</ul>";
        }
    ?>

    <p>*&nbsp;Champs&nbsp;obligatoires</p>

    <a href="index.php">Retour à l'accueil</a>
</div>