<section class="authentification">
    <h1>Connexion</h1>

    <form class="authentification-form" method="post" action="?route=connexion">
        <?php if (!empty($erreur)): ?>
            <p class="authentification-erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <div class="authentification-champ">
            <label for="email">Adresse email</label>
            <input id="email" name="email" type="email" autocomplete="email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="authentification-champ">
            <label for="mot-de-passe">Mot de passe</label>
            <input id="mot-de-passe" name="mot-de-passe" type="password" autocomplete="current-password">
        </div>
        <button class="bouton authentification-bouton" type="submit">Se connecter</button>
    </form>

    <p class="authentification-lien">Pas de compte ? <a href="?route=inscription">Inscrivez-vous</a></p>
</section>

<div class="authentification-photo">
    <img src="img/authentification.jpg" alt="">
</div>
