# Journal de la séance 1 : HTML, CSS et Bootstrap

|                          |                                               |
| ------------------------ | --------------------------------------------- |
| **Numéro ETU**           | ETU003580                                     |
| **Nom et prénom**        | Rakotomalala Rivomandresy Manohihasina        |
| **Date**                 | 21-12-2026                                    |
| **Durée réelle**         |                                               |
| **Dépôt public**         | https://github.com/Manohihasina/Mans_materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`      |
| **Dernier commit**       |                                               |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☒   | ☐   |
| Formulaire HTML                   | ☐   | ☐   | ☒   | ☐   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | ☒   | ☐   |
| Grille Bootstrap                  | ☐   | ☒   | ☐   | ☐   |
| Tests responsive                  | ☐   | ☒   | ☐   | ☐   |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                                                                                      | Difficulté rencontrée | Solution trouvée |
| ----- | ------ | -------------------------------------------------------------------------------------------------------------------------------------- | --------------------- | ---------------- |
| 16:00 | 1      | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé                                                  | Aucun                 |                  |
| 16:15 | 2      | Creer un formulaire pour de nouveau pret(formulaire.html),completer 4 trous,validation native reussi et observation d'un label cliquer | Aucun                 |                  |
| 16:45 | 3      | Habillage du site avec Bootsrtap en suivant le cahier de charge                                                                        | Aucun                 |                  |
| 17:30 | 4      | Teste de responsivité + correction des eventuels debordements                                                                          | Aucun                 |                  |
| 18:00 | 5      | Creation et mise en page de la page detail avec bootstrap                                                                              | Aucun                 |                  |
|       | 6      |                                                                                                                                        |                       |                  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : Permet d'adapter l'affichage de l application selon le support utilisé tablette,telephone,ordinateur.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : Ici l'id sert à l'identification d'un element dans html et le name permet de recuperer les valeur saisie dans le formulaire.C'est le name qui va servir à PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Elle se replie à  la largeur 768px . La classe responsable de ce seuil est celle ci class= "navbar-expand-md".

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 4
- **Essai seul avant le prompt** (durée, résultat) : 15 à 20 min a chercher la regle de responsivité des tableaux dans le site bootstrap
- **Prompt envoyé** : Comment rendre responsive un tableau pour un telephone.
- **Réponse retenue** (résumé) : Ajouter ceci : div class="table-responsive"
- **Réponse rejetée ou modifiée**, avec la raison : reduire le tableau car ca rend les textes illisibles
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : documentation sur le site de bootstrap
- **Apprentissage** (une phrase, avec vos mots) : pour permettre a un tableau d etre responsive sans detruire le design de l application ou rapetir les éléments du tableau on peut utiliser cette class ci dessus .

### Échange n° 2

- **Partie / niveau** : 6 niveau 3
- **Essai seul avant le prompt** : chercher dans le site de bootstrap pendant 10 min mais aucun recherche compatible
- **Prompt envoyé** : comment appliquer un theme sombre avec bootstrap
- **Réponse retenue** : script JS de quelque lignes + bouton mode sombre 
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : comment appliquer un mode sombre avec JS

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Regarder le site offciel de bootstrap apres quelque difficulté consulter l'IA et demander comment appliquer un theme sombre avec bootstrap
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : 

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header : contient l'en tete d'une page (logo,titre,navigation,...)
> nav : contient les liens du site
> main : contient les contenu principal
> footer: informations de bas de page (contact,copyright,...)

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> C'est pour permettre une meilleure experience utilisateur dans l'interface

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> col-md-6 à 500 px l element occupe encore toutes la largeur mais col-md-6 à 900 l element occupe la moitie ou 50% de la largeur

**4. Différence entre `container` et `container-fluid`**

> container-fluid occupe 100% de la largeur ; et container laisse un peu de marge sur les cotés

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> c'est le style.css qui a la priorité

**6. Intérêt et coût d'un framework CSS**

> Permet de mettre rapidement des css sans tout coder de nouveau , facilite la responsivité du site et des modification du design

---

## 7. Bilan

- **Une notion maintenant claire** : theme sombre et claire ,
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : script JS du mode sombre et claire
- **Part du travail assistée par l'IA** (estimation en %) : 15%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☐   | ☒   |
| Formulaire HTML                   | ☐   | ☐   | ☐   | ☒   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | ☐   | ☒   |
| Grille Bootstrap                  | ☐   | ☐   | ☐   | ☒   |
| Tests responsive                  | ☐   | ☐   | ☐   | ☒   |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
