<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>modifier un utilisateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-plus-circle"></i> modifier un utilisateur</h3>
                </div>
                <div class="card-body">
                    <form action="index.php?action=update" method="POST">
                        <div class="mb-3">
                            <label for="nom" class="form-label fw-bold">Nom </label>
                            <input type="text" class="form-control" id="nom" name="nom" 
                                   placeholder="Exemple : SUV, Berline, etc." value="<?= $utilisateurs->getNom()?>" required>
                            <div class="form-text">Entrez un nom clair et descriptif pour la utilisateur</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">prenom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" 
                                      rows="4" placeholder=" exemple: saadi"  value="<?= $utilisateurs->getprenom()?>" required>
                            <div class="form-text">prenom de cette utilisateur</div>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                      rows="4" placeholder=" exemple: saadi@gmail.com"  value="<?= $utilisateurs->getemail()?>" required>
                            <div class="form-text">email de cette utilisateur</div>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">mot_de_passe</label>
                            <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" 
                                      rows="4" placeholder=" exemple: ********"  value="<?= $utilisateurs->getmot_de_passe()?>" required>
                            <div class="form-text">email de cette utilisateur</div>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label fw-bold">role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin">admin</option>
                                <option selected value="agent">agent</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">date_creation</label>
                            <input type="datetime-local" class="form-control" id="date_creation" name="date_creation" 
                                      rows="4" placeholder=" exemple: 01/01/2003"  value="<?= $utilisateurs->getdate_creation()?>" required>
                            <div class="form-text">date_creation de cette utilisateur</div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle"></i> modifier un utilisateur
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