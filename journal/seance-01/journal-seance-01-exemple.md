# Journal de la séance 1 : HTML, CSS et Bootstrap

> **VERSION EXEMPLE, PARTIELLE.** Seule la première ligne de chaque rubrique est remplie, pour montrer le format et le niveau de détail attendus. L'étudiant, le numéro ETU et les valeurs sont fictifs. Le reste est à rédiger avec vos propres constats : un journal recopié n'a aucune valeur.

|                          |                                                             |
| ------------------------ | ----------------------------------------------------------- |
| **Numéro ETU**           | ETU000000 *(fictif)*                                        |
| **Nom et prénom**        | EXEMPLE Aina *(fictif)*                                     |
| **Date**                 | 22/01/2027                                                  |
| **Durée réelle**         |                                                             |
| **Dépôt public**         | https://github.com/exemple-aina/m1-pret-materiel *(fictif)* |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`                    |
| **Dernier commit**       |                                                             |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☒   | ☐   |
| Formulaire HTML                   | ☐   | ☐   | ☐   | ☐   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | ☐   | ☐   |
| Grille Bootstrap                  | ☐   | ☐   | ☐   | ☐   |
| Tests responsive                  | ☐   | ☐   | ☐   | ☐   |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                     | Difficulté rencontrée                                           | Solution trouvée                                           |
| ----- | ------ | ------------------------------------------------------------------------------------- | --------------------------------------------------------------- | ---------------------------------------------------------- |
| 14:15 | 1      | Squelette `liste.html` complété (8 trous), 4 équipements saisis, validateur W3C passé | 2 erreurs au validateur : `<th>` hors `<tr>` et `lang` manquant | Relu le message d'erreur ligne par ligne, corrigé en 5 min |
|       | 2      |                                                                                       |                                                                 |                                                            |
|       | 3      |                                                                                       |                                                                 |                                                            |
|       | 4      |                                                                                       |                                                                 |                                                            |
|       | 5      |                                                                                       |                                                                 |                                                            |
|       | 6      |                                                                                       |                                                                 |                                                            |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. *(Réponse à poursuivre avec `thead` et `tbody`.)*

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 12 min. J'avais mis `col-6` sur mes deux dates : elles restaient côte à côte même sur mobile, alors que je voulais les empiler.
- **Prompt envoyé** : « Dans Bootstrap 5, explique la différence entre `col-6` et `col-md-6` avec un exemple pour deux champs de formulaire. Ne génère pas toute la page. »
- **Réponse retenue** (résumé) : `col-6` prend 50 % de la largeur à toutes les tailles. `col-md-6` prend 100 % sous 768 px et 50 % au-dessus.
- **Réponse rejetée ou modifiée**, avec la raison : l'IA proposait aussi une version avec 4 niveaux de breakpoints. Rejetée : inutile pour deux champs, et non demandée.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page *Grid system* de la documentation, puis test à 500 px et 900 px dans les outils de développement.
- **Apprentissage** (une phrase, avec vos mots) : sans préfixe, une colonne ne change jamais de comportement. Le préfixe `md` dit « à partir de cette largeur ».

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

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Les accents s'affichaient « Ã©quipements » | Fichier enregistré en Windows-1252 alors que `meta charset` annonçait UTF-8 | Réenregistré en UTF-8 dans l'éditeur | Régler l'éditeur sur UTF-8 par défaut |
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, Tailwind en parallèle
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste *(valeurs fictives)* | environ 30 | environ 60 |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` : en-tête de la page ou d'une section (titre, navigation). *(À poursuivre avec trois autres balises.)*

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** : la logique des breakpoints de la grille (`col-md-6` signifie « à partir de 768 px »).
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
