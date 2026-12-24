# MLD — ArtVault

## Tables

### CLIENT
- id_client (PK)
- nom
- email

### VENDEUR
- id_vendeur (PK)
- nom
- email

### CATEGORIE
- id_categorie (PK)
- nom_categorie

### OBJET
- id_objet (PK)
- titre
- description
- image
- valeur
- statut (ENUM 'Authentifié' / 'En vérification')
- id_categorie (FK → CATEGORIE)
- id_vendeur (FK → VENDEUR)

### ACHETER
- id_client (PK, FK → CLIENT)
- id_objet (PK, FK → OBJET)
