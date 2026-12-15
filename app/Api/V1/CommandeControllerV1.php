<?php

namespace App\Api\v1;

use App\Api\Reponse;
use App\Models\CommandeModel;

class CommandeControllerV1
{
    /**
     * GET /api/v1/commandes
     *
     * Retourne la liste complète des commandes au format brut (v1).
     * Réponse 200 : tableau JSON d'objets
     *   [{ id, client, montant, statut, date_cmd }, …]
     *
     * Note : si la table est vide, renvoie `[]` (tableau vide = JSON valide).
     */
    public static function lister(): void
    {
        $commandes = CommandeModel::lister();
        Reponse::ok($commandes);
    }

    /**
     * GET /api/v1/commandes/@id
     *
     * Retourne une commande par son identifiant.
     *   - 200 : objet JSON { id, client, montant, statut, date_cmd }
     *   - 404 : { "erreur": "Commande introuvable" }
     *
     * Le paramètre de route arrive en string ; le typage `int` du paramètre
     * le caste automatiquement en PHP (strict_types désactivé par défaut).
     * On peut forcer le cast ci-dessous pour rester robuste si strict_types=1.
     */
    public static function lire(int $id): void
    {
        $commande = CommandeModel::trouver((int) $id);

        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        Reponse::ok($commande);
    }
}