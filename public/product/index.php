<?php partial('head', ['title' => 'Produit', 'page' => 'produit'])?>

<section class="produit">
    <div class="produit__gauche">
        <h1 class="produit__title">Boutique tout sourire avec des roses de Teleflora</h1>
        <img class="image__sourire" src="/assets/img/fleurs-sourire2.avif" alt="Fleurs sourire">
        <img class="image__livraison" src="/assets/img/icon-bas-foto.png" alt="Instruction de livraison">
    </div>
    <div class="produit__droite">
        <h2 class="produit__soustitre">Selectionnez la taille</h2>
        <div class="produit__prix">
            <p>Standard : 82,50$</p>
            <p>De luxe : 93,50$</p>
            <p>Haute gamme : 104,50$</p>
        </div>

    <h2 class="produit__soustitre">Ajoutez un petit quelque chose</h2>
    <div class="produit__peluche">
        <img src="/assets/img/peluche.png" alt="Une peluche">
        <p>Peluches</p>

        <div class="choix__taille">
            <select id="taille-peluche" name="taille-peluche" class="select__taille">
                <option value="">Sélectionner</option>
                <option value="petit">Petit - 12.99$</option>
                <option value="moyen">Moyen - 24.99$</option>
                <option value="grand">Grand - 35.99$</option>
            </select>
        </div>
    </div>

    <div class="produit__chocolat">
        <img src="/assets/img/chocolat.png" alt="Une boite de chocolat">
        <p>Boîte de chocolats</p>

        <div class="choix__taille">
            <select id="taille-chocolat" name="taille-chocolat" class="select__taille">
                <option value="">Sélectionner</option>
                <option value="petit">Petit - 12.99$</option>
                <option value="moyen">Moyen - 24.99$</option>
                <option value="grand">Grand - 35.99$</option>
            </select>
        </div>
    </div>
    <button class="ajouter__button">Ajouter au panier</button>
    </div>
</section>
<section class="produit__description">
    <h2 class="description__titre">Description</h2>

    <p class="description__texte">
        Ce bouquet est populaire pour probablement un million de raisons. Bien sûr, il y a probablement autant de raisons d'envoyer cet arrangement joyeux. Cette grosse tasse tout sourire en céramique pleine de joyeuses fleurs apportera des sourires pour les années à venir. Surtout quand elle est remplie du premier café ou cacao de la journée!
    </p>

    <p class="description__texte">
        Des roses, des rosettes branchues et des chrysanthèmes marguerite miniatures jaunes, ainsi que des chrysanthèmes marguerite miniatures blanches et des oregonias sont livrés dans la seule et unique tasse tout sourire®.
    </p>

    <p class="description__texte">
        Cette tasse en céramique charmante, l'un des contenants cadeaux de Teleflora exclusifs, est idéale pour le café du matin — et peut aussi servir de récipient pour des bonbons.
    </p>

    <ul class="description__liste">
        <li>Orientation: Unilatéral</li>
        <li>Tous les prix en CAD($)</li>
    </ul>
</section>
<section class="produit__commentaires">
    <h2 class="commentaires__titre">Vos commentaires</h2>

    <form class="commentaires__formulaire" action="#" method="post">
        <textarea class="commentaires__zone" name="commentaire" id="commentaire" placeholder="Écrivez votre commentaire ici..."></textarea>
        <button type="submit" class="commentaires__button">Envoyer</button>
    </form>
</section>

<script>
    const prixOptions = document.querySelectorAll('.produit__prix p');

    prixOptions.forEach(option => {
        option.addEventListener('click', () => {

            prixOptions.forEach(p => p.classList.remove('active'));

            option.classList.add('active');
        });
    });
</script>

<?php partial('footer') ?>