<section class="compte-page mon-compte">
    <h1 class="compte-titre">Mon compte</h1>

    <section class="profil-card profil-card-compte" aria-label="Profil de nathalire">
        <div class="profil-contenu">
            <img class="profil-photo" src="img/livre/proprietaire.jpg" alt="">
            <a class="profil-modifier" href="#">modifier</a>
            <div class="profil-separateur"></div>
            <div class="profil-identite">
                <h2>nathalire</h2>
                <p>Membre depuis 1 an</p>
                <span class="profil-type">BIBLIOTHEQUE</span>
                <span class="profil-livres"><span class="profil-livres-icone" aria-hidden="true"></span><span>4 livres</span></span>
            </div>
        </div>
    </section>

    <section class="infos-compte" aria-labelledby="infos-titre">
        <h2 id="infos-titre">Vos informations personnelles</h2>
        <form>
            <label>Adresse email
                <input type="email" value="nathalie@mail.com">
            </label>
            <label>Mot de passe
                <input type="password" value="motdepasse">
            </label>
            <label>Pseudo
                <input type="text" value="nathalire">
            </label>
            <button class="bouton infos-bouton" type="button">Enregistrer</button>
        </form>
    </section>

    <section class="compte-livres" aria-label="Mes livres">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <article class="livre-carte livre-carte-compte">
                <div class="livre-carte-entete">
                    <img src="img/cover4.jpg" alt="Couverture de The Kinfolk Table">
                    <div>
                        <h2>The Kinkfolk Table</h2>
                        <p>Nathan Williams</p>
                        <span class="livre-disponibilite <?= $i % 2 === 0 ? '' : 'livre-disponibilite-indisponible' ?>"><?= $i % 2 === 0 ? 'disponible' : 'non dispo.' ?></span>
                    </div>
                </div>
                <p class="livre-carte-description">J'ai récemment plongé dans les pages de 'The Kinfolk Table' et j'ai été enchanté par cette œuv...</p>
                <div class="livre-actions"><a href="?route=edition-livre">Éditer</a><a href="#">Supprimer</a></div>
            </article>
        <?php endfor; ?>
    </section>
</section>
