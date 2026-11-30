# CLAUDE.md

## Conventions de nommage des commits

Les messages de commit sont rédigés **en français**, sur ce modèle :

```
<Verbe au présent> <ce qui change> (#<numéro de PR>)
```

Exemples tirés de l'historique :

```
Renomme le projet en sesame et ajoute le README (#1)
Ajoute un CLAUDE.md avec les conventions de nommage des commits (#2)
```

### Règles

- **Verbe en tête, au présent de l'indicatif, 3e personne du singulier** : `Ajoute`, `Corrige`, `Renomme`, `Supprime`, `Met à jour`, `Remplace`…
  - Pas d'infinitif (`Ajouter`), pas de participe passé (`Ajouté`), pas de nom (`Ajout de…`).
- **Majuscule** au premier mot uniquement, **pas de point final**.
- **Une seule ligne de titre courte** (environ 72 caractères au maximum) qui dit *ce que fait* le commit. Si une explication est utile, la mettre dans le corps, après une ligne vide.
- **Plusieurs changements liés** : les relier par `et` (`Renomme … et ajoute …`).
- **Numéro de PR entre parenthèses à la fin** du commit qui arrive sur `main` : `(#12)`.
  - Les PR sont fusionnées en **un seul commit** (squash) : `main` ne contient pas de commits `Merge pull request …`.
  - Sur une branche de travail, avant l'ouverture de la PR, le numéro est omis.
- Ne pas mentionner le nom de branche, l'outil ou le modèle utilisé dans le titre.
