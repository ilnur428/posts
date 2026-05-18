<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class PostRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function findLatestByCategoryId(int $categoryId, int $limit = 3): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.* FROM posts p
             JOIN post_categories pc ON p.id = pc.post_id
             WHERE pc.category_id = :category_id
             ORDER BY p.created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findByCategory(string $categorySlug, string $sort = 'date', int $page = 1, int $perPage = 9): array
    {
        $orderBy = $sort === 'views' ? 'p.views DESC' : 'p.created_at DESC';
        $offset  = ($page - 1) * $perPage;

        $stmt = $this->pdo->prepare(
            "SELECT DISTINCT p.* FROM posts p
             JOIN post_categories pc ON p.id = pc.post_id
             JOIN categories c ON pc.category_id = c.id
             WHERE c.slug = :slug
             ORDER BY {$orderBy}
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':slug', $categorySlug, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countByCategory(string $categorySlug): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(DISTINCT p.id) FROM posts p
             JOIN post_categories pc ON p.id = pc.post_id
             JOIN categories c ON pc.category_id = c.id
             WHERE c.slug = :slug'
        );
        $stmt->execute([':slug' => $categorySlug]);
        return (int) $stmt->fetchColumn();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM posts WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $post = $stmt->fetch();

        if ($post === false) {
            return null;
        }

        $stmt = $this->pdo->prepare(
            'SELECT c.* FROM categories c
             JOIN post_categories pc ON c.id = pc.category_id
             WHERE pc.post_id = :post_id
             ORDER BY c.name ASC'
        );
        $stmt->execute([':post_id' => $post['id']]);
        $post['categories'] = $stmt->fetchAll();

        return $post;
    }

    public function findSimilar(int $postId, int $limit = 3): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT DISTINCT p.* FROM posts p
             JOIN post_categories pc ON p.id = pc.post_id
             WHERE pc.category_id IN (
                 SELECT category_id FROM post_categories WHERE post_id = :post_id
             )
             AND p.id != :exclude_id
             ORDER BY p.created_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':post_id', $postId, PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $postId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function incrementViews(int $postId): void
    {
        $stmt = $this->pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = :id');
        $stmt->execute([':id' => $postId]);
    }
}
