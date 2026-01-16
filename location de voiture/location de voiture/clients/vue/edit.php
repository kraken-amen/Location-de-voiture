<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un client</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-plus-circle"></i> Modifier un client</h3>
                </div>
                <div class="card-body">
                    <form action="index.php?action=update" method="POST">
                        <div class="mb-3">
                            <label for="nom" class="form-label fw-bold">Nom client</label>
                            <input type="text" class="form-control" id="nom" name="nom" 
                                   placeholder="Exemple : Amen,Ahmed, etc." required value="<?= $client->getNom() ?>">
                            <div class="form-text">Modifier le nom du client</div>
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label fw-bold">Prénom client</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                   placeholder="Exemple : Ouertani, etc." required value="<?= $client->getPrenom() ?>">
                            <div class="form-text">Modifier le prénom du client</div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="Exemple : Ahmed, etc." required value="<?= $client->getEmail() ?>">
                            <div class="form-text">Modifier Email du client</div>
                        </div>
                        <div class="mb-3">
                            <label for="telephone" class="form-label fw-bold">Téléphone</label>
                            <input type="tel" class="form-control" id="telephone" name="telephone" 
                                   placeholder="Exemple : 1234567890, etc." required value="<?= $client->getTelephone() ?>">
                            <div class="form-text">Modifier le numéro de téléphone du client</div>
                        </div>
                        <div class="mb-3">
                            <label for="permis" class="form-label fw-bold">Permis de conduire</label>
                            <input type="text" class="form-control" id="permis_conduire" name="permis_conduire" 
                                   placeholder="Exemple : B, etc." required   value="">
                            <div class="form-text">Modifier le permis de conduire du client</div>
                        </div>
                        <div class="mb-3">
                            <label for="adresse" class="form-label fw-bold">Adresse</label>
                            <input type="text" class="form-control" id="adresse" name="adresse" 
                                   placeholder="Exemple : 123 rue de la paix, etc." required value="<?= $client->getAdresse() ?>">
                            <div class="form-text">Modifier l'adresse du client</div>
                        </div>
                        <div class="mb-3">
                            <label for="adresse" class="form-label fw-bold">Date_inscription</label>
                            <input type="text" class="form-control" id="date_inscription" name="date_inscription" 
                                   placeholder="Exemple : 01/01/2003" required>
                            <div class="form-text">Entrez date_inscription du client</div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> modifier la Catégorie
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