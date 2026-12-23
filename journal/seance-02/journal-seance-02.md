# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                               |                                               |
| ----------------------------- | --------------------------------------------- |
| **Numéro ETU**                | ETU 3580                                      |
| **Nom et prénom**             | Rakotomalala Rivomandresy Manohihasina        |
| **Date**                      | 22-12-2026                                    |
| **Durée réelle**              |                                               |
| **Dépôt public**              | https://github.com/Manohihasina/Mans_materiel |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md`      |
| **Dernier commit**            |                                               |
| **Système et version de PHP** | Windows : PHP 8.6.1                           |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1   | 2   | 3   | 4   |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☐   | ☒   |
| Connexion et requêtes avec PDO         | ☐   | ☐   | ☐   | ☒   |
| Requêtes préparées                     | ☐   | ☐   | ☐   | ☒   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☐   | ☒   |
| Échappement et failles XSS             | ☐   | ☐   | ☒   | ☐   |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                   | Difficulté rencontrée                                   | Solution trouvée                      |
| ----- | ------ | ----------------------------------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------- |
| 14h   | 1      | Creation des fichiers correspondants aux parties 1 et creation du base              | aucun                                                   |                                       |
| 14h15 | 2      | creation page liste php                                                             | aucun                                                   |                                       |
| 14h30 | 3      | Application du cahier de charge du formulaire.php                                   | aucun                                                   |                                       |
| 15h25 | 4      | Application du cahier de charge du detail.php                                       | aucun                                                   |                                       |
| 15h50 | 5      | Separation des header et footer en un fichier puis include dans les autres fichiers | aucun                                                   |                                       |
| 16h10 | 6      | Testes des injections SQL et faille XSS                                             | pas vraiment compris les consignes dans l injection SQL | demander a l'IA plus de clarification |
| 16h30 | 7      | Ajouter la fonctionnalite d'enregistrer retour                                      | aucun                                                   |                                       |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :Pour le premier execution il cree la base et tout les tables et données ,ensuite pour la deuxieme execution le fichier existe deja donc il supprime les tables s'il existent et recree les tables et donnée.
> Ermode_exception permet le declenchement d'une exception a cause d une erreur sans cela il renvoie juste false en cas d erreur
> Le fichier .sqlite n'est pas versionné car il a etait mis dans gitignore ce permet de ne pas versionné les fichiers qui sont initiez dedans

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : La difference entre ces deux syntaxe sont juste la facon d ecrire mais ils font la meme chose affiche les contenus. Pour convertir sa valeur en nombre entier

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :La page s'actualise juste et n'affiche rien d anormal pas de doublon . Non le resultat sera different sans redirection

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : environ des centaines de lignes etaient identiques . Tout deux font la meme chose mais require est plus stricte. Elles ont le meme espace de variable ce qui peut provoquer des conflite et erreurs

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non elle ne suffit pas à elle seule et ils ne sont par interchangeables car ils protegent contre des failles differentes.

---

## 3. Tests du formulaire (partie 3)

| Test                                                                             | Résultat observé | Conforme au cahier des charges ? |
| -------------------------------------------------------------------------------- | ---------------- | -------------------------------- |
| Formulaire vide                                                                  | affiche erreur   | oui                              |
| E-mail invalide                                                                  | erreur           | oui                              |
| Retour antérieur à la sortie                                                     | erreur           | oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                      | aucun erreur,    | oui                              |
| Actualisation (F5) après enregistrement                                          | aucun doublon    | oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |                  |                                  |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 / niv 1
- **Essai seul avant le prompt** (durée, résultat) : 20 min j'ai obtenu le resultat que je voulais mais code dans html trop long
- **Prompt envoyé** : comment transformer en fonction le bloc if disponible couleur = vert .... ,
- **Réponse retenue** (résumé) : fonction utilisant match pour raccourcir le code
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : dans navigateur
- **Apprentissage** (une phrase, avec vos mots) : utilisation du methode match dans php pour raccourcir le code et eviter les if et else

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée                    | Correction                                                                          | Comment l'éviter                                     |
| ---------------------- | -------------------------------- | ----------------------------------------------------------------------------------- | ---------------------------------------------------- |


---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Ajout d'un bouton enregistrer retour pour les prets en cours creation fonction getPretEnCours c'est a dire date retour effective est null , puis quand on appuye sur le bouton recupere par get l id de l equipement et recupere le current date pour le mettre dans date retour effective et remettre l etat en disponible grace a une fonction 
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> Get permet de recuperer les informations depuis le serveur . Post lui envoye des données au serveur pour servir au fonction

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour eviter les injections sql et securiser les données 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Elle permet de convertir des caracters speciaaux en html Evite une faille XSS

**4. Pourquoi rediriger après un POST réussi ?**

> Pour tout eviter les doublons et de reinitialiser le navigateur

**5. Différence entre `include` et `require`**

> les deux designes une meme methode integrer le contenu d un autre fichier mais require est plus stricte si il y a une erreur il arrete tout tandis que include lui continue parfois son script

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Par exemple si le header change on devra changer le header de toutes les autres pages et de meme pour le footer

---

## 9. Bilan

- **Une notion maintenant claire** : les failles XSS 
- **Une notion encore floue** : les injections SQL
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence                             | 1   | 2   | 3   | 4   |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☐   | ☒   |
| Connexion et requêtes avec PDO         | ☐   | ☐   | ☐   | ☒   |
| Requêtes préparées                     | ☐   | ☐   | ☐   | ☒   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☐   | ☒   |
| Échappement et failles XSS             | ☐   | ☐   | ☒   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
