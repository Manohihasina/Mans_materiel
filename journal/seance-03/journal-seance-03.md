# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                               |
| ----------------------------- | --------------------------------------------- |
| **Numéro ETU**                | ETU3580                                       |
| **Nom et prénom**             | Rakotomalala Rivomandresy Manohihasina        |
| **Date**                      | 23-12-2026                                    |
| **Durée réelle**              |                                               |
| **Dépôt public**              | https://github.com/Manohihasina/Mans_materiel |
| **Chemin de ce journal**      | `journal/seance-03/journal-seance-03.md`      |
| **Dernier commit**            |                                               |
| **Système et version de PHP** | Windows : PHP 8.6.1                           |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                            | 1   | 2   | 3   | 4   |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☐   | ☒   |
| Écrire une expression régulière simple                | ☐   | ☐   | ☒   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☐   | ☒   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐   | ☐   | ☒   | ☐   |
| Notions de sécurité d'un serveur web                  | ☐   | ☐   | ☒   | ☐   |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                              | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | ---------------------------------------------- | --------------------- | ---------------- |
| 14h   | 1      | Configuration des fichiers index , helpers ,db | aucun                 |                  |
|       | 2      |                                                |                       |                  |
|       | 3      |                                                |                       |                  |
|       | 4      |                                                |                       |                  |
|       | 5      |                                                |                       |                  |
|       | 6      |                                                |                       |                  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :avant rtrim /equipements/ renvoyer le chemin comme ceci ce qui peut causer des problemes des probleme de routage mais apres rtrim les deux donnents maintenant un chemin identiques.Il est passé au racine du serveur  pour les fichiers internes de l application.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :On distingue 404 et 405 pour bien distinguer l erreur et facilement la trouver . Pour manipuler cette valeur en entier car la fonction attend generalement un entier pas une chaine de caractere.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Plus aucun fichiers php sont accessibles directement depuis le navigateur. Chaque ancienne page contenait le traitement des données , les en tete et footer

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :les fichiers confidentiels doivent etre mis en dehors du dossier public

---

## 3. Tests du routeur (partie 4)

| Test                                     | Résultat observé                             | Conforme à l'attendu ? |
| ---------------------------------------- | -------------------------------------------- | ---------------------- |
| `GET /`                                  | retourne un code 200 ok et les en tetes HTTP | oui                    |
| `GET /equipements/`                      | retourne un code 200 ok et les en tetes HTTP | oui                    |
| `GET /equipements/3?q=x`                 | retourne un code 200 ok et les en tetes HTTP | oui                    |
| `GET /equipements/999`                   | erreur 404 et les en tetes HTTP              | oui                    |
| `GET /equipements/abc`                   | erreur 404 et les en tetes HTTP              | oui                    |
| `POST /equipements`                      | erreur 405 et les en tetes HTTP              | oui                    |
| `GET /prets/3/retour`                    | erreur 405 et les en tetes HTTP              | oui                    |
| `POST /prets/3/retour` (prêt déjà rendu) | erreur 409 et les en tetes HTTP              | oui                    |
| `GET /index.php`                         | erreur 404 et les en tetes HTTP              | oui                    |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : telechargement du fichier par le navigateur
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : code 404
- **Explication du risque** : si un fichier est placer dans public on pourrait y acceder directement depuis le navigateur.
- **Règle d'architecture retenue** :mettre les fichiers confidentiels en dehors de public

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 6
- **Essai seul avant le prompt (durée, résultat)** : 15 min avec de erreur dans la fonction
- **Prompt envoyé** : comment ecrire cette route ci de maniere plus lisibles avec php
- **Réponse retenue (résumé)** : fonction pour repartir les routes
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : simplifier la declaration des routes puis regarder les erreurs et demander l IA comment eviter cette erreur ci dans le routage avec php
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> les fichiers etait accessible depuis le navigateur maintenant ces fichiers ci ne sont plus disponibles depuis ce navigateur

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> pour permettre la securité des données confidentiels donc limites le risque d acces non autorise

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> elle contient l adresse demande par le navigateur , on peut l isoler notamment grace a parse_url .

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 est une erreur ou la methode ou la page n existe vraiment pas et 405 la methode ou la page existe mais n accepte pas la methode http get ou post utiliser

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start conserve le html produit temporairement en memoire(active la mise en memoire tampon). ob_get_clean recupere le html en memoire 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Presence des requetes sql directement dans l action

---

## 9. Bilan

- **Une notion maintenant claire** : erreur 404 et 405 
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : ob_start 
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.requete sql directement dans la logique metire
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence                                            | 1   | 2   | 3   | 4   |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☐   | ☒   |
| Écrire une expression régulière simple                | ☐   | ☐   | ☒   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☐   | ☒   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐   | ☐   | ☒   | ☐   |
| Notions de sécurité d'un serveur web                  | ☐   | ☐   | ☐   | ☒   |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
