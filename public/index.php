<?php partial('head', ['title' => 'Occasions', 'page' => 'occasions']) ?>

<section class="page__occasion">
<div class="cote__gauche">
    <h1 class="occasion__title">Par occasion</h1>
    <aside class="category">
        <p class="category__title">Magasiner par :</p>
            <a href="#">Remerciement</a>
            <a href="#">Rétablissement</a>
            <a href="#">Romantisme</a>
            <a href="#">Faites sourire quelqu’un</a>
            <a href="#">Accouchement</a>
            <a href="#">Anniversaire</a>
            <a href="#">Mariage</a>
            <a href="#">Bals des finissants</a>
            <a href="#">Condoléances</a>

    </aside>
</div>
<div class="cote__droit">
    <div class="remerciement">
        <p>Fleurs de remerciement</p>
        <img src="assets/img/offre-du-jour.png" alt="Offre du jour">
        <a href="/product/"><img src="assets/img/fleurs-sourire.png" alt="Fleurs jaune"></a>
        <img src="assets/img/fleurs-mauve.png" alt="Fleurs mauve">
        <button class="remerciement__button">Montrer tout</button>
    </div>
    <hr class="ligne__occasions">
    <div class="amour">
        <p>Fleurs amours et romance</p>
        <img src="assets/img/offre-du-jour.png" alt="Offre du jour">
        <img src="assets/img/fleurs-rouge.png" alt="Fleurs rouge et blanche">
        <img src="assets/img//fleurs-rose.png" alt="Fleurs rose">
        <button class="amour__button">Montrer tout</button>
    </div>
    <hr class="ligne__occasions">
    <div class="populaires">
        <p>Occasions populaires</p>
        <button class="valentin__button">St-Valentin</button>
        <button class="mere__button">Fête des mères</button>
        <button class="anniv__button">Anniversaire</button>
    </div>
</div>
</section>
<?php partial('footer') ?>
