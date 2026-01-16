<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary"><i class="bi bi-tags-fill"></i> Gestion des utilisateur</h2>
        <a href="index.php?action=create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un utilisateur
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#ID</th>
                            <th scope="col">Nom</th>
                            <th scope="col">prenom</th>
                            <th scope="col">email</th>
                            <th scope="col">role</th>
                            <th scope="col">date_creation</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($utilisateurs as $u): ?>
                        <tr>
                            <th scope="row"><?= $u->getId() ?></th>
                            <td><?= $u->getNom() ?></td>
                            <td><?= $u->getprenom() ?></td>
                            
                            <td><?= $u->getemail() ?></td>
                            <td><?= $u->getrole() ?></td>
                            <td><?= $u->getdate_creation() ?></td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <a href="index.php?action=edit&id=<?= $u->getId() ?>" 
                                       class="btn btn-sm btn-outline-success" 
                                       title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="index.php?action=delete&id=<?= $u->getId() ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');"
                                       title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.1);
    }
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
</style>
