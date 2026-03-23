<nav>
    <header>
        <a href="/" class="h1 text-decoration-none fs-3" style="color: #004B93">
            Gestion Stagiaires
        </a>
    </header>

    <?php if (get('user')) : ?>
        <div class="items">
            <div><?= get('user')['last_visit'] ?? '' ?></div>
            <form action="/logout" method="POST">
                <custom-button type="submit" data-variant="normal">Se Déconnecter</custom-button>
            </form>
        </div>
    <?php endif ?>
</nav>
<main>