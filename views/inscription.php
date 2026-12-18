<section class="authentification">
    <h1>Inscription</h1>

    <form class="authentification-form" method="post" action="?route=inscription">
        <?php if (!empty($erreur)): ?>
            <p class="authentification-erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <div class="authentification-champ">
            <label for="pseudo">Pseudo</label>
            <input id="pseudo" name="pseudo" type="text" autocomplete="username" value="<?= htmlspecialchars($pseudo ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="authentification-champ">
            <label for="email">Adresse email</label>
            <input id="email" name="email" type="email" autocomplete="email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="authentification-champ">
            <label for="mot-de-passe">Mot de passe</label>
            <input id="mot-de-passe" name="mot-de-passe" type="password" autocomplete="new-password">
        </div>
        <button class="bouton authentification-bouton" type="submit">S'inscrire</button>
    </form>

    <p class="authentification-lien">Déjà inscrit ? <a class="authentification-lien-souligne" href="?route=connexion">Connectez-vous</a></p>
</section>

<div class="authentification-photo">
    <img src="img/authentification.jpg" alt="">
</div>
