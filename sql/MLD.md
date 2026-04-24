# MLD - Infusion

## Schéma relationnel
categories (id_categorie PK, nom, description)
produits (id_produit PK, nom, description, prix, origine, stock, #id_categorie FK)
clients (id_client PK, nom, prenom, email UNIQUE, mot_de_passe, adresse, code_postal, ville, role, date_inscription)
commandes (id_commande PK, numero_commande UNIQUE, #id_client FK, date_commande, mode_livraison, frais_livraison, total, statut)
lignes_commande (id_ligne PK, #id_commande FK, #id_produit FK, quantite, prix_unitaire)
messages_contact (id_message PK, nom, prenom, email, sujet, message, date_envoi, lu)
