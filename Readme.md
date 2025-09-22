# Fiche Préventive – Plugin GLPI

![Plugin Logo](docs/logo.png)

---

## Description

Le plugin **Fiche Préventive** pour GLPI permet de gérer les interventions préventives directement depuis les tickets et les plannings externes.  

Il ajoute :  
- un champ **Préventif ?** pour les tickets et plannings  
- un champ **Planning préventif** pour associer un ticket à un planning préventif  
- la recherche avancée pour filtrer facilement les tickets et plannings préventifs  

---

## Objectif

- Identifier rapidement les tickets et plannings préventifs  
- Associer les tickets aux plannings préventifs  
- Faciliter la planification et le suivi des interventions de maintenance préventive  

---

## Prérequis

- GLPI **10.0 ou supérieur**  
- PHP compatible avec la version GLPI  
- Accès administrateur GLPI pour installer le plugin  

---

## Installation

1. **Cloner le dépôt dans le dossier des plugins GLPI** :

```bash
git clone https://github.com/ton-utilisateur/technicianticket.git

### Activer le plugin

1. Connectez-vous à GLPI avec un compte administrateur  
2. Rendez-vous dans **Configuration → Plugins**  
3. Cliquez sur **Installer** pour le plugin **Fiche Préventive**  

### Vérifier l’installation

Les champs `estPreventif` et `planning_id` sont ajoutés automatiquement dans :  

- `glpi_tickets`  
- `glpi_planningexternalevents`  

---

## Utilisation

### 1. Création ou modification d’un ticket

- Sélectionnez **Oui** dans le champ **Préventif ?** pour afficher la liste des plannings préventifs  
- Associez le ticket à un planning préventif  

### 2. Création ou modification d’un planning externe

- Marquez le planning comme **Préventif ?** si nécessaire  

### 3. Filtrage et recherche avancée

- Dans la liste des tickets, utilisez le filtre **Préventif** et **Planning associé**  
- Vous pouvez également utiliser la **recherche avancée** pour trouver rapidement les tickets préventifs  

---

## Hooks et sauvegarde

Le plugin utilise des hooks GLPI pour :  

- Afficher les champs dans les formulaires (`post_item_form`)  
- Sauvegarder les données (`post_item_add` et `post_item_update`)  
- Ajouter les options de recherche avancée (`plugin_get_add_search_options`)  

Les hooks sont protégés par `try/catch` pour éviter de bloquer GLPI en cas d’erreur  

---

## Désinstallation

1. Désactivez le plugin depuis **Configuration → Plugins**  
2. Supprimez les champs ajoutés (`estPreventif`, `planning_id`)  
3. Supprimez le dossier du plugin dans `/plugins/technicianticket`  

---

## Version

- **1.0.0** – Version initiale  

---

## Auteur

**Mounssif Charifi**  
Licence : **GPLv2+**  
Homepage : [https://glpi-project.org](https://glpi-project.org)  

---

## Contribution

Les contributions sont les bienvenues !  

1. Fork le dépôt  
2. Créez une branche pour votre fonctionnalité  
3. Soumettez un **Pull Request**  

---

## Documentation visuelle (optionnel)

Vous pouvez créer un dossier `docs/` avec les images suivantes pour aider les utilisateurs :  

- `logo.png` : logo du plugin  
- `ticket_form.png` : capture du formulaire de ticket avec le champ préventif  
- `planning_form.png` : capture du formulaire de planning externe  

---

## Version courte – Marketplace GLPI

- **Nom du plugin :** Fiche Préventive  
- **Version :** 1.0.0  
- **Auteur :** Mounssif Charifi  
- **Licence :** GPLv2+  
- **Compatibilité GLPI :** 10.0+  

### Description

Gérez les interventions préventives directement depuis vos tickets et plannings. Associez facilement un ticket à un planning préventif et filtrez vos tickets via la recherche avancée.  

### Installation rapide

1. Copiez le plugin dans `/plugins`  
2. Activez-le depuis **Configuration → Plugins**  
3. Les champs **Préventif ?** et **Planning préventif** seront automatiquement disponibles dans les formulaires  

### Fonctionnalités clés

- Champ Préventif pour tickets et plannings  
- Association des tickets aux plannings préventifs  
- Recherche avancée pour filtrer facilement  