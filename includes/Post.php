<?php

require_once __DIR__ . '/Database.php';

class Post {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getById($id) {
        $sql = "SELECT * FROM posts WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }

    public function getByCategory($categoryId, $orderBy = 'created_at', $orderDir = 'DESC', $limit = 10, $offset = 0) {
        $allowedOrders = ['created_at', 'views', 'title'];
        $orderBy = in_array($orderBy, $allowedOrders) ? $orderBy : 'created_at';
        $orderDir = strtoupper($orderDir) === 'ASC' ? 'ASC' : 'DESC';

        $sql = "
            SELECT DISTINCT p.* 
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
            ORDER BY p.{$orderBy} {$orderDir}
            LIMIT ? OFFSET ?
        ";
        return $this->db->fetchAll($sql, [$categoryId, $limit, $offset]);
    }

    public function getCountByCategory($categoryId) {
        $sql = "
            SELECT COUNT(DISTINCT p.id) as count 
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
        ";
        $result = $this->db->fetchOne($sql, [$categoryId]);
        return $result['count'] ?? 0;
    }

    public function getCategories($postId) {
        $sql = "
            SELECT c.* 
            FROM categories c
            INNER JOIN post_categories pc ON c.id = pc.category_id
            WHERE pc.post_id = ?
        ";
        return $this->db->fetchAll($sql, [$postId]);
    }

    public function incrementViews($id) {
        $sql = "UPDATE posts SET views = views + 1 WHERE id = ?";
        $this->db->query($sql, [$id]);
    }

    public function getSimilar($postId, $categoryIds, $limit = 3) {
        if (empty($categoryIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $sql = "
            SELECT DISTINCT p.* 
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id IN ({$placeholders})
            AND p.id != ?
            ORDER BY p.views DESC, p.created_at DESC
            LIMIT ?
        ";
        
        $params = array_merge($categoryIds, [$postId, $limit]);
        return $this->db->fetchAll($sql, $params);
    }

    public function create($title, $description, $content, $image, $categoryIds = []) {
        $sql = "INSERT INTO posts (title, description, content, image, created_at) VALUES (?, ?, ?, ?, NOW())";
        $this->db->query($sql, [$title, $description, $content, $image]);
        $postId = $this->db->lastInsertId();

        if (!empty($categoryIds)) {
            $this->attachCategories($postId, $categoryIds);
        }

        return $postId;
    }

    private function attachCategories($postId, $categoryIds) {
        $sql = "INSERT INTO post_categories (post_id, category_id) VALUES (?, ?)";
        foreach ($categoryIds as $categoryId) {
            $this->db->query($sql, [$postId, $categoryId]);
        }
    }
}

