<section class="compte-page compte-public">
    <section class="profil-card profil-card-public" aria-label="Profil public d'Alexlecture">
        <div class="profil-contenu">
            <img class="profil-photo" src="img/livre/proprietaire.jpg" alt="">
            <div class="profil-separateur"></div>
            <div class="profil-identite">
                <h1>Alexlecture</h1>
                <p>Membre depuis 1 an</p>
                <span class="profil-type">BIBLIOTHEQUE</span>
                <span class="profil-livres"><span class="profil-livres-icone" aria-hidden="true"></span><span>4 livres</span></span>
            </div>
        </div>
        <button class="bouton profil-bouton" type="button">Écrire un message</button>
    </section>

    <section class="compte-livres" aria-label="Livres d'Alexlecture">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <article class="livre-carte livre-carte-public">
                <div class="livre-carte-entete">
                    <img src="img/cover4.jpg" alt="Couverture de The Kinfolk Table">
                    <div>
                        <h2>The Kinkfolk Table</h2>
                        <p>Nathan Williams</p>
                    </div>
                </div>
                <p class="livre-carte-description">J'ai récemment plongé dans les pages de 'The Kinfolk Table' et j'ai été enchanté par cette œuv...</p>
            </article>
        <?php endfor; ?>
    </section>
</section>
