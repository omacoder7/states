<?php

require_once __DIR__ . '/Database.php';

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->db->fetchAll($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }

    public function getWithPosts($limit = 3) {
        $sql = "
            SELECT DISTINCT c.*, 
                   (SELECT COUNT(*) FROM post_categories pc WHERE pc.category_id = c.id) as post_count
            FROM categories c
            INNER JOIN post_categories pc ON c.id = pc.category_id
            HAVING post_count > 0
            ORDER BY c.name ASC
        ";
        
        $categories = $this->db->fetchAll($sql);
        
        foreach ($categories as &$category) {
            $category['posts'] = $this->getLatestPosts($category['id'], $limit);
        }
        
        return $categories;
    }

    public function getLatestPosts($categoryId, $limit = 3) {
        $sql = "
            SELECT p.* 
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
            ORDER BY p.created_at DESC
            LIMIT ?
        ";
        return $this->db->fetchAll($sql, [$categoryId, $limit]);
    }

    public function getPostsCount($categoryId) {
        $sql = "
            SELECT COUNT(*) as count 
            FROM post_categories 
            WHERE category_id = ?
        ";
        $result = $this->db->fetchOne($sql, [$categoryId]);
        return $result['count'] ?? 0;
    }

    public function create($name, $description) {
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        $this->db->query($sql, [$name, $description]);
        return $this->db->lastInsertId();
    }
}

