<?php
namespace App;

class Product
{
    private \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }

    public function getList(?int $categoryId = null, string $sort = 'new'): array
    {
        $allowedSorts = ['cheap','alpha','new'];
        if (!in_array($sort, $allowedSorts, true)) $sort = 'new';

        $order = match($sort) {
            'cheap' => 'price ASC',
            'alpha' => 'name ASC',
            default => 'created_at DESC',
        };

        if ($categoryId) {
            $stmt = $this->db->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY $order");
            $stmt->execute([$categoryId]);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM products ORDER BY $order");
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }
}
