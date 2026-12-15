<?php

class CoffretModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = 'SELECT p.*, c.nom AS composants
                FROM produits p
                JOIN composition_coffret cc ON cc.coffret_id = p.id
                JOIN composants c ON c.id = cc.composant_id
                ORDER BY p.id, c.id';

        $coffrets = [];
        foreach ($this->db->query($sql)->fetchAll() as $row) {
            $id = $row['id'];
            $coffrets[$id]['nom'] = $row['nom'];
            $coffrets[$id]['img'] = $row['img'] ?? null;
            $coffrets[$id]['composants'][] = $row['composants'];
        }
        return $coffrets;
    }
}
