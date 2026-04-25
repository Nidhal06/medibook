# MediBook

MediBook est une plateforme web de reservation medicale (projet academique) qui permet:
- aux patients de rechercher un medecin et demander un rendez-vous,
- aux medecins de gerer leurs disponibilites et leurs rendez-vous,
- aux administrateurs de superviser les utilisateurs, medecins et rendez-vous,
- aux patients d'utiliser un chatbot IA (Groq) en francais.

## Fonctionnalites

- Authentification complete: inscription, connexion, deconnexion
- Gestion des roles: `PATIENT`, `DOCTOR`, `ADMIN`
- Recherche de medecins et listing public
- Gestion des rendez-vous (creation, confirmation, refus, annulation)
- Gestion des disponibilites medecin par jour/heure
- Dashboards dedies par role
- Chatbot IA avec historique de conversation par session
- Validation de saisie frontend + backend pour login/register

## Stack Technique

- Backend: PHP (API REST maison)
- Frontend: HTML, CSS, JavaScript vanilla
- Base de donnees: Supabase (PostgreSQL via REST)
- IA chatbot: Groq API (modele configurable)

## Structure du Projet

```text
.
|-- index.php
|-- login.php
|-- register.php
|-- doctor-details.php
|-- logout.php
|-- admin/
|-- api/
|   |-- auth/
|   |-- appointments/
|   |-- availability/
|   |-- chat/
|   |-- doctors/
|   `-- profile/
|-- assets/
|   |-- css/
|   |-- js/
|   `-- img/
|-- config/
|   `-- supabase.php
|-- database/
|   `-- schema.sql
|-- doctor/
|-- patient/
`-- includes/
```

## Prerequis

- PHP 8.0+
- Extension PHP cURL activee
- Un projet Supabase
- (Optionnel) Une cle Groq pour le chatbot

## Installation Rapide

1. Cloner ou copier le projet dans votre dossier local.
2. Importer le schema SQL:
   - Executer le script `database/schema.sql` dans votre base PostgreSQL (Supabase SQL Editor).
3. Configurer les cles dans `config/supabase.php`:
   - `SUPABASE_URL`
   - `SUPABASE_API_KEY`
   - `GROQ_API_KEY`
   - `GROQ_MODEL`
4. Lancer le serveur PHP depuis la racine du projet:

```bash
php -S localhost:8000
```

5. Ouvrir l'application:

```text
http://localhost:8000
```

## Comptes et Roles

- Un nouvel utilisateur s'inscrit via `register.php` comme:
  - `PATIENT`
  - `MEDECIN` (mappe en `DOCTOR` en base)
- L'acces aux pages est protege selon le role (patient/doctor/admin).

## Principales Pages

- Public:
  - `/index.php`
  - `/login.php`
  - `/register.php`
- Patient:
  - `/patient/dashboard.php`
  - `/patient/search.php`
  - `/patient/appointments.php`
  - `/patient/chatbot.php`
  - `/patient/profile.php`
- Medecin:
  - `/doctor/dashboard.php`
  - `/doctor/appointments.php`
  - `/doctor/planning.php`
  - `/doctor/availability.php`
  - `/doctor/profile.php`
- Admin:
  - `/admin/dashboard.php`
  - `/admin/users.php`
  - `/admin/doctors.php`
  - `/admin/appointments.php`

## API (Apercu)

- Auth:
  - `POST /api/auth/login.php`
  - `POST /api/auth/register.php`
- Rendez-vous:
  - `POST /api/appointments/create.php`
  - `POST /api/appointments/confirm.php`
  - `POST /api/appointments/refuse.php`
  - `POST /api/appointments/cancel.php`
- Disponibilites:
  - `GET/POST /api/availability/get.php`
  - `POST /api/availability/save.php`
  - `POST /api/availability/delete.php`
- Chatbot:
  - `GET /api/chat/history.php`
  - `POST /api/chat/send.php`

## Notes de Securite

- Ne laissez jamais de vraies cles API dans Git.
- Deplacez idealement les secrets (`SUPABASE_API_KEY`, `GROQ_API_KEY`) vers des variables d'environnement.
- En production, desactivez tout fallback SSL permissif et forcez TLS strict.

## Depannage

- Erreur cURL/Supabase:
  - verifier que cURL est actif dans PHP
  - verifier URL et API key Supabase
- Erreur chatbot:
  - verifier `GROQ_API_KEY`
  - verifier la connectivite sortante HTTPS
- Pages blanches/erreurs PHP:
  - activer les logs PHP et verifier les permissions fichiers

## Licence

Projet academique. Ajoutez ici la licence que vous souhaitez appliquer (MIT, proprietaire, etc.).
