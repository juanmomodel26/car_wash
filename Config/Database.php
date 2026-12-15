<?php
// One PDO connection shared by every model.

class Database
{
    private const DSN  = 'mysql:host=localhost;dbname=projet_lavage;charset=utf8';
    private const USER = 'root';
    private const PASS = 'caribou';

    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(self::DSN, self::USER, self::PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}
