# 🏫 Final Requirements — Centralized School System

> **ITEL-4A** | Canteen POS + Inventory Management System  
> Built with **Laravel 11** • **Livewire 3** • **PostgreSQL 18** • **Bootstrap 5**

---

## 📂 Project Structure

```
Final_Requirements/
├── canteen_pos/            # 🍽️ Canteen POS (Port 8000)
├── Inventory/              # 📦 Inventory Management (Port 8001)
├── OPEN_SYSTEMS.html       # 🚀 Landing page with direct links
├── START_ALL_SYSTEMS.bat   # ▶️ One-click server launcher
├── SETUP.bat               # 🔧 First-time setup (installs dependencies)
└── README.md               # 📖 This file
```

## ⚡ Quick Start (Another PC)

### Prerequisites

| Software | Version | Download |
|----------|---------|----------|
| **PHP** | 8.2+ | [windows.php.net](https://windows.php.net/download/) |
| **Composer** | 2.x | [getcomposer.org](https://getcomposer.org/download/) |
| **PostgreSQL** | 18.x | [postgresql.org](https://www.postgresql.org/download/windows/) |

> **PHP Extensions Required:** `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `fileinfo`, `curl`  
> Uncomment these in your `php.ini` file.

### Step 1 — Clone the Repository

```bash
git clone https://github.com/lawlietlawful/Final_Requirements.git
cd Final_Requirements
```

### Step 2 — Run Setup (First Time Only)

```bash
SETUP.bat
```

This will:
- ✅ Check PHP and Composer are installed
- ✅ Install all Composer dependencies for both projects
- ✅ Create `.env` files from `.env.example`

### Step 3 — Restore the Database

```bash
# Make sure PostgreSQL is running on port 5433
psql -h 127.0.0.1 -p 5433 -U postgres -f canteen_pos/database_backup.sql
```

### Step 4 — Start Both Systems

```bash
START_ALL_SYSTEMS.bat
```

This will:
- ✅ Start PostgreSQL (if not already running)
- ✅ Launch Canteen POS on **http://127.0.0.1:8000**
- ✅ Launch Inventory System on **http://127.0.0.1:8001**
- ✅ Open the **System Launcher** page in your browser

---

## 🚀 System Launcher

After starting, open **`OPEN_SYSTEMS.html`** in your browser for a visual dashboard with:

| System | URL | Description |
|--------|-----|-------------|
| 🍽️ **Canteen POS** | [http://127.0.0.1:8000](http://127.0.0.1:8000) | Point-of-Sale terminal for cashiers |
| 📦 **Inventory** | [http://127.0.0.1:8001](http://127.0.0.1:8001) | Warehouse & stock management |

---

## 🔑 Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin / Cashier | `admin` | `password` |

---

## ✨ Key Features

### Canteen POS
- 🍽️ Dine-In / Take-Out order toggle
- 🎓 Student & Senior/PWD 20% discount
- 💵 Cash & GCash payment methods
- 📊 Real-time warehouse stock badges
- 🧾 Printable thermal receipts with QR code
- 📈 Sales reports & analytics dashboard

### Inventory System
- 📦 Product & category management
- 📊 Stock movement tracking (IN/OUT)
- 🔔 Low-stock alerts & restock notifications
- 👥 Supplier management
- 📋 Purchase order tracking

### Centralized Architecture
- 🗄️ Single PostgreSQL database (`final_database`)
- 🔄 Real-time stock sync between Canteen & Inventory
- 🛡️ Role-based authentication across systems
- 📐 Schema separation (`canteen`, `inventory`, `eis`, `public`)

---

## 🗄️ Database Configuration

| Setting | Value |
|---------|-------|
| Host | `127.0.0.1` |
| Port | `5433` |
| Database | `final_database` |
| Username | `postgres` |
| Password | `qwerty123` |
| Schemas | `canteen`, `inventory`, `eis`, `public` |

---

## 📄 License

This project is for academic purposes — ITEL-4A Final Requirements.
