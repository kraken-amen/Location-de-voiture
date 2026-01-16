<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Catégorie de Voiture</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-plus-circle"></i> Ajouter une Catégorie de Voiture</h3>
                </div>
                <div class="card-body">
                    <form action="index.php?action=store" method="POST">
                        <div class="mb-3">
                            <label for="nom" class="form-label fw-bold">Nom de la Catégorie</label>
                            <input type="text" class="form-control" id="nom" name="nom" 
                                   placeholder="Exemple : SUV, Berline, etc." required>
                            <div class="form-text">Entrez un nom clair et descriptif pour la catégorie</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" placeholder="Description détaillée de la catégorie"></textarea>
                            <div class="form-text">Décrivez les caractéristiques principales de cette catégorie</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> Ajouter la Catégorie
                            </button>
                            <a href="index.php?action=categories" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Retour à la liste
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    </div>
    
</body>
</html>