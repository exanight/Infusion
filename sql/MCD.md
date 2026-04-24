# MCD - Infusion

## Entités
- CATEGORIE (id_categorie, nom, description)
- PRODUIT (id_produit, nom, description, prix, origine, stock)
- CLIENT (id_client, nom, prenom, email, mot_de_passe, adresse, code_postal, ville, role)
- COMMANDE (id_commande, numero_commande, date_commande, mode_livraison, frais_livraison, total, statut)
- MESSAGE_CONTACT (id_message, nom, prenom, email, sujet, message, date_envoi, lu)

## Relations
- CATEGORIE (1,N) --- contient --- (1,1) PRODUIT
- CLIENT (1,N) --- passe --- (1,1) COMMANDE
- COMMANDE (1,N) --- contient --- (N,M) PRODUIT via LIGNE_COMMANDE (quantite, prix_unitaire)
