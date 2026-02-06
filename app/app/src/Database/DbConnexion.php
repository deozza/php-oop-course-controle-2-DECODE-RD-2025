<?php

namespace App\Database;


class DbConnexion {
    private \PDO | null $connexion;

    public static function setConnexion(Dsn $dsn): void {
        $connexion = new \PDO($dsn->getDsn(), $dsn->getUser(), $dsn->getPassword());
        self::$connexion = $connexion;
    }

    public static function getConnexion(): \PDO {
        return self::$connexion;
    }

    public static function deleteConnexion(): void {
        self::$connexion = null;
    }
}
