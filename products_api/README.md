# Lab10-WebAPI — Products REST API (PHP + MySQL on XAMPP)

โดเมนสินค้า: **คีย์บอร์ด (gaming / office / ergonomic / retro)**  
ฟีเจอร์: ดูทั้งหมด, ดูทีละชิ้น, เพิ่ม, แก้ไข, ลบ — รูปแบบ JSON + CORS รองรับ

## โครงสร้างโปรเจกต์
```
products_api/
├─ public/
│  ├─ .htaccess
│  └─ api/
│     └─ index.php        # Front Controller / Router
├─ src/
│  ├─ Database.php
│  ├─ ProductController.php
│  └─ Response.php
├─ sql/
│  └─ webapi_lab10.sql    # DB + ตาราง products + seed 24 รายการ
└─ README.md
```

## ติดตั้ง (macOS/Windows XAMPP)
1. วางโฟลเดอร์ `products_api` ลงใน `htdocs`
   - macOS: `/Applications/XAMPP/xamppfiles/htdocs/products_api`
   - Windows: `C:\xampp\htdocs\products_api`
2. เปิด **phpMyAdmin** → Import `sql/webapi_lab10.sql`
3. แก้ไฟล์ `src/Database.php` ถ้า root มีรหัสผ่าน (ปรับ `$user/$pass`)
4. ตรวจว่า Apache เปิด `mod_rewrite` และโฟลเดอร์ htdocs เป็น **AllowOverride All**
5. เข้า URL: `http://localhost/products_api/public/api/products`

## Endpoint (สไตล์ FakeStoreAPI/Products)
**Base URL:** `http://localhost/products_api/public/api`

### 1) List + Filter + Pagination
`GET /products`
- พารามิเตอร์: `category`, `brand`, `min_price`, `max_price`, `q` (ค้นหา title/description/sku/brand),  
  `sort` = `price_asc|price_desc|created_desc|created_asc|title_asc|title_desc|rating_desc`, `page`, `per_page`

**ตัวอย่าง**
```
GET /products?category=gaming-keyboard&min_price=900&max_price=4000&sort=price_asc&page=1&per_page=5
```

### 2) Get by ID
`GET /products/{id}`

### 3) Create
`POST /products`
```json
{
  "sku": "KB-NEW-01",
  "title": "Starter 60 Hot-Swap",
  "description": "เริ่มต้นคัสตอมได้ง่าย",
  "brand": "KeyNova",
  "category": "gaming-keyboard",
  "price": 1490,
  "image": "https://example.com/img/kb-new-01.jpg",
  "stock": 10,
  "rating_rate": 4.3,
  "rating_count": 12
}
```
**201 Created**

### 4) Update (PUT/PATCH)
`PUT /products/{id}` (ส่งเฉพาะฟิลด์ที่แก้)

### 5) Delete
`DELETE /products/{id}`

## cURL Quick Test
```bash
# List first 5 gaming keyboards, ascending price
curl -s "http://localhost/products_api/public/api/products?category=gaming-keyboard&sort=price_asc&page=1&per_page=5"

# Get by ID
curl -s http://localhost/products_api/public/api/products/3

# Create
curl -s -X POST http://localhost/products_api/public/api/products       -H "Content-Type: application/json"       -d '{"sku":"KB-NEW-02","title":"Lite 65","brand":"ValueKey","category":"gaming-keyboard","price":1190,"stock":5}'

# Update
curl -s -X PATCH http://localhost/products_api/public/api/products/2       -H "Content-Type: application/json"       -d '{"price":1990,"stock":22}'

# Delete
curl -s -X DELETE http://localhost/products_api/public/api/products/2
```

## รูปแบบ Response
- ทุก response เป็น `application/json; charset=utf-8`
- สถานะ: `200, 201, 400, 404, 409, 500`

## หมายเหตุส่งงาน GitHub
- ใส่โฟลเดอร์ทั้งโปรเจกต์ + `sql/webapi_lab10.sql`
- README นี้ + แคปหน้าจอ Postman/เบราว์เซอร์ (เพิ่มรูปไว้ใน `assets/` ได้)

_Generated: 2025-10-03T02:51:15.129423Z_
