<?php
// src/ProductController.php

declare(strict_types=1);

namespace App;

use PDO;

class ProductController
{
    public function __construct(private PDO $pdo) {}

    // GET /api/products?category=...&brand=...&min_price=...&max_price=...&q=...&sort=price_asc&page=1&per_page=10
    public function index(array $query): void
    {
        $where = [];
        $params = [];

        if (!empty($query['category'])) {
            $where[] = 'category = :category';
            $params[':category'] = $query['category'];
        }
        if (!empty($query['brand'])) {
            $where[] = 'brand = :brand';
            $params[':brand'] = $query['brand'];
        }
        if (!empty($query['min_price'])) {
            $where[] = 'price >= :min_price';
            $params[':min_price'] = (float)$query['min_price'];
        }
        if (!empty($query['max_price'])) {
            $where[] = 'price <= :max_price';
            $params[':max_price'] = (float)$query['max_price'];
        }
        if (!empty($query['q'])) {
            $where[] = '(title LIKE :q OR description LIKE :q OR sku LIKE :q OR brand LIKE :q)';
            $params[':q'] = '%' . $query['q'] . '%';
        }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sortMap = [
            'price_asc'   => 'price ASC',
            'price_desc'  => 'price DESC',
            'created_desc'=> 'created_at DESC',
            'created_asc' => 'created_at ASC',
            'title_asc'   => 'title ASC',
            'title_desc'  => 'title DESC',
            'rating_desc' => 'rating_rate DESC',
        ];
        $orderBy = 'id DESC';
        if (!empty($query['sort']) && isset($sortMap[$query['sort']])) {
            $orderBy = $sortMap[$query['sort']];
        }

        $page = max(1, (int)($query['page'] ?? 1));
        $perPage = min(50, max(1, (int)($query['per_page'] ?? 10)));
        $offset = ($page - 1) * $perPage;

        $countSql = "SELECT COUNT(*) FROM products {$whereSql}";
        $stmt = $this->pdo->prepare($countSql);
        $stmt->execute($params);
        $total = (int)$stmt->fetchColumn();

        $sql = "SELECT * FROM products {$whereSql} ORDER BY {$orderBy} LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, is_int($v) || is_float($v) ? \PDO::PARAM_STR : \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        Response::json([
            'data' => $rows,
            'meta' => [
                'total' => $total,
                'page' => $page,
                'per_page' => $perPage,
                'total_pages' => (int)ceil($total / $perPage),
            ],
        ], 200);
    }

    // GET /api/products/{id}
    public function show(int $id): void
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            Response::json(['error' => 'Not found'], 404);
            return;
        }
        Response::json(['data' => $row], 200);
    }

    // POST /api/products
    public function create(array $data): void
    {
        $errors = $this->validate($data, true);
        if ($errors) {
            Response::json(['error' => 'Validation failed', 'details' => $errors], 400);
            return;
        }
        // unique sku
        $check = $this->pdo->prepare('SELECT id FROM products WHERE sku = :sku');
        $check->execute([':sku' => $data['sku']]);
        if ($check->fetch()) {
            Response::json(['error' => 'SKU already exists'], 409);
            return;
        }
        $sql = 'INSERT INTO products (sku, title, description, brand, category, price, image, stock, rating_rate, rating_count)
                VALUES (:sku, :title, :description, :brand, :category, :price, :image, :stock, :rating_rate, :rating_count)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':sku' => $data['sku'],
            ':title' => $data['title'],
            ':description' => $data['description'] ?? '',
            ':brand' => $data['brand'],
            ':category' => $data['category'],
            ':price' => (float)$data['price'],
            ':image' => $data['image'] ?? null,
            ':stock' => (int)($data['stock'] ?? 0),
            ':rating_rate' => isset($data['rating_rate']) ? (float)$data['rating_rate'] : null,
            ':rating_count' => isset($data['rating_count']) ? (int)$data['rating_count'] : null,
        ]);
        $id = (int)$this->pdo->lastInsertId();
        http_response_code(201);
        $this->show($id);
    }

    // PUT/PATCH /api/products/{id}
    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $exist = $stmt->fetch();
        if (!$exist) {
            Response::json(['error' => 'Not found'], 404);
            return;
        }
        if (isset($data['sku'])) {
            $check = $this->pdo->prepare('SELECT id FROM products WHERE sku = :sku AND id <> :id');
            $check->execute([':sku' => $data['sku'], ':id' => $id]);
            if ($check->fetch()) {
                Response::json(['error' => 'SKU already exists'], 409);
                return;
            }
        }
        $errors = $this->validate($data, false);
        if ($errors) {
            Response::json(['error' => 'Validation failed', 'details' => $errors], 400);
            return;
        }
        $fields = [];
        $params = [':id' => $id];
        $map = [
            'sku','title','description','brand','category','price','image','stock','rating_rate','rating_count'
        ];
        foreach ($map as $k) {
            if (array_key_exists($k, $data)) {
                $fields[] = "$k = :$k";
                $v = $data[$k];
                if ($k === 'price') $v = (float)$v;
                if ($k === 'stock' || $k === 'rating_count') $v = (int)$v;
                if ($k === 'rating_rate') $v = (float)$v;
                $params[":$k"] = $v;
            }
        }
        if (!$fields) {
            Response::json(['message' => 'No changes'], 200);
            return;
        }
        $sql = 'UPDATE products SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $this->show($id);
    }

    // DELETE /api/products/{id}
    public function destroy(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        if ($stmt->rowCount() === 0) {
            Response::json(['error' => 'Not found'], 404);
            return;
        }
        Response::json(['message' => 'Deleted'], 200);
    }

    private function validate(array $data, bool $creating): array
    {
        $errors = [];
        $required = ['sku','title','brand','category','price'];
        if ($creating) {
            foreach ($required as $k) {
                if (!isset($data[$k]) || $data[$k] === '') {
                    $errors[$k] = 'required';
                }
            }
        }
        if (isset($data['price']) && (!is_numeric($data['price']) || (float)$data['price'] < 0)) {
            $errors['price'] = 'must be >= 0';
        }
        if (isset($data['stock']) && (!is_numeric($data['stock']) || (int)$data['stock'] < 0)) {
            $errors['stock'] = 'must be >= 0';
        }
        if (isset($data['rating_rate']) && (!is_numeric($data['rating_rate']) || (float)$data['rating_rate'] < 0 || (float)$data['rating_rate'] > 5)) {
            $errors['rating_rate'] = 'must be 0..5';
        }
        if (isset($data['rating_count']) && (!is_numeric($data['rating_count']) || (int)$data['rating_count'] < 0)) {
            $errors['rating_count'] = 'must be >= 0';
        }
        return $errors;
    }
}
