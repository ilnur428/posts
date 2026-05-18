<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class CategoryRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function findAll(): array
    {
        return $this->pdo
            ->query('SELECT * FROM categories ORDER BY name ASC')
            ->fetchAll();
    }

    public function findAllHavingPosts(): array
    {
        return $this->pdo
            ->query(
                'SELECT DISTINCT c.* FROM categories c
                 JOIN post_categories pc ON c.id = pc.category_id
                 ORDER BY c.name ASC'
            )
            ->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }
}
