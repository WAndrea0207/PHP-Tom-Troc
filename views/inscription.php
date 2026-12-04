<section class="authentification">
    <h1>Inscription</h1>

    <form class="authentification-form" method="post">
        <div class="authentification-champ">
            <label for="pseudo">Pseudo</label>
            <input id="pseudo" name="pseudo" type="text" autocomplete="username">
        </div>
        <div class="authentification-champ">
            <label for="email">Adresse email</label>
            <input id="email" name="email" type="email" autocomplete="email">
        </div>
        <div class="authentification-champ">
            <label for="mot-de-passe">Mot de passe</label>
            <input id="mot-de-passe" name="mot-de-passe" type="password" autocomplete="new-password">
        </div>
        <button class="bouton authentification-bouton" type="button">S’inscrire</button>
    </form>

    <p class="authentification-lien">Déjà inscrit ? <a class="authentification-lien-souligne" href="?route=connexion">Connectez-vous</a></p>
</section>

<div class="authentification-photo">
    <img src="img/authentification.jpg" alt="">
</div>
