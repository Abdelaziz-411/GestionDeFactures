# 📄 Projet – Gestion de factures (Web + PDF)

## 1. Intitulé du projet
**Développement d’une application web de création et gestion de factures avec export PDF**

---

## 2. Objectifs du projet
L’objectif de cette application est de permettre à un utilisateur de gérer simplement des factures via une interface web.

Fonctionnalités principales :
- Créer une facture
- Modifier une facture existante
- Supprimer une facture
- Générer une facture au format PDF
- Marquer une facture comme **payée** ou **impayée**

---

## 3. Périmètre du projet
- Application web développée en **PHP** et **MySQL**
- Utilisable en local ou sur un hébergement web
- Application volontairement simple, orientée apprentissage CRUD et logique métier

---

## 4. Fonctionnalités détaillées

### 4.1 Liste des factures
Page principale affichant toutes les factures sous forme de tableau.

Colonnes affichées :
- Numéro de facture
- Date
- Client
- Total TTC
- Statut (payée / impayée)

Actions disponibles :
- Voir
- Modifier
- Supprimer
- Générer le PDF

Indicateurs en haut de page :
- Nombre total de factures
- Total des factures payées (€)
- Total global (payées + impayées)

---

### 4.2 Création d’une facture
Formulaire de création comprenant :

Informations générales :
- Numéro de facture (automatique ou manuel)
- Date
- Nom du client
- Adresse du client
- Taux de TVA : **entre 0 % et 20 %**

Lignes de facture :
- Désignation
- Quantité
- Prix unitaire HT

Calculs automatiques :
- Total HT
- Montant de la TVA
- Total TTC

---

### 4.3 Modification d’une facture
- Modification de toutes les informations (facture et lignes)
- Changement du taux de TVA (0 % à 20 %)
- Recalcul automatique des totaux

---

### 4.4 Suppression d’une facture
- Suppression complète de la facture et de ses lignes
- Demande de confirmation avant suppression

---

### 4.5 Gestion du statut « payée / impayée »
- Bouton ou case à cocher sur la page de la facture
- Le statut est visible dans la liste des factures
- Le statut impacte les indicateurs financiers

---

### 4.6 Génération du PDF
Génération d’un PDF clair et structuré contenant :
- En-tête **Facture**
- Informations de l’émetteur (valeurs fixes)
- Informations du client
- Tableau des lignes de facturation
- Total HT, TVA, Total TTC
- Date et numéro de facture
- Mention **« Payée »** si la facture est réglée (optionnel)

---

## 5. Contraintes techniques

### Backend
- PHP (procédural ou POO simple)

### Base de données
- MySQL

### Frontend
- HTML/CSS
- JavaScript (Calculs automatiques lors de la saisie)

### Sécurité minimale
- Validation basique des champs
- Requêtes préparées via **PDO**

### PDF
- Utilisation d’une bibliothèque PDF (**Dompdf**)

---

## 6. Données stockées en base

### Table `factures`
- Numéro
- Date
- Nom client
- Adresse client
- Taux de TVA (0 ou 20)
- Total HT
- Total TTC
- Statut (payée / impayée)
- Date de création
- Date de mise à jour

### Table `lignes_facture`
- Désignation
- Quantité
- Prix unitaire HT
- Total de la ligne

---

## 7. Livrables attendus
- Code source complet de l’application
- Script SQL de création de la base de données
- Exemple de facture générée en PDF
- Documentation courte :
  - Installation
  - Utilisation de l’application
