# Répartition des tâches — TP Webservices REST versionnés (avec suivi de durée)

> **Convention** : les durées sont en **minutes**.  
> `Durée réalisée` = `—` tant que la tâche n'est pas faite ; `Durée restante` = `Durée cible` tant que rien n'est commencé. À mettre à jour au fil du TP (idéalement dans `Suivi-TP-Webservice.md`).  
> Pour les tâches en binôme, la durée indiquée est le **total binôme** (temps calendaire), pas la somme des efforts individuels.

---

## Phase 0 — Préparation (binôme, cible 15 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 0.1 | Créer la branche `etape-1-webservice` | Fana | 1 | 2 | — | 2 |
| 0.2 | Poser le tag `v0` sur l'état actuel | Olivier | 0.1 | 2 | — | 2 |
| 0.3 | Vérifier démarrage de l'app + affichage HTML | Binôme | 0.2 | 5 | — | 5 |
| 0.4 | Vérifier `curl -i /commandes` | Olivier | 0.3 | 6 | — | 6 |

**Sous-total Phase 0 : 15 min** (cible) / 0 réalisé / 15 restant

---

## Phase 1 — Extraction du modèle (Fana, cible 20 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 1.1 | Créer `CommandeModel.php` (5 méthodes, requêtes préparées) | Fana | 0.4 | 12 | — | 12 |
| 1.2 | Refactorer les routes web pour appeler le modèle | Fana | 1.1 | 5 | — | 5 |
| 1.3 | Vérifier qu'aucun SQL ne reste dans routes/vues | Fana | 1.2 | 3 | — | 3 |

**Sous-total Phase 1 : 20 min**

**Commit** : `refactor: extraction du modèle Commande`

---

## Phase 2 — API v1 lecture (Fana + Olivier, cible 20 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 2.1 | Créer `api/routes.php` + groupe `/api/v1` | Fana | 1.3 | 4 | — | 4 |
| 2.2 | Créer `CommandeControllerV1.php` (`lister`, `lire`) | Fana | 2.1 | 7 | — | 7 |
| 2.3 | Charger `api/routes.php` dans `index.php` | Fana | 2.1 | 2 | — | 2 |
| 2.4 | Tester `GET /api/v1/commandes` et `/1` | Fana | 2.2, 2.3 | 4 | — | 4 |
| 2.5 | Répondre aux questions 1 & 2 (table vide, HTML vs JSON) | Olivier | 2.4 | 3 | — | 3 |

**Sous-total Phase 2 : 20 min** (dont Fana 17, Olivier 3)

**Commit** : `feat(api): GET /api/v1/commandes`

---

## Phase 3 — Codes HTTP et 404 JSON (Fana, cible 15 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 3.1 | Compléter `lire()` avec réponse 404 JSON | Fana | 2.4 | 4 | — | 4 |
| 3.2 | Créer `api/Reponse.php` (`ok`, `erreur`) | Fana | 3.1 | 5 | — | 5 |
| 3.3 | Configurer `Flight::map('notFound', …)` JSON pour `/api/*` | Fana | 3.2 | 4 | — | 4 |
| 3.4 | Tester `/commandes/99999` et `/api/v1/inconnu` | Fana | 3.3 | 2 | — | 2 |

**Sous-total Phase 3 : 15 min**

**Commit** : `feat(api): réponses d'erreur JSON`

---

## Phase 4 — Écriture v1 : POST / PUT / DELETE (Olivier, cible 25 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 4.1 | `POST /commandes` → 201 + en-tête `Location` | Olivier | 3.4 | 8 | — | 8 |
| 4.2 | `PUT /commandes/@id` → 200 / 400 / 404 | Olivier | 4.1 | 8 | — | 8 |
| 4.3 | `DELETE /commandes/@id` → 204 / 404 | Olivier | 4.2 | 5 | — | 5 |
| 4.4 | Vérifier visibilité sur la page web `/commandes` | Olivier | 4.3 | 4 | — | 4 |

**Sous-total Phase 4 : 25 min**

**Commit** : `feat(api): création, modification, suppression`

---

## Phase 5 — Validation partagée (Fana, cible 15 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 5.1 | Ajouter `CommandeModel::valider()` | Fana | 4.4 | 6 | — | 6 |
| 5.2 | Appeler `valider()` dans `POST` et `PUT` → 400 JSON | Fana | 5.1 | 4 | — | 4 |
| 5.3 | Appeler la **même** méthode dans le formulaire web | Fana | 5.1 | 3 | — | 3 |
| 5.4 | Tester `curl` avec `{"client":"","montant":-5}` | Fana | 5.2 | 2 | — | 2 |

**Sous-total Phase 5 : 15 min**

**Commit** : `feat(api): validation partagée`

---

## Phase 6 — Exercice versionnement (Olivier, en parallèle, cible 20 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 6.1 | Classer les 6 changements (compatible / cassant) | Olivier | — | 12 | — | 12 |
| 6.2 | Justifier chaque classement dans le suivi | Olivier | 6.1 | 8 | — | 8 |

**Sous-total Phase 6 : 20 min** — peut démarrer dès la phase 0 terminée

---

## Phase 7 — Tests de non-régression v1 (Olivier, cible 15 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 7.1 | Écrire `tests/v1.sh` (≥ 6 appels curl, 404 + validation inclus) | Olivier | 5.4 | 8 | — | 8 |
| 7.2 | Enregistrer les réponses de référence dans `/tmp/v1_*.json` | Olivier | 7.1 | 4 | — | 4 |
| 7.3 | Rejouer le script et vérifier stabilité | Olivier | 7.2 | 3 | — | 3 |

**Sous-total Phase 7 : 15 min** — **bloquant** pour la phase 8

---

## Phase 8 — Version 2 (Olivier + Fana, cible 40 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 8.1 | `lister(?statut, ?limite, ?decalage)` **compatible** | Olivier | 7.3 | 6 | — | 6 |
| 8.2 | Ajouter `CommandeModel::compter(?statut)` | Olivier | 8.1 | 4 | — | 4 |
| 8.3 | Créer `CommandePresenterV1` + l'appliquer dans le contrôleur v1 (réponse inchangée) | Olivier | 8.1 | 4 | — | 4 |
| 8.4 | Créer `CommandePresenterV2` (enveloppe, `date_commande`, `{valeur, devise}`) | Olivier | 8.2 | 5 | — | 5 |
| 8.5 | Créer `CommandeControllerV2` (pagination, filtre, erreurs champ par champ) | Olivier | 8.4 | 8 | — | 8 |
| 8.6 | Ajouter le groupe `/api/v2` dans `api/routes.php` | Olivier | 8.5 | 3 | — | 3 |
| 8.7 | Relancer `tests/v1.sh` + `diff` → **aucun changement** | Olivier | 8.6 | 2 | — | 2 |
| 8.8 | Tester `curl "/api/v2/commandes?page=1&limite=5&statut=payee"` | Olivier | 8.6 | 1 | — | 1 |
| 8.9 | Écrire `tests/v2.sh` | Olivier | 8.8 | 4 | — | 4 |
| 8.10 | Répondre aux 3 questions de la partie 7 dans le suivi | Fana | 8.7 | 3 | — | 3 |

**Sous-total Phase 8 : 40 min** (dont Olivier 37, Fana 3)

**Commit** : `feat(api): version 2`

---

## Phase 9 — Dépréciation de la v1 (Fana + Olivier, cible 15 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 9.1 | Créer `api/DeprecationMiddleware.php` (3 en-têtes) | Fana | 8.7 | 5 | — | 5 |
| 9.2 | Appliquer le middleware au groupe `/api/v1` | Fana | 9.1 | 3 | — | 3 |
| 9.3 | Vérifier les en-têtes via `curl -i` | Fana | 9.2 | 2 | — | 2 |
| 9.4 | Vérifier `/api/v9/commandes` → 404 JSON | Olivier | 9.2 | 3 | — | 3 |
| 9.5 | Relancer `tests/v1.sh` (comparaison corps uniquement) | Olivier | 9.3 | 2 | — | 2 |

**Sous-total Phase 9 : 15 min** (dont Fana 10, Olivier 5)

