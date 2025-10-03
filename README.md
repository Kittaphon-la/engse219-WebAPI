# Lab10-WebAPI — Products REST API (PHP + MySQL on XAMPP)
โดเมนสินค้า: **คีย์บอร์ด (gaming / office / ergonomic / retro)**  

สร้างฐานข้อมูล SQL โดยมีข้อมูลสินค้า 24 ตัว
<img width="1228" height="410" alt="image" src="https://github.com/user-attachments/assets/1f40e2c1-91d6-4634-908c-426ac0e0cfc4" />
<img width="1198" height="950" alt="image" src="https://github.com/user-attachments/assets/bc048df0-6667-4761-850f-04a73f0b1388" />

ตั้งค่า Apache ให้ใช้งาน .htaccess (URL Rewrite) เปิดโมดูล rewrite + อนุญาต .htaccess
sudo nano /Applications/XAMPP/xamppfiles/etc/httpd.conf
LoadModule rewrite_module modules/mod_rewrite.so

<Directory "/Applications/XAMPP/xamppfiles/htdocs">
    Options Indexes FollowSymLinks ExecCGI Includes
    AllowOverride All
    Require all granted
</Directory>
<img width="1198" height="950" alt="image" src="https://github.com/user-attachments/assets/c35e1fb0-7eff-4495-85cc-2a4baf6a3994" />

หลังจากนั้น ตั้งค่า .htaccess ในโปรเจกต์
<img width="1198" height="691" alt="image" src="https://github.com/user-attachments/assets/840945b8-8234-42a2-b7f1-632503b4ff36" />

ตั้งค่าการเชื่อมต่อฐานข้อมูล (PDO)
ไฟล์: src/Database.php (ค่าเริ่มต้นของ XAMPP)
<img width="707" height="591" alt="image" src="https://github.com/user-attachments/assets/09484a88-0f92-4b9c-8b82-1822ea13cc8c" />

และทดลอง API http://localhost/products_api/public/api/products
<img width="2422" height="1214" alt="image" src="https://github.com/user-attachments/assets/f45c98b2-d13e-411b-b6b0-bc806987f127" />

เมื่อเชื่อมต่อ API ได้แล้วให้ทำการทดสอบโดยใช้
GET  ดึงรายการ + filter/sort/paginate

POST /products
<img width="1140" height="938" alt="image" src="https://github.com/user-attachments/assets/8897892b-b03d-4f46-8ee7-963cf8dafa42" />
<img width="3628" height="594" alt="image" src="https://github.com/user-attachments/assets/4fe1c651-ef61-4497-ac57-a17123d7953d" />
PUT /products/{id} PATCH /products/{id}
<img width="1292" height="1146" alt="image" src="https://github.com/user-attachments/assets/55a8208b-e8da-4eb4-840f-2218e9698018" />

DELETE /products/{id}
<img width="1292" height="1146" alt="image" src="https://github.com/user-attachments/assets/6396bfba-b6ec-4bfa-8098-97ba24626da5" />
<img width="4064" height="1742" alt="image" src="https://github.com/user-attachments/assets/538f7d5d-cd72-48fc-b264-9f0ae643c831" />


