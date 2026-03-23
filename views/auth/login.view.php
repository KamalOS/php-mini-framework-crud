<?php require_once base_path('views/partials/head.view.php') ?>
<?php require_once base_path('views/partials/nav.view.php') ?>

<!-- Content Here -->
<div class="form-signin w-100 m-auto">
    <form action="/login" method="POST">
        <h1 class="h3 mb-5 fw-normal">Connectez-vous</h1>

        <!-- General Feedback -->
        <?php if (!empty(get('errors')['general'])) : ?>
            <div class="alert alert-danger notification" role="alert">
                <?= get('errors')['general'] ?? '' ?>
            </div>
        <?php endif ?>

        <div class="form-floating">
            <input type="username" name="username" class="form-control" id="floatingInput" placeholder="name@example.com" value="<?= old('username') ?>">
            <label for="floatingInput">Username</label>
        </div>

        <div class="form-floating">
            <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password">
            <label for="floatingPassword">Mot de passe</label>
        </div>

        <button class="btn btn-primary w-100 py-2" type="submit">Connecter</button>
    </form>
</div>

<?php require_once base_path('views/partials/footer.view.php') ?>