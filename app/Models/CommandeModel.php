<?php

namespace App\Models;

use DateTime;
use Flight;

class CommandeModel
{
    /** Statuts autorisés (règle métier, alignée sur le DEFAULT SQL). */
    public const STATUTS = ['en_attente', 'payee', 'annulee', 'livree'];

    /** Statut par défaut (miroir du DEFAULT de la table). */
    public const STATUT_DEFAUT = 'en_attente';

    /** Format de date attendu pour `date_cmd`. */
    public const DATE_FORMAT = 'Y-m-d';

    // =================================================================
    // LECTURES
    // =================================================================

    /**
     * Liste les commandes, avec filtres et pagination facultatifs.
     *
     * @param string|null $statut   Filtre sur `statut` (null = pas de filtre)
     * @param int|null    $limite   Nombre max de lignes (null = pas de limite)
     * @param int         $decalage Offset (>= 0), utilisé seulement si $limite fourni
     *
     * @return array<int, array<string, mixed>>
     */
    public static function lister(
        ?string $statut = null,
        ?int    $limite = null,
        int     $decalage = 0
    ): array {
        $pdo    = Flight::db();
        $sql    = 'SELECT id, client, montant, statut, date_cmd FROM commandes';
        $params = [];

        if ($statut !== null) {
            $sql              .= ' WHERE statut = :statut';
            $params[':statut'] = $statut;
        }

        $sql .= ' ORDER BY id';

        // LIMIT / OFFSET : interpolés en tant qu'entiers (cast = aucune injection possible).
        // On évite ainsi PDO::PARAM_INT qui ne résout pas dans ce namespace.
        if ($limite !== null) {
            $sql .= ' LIMIT '  . max(0, (int) $limite)
                  . ' OFFSET ' . max(0, (int) $decalage);
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params); // $params vide = aucun paramètre lié

        return $stmt->fetchAll();
    }

    /**
     * Retourne une commande par id, ou null si absente.
     *
     * @return array<string, mixed>|null
     */
    public static function trouver(int $id): ?array
    {
        $pdo  = Flight::db();
        $stmt = $pdo->prepare(
            'SELECT id, client, montant, statut, date_cmd
               FROM commandes
              WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    // =================================================================
    // ÉCRITURES
    // =================================================================

    /**
     * Crée une commande et retourne son id.
     *
     * @param array<string, mixed> $data Doit contenir au minimum
     *                                   `client`, `montant`, `date_cmd`.
     *                                   `statut` est facultatif (défaut = STATUT_DEFAUT).
     */
    public static function creer(array $data): int
    {
        $pdo  = Flight::db();
        $stmt = $pdo->prepare(
            'INSERT INTO commandes (client, montant, statut, date_cmd)
             VALUES (:client, :montant, :statut, :date_cmd)'
        );
        $stmt->execute([
            ':client'   => $data['client'],
            ':montant'  => (int) $data['montant'],
            ':statut'   => $data['statut'] ?? self::STATUT_DEFAUT,
            ':date_cmd' => $data['date_cmd'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    /**
     * Met à jour une commande (remplacement complet, sémantique PUT).
     *
     * @return bool true  si au moins une ligne a été modifiée ;
     *              false si aucune ligne modifiée — peut signifier
     *                    soit "id inexistant", soit "valeurs identiques".
     *                    Le contrôleur doit vérifier l'existence AVANT
     *                    via trouver()/existe() pour distinguer un 404 d'un 200.
     */
    public static function modifier(int $id, array $data): bool
    {
        $pdo  = Flight::db();
        $stmt = $pdo->prepare(
            'UPDATE commandes
                SET client   = :client,
                    montant  = :montant,
                    statut   = :statut,
                    date_cmd = :date_cmd
              WHERE id = :id'
        );
        $stmt->execute([
            ':client'   => $data['client'],
            ':montant'  => (int) $data['montant'],
            ':statut'   => $data['statut'] ?? self::STATUT_DEFAUT,
            ':date_cmd' => $data['date_cmd'],
            ':id'       => $id,
        ]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Supprime une commande.
     *
     * @return bool true si une ligne a été supprimée, false sinon.
     */
    public static function supprimer(int $id): bool
    {
        $pdo  = Flight::db();
        $stmt = $pdo->prepare('DELETE FROM commandes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // =================================================================
    // VALIDATION (règles de gestion partagées web + API)
    // =================================================================

    /**
     * Valide les données d'une commande.
     *
     * @return array<string, string> Tableau `champ => message d'erreur`.
     *                               Vide = données valides.
     */
    public static function valider(array $data): array
    {
        $erreurs = [];

        // client : non vide
        if (!isset($data['client']) || trim((string) $data['client']) === '') {
            $erreurs['client'] = 'obligatoire';
        }

        // montant : entier positif ou nul
        if (!isset($data['montant'])
            || !is_numeric($data['montant'])
            || (int) $data['montant'] < 0
        ) {
            $erreurs['montant'] = 'entier positif attendu';
        }

        // statut : facultatif, mais si fourni il doit appartenir à STATUTS
        if (array_key_exists('statut', $data)
            && $data['statut'] !== null
            && !in_array($data['statut'], self::STATUTS, true)
        ) {
            $erreurs['statut'] = 'valeurs acceptées : ' . implode(', ', self::STATUTS);
        }

        // date_cmd : format strict AAAA-MM-JJ + date calendaire réelle
        if (!isset($data['date_cmd']) || !self::dateValide((string) $data['date_cmd'])) {
            $erreurs['date_cmd'] = 'format AAAA-MM-JJ attendu';
        }

        return $erreurs;
    }

    /**
     * Vérifie qu'une chaîne est une date calendaire réelle au format AAAA-MM-JJ.
     * Ex. : '2026-02-30' → false (n'existe pas), '2026-1-5' → false (format strict).
     */
    private static function dateValide(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $d = DateTime::createFromFormat('!' . self::DATE_FORMAT, $date);
        return $d !== false && $d->format(self::DATE_FORMAT) === $date;
    }
}