<?php
class Connexion {
    private static $cnx = null;

    public static function getConnexion() {
        if (self::$cnx === null) {
            $dbhost = 'mysql-nessar.alwaysdata.net';
            $dbbase = 'nessar_tourisme';
            $dbuser = 'nessar';
            $dbpwd  = 'Italia16.$nk';

            try {
                self::$cnx = new PDO("mysql:host=$dbhost;dbname=$dbbase;charset=utf8mb4", $dbuser, $dbpwd);
                self::$cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die(json_encode(["success" => false, "message" => "Erreur de connexion BDD"]));
            }
        }
        return self::$cnx;
    }
}
?>
