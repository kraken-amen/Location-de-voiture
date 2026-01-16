# Système de Gestion de Location de Voitures

Un système de gestion de location de voitures développé en PHP avec une architecture MVC (Modèle-Vue-Contrôleur).

## 📋 Description

Ce projet est une application web de gestion de location de voitures qui permet de gérer :
- Les utilisateurs et leurs rôles
- Les clients
- Les voitures et leurs catégories
- Les locations
- Les paiements

## 🏗️ Architecture

Le projet suit une architecture MVC organisée par modules :

```
location de voiture/
├── utilisateurs/
│   ├── modele/
│   ├── controlleur/
│   └── vue/
├── clients/
├── voitures/
├── categories_voitures/
├── locations/
├── paiements/
├── bootstrap/
├── index1.php (routeur principal)
├── login.php
└── style.css
```

## 🚀 Fonctionnalités

### Gestion des Utilisateurs
- Création, modification et suppression d'utilisateurs
- Système de rôles
- Authentification

### Gestion des Clients
- Enregistrement des informations clients
- Historique des locations

### Gestion des Voitures
- Catalogue de voitures
- Catégorisation des véhicules
- Disponibilité en temps réel

### Gestion des Locations
- Création de nouvelles locations
- Suivi des locations en cours
- Historique des locations

### Gestion des Paiements
- Enregistrement des paiements
- Suivi des transactions

## 🛠️ Technologies Utilisées

- **Backend**: PHP
- **Base de données**: MySQL
- **Frontend**: HTML, CSS, Bootstrap
- **Architecture**: MVC (Modèle-Vue-Contrôleur)

## 📦 Installation

### Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- XAMPP, WAMP ou LAMP (recommandé pour le développement local)

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   git clone https://github.com/kraken-amen/Location-de-voiture.git
   cd amen
   ```

2. **Configurer la base de données**
   - Créer une base de données MySQL nommée `gestion_location_voitures`
   - Importer le schéma de base de données (si disponible)

3. **Configuration de la connexion**
   - Les paramètres de connexion sont définis dans les modèles
   - Host: `localhost`
   - Database: `gestion_location_voitures`
   - User: `root`
   - Password: `` (vide par défaut)

4. **Démarrer le serveur**
   - Placer le projet dans le dossier `htdocs` (XAMPP) ou `www` (WAMP)
   - Démarrer Apache et MySQL
   - Accéder à `http://localhost/amen/location%20de%20voiture/location%20de%20voiture/index1.php`

## 🔧 Configuration

### Base de données

Le système utilise PDO pour la connexion à la base de données. Pour modifier les paramètres de connexion, éditer les fichiers modèles dans chaque module.

Exemple de connexion dans `utilisateurs/modele/modele.php` :
```php
$c1 = new PDO("mysql:host=localhost;dbname=gestion_location_voitures", "root", "");
```

## 📖 Utilisation

### Routage

Le système utilise un routeur central (`index1.php`) qui gère les requêtes selon le pattern :

```
index1.php?controller=<nom_controller>&action=<action>&id=<id>
```

**Exemples** :
- Lister les voitures : `?controller=voitures&action=index`
- Créer un client : `?controller=Clients&action=create`
- Modifier une location : `?controller=location&action=edit&id=1`

### Actions disponibles

Chaque module supporte les actions CRUD standards :
- `index` - Lister tous les éléments
- `create` - Afficher le formulaire de création
- `store` - Enregistrer un nouvel élément
- `edit` - Afficher le formulaire de modification
- `update` - Mettre à jour un élément
- `delete` - Supprimer un élément

## 🗄️ Structure de la Base de Données

### Table `utilisateurs`
- `id` - Identifiant unique
- `nom` - Nom de l'utilisateur
- `prenom` - Prénom
- `email` - Adresse email
- `mot_de_passe` - Mot de passe (hashé)
- `role` - Rôle de l'utilisateur
- `date_creation` - Date de création du compte

## 🔐 Sécurité

> [!WARNING]
> Le code actuel nécessite des améliorations de sécurité :
> - Implémenter le hashing des mots de passe (password_hash/password_verify)
> - Ajouter la validation et l'assainissement des entrées
> - Utiliser des requêtes préparées partout (déjà en place)
> - Implémenter la gestion des sessions sécurisée
> - Ajouter la protection CSRF

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Fork le projet
2. Créer une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📝 TODO

- [ ] Implémenter le hashing sécurisé des mots de passe
- [ ] Ajouter la validation des formulaires côté serveur
- [ ] Créer le schéma SQL complet de la base de données
- [ ] Améliorer la gestion des erreurs
- [ ] Ajouter des tests unitaires
- [ ] Documenter l'API
- [ ] Implémenter un système de logs

## 📄 Licence

Ce projet est sous licence [MIT/GPL/Autre] - voir le fichier LICENSE pour plus de détails.

## 👥 Auteurs

- Votre Nom - *Travail initial*

## 📞 Contact

Pour toute question ou suggestion, n'hésitez pas à ouvrir une issue sur GitHub.

---

**Note** : Ce projet est en développement actif. Certaines fonctionnalités peuvent être incomplètes ou nécessiter des améliorations.
