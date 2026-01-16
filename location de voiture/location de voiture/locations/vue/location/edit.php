<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une location</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"></head>
<body> 
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-calendar-check"></i> modifier Location</h3>
                </div>
                <div class="card-body">
                    <form action="index.php?action=edit" method="POST">
                        <div class="row">
                        <div class="col-md-6 mb-3">
                                <label for="client_id" class="form-label fw-bold">client</label>
                                <input type="text" class="form-control" id="client_id" name="client_id" value="<?= $locations->getClient_id()?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="voiture_id" class="form-label fw-bold">voiture</label>
                                <input type="text" class="form-control" id="voiture_id" name="voiture_id" value="<?= $locations->getVoiture_id()?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="date_debut" class="form-label fw-bold">Date de début</label>
                                <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?= $locations->getDate_debut()?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date_fin" class="form-label fw-bold">Date de fin</label>
                                <input type="date" class="form-control" id="date_fin" name="date_fin" value="<?= $locations->getDate_fin()?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="statut" class="form-label fw-bold">Statut</label>
                            <select class="form-select" id="statut" name="statut" value="<?= $locations->getStatut()?>" required>
                                <option value="en cours">En cours</option>
                                <option value="terminée">Terminée</option>
                                <option value="annulée">Annulée</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> modifier la location
                            </button>
                            <a href="index.php?action=locations" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Retour à la liste
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>