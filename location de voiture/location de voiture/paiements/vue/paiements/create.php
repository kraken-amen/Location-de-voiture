<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Voiture</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"></head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-receipt"></i> Enregistrer un Paiement</h3>
                </div>
                <div class="card-body">
                    <form action="index.php?action=store" method="POST">
                        <div class="mb-3">
                            <label for="location_id" class="form-label fw-bold">Location</label>
                            <input type="number" step="0.01" class="form-control" id="location" name="location" required>
                            </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="montant" class="form-label fw-bold">Montant (€)</label>
                                <input type="number" step="0.01" class="form-control" id="montant" name="montant" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="methode" class="form-label fw-bold">Méthode de paiement</label>
                                <select class="form-select" id="methode" name="methode" required>
                                    <option value="carte bancaire">Carte bancaire</option>
                                    <option value="espèces">Espèces</option>
                                    <option value="virement">Virement</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="date_paiement" class="form-label fw-bold">Date de paiement</label>
                            <input type="datetime-local" class="form-control" id="date_paiement" name="date_paiement" required>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> Enregistrer le paiement
                            </button>
                            <a href="index.php?action=paiements" class="btn btn-outline-secondary">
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