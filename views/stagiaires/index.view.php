<?php require_once base_path('views/partials/head.view.php') ?>
<?php require_once base_path('views/partials/nav.view.php') ?>

<div class="welcome mb-4">
    <p>Bienvenue, <?= $_SESSION['user']['username'] ?? 'guest' ?>!</p>
</div>

<!-- General Feedback -->
<?php if (get('success')) : ?>
    <div class="alert alert-success notification" role="alert">
        <?= get('success') ?>
    </div>
<?php endif ?>

<div class="controls">
    <custom-link href="/stagiaires/create" data-icon="person-plus-fill">Ajouter</custom-link>
</div>

<div class="table-wrapper fs-5">
    <styled-table id="stagiaires" data-headers="ID,CNE,Nom,Prénom,Date de naissance,Téléphone,Email,Filiére,Editer,Supprimer"></styled-table>
</div>


<script type="module">
    <?php
    $stagiaires = array_map('array_values', $stagiaires);
    $data = json_encode($stagiaires);
    ?>

    let newData = <?= $data ?>;
    newData.forEach((data) => {
        data[8] = `
            <custom-link href="/stagiaires/edit?id=${data[0]}" data-variant="secondary" data-icon="pencil-square"></custom-link>
        `
        data[9] = `
            <!-- Button trigger modal -->
            <custom-button data-variant="danger" data-icon="trash-fill" data-bs-toggle="modal" data-bs-target="#delete-${data[0]}"></custom-button>

            <!-- Modal -->
            <div class="modal fade" id="delete-${data[0]}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Confirmer Suppression</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir supprimer le stagiaire:</p>
                            <p><strong>${data[2]} ${data[3]}</strong>, CNE: <strong>${data[1]}</strong>.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button form="delete-stagiaire-${data[0]}" type="submit" class="btn btn-danger">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <form id="delete-stagiaire-${data[0]}" action="/stagiaires/delete" method="post">
                <input type="hidden" name="id" value="${data[0]}">
            </form>
        `
    })

    const usersTable = document.querySelector("#stagiaires")
    usersTable.data = newData
</script>

<?php require_once base_path('views/partials/footer.view.php') ?>