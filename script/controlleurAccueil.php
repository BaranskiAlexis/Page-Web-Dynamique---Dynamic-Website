<script>
    window.addEventListener('DOMContentLoaded', function(){ //Permet au code JS d'être appliqué une fois que la page est complètement chargé
        function getHttpObject() { //Permet de créer une requête AJAX
            let xmlhttpreq = null;
            if (window.XMLHttpRequest) {
                xmlhttpreq = new XMLHttpRequest(); //Vérifie s'il est possible de créer une requête AJAX depuis ce navigateur
            }
            else if (window.ActiveXObject) {
                xmlhttpreq = new ActiveXObject("Microsoft.XMLHTTP"); //Vérifie s'il est possible de créer une requête AJAX depuis ce navigateur
            }
            return (xmlhttpreq);
        }

        function envoyerFavAuServeur(str) { //Permet la gestion des favoris
            if (str.length !== 0) { //Si la longueur de la cible n'est pas null
                let xmlHttp = getHttpObject(); //On crée la requête
                if (xmlHttp == null) { //Si cela n'est pas possible, on prévient l'utilisateur
                    window.alert("Votre navigateur ne supporte pas HTTP Request");
                }
                else {
                    xmlHttp.open("post", "./script/traiterFav.php"); //Sinon, on envoie une requête pour traiter le cocktail selectionné au niveau des favoris
                    xmlHttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                    xmlHttp.send("favSelectionne=" + str); //En envoyant son nom via la méthode post
                }
            }
        }

        function recupererDetailCocktail(str) { //Permet de récupérer les détails d'un cocktail
            if (str.length !== 0) { //Si la longueur de la cible n'est pas null
                let xmlHttp = getHttpObject(); //On crée la requête
                if (xmlHttp == null) { //Si cela n'est pas possible, on prévient l'utilisateur
                    window.alert("Votre navigateur ne supporte pas HTTP Request");
                } else {
                    xmlHttp.open("post", "./script/getDetailCocktail.php"); //Sinon, on envoie une requête pour récupérer les détails d'un cocktail
                    xmlHttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                    xmlHttp.send("cocktailSelectionne=" + str.innerHTML); //En envoyant son nom via la méthode post
                    xmlHttp.onreadystatechange = function() {
                        if (xmlHttp.readyState === 4) { //Une fois que la requête a été correctement traité
                            eval(xmlHttp.responseText); //On récupère le résultat qui est sous la forme d'un code JS
                            str.parentElement.id = "detaille"; //On rajoute l'id "détaillé" afin de faciliter le retrait futur des détails
                            str.parentElement.getElementsByTagName("ul")[0].remove(); //On enlève la liste des ingrédients détailles
                            str.parentElement.appendChild(document.createElement("h3") ).innerHTML = "Ingrédients&nbsp;:"; //Et on rajoute la liste détaillée ainsi que la préparation
                            let listIngredient = document.createElement("ul");
                            for (let i in ingredients) {
                                listIngredient.appendChild(document.createElement("li")).innerHTML = ingredients[i];
                            }
                            str.parentElement.appendChild(listIngredient);
                            str.parentElement.appendChild(document.createElement("h3")).innerHTML = "Préparation&nbsp;:";
                            str.parentElement.appendChild(document.createElement("p")).innerHTML = preparation;
                        }
                    }
                }
            }
        }

        function retirerDetailCocktail(str) { //Permet de retirer les détails d'un cocktail
            if (str.length !== 0) {  //Si la longueur de la cible n'est pas null
                let xmlHttp = getHttpObject(); //On crée la requête
                if (xmlHttp == null) { //Si cela n'est pas possible, on prévient l'utilisateur
                    window.alert("Votre navigateur ne supporte pas HTTP Request");
                } else {
                        xmlHttp.open("post", "./script/removeDetailCocktail.php"); //Sinon, on envoie une requête pour récupérer l'ancienne liste non détaillée des ingrédients du cocktail
                    xmlHttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                    xmlHttp.send("cocktailSelectionne=" + str.innerHTML); //En envoyant son nom via la méthode post
                    xmlHttp.onreadystatechange = function () {
                        if (xmlHttp.readyState === 4) { //Une fois que la requête a été correctement traité
                            eval(xmlHttp.responseText); //On récupère le résultat qui est sous la forme d'un code JS
                            str.parentElement.removeAttribute('id'); //On retire l'id "détaille" afin de faciliter le rajout futur des détails
                            str.parentElement.getElementsByTagName("h3")[0].remove(); //On enlève les détails du cocktail
                            str.parentElement.getElementsByTagName("h3")[0].remove();
                            str.parentElement.getElementsByTagName("ul")[0].remove();
                            str.parentElement.getElementsByTagName("p")[str.parentElement.getElementsByTagName("p").length - 1].remove();
                            let listIngredient = document.createElement("ul");
                            for (let i in ingredients) { //Et on remet la liste originelle des ingrédients non détaillés
                                listIngredient.appendChild(document.createElement("li")).innerHTML = ingredients[i];
                            }
                            str.parentElement.appendChild(listIngredient);
                        }
                    }
                }
            }
        }

        let imagesHeart = document.querySelectorAll("figure img:first-of-type");
        for (let i = 0; i < imagesHeart.length; i++) {
            imagesHeart[i].addEventListener("mousedown", function(event) { //Permet, pour tous les coeurs, lorsqu'on clique dessus, de gérer les favoris
                envoyerFavAuServeur(event.target.parentElement.getElementsByTagName("figcaption")[0].innerHTML); //On envoie une requête pour gérer les favoris au niveau du serveur
                if (event.target.alt === "Coeur Remplis") { //Si le coeur était remplis, il devient vide
                    event.target.alt = "Coeur Vide";
                    event.target.src = "./photos/images/heart.svg";
                    <?php
                    if (isset($_GET['favori'])) { //Si nous sommes dans les favoris, on retire la caption associé au coeur, et si jamais il n'y a plus de figcaption, on signale qu'il n'y a plus aucun cocktail sur le page
                        ?>
                        event.target.parentElement.remove();
                        document.getElementsByTagName("h1")[0].getElementsByTagName("strong")[0].innerHTML = parseInt(document.getElementsByTagName("h1")[0].getElementsByTagName("strong")[0].innerHTML) - 1;
                        if (parseInt(document.getElementsByTagName("h1")[0].getElementsByTagName("strong")[0].innerHTML) === 0) {
                            document.getElementsByTagName("h1")[0].parentElement.insertBefore(document.createElement("em"), document.getElementsByTagName("script")[0]).innerHTML = " Aucun cocktail ne correspond à cet aliment ou ses sous-catégories.";
                        }
                    <?php
                    }
                    ?>
                }
                else { //Sinon, le coeur devient remplis
                    event.target.alt = "Coeur Remplis";
                    event.target.src = "./photos/images/heart-fill.svg";
                }
            });
        }

        let figcaptions = document.getElementsByTagName("figcaption");
        for (let i = 0; i < figcaptions.length; i++) {
            figcaptions[i].addEventListener("click", function (event) { //Permet, pour tous les figcaptions, de rajouter ou enlever les détails lorsqu'on clique dessus
                if (event.target.parentElement.id === "") { //S'il n'y a pas d'id au niveau de la caption lié à la figcaption cliquée, alors on rajoute les détails
                    recupererDetailCocktail(event.target);
                }
                else {
                    retirerDetailCocktail(event.target); //Sinon, on les retire
                }
            });
        }
    });
</script>
