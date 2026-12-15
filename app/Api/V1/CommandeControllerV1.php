<?php

namespace App\Api\v1;

use App\Api\Reponse;
use App\Models\CommandeModel;
use Flight;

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
        Reponse::ok(["data" => $commandes]);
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

        Reponse::ok(["data" => $commande]);
    }

    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);

        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if ($erreurs !== []) {
            $champ   = array_key_first($erreurs);
            $message = $champ . ' : ' . $erreurs[$champ];
            Reponse::erreur($message, 400);
            return;
        }

        $id = CommandeModel::creer($data);

        Flight::response()->header('Location', "/api/v1/commandes/$id");
        Reponse::ok(["data" => CommandeModel::trouver($id)], 201);
    }

    public static function modifier(int $id): void
    {
        if (CommandeModel::trouver($id) === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        $data = json_decode(Flight::request()->getBody(), true);

        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if ($erreurs !== []) {
            $champ   = array_key_first($erreurs);
            $message = $champ . ' : ' . $erreurs[$champ];
            Reponse::erreur($message, 400);
            return;
        }

        CommandeModel::modifier($id, $data);
        Reponse::ok(["data" => CommandeModel::trouver($id)]);
    }

    public static function supprimer(int $id): void
    {
        if (CommandeModel::trouver($id) === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }

        CommandeModel::supprimer($id);
        Flight::response()->status(204);
    }
}
