<?php
// public/api/index.php
declare(strict_types=1);

require_once __DIR__ . '/../../src/Response.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/ProductController.php';

use App\Response;
use App\Database;
use App\ProductController;

// CORS + JSON
Response::cors();
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
  http_response_code(204);
  exit;
}

$pdo = Database::pdo();
$controller = new ProductController($pdo);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/**
 * ===== Robust path parser =====
 * รองรับ:
 *  - /products_api/public/api/products
 *  - /products_api/public/api/index.php/products
 *  - /api/products
 *  - PATH_INFO (/products, /products/3)
 */
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';               // e.g. /products_api/public/api/index.php
$base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/'); // e.g. /products_api/public/api

$path = $uriPath;

// ตัด base dirname ออกถ้าอยู่ข้างหน้า
if ($base && strpos($path, $base) === 0) {
  $path = substr($path, strlen($base));
}

// ตัด index.php ออกถ้าอยู่ข้างหน้า
$path = ltrim($path, '/');
if (strncasecmp($path, 'index.php', 9) === 0) {
  $path = ltrim(substr($path, 9), '/');
}

// ถ้ายังว่าง ลองใช้ PATH_INFO
if ($path === '' && isset($_SERVER['PATH_INFO'])) {
  $path = ltrim((string)$_SERVER['PATH_INFO'], '/');      // e.g. products/3
}

// กรณีพิมพ์แบบมี "api/" นำหน้า (เช่น rewrite อื่น)
if (strncasecmp($path, 'api/', 4) === 0) {
  $path = substr($path, 4); // เหลือ products/...
}

$segments = $path === '' ? [] : explode('/', $path);       // ['products','3']

try {
  // /products
  if ($method === 'GET' && (count($segments) === 0 || (count($segments) === 1 && $segments[0] === ''))) {
    // เข้ามาเปล่า -> ชี้แจง
    Response::json(['message' => 'API root. Try GET /products'], 200);
    exit;
  }

  if (count($segments) >= 1 && $segments[0] === 'products') {
    // GET /products
    if ($method === 'GET' && count($segments) === 1) {
      $controller->index($_GET);
      exit;
    }
    // GET /products/{id}
    if ($method === 'GET' && count($segments) === 2) {
      $controller->show((int)$segments[1]);
      exit;
    }
    // POST /products
    if ($method === 'POST' && count($segments) === 1) {
      $body = json_decode(file_get_contents('php://input'), true) ?? [];
      $controller->create($body);
      exit;
    }
    // PUT/PATCH /products/{id}
    if (($method === 'PUT' || $method === 'PATCH') && count($segments) === 2) {
      $body = json_decode(file_get_contents('php://input'), true) ?? [];
      $controller->update((int)$segments[1], $body);
      exit;
    }
    // DELETE /products/{id}
    if ($method === 'DELETE' && count($segments) === 2) {
      $controller->destroy((int)$segments[1]);
      exit;
    }
  }

  // ping สำหรับเทสต์ router
  if ($method === 'GET' && count($segments) === 1 && $segments[0] === 'ping') {
    Response::json(['ok' => true, 'path' => $path], 200);
    exit;
  }

  Response::json(['error' => 'Not found'], 404);
} catch (Throwable $e) {
  Response::json(['error' => 'Internal Server Error', 'message' => $e->getMessage()], 500);
}
