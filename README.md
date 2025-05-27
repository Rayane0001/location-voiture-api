# 📦 API Laravel – Location de Voitures

Ce dépôt contient l’API backend de notre projet SAE S4.A.01 de location de voitures, développée en Laravel (RESTful). L’API permet aux utilisateurs de s’inscrire, se connecter, réserver des voitures, et aux agents/administrateurs de gérer les clients, véhicules, réservations, documents PDF, etc.

## 🚀 Présentation

L’API offre des fonctionnalités robustes de gestion d’un parc de voitures à louer, incluant :
- Authentification sécurisée via tokens (Laravel Sanctum)
- Gestion des rôles (Client, Agent, Admin)
- Réservations de voitures entre agences différentes
- Génération de documents PDF (contrat de retrait, état de retour...)
- Notifications par mail avec pièces jointes
- Gestion dynamique des utilisateurs, voitures, agences, options, garanties
- Possibilité d’avenants sur les contrats
- Système de retrait/retour de véhicules effectué par agents

## 📊 Auto-évaluation

| Élément | Avancement |
|--------|------------|
| Architecture RESTful propre | ✅ 95%      |
| Contrôleurs API Laravel | ✅ 95%      |
| Sécurité (Sanctum, middleware, roles) | ✅ 95%      |
| Relations Eloquent complexes | ✅ 95%      |
| Génération de PDF / Emails | ✅ 95%      |
| Seeder / Migrations complètes | ✅ 95%      |
| Dockerisation | ✅ 95%      |
| CI/CD GitLab | ✅ 95%      |

--> Il y a surement encore des bugs etc, mais l’essentiel des fonctionnalités est implémenté et testé.

## 👥 Répartition des tâches

| Fonctionnalité / Fichier | Rayane Rousseau | Sacha Faucquet |
|--------------------------|-----------------|----------------|
| API Laravel (modèles, contrôleurs, routes) | 10%             | 90%            |
| Sécurité & Authentification (Sanctum, rôles) | 10%             | 90%            |
| Génération PDF & mails | 20%             | 80%            |
| Dockerisation & CI/CD | 100%            | 0%             |
| Tests & Validation | 50%             | 50%            |
| README, UML, Organisation GIT | 50%             | 50%            |

## 📐 Diagramme de classes

```plantuml
@startuml
skinparam classAttributeIconSize 0
hide empty members
skinparam linetype ortho

enum EtatVoiture {
DISPONIBLE
RESERVEE
EN_LOCATION
EN_MAINTENANCE
EN_REPARATION
}

enum RoleUser {
CLIENT
AGENT
}

enum StatutLocation {
CONFIRMEE
EN_COURS
TERMINEE
ANNULEE
}

enum TypeDocument {
FACTURE_PROVISOIRE
CONTRAT_RETRAIT
ETAT_RETOUR
FACTURE_FINALE
}

class Agence {
+id_agence: Integer
+nom: String
+adresse: String
+ville: String
+code_postal: String
}

class Categorie {
+id_categorie: Integer
+nom: String
+description: String
+tarif_journalier_base: Float
}

class Option {
+id_option: Integer
+nom: String
+description: String
+tarif_journalier: Float
}

class Garantie {
+id_garantie: Integer
+nom: String
+description: String
+tarif_journalier: Float
}

class Voiture {
+id_voiture: Integer
+immatriculation: String
+marque: String
+modele: String
+annee: Integer
+kilometrage: Integer
+etat: EtatVoiture
+id_agence: Integer
+id_categorie: Integer
}

class User {
+id_user: Integer
+email: String
+mot_de_passe_hash: String
+role: RoleUser
+date_creation: DateTime
}

class Client {
+id_client: Integer
+id_user: Integer
+nom: String
+prenom: String
+telephone: String
+date_naissance: Date
+num_permis: String
+date_delivrance_permis: Date
+pays_delivrance_permis: String
+adresse_facturation: String
+code_postal_facturation: String
+ville_facturation: String
+pays_facturation: String
}

class Agent {
+id_agent: Integer
+id_user: Integer
+nom: String
+prenom: String
+id_agence_affectation: Integer
}

class Location {
+id_location: Integer
+date_debut: DateTime
+date_fin: DateTime
+date_reservation: DateTime
+montant_total_estime: Float
+statut: StatutLocation
+id_client: Integer
+id_voiture_reservee: Integer
+id_agence_depart: Integer
+id_agence_retour: Integer
+id_garantie: Integer
}

class Retrait {
+id_retrait: Integer
+id_location: Integer
+date_heure_retrait: DateTime
+kilometrage_depart: Integer
+niveau_carburant_depart: String
+etat_general_depart: String
+observations_depart: String
+id_user: Integer
}

class Retour {
+id_retour: Integer
+id_location: Integer
+date_heure_retour: DateTime
+kilometrage_retour: Integer
+niveau_carburant_retour: String
+etat_general_retour: String
+observations_retour: String
+id_user: Integer
}

class Avenant {
+id_avenant: Integer
+id_location: Integer
+description: String
+montant: Float
+date_ajout: DateTime
}

class Document {
+id_document: Integer
+id_location: Integer
+type_document: TypeDocument
+chemin_fichier: String
+date_generation: DateTime
}

User "1" -- "0..1" Client : est_un
User "1" -- "0..1" Agent : est_un
Agence "1" -- "*" Agent : affecte
Agence "1" -- "*" Voiture : possède
Categorie "1" -- "*" Voiture : classifie
Client "1" -- "*" Location : effectue
Location "1" -- "0..1" Retrait : concerne
Location "1" -- "0..1" Retour : concerne
Location "1" -- "*" Avenant : peut_avoir
Location "1" -- "0..*" Document : genere
Location "1" -- "0..1" Garantie : choisit
Location "*" -- "*" Option : inclut
Location "1" -- "1" Voiture : voiture_reservee
Location "1" -- "1" Agence : agence_depart
Location "0..1" -- "1" Agence : agence_retour
User "1" -- "*" Retrait : effectue
User "1" -- "*" Retour : effectue
@enduml
```

## 🛠️ Installation & Lancement

### 1. Prérequis

- PHP >= 8.1
- Composer
- Laravel 10+
- Docker (optionnel)

### 2. Installer

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Ensuite :

```bash
php artisan migrate:fresh --seed
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload
php artisan serve
```

### 3. Docker (enregistré dans le registre de l’université)

> ⚠️ Vous devez être connecté à la connexion de l’université (pour faire fonctionner le registre dh-iutl.univ-artois.fr) 

```bash
docker build -t dh-iutl.univ-artois.fr/location-voiture-api .
docker run -p 8000:8000 dh-iutl.univ-artois.fr/location-voiture-api
```

---
