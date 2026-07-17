<?php partial('head', ['title' => 'Aide et soutien', 'page' => 'soutien']) ?>

<section class="contact">
    <article class="contact__soutien">
        <h1 class="contact__title">Aide et Soutien</h1>
        <p class="contact__text">
            Nos clients sont très importants pour nous et nous voulons nous assurer que vous avez tout ce dont vous avez besoin.
            En savoir plus sur les politiques de notre magasin et les informations de commande ci-dessous.
            Si vous ne trouvez pas ce que vous cherchez ou si vous avez besoin d'une assistance immédiate,
            veuillez nous contacter par téléphone ou par courriel, et nous nous ferons un plaisir de vous aider!
        </p>
    </article>

    <article class="contact__politiques">
        <header class="politiques__header">
            <h2 class="politiques__title">Information sur les politiques</h2>
        </header>

            <details class="politiques__item">
            <summary class="politiques__question">Quelle est votre zone de livraison ?</summary>
            <p class="politiques__reponse">
                Notre boutique dessert localement les villes suivantes et les environs : Dorval, Pierrefonds, Baie D'Urfe, Kirkland, Pointe-Claire
            </p>
        </details>
    </article>

    <article class="contact__informations">
        <header class="informations__header">
            <h2 class="informations__title">Informations de commandes</h2>
        </header>
        
        <details class="informations__item">
            <summary class="informations__question">J’ai reçu des fleurs endommagées. Que puis-je faire ?</summary>
            <p class="informations__reponse">
                Contactez-nous immédiatement avec une photo du produit endommagé. Nous vous proposerons un remplacement ou un remboursement.
            </p>
        </details>
        <hr>
        <details class="informations__item">
              <summary class="informations__question">Et si les fleurs que j’ai choisies ne sont pas disponibles ?</summary>
            <p class="informations__reponse">
                 Nous remplacerons les fleurs par une alternative similaire en couleur et en style, de valeur égale ou supérieure.
            </p>
        </details>
    </article>
</section>

<section class="contact__formulaire">
    <h2 class="formulaire__titre">Contactez-nous</h2>

    <form class="formulaire" action="#" method="post">
        <div class="formulaire__champ">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required>
        </div>

        <div class="formulaire__champ">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
        </div>

        <div class="formulaire__champ">
            <label for="telephone">Téléphone :</label>
            <input type="tel" id="telephone" name="telephone" required>
        </div>

        <div class="formulaire__champ">
            <label for="courriel">Courriel :</label>
            <input type="email" id="courriel" name="courriel" required>
        </div>

       <div class="formulaire__champ">
    <label for="sujet">Sujet :</label>
    <textarea id="sujet" name="sujet" rows="5"></textarea>
</div>
        <button type="submit" class="formulaire__button">Envoyer</button>
    </form>
</section>

<?php partial('footer') ?>