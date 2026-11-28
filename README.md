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
├── START_ALL_SYSTEMS.bat   # ▶️ Launcher (for CMD or Double-Click)
├── START_ALL_SYSTEMS.ps1   # ▶️ Launcher (for PowerShell)
├── SETUP.bat               # 🔧 First-time setup (for CMD or Double-Click)
├── SETUP.ps1               # 🔧 First-time setup (for PowerShell)
└── README.md               # 📖 Instructions
```

---

## ⚡ Setup Guide for a New PC

### ⚠️ Before Running: Required Software on the PC

A clean/new PC does not have PHP or PostgreSQL installed by default. You must install these two first:

| Software | What to Download | Installation Notes |
|:---|:---|:---|
| **1. PostgreSQL** | [Download Installer (Windows)](https://www.postgresql.org/download/windows/) | • Choose version 16, 17, or 18<br>• Password: **`qwerty123`**<br>• Port: **`5433`** (or 5432)<br>• Keep everything else default |
| **2. PHP 8.2+** | [Download PHP (Windows)](https://windows.php.net/download/) | • Download **VS17 x64 Thread Safe ZIP**<br>• Extract to `C:\php`<br>• Rename `php.ini-development` to `php.ini`<br>• Enable: `extension=pdo_pgsql`, `extension=pgsql`, `extension=mbstring`, `extension=fileinfo`, `extension=curl`<br>• Add `C:\php` to Windows System **PATH** |

> 💡 **Tip:** All Laravel `vendor` dependencies are already pre-bundled in this repository! You **do NOT need Composer** installed.

---

### Step 1: Open PowerShell or Command Prompt

Navigate to the project folder:
```powershell
cd "C:\Users\PC-2MU\Final_Requirements"
```

---

### Step 2: Run Setup (First Time Only)

> ⚠️ **IMPORTANT FOR POWERSHELL:** You **MUST** include `.\` before script names in PowerShell!

```powershell
.\SETUP.ps1
```

*(Or if you are in Command Prompt / CMD: `SETUP.bat`)*

**What this automatically does:**
- ✅ Validates your PHP installation and extensions
- ✅ Automatically creates `canteen_pos\.env` and `Inventory\.env`
- ✅ Finds PostgreSQL on your computer (even if not in PATH)
- ✅ Automatically creates and restores `final_database` from `canteen_pos\database_backup.sql`

---

### Step 3: Start Both Systems

```powershell
.\START_ALL_SYSTEMS.ps1
```

*(Or simply **double-click** `START_ALL_SYSTEMS.bat` in File Explorer!)*

**This automatically:**
- 🟢 Boots Canteen POS on **http://127.0.0.1:8000**
- 🟢 Boots Inventory System on **http://127.0.0.1:8001**
- 🚀 Automatically opens **`OPEN_SYSTEMS.html`** in your default browser!

---

## 🚀 Direct Access & Landing Page

Once started, open **`OPEN_SYSTEMS.html`** in any browser for one-click access:

| System | Direct URL | Description |
|:---|:---|:---|
| 🍽️ **Canteen POS** | [http://127.0.0.1:8000](http://127.0.0.1:8000) | POS terminal with Dine-In/Take-Out toggle, student discounts, receipt printer |
| 📦 **Inventory System** | [http://127.0.0.1:8001](http://127.0.0.1:8001) | Warehouse stock management, movements, and restock alerts |

---

## 🔑 Login Credentials

| Role | Username | Password |
|:---|:---|:---|
| **Admin Cashier** | `admin` | `password` |
| **Inventory Manager** | `admin` | `password` |

---

## ❓ Troubleshooting Common Errors

### Error: `The command SETUP.bat was not found...`
- **Cause:** You are using **PowerShell**, which requires `.\` before local commands.
- **Fix:** Type `.\SETUP.ps1` or `.\SETUP.bat` (with the dot and backslash `.\`).

### Error: `'psql' is not recognized as an internal or external command`
- **Cause:** PostgreSQL is either not installed on that PC, or its `bin` folder isn't in your PATH.
- **Fix:** 
  1. Install PostgreSQL from [postgresql.org](https://www.postgresql.org/download/windows/).
  2. Run `.\SETUP.ps1` — our setup script will automatically search `C:\Program Files\PostgreSQL\*\bin\` and find `psql` for you!

### Error: `'php' is not recognized as an internal or external command`
- **Cause:** PHP is not installed or not added to your Windows Environment Variables `Path`.
- **Fix:** Install PHP 8.2+ to `C:\php` and add `C:\php` to your System Environment PATH.
