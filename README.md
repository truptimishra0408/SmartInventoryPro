# 📦 SmartInventoryPro – Laravel Inventory Management System Task

SmartInventoryPro is a simple and clean Inventory Management System built using **Laravel**, **MySQL**, and **Bootstrap**.  
This project includes a full database dump so it can run easily on both **Linux** and **Windows** machines.
---

## 📌 Features

✔ Category Management (Add, Edit, Delete)  
✔ Material Management (Add, Edit, Delete)  
✔ Transaction Management (Track quantities)  
✔ Laravel Blade Templating  
✔ Pagination  
✔ Validations  
✔ Bootstrap UI  
✔ Clean & easy code structure  
✔ Works on **Linux**, **Windows**, and **macOS**

---

## 🛠 Tech Stack

| Technology | Version |
|-----------|---------|
| PHP | 8.x |
| Laravel | 10.x |
| MySQL / MariaDB | Latest |
| Bootstrap | 5.x |
| Node.js & npm | Latest |
| Composer | Latest |

---

# 🚀 Installation Guide (Linux & Windows)

## 1️⃣ Clone the Repository

```bash
git clone https://github.com/truptimishra0408/SmartInventoryPro.git
cd SmartInventoryPro
```

---

## 2️⃣ Install PHP Dependencies

```bash
composer install
```

---

## 3️⃣ Install Frontend Dependencies

```bash
npm install
npm run dev
```

---

## 4️⃣ Create `.env` File

```bash
cp .env.example .env
```

Update database settings:

```
DB_DATABASE=smartinventorydb
DB_USERNAME=root
DB_PASSWORD=
```

(Windows/XAMPP users: username = root, password = blank)

---

## 5️⃣ Generate App Key

```bash
php artisan key:generate
```

---

## 6️⃣ Import Database

SQL file included in project:

```
database/sql/smartinventorydb.sql
```

### ✔ Option A — Using phpMyAdmin (Linux & Windows)

1. Open phpMyAdmin  
2. Create a database named **smartinventorydb**  
3. Go to **Import**  
4. Upload: `database/sql/smartinventorydb.sql`  
5. Click **Go**

---

### ✔ Option B — Linux Terminal

```bash
mysql -u root -p smartinventorydb < database/sql/smartinventorydb.sql
```

---

### ✔ Option C — Windows Command Prompt (XAMPP)

```bash
mysql -u root -p smartinventorydb < database/sql/smartinventorydb.sql
```

---

## 7️⃣ Run Laravel Development Server

```bash
php artisan serve
```

Access the application:

👉 http://localhost:8000  
👉 http://127.0.0.1:8000  

---

# 📂 Project Structure

```
SmartInventoryPro/
├── app/
├── bootstrap/
├── config/
├── database/
│   └── sql/
│       └── smartinventorydb.sql
├── public/
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env.example
├── README.md
└── composer.json
```

---

# 🙋‍♀️ Author

**Trupti Mishra**  
GitHub: https://github.com/truptimishra0408  

---


