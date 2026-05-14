<?php
require_once __DIR__ . '/../config/database.php';

class Database {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getDBConnection();
    }
    
    public function getConnection() {
        return $this->pdo;
    }
  
    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? AND password = MD5(?)");
        $stmt->execute([$username, $password]);
        return $stmt->fetch();
    }

    public function getAllCategories() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function getCategory($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllPosts() {
        $stmt = $this->pdo->query("
            SELECT p.*, GROUP_CONCAT(c.name) as categories 
            FROM posts p
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories c ON pc.category_id = c.id
            GROUP BY p.id
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getPostsByCategory($category_id, $sort = 'date', $offset = 0, $limit = 5) {
        $orderBy = ($sort == 'views') ? 'p.views DESC' : 'p.created_at DESC';
        $stmt = $this->pdo->prepare("
            SELECT p.* FROM posts p
            JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
            ORDER BY $orderBy
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
  
    public function countPostsByCategory($category_id) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as total FROM posts p
            JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ?
        ");
        $stmt->execute([$category_id]);
        return $stmt->fetch()['total'];
    }

    public function getSimilarPosts($post_id, $category_id, $limit = 3) {
        $stmt = $this->pdo->prepare("
            SELECT p.* FROM posts p
            JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = ? AND p.id != ?
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$category_id, $post_id, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function incrementViews($post_id) {
        $stmt = $this->pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
        $stmt->execute([$post_id]);
    }
 
    public function getPost($id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, GROUP_CONCAT(c.id) as category_ids, GROUP_CONCAT(c.name) as category_names
            FROM posts p
            LEFT JOIN post_categories pc ON p.id = pc.post_id
            LEFT JOIN categories c ON pc.category_id = c.id
            WHERE p.id = ?
            GROUP BY p.id
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCategoriesWithRecentPosts() {
        $categories = $this->getAllCategories();
        foreach ($categories as &$category) {
            $stmt = $this->pdo->prepare("
                SELECT p.* FROM posts p
                JOIN post_categories pc ON p.id = pc.post_id
                WHERE pc.category_id = ?
                ORDER BY p.created_at DESC
                LIMIT 3
            ");
            $stmt->execute([$category['id']]);
            $category['recent_posts'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $categories;
    }

    public function addCategory($name, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        return $stmt->execute([$name, $description]);
    }

    public function deleteCategory($id) {
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
   
    public function addPost($title, $description, $content, $image, $categories) {
        $stmt = $this->pdo->prepare("INSERT INTO posts (title, description, content, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $content, $image]);
        $post_id = $this->pdo->lastInsertId();
        
        foreach ($categories as $cat_id) {
            $stmt = $this->pdo->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (?, ?)");
            $stmt->execute([$post_id, $cat_id]);
        }
        return $post_id;
    }
   
    public function deletePost($id) {
        $stmt = $this->pdo->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>