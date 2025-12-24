<?php
    require_once("script/enTeteAccueil.php");
?>


<div class="accueil">
    <?php if (isset($_POST['recherche'])): //Si nous traitons de la recherche alors ?>
        <aside>
            <h2>Résultats de la requête</h2>
            <?php if (isset($resultatsRecherche['erreur'])): //S'il y a des erreurs, on les affiches ?>
                <p ><?php echo $resultatsRecherche['erreur']; ?></p>

            <?php elseif (isset($resultatsRecherche['erreur_globale'])): ?>
                <p><?php echo $resultatsRecherche['erreur_globale']; ?></p>

            <?php else: ?>
                <?php if (!empty($resultatsRecherche['souhaites'])): //Sinon, on affiche la liste d'aliment souhaité ?>
                    <h2>Aliments souhaités&nbsp;:</h2>
                    <ul>
                        <?php foreach($resultatsRecherche['souhaites'] as $aliment): ?>
                            <li><?php echo $aliment; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($resultatsRecherche['non_souhaites'])): //Ainsi que la liste d'aliment non souhaité ?>
                    <h2>Aliments non souhaités&nbsp;:</h2>
                    <ul>
                        <?php foreach($resultatsRecherche['non_souhaites'] as $aliment): ?>
                            <li><?php echo $aliment; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($resultatsRecherche['inconnus'])): //Et les aliments qui ne sont pas reconnus ?>
                    <p>Éléments non reconnus&nbsp;: <?php echo implode(", ", $resultatsRecherche['inconnus']); ?></p>
                <?php endif; ?>
            <?php endif; ?>
        </aside>

    <?php else: ?>
    <?php if($_SESSION['navigation']): //Sinon, si nous sommes dans la navigation avec le fil d'Ariane?>
        <aside>
            <div>
                <h2>Aliment courant</h2>
                <?php
                foreach ($_SESSION['ariane'] as $etape) { //Alors, on affiche l'ensemble du fil sous la forme de liens
                    echo "<a href='index.php?aliment=" . urlencode($etape) . "'>$etape</a> / ";
                }
                ?>
                <hr>
            </div>
            <div>
                <h2>Sous-catégories&nbsp;:</h2>
                <?php if (empty($sousCategories)): //Si on atteint une feuille, on le précise?>
                    <em>Aucune (Feuille)</em>
                <?php else: //Sinon, on fait la liste des noeuds suivants sous forme de liens?>
                    <ul>
                        <?php foreach ($sousCategories as $sousCat): ?>
                            <li>
                                <a href="index.php?aliment=<?php echo urlencode($sousCat); ?>">
                                    <?php echo $sousCat; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </aside>
    <?php endif; ?>
    <?php endif; ?>

    <div>
        <h1>Liste des cocktails (<strong><?php echo count($recettesAffichees); ?></strong>)</h1>
            <?php foreach ($recettesAffichees as $recette) { //On affiche la liste des cocktails qui ont été retenus en fonction du critère émis ?>
                <figure>
                    <figcaption><?php echo $recette['titre']?></figcaption>
                    <?php if (isset($recette['score'])) { ?>
                        <p><strong>Score&nbsp;: <?php echo number_format($recette['score'], 1); //On affiche son score dans le cadre de la recherche ?>%</strong></p>
                    <?php } if (isset($_SESSION['favoris'][$recette['titre']])) { //On affiche un coeur plein si la recette fait partie des favoris, sinon on affiche un coeur vide ?>
                        <img alt="Coeur Remplis" src="./Photos/images/heart-fill.svg"/>
                    <?php } else { ?>
                        <img alt="Coeur Vide" src="./Photos/images/heart.svg"/>
                    <?php } ?>

                    <img alt="Image de <?php echo $recette['titre']?>" src="<?php
                        $pictureFile = "./photos/".getNomImage($recette['titre']); //On ajoute la source de l'image par rapport à son nom, et si cette image n'existe pas, on rajoute une image par défaut
                        if (file_exists($pictureFile)) {
                            echo $pictureFile;
                        } else {
                            echo "./photos/default.jpg";
                        }
                    ?>"/>

                    <ul>
                        <?php foreach ($recette['index'] as $ingredient) { //On affiche la liste non détaillée du cocktail ?>
                            <li><?php echo $ingredient; ?></li>
                        <?php } ?>
                    </ul>
                </figure>
            <?php } ?>

        <?php if(empty($recettesAffichees)): //Si aucune recette se trouve dans les recettes à afficher, on le précise ?>
            <em>Aucun cocktail ne correspond à cet aliment ou ses sous-catégories.</em>
        <?php endif; ?>

        <?php require_once("./script/controlleurAccueil.php"); ?>
    </div>
</div>
