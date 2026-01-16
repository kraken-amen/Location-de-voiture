<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<div class="container mt-5">
    <!-- Header with c icon -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white rounded shadow-sm">
        <h2 class="text-gradient m-0">
            <i class="bi bi-people-fill me-2"></i>Gestion des Clients
        </h2>
        <a href="index.php?action=create" class="btn btn-primary btn-glow">
            <i class="bi bi-person-plus me-2"></i>Nouveau Client
        </a>
    </div>

    <!-- C table card -->
    <div class="card border-primary-hover shadow-lg">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="gradient-header">
                        <tr>
                            <th scope="col" class="ps-4">ID</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Email</th>
                            <th scope="col">Téléphone</th>
                            <th scope="col">Permis</th>
                            <th scope="col">Date_inscription</th>
                            <th scope="col" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $c): ?>
                        <tr class="hover-scale">
                            <th scope="row" class="ps-4 fw-normal"><?= $c->getId() ?></th>
                            <td><?= $c->getNom() ?></td>
                            <td><?= $c->getPrenom() ?></td>
                            <td>
                                <a href="mailto:<?= $c->getEmail() ?>" class="text-decoration-none">
                                    <i class="bi bi-envelope me-1"></i><?= $c->getEmail() ?>
                                </a>
                            </td>
                            
                            <td>
                                <a href="tel:<?= $c->getTelephone() ?>" class="text-decoration-none">
                                    <i class="bi bi-telephone me-1"></i><?= $c->getTelephone() ?>
                                </a>
                            </td>
                            <td>
                                <a href="mailto:<?= $c->getAdresse() ?>" class="text-decoration-none">
                                    <i class="bi bi-envelope me-1"></i><?= $c->getAdresse() ?>
                                </a>
                            </td>
                            <td>
                                <a href="mailto:<?= $c->getPermis_conduire() ?>" class="text-decoration-none">
                                    <i class="bi bi-envelope me-1"></i><?= $c->getPermis_conduire() ?>
                                </a>
                            </td>
                            
                            <td>
                                <a href="mailto:<?= $c->getDate_inscription() ?>" class="text-decoration-none">
                                    <i class="bi bi-envelope me-1"></i><?= $c->getDate_inscription() ?>
                                </a>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group" role="group">
                                    <a href="index.php?action=edit&id=<?= $c->getId() ?>" 
                                       class="btn btn-sm btn-edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="index.php?action=delete&id=<?= $c->getId() ?>" 
                                       class="btn btn-sm btn-delete ms-2"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce c ?');">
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
    /* Gradient text for header */
    .text-gradient {
        background: linear-gradient(45deg, #3a7bd5, #00d2ff);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-weight: 600;
    }
    
    /* Gradient table header - Different color for cs */
    .gradient-header {
        background: linear-gradient(135deg, #667eea 0%, #4facfe 100%);
        color: white;
    }
    
    /* Glowing button effect */
    .btn-glow {
        transition: all 0.3s ease;
        box-shadow: 0 0 10px rgba(13, 110, 253, 0.5);
    }
    .btn-glow:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 20px rgba(13, 110, 253, 0.8);
    }
    
    /* Card hover effect */
    .border-primary-hover {
        transition: all 0.3s ease;
        border: 1px solid rgba(13, 110, 253, 0.2);
    }
    .border-primary-hover:hover {
        border: 1px solid rgba(13, 110, 253, 0.5);
    }
    
    /* Row hover effect */
    .hover-scale {
        transition: transform 0.2s ease;
    }
    .hover-scale:hover {
        transform: scale(1.005);
        background-color: rgba(13, 110, 253, 0.03) !important;
    }
    
    /* Custom button styles */
    .btn-edit {
        background-color: #198754;
        color: white;
    }
    .btn-edit:hover {
        background-color: #157347;
        color: white;
    }
    .btn-delete {
        background-color: #dc3545;
        color: white;
    }
    .btn-delete:hover {
        background-color: #bb2d3b;
        color: white;
    }
    .btn-info {
        background-color: #0dcaf0;
        color: white;
    }
    .btn-info:hover {
        background-color: #0d9db9;
        color: white;
    }
    
    /* Table cell spacing */
    th, td {
        padding: 12px 15px !important;
        vertical-align: middle;
    }
    
    /* Make email and phone clickable */
    .table a:not(.btn) {
        color: #0d6efd;
        transition: color 0.2s;
    }
    .table a:not(.btn):hover {
        color: #0a58ca;
        text-decoration: underline;
    }
</style>