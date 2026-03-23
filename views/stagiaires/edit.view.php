<?php require_once base_path('views/partials/head.view.php') ?>
<?php require_once base_path('views/partials/nav.view.php') ?>

<?php extract($stagiaire ?? old('stagiaire')) ?>

<h2 class='text-center mb-4'>Editer les informations d'un Stagiaire</h2>
<div class="m-auto" style="width: fit-content;">
    <form action="/stagiaires/update" method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">

        <!-- General Feedback -->
        <?php if (!empty(get('errors')['general'])) : ?>
            <div class="alert alert-danger notification" role="alert">
                <?= get('errors')['general'] ?? '' ?>
            </div>
        <?php endif ?>
        <?php if (get('success')) : ?>
            <div class="alert alert-success notification" role="alert">
                <?= get('success') ?>
            </div>
        <?php endif ?>

        <!-- CNE -->
        <div class="mb-2">
            <label class="form-label">CNE</label>
            <input type="number" name="cne" class="form-control <?= isset(get('errors')['cne']) ? 'is-invalid' : '' ?>" value="<?= $cne ?? '' ?>">
            <div class="invalid-feedback"><?= get('errors')['cne'] ?? '' ?></div>
        </div>

        <div class="row mb-2">
            <!-- Nom -->
            <div class="col">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control <?= isset(get('errors')['nom']) ? 'is-invalid' : '' ?>" value="<?= $nom ?? '' ?>">
                <div class="invalid-feedback"><?= get('errors')['nom'] ?? '' ?></div>
            </div>

            <!-- Prénom -->
            <div class="col">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control <?= isset(get('errors')['prenom']) ? 'is-invalid' : '' ?>" value="<?= $prenom ?? '' ?>">
                <div class="invalid-feedback"><?= get('errors')['prenom'] ?? '' ?></div>
            </div>
        </div>

        <!-- Date de Naissance -->
        <div>
            <label class="form-label">Date de naissance</label>
            <input type="date" name="date_naissance" class="form-control <?= isset(get('errors')['date_naissance']) ? 'is-invalid' : '' ?>" value="<?= $date_naissance ?? '' ?>">
            <div class="invalid-feedback"><?= get('errors')['date_naissance'] ?? '' ?></div>
        </div>


        <fieldset class="mt-3">
            <legend class="border-bottom">Contact</legend>

            <!-- Email -->
            <div class="mb-2">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control <?= isset(get('errors')['email']) ? 'is-invalid' : '' ?>" value="<?= $email ?? '' ?>">
                <div class="invalid-feedback"><?= get('errors')['email'] ?? '' ?></div>
            </div>

            <!-- Téléphone -->
            <div>
                <label class="form-label">Numéro de Téléphone</label>
                <input type="tel" name="telephone" class="form-control <?= isset(get('errors')['telephone']) ? 'is-invalid' : '' ?>" value="<?= $telephone ?? '' ?>">
                <div class="invalid-feedback"><?= get('errors')['telephone'] ?? '' ?></div>
            </div>
        </fieldset>

        <hr>

        <!-- Filière -->
        <div>
            <label class="form-label">Filière</label>
            <input type="text" name="filiere" class="form-control <?= isset(get('errors')['filiere']) ? 'is-invalid' : '' ?>" value="<?= $filiere ?? '' ?>">
            <div class="invalid-feedback"><?= get('errors')['filiere'] ?? '' ?></div>
        </div>

        <div class="row mt-4">
            <div class="col">
                <a href="/" class="btn btn-secondary w-100">Annuler</a>
            </div>

            <div class="col">
                <button type="submit" class="btn btn-primary w-100">Editer</button>
            </div>
        </div>
    </form>
</div>

<?php require_once base_path('views/partials/footer.view.php') ?>