# MCD — ArtVault

## Entités

### CLIENT
- id_client
- nom
- email

### VENDEUR
- id_vendeur
- nom
- email

### OBJET
- id_objet
- titre
- description
- image
- valeur
- statut

### CATEGORIE
- id_categorie
- nom_categorie

## Associations

### APPARTENIR
- OBJET (1,1) — (0,n) CATEGORIE

### VENDRE
- VENDEUR (1,1) — (0,n) OBJET

### ACHETER
- CLIENT (0,n) — (0,n) OBJET

## Règles MCD → MLD
- (1,1)-(0,n) → FK dans OBJET (id_categorie, id_vendeur)
- (0,n)-(0,n) → table ACHETER (id_client, id_objet)