**Commit** : `feat(api): dépréciation de la v1`

---

## Phase 10 — Documentation (binôme, cible 20 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 10.1 | `docs/API.md` : liste des routes v1 et v2 | Fana | 9.5 | 5 | — | 5 |
| 10.2 | Exemples `curl` + réponses pour chaque route | Fana | 10.1 | 4 | — | 4 |
| 10.3 | Tableau des différences v1/v2 | Olivier | 10.1 | 3 | — | 3 |
| 10.4 | Calendrier (dépréciation + Sunset) + conseil de migration (≤ 5 lignes) | Olivier | 10.3 | 3 | — | 3 |
| 10.5 | Compléter `Suivi-TP-Webservice.md` (usage IA, réponses) | Binôme | 10.2, 10.4 | 5 | — | 5 |

**Sous-total Phase 10 : 20 min** (dont Fana 9, Olivier 6, binôme 5)

---

## Phase 11 — Bonus (facultatif, cible 20 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 11.1 | `GET /api` listant les versions + état | Fana | 9.5 | 5 | — | 5 |
| 11.2 | En-tête `X-API-Version` global | Olivier | 9.5 | 3 | — | 3 |
| 11.3 | Négociation par `Accept` | Olivier | 11.2 | 5 | — | 5 |
| 11.4 | Tests automatisés (PHPUnit ou script) | Fana | 9.5 | 7 | — | 7 |

**Sous-total Phase 11 : 20 min** — **à n'activer que si le temps le permet** (choisir 1–2 items max)

---

## Phase 12 — Livrables finaux (binôme, cible 10 min)

| ID | Tâche | Resp. | Dépend de | Durée cible | Durée réalisée | Durée restante |
|----|-------|-------|-----------|------------:|---------------:|---------------:|
| 12.1 | Vérifier la structure conforme à la section 2 | Fana | 10.5 | 4 | — | 4 |
| 12.2 | Poser le tag `v1.0-api` sur le dernier commit | Olivier | 12.1 | 2 | — | 2 |
| 12.3 | Relire l'historique Git (1 commit par partie) | Binôme | 12.2 | 4 | — | 4 |

**Sous-total Phase 12 : 10 min**

---

## Vue d'ensemble de la parallélisation

```
Phase 0 ─┬─ 1 (Fana) ─ 2 (Fana) ─ 3 (Fana) ─ 4 (Olivier) ─ 5 (Fana)
         │                                                      │
         └─ 6 (Olivier, exercice) ────────────────────────────┤
                                                                │
         7 (Olivier, tests v1) ─ 8 (Olivier, v2) ─ 9 (Fana, dépréciation)
                                                        │
                                        10 (binôme, doc) ─ 12 (livrables)
                                        11 (bonus, optionnel)
```

**Points de synchronisation critiques (binôme)** :
1. Fin phase 1 → Olivier peut attaquer la partie 4
2. Fin phase 5 → Olivier écrit les tests de référence (phase 7)
3. Fin phase 7 → Olivier peut modifier le modèle pour la v2 (phase 8)
4. Fin phase 8 → Fana applique la dépréciation (phase 9)
5. Fin phase 9 → documentation (10) et tag final (12)

---

## Récapitulatif par personne

| Personne | Phases portées | Durée cible totale (hors bonus) |
|----------|----------------|-------------------------------:|
| **Fana** | 0 (partiel), 1, 2, 3, 5, 8.10, 9, 10, 12 | ≈ **1 h 50** |
| **Olivier** | 0 (partiel), 2.5, 4, 6, 7, 8, 9.4–9.5, 10, 12 | ≈ **2 h 20** |
| **Binôme (calendaire)** | 0, 10, 12 | ≈ **45 min** de travail commun |

**Charge totale du TP** : ≈ **2 h 30 à 2 h 45** de temps calendaire effectif (hors bonus), ce qui laisse une marge de **15 à 30 min** sur les 3 h prévues pour :
- les imprévus techniques (BD, FlightPHP, curl),
- la relecture croisée avant les commits,
- le remplissage du `Suivi-TP-Webservice.md`.