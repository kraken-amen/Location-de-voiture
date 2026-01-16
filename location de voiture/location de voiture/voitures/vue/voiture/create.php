<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Voiture</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-car-front"></i> Ajouter une Voiture</h3>
                </div>
                <div class="card-body">
                    <form action="index.php?action=store" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="marque" class="form-label fw-bold">Marque</label>
                                <input type="text" class="form-control" id="marque" name="marque" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="modele" class="form-label fw-bold">Modèle</label>
                                <input type="text" class="form-control" id="modele" name="modele" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="annee" class="form-label fw-bold">Année</label>
                                <input type="number" class="form-control" id="annee" name="annee" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="immatriculation" class="form-label fw-bold">Immatriculation</label>
                                <input type="text" class="form-control" id="immatriculation" name="immatriculation" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="categorie_id" class="form-label fw-bold">Catégorie</label>
                                <input type="text" class="form-control" id="categorie_id" name="categorie_id" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="prix_par_jour" class="form-label fw-bold">Prix par jour (€)</label>
                                <input type="number" step="0.01" class="form-control" id="prix_par_jour" name="prix_par_jour" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="statut" class="form-label fw-bold">Statut</label>
                                <select class="form-select" id="statut" name="statut" required>
                                    <option value="disponible">Disponible</option>
                                    <option value="louée">Louée</option>
                                    <option value="en maintenance">En maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> Enregistrer la voiture
                            </button>
                            <a href="index.php?action=voitures" class="btn btn-outline-secondary">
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