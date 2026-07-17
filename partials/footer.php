</main>
<footer class="footer">
    <div class="footer__infolettre">
        <p class="footer__title"> Nos offres spéciales !</p>
        <form class="footer__form" method="get" id="newsletterForm">
            <input type="text" id="newsletterInput" placeholder="Saisissez votre adresse courriel">
            <button class="footer__button">Aller</button>
        </form>
    </div>
    <div class="footer__link">
            <a class="footer__remerc" href="#">Remerciement</a>
            <a class="footer__retab" href="#">Bon rétablissement</a>
            <a class="footer__romantisme" href="#">Romantisme</a>
            <a class="footer__sourire" href="#">Faites sourire quelqu'un</a>
    </div>
    <div class="footer__icone">
        <a href="https://www.google.com/maps/dir//Inter+Flora+Design,+3557+Bd+Saint-Charles,+Kirkland,+QC+H9H+4S3/@45.4660199,-73.5604527,15z/data=!4m8!4m7!1m0!1m5!1m1!1s0x4cc93bee81ada215:0xb4b743379e59dbd2!2m2!1d-73.8623825!2d45.4574638?entry=ttu&g_ep=EgoyMDI2MDcxMi4wIKXMDSoASAFQAw%3D%3D" target="_blank"> 
        <img class="footer__image" src="/assets/img/google-logo.png" alt="icone de google"> </a>
    </div>
</footer>
<script>
document.getElementById('newsletterForm').addEventListener('submit', function(event) {
    event.preventDefault(); // empêche le rechargement

    const input = document.getElementById('newsletterInput');

    // "soumission" silencieuse
    if (input.value.trim() !== "") {
        input.value = ""; // vide l'input
    }
});
</script>
</body>
</html>
