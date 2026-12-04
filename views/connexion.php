<section class="authentification">
    <h1>Connexion</h1>

    <form class="authentification-form" method="post">
        <div class="authentification-champ">
            <label for="email">Adresse email</label>
            <input id="email" name="email" type="email" autocomplete="email">
        </div>
        <div class="authentification-champ">
            <label for="mot-de-passe">Mot de passe</label>
            <input id="mot-de-passe" name="mot-de-passe" type="password" autocomplete="current-password">
        </div>
        <button class="bouton authentification-bouton" type="button">Se connecter</button>
    </form>

    <p class="authentification-lien">Pas de compte ? <a href="?route=inscription">Inscrivez-vous</a></p>
</section>

<div class="authentification-photo">
    <img src="img/authentification.jpg" alt="">
</div>
