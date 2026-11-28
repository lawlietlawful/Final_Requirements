# 🏫 Final Requirements — Centralized School System

> **ITEL-4A** | Canteen POS + Inventory Management System  
> Built with **Laravel 11** • **Livewire 3** • **PostgreSQL 18** • **Bootstrap 5**

---

## 🌐 2-PC Multi-Station Architecture

This project is designed for two interconnected computers on the same local network:

```
┌────────────────────────────────────────────────────────┐
│                   LOCAL AREA NETWORK                   │
└──────────────────────────┬─────────────────────────────┘
                           │
           ┌───────────────┴───────────────┐
           ▼                               ▼
┌──────────────────────────────┐ ┌──────────────────────────────┐
│  🖥️ SERVER PC (This PC)      │ │  💻 CLIENT PC (PC-2MU)       │
│  IP: 192.168.0.32            │ │  (Second Computer)          │
├──────────────────────────────┤ ├──────────────────────────────┤
│ • PostgreSQL 18 (Port 5433)   │ │ • ZERO installations needed! │
│ • Canteen POS (Port 8000)    │ │ • Access Inventory via:      │
│ • Inventory App (Port 8001)  │ │   http://192.168.0.32:8001   │
│ • Runs: START_ALL_SYSTEMS.bat│ │ • Runs:                      │
│                              │ │   OPEN_INVENTORY_CLIENT.bat  │
└──────────────────────────────┘ └──────────────────────────────┘
```

---

## 💻 Instructions for the CLIENT PC (PC-2MU)

> 💡 **IMPORTANT:** The Client PC does **NOT** need PostgreSQL, PHP, or Composer installed!  
> Do **NOT** run `SETUP.bat` or `psql` on the Client PC!

### Option A: 1-Click Desktop Launcher (Recommended)
1. Double-click **`OPEN_INVENTORY_CLIENT.bat`** in File Explorer.
2. It automatically checks connectivity to `192.168.0.32` and opens the **Inventory System** in your browser!

*(Or if you prefer PowerShell: run `.\OPEN_INVENTORY_CLIENT.ps1` with the `.\` prefix)*

### Option B: Open Directly in Any Web Browser
Just open your web browser (Chrome, Edge) and navigate to:
- **Inventory System:** [http://192.168.0.32:8001](http://192.168.0.32:8001)
- **Canteen POS:** [http://192.168.0.32:8000](http://192.168.0.32:8000)
- **Systems Portal:** Open **`OPEN_SYSTEMS.html`**

---

## 🖥️ Instructions for the SERVER PC (Main Machine)

The Server PC hosts PostgreSQL and boots both web applications on port `8000` and `8001`.

### Step 1: Start All Systems
In PowerShell (make sure to include `.\`):
```powershell
.\START_ALL_SYSTEMS.ps1
```
*(Or simply **double-click** `START_ALL_SYSTEMS.bat` in File Explorer!)*

This starts:
- 🟢 Canteen POS on `http://0.0.0.0:8000` (Local & Network)
- 🟢 Inventory System on `http://0.0.0.0:8001` (Local & Network)
- 🚀 Opens `OPEN_SYSTEMS.html`

---

## 📂 Project Structure

```
Final_Requirements/
├── canteen_pos/                 # 🍽️ Canteen POS Terminal (Port 8000)
├── Inventory/                   # 📦 Inventory Warehouse System (Port 8001)
├── OPEN_SYSTEMS.html            # 🚀 Network Systems Portal (Auto-detects Server IP)
├── OPEN_INVENTORY_CLIENT.bat    # 💻 1-Click Launcher for Client PC (Double-click!)
├── OPEN_INVENTORY_CLIENT.ps1    # 💻 PowerShell Launcher for Client PC
├── START_ALL_SYSTEMS.bat        # 🖥️ Server Launcher (Double-click or CMD)
├── START_ALL_SYSTEMS.ps1        # 🖥️ Server Launcher (PowerShell)
├── SETUP.bat                    # 🔧 Server First-time setup (CMD)
├── SETUP.ps1                    # 🔧 Server First-time setup (PowerShell)
└── README.md                    # 📖 Instructions
```

---

## 🔑 Login Credentials

### Canteen POS Terminal (Port 8000)
| Role | Username | Password | First Landing Page |
|:---|:---|:---|:---|
| **Cashier Staff** | `cashier1` | `password123` | **POS Register (`/pos`)** |
| **Admin Cashier** | `admin` | `password123` | **Dashboard (`/dashboard`)** |

### Inventory System (Port 8001)
| Role | Username | Password | First Landing Page |
|:---|:---|:---|:---|
| **Inventory Manager** | `admin` | `password123` | **Inventory Dashboard** |
| **Warehouse Clerk** | `clerk1` | `password123` | **Stock Overview** |

---

## ❓ Troubleshooting

### Error in PowerShell: `The command SETUP.bat was not found...`
- **Cause:** Windows PowerShell does not execute local scripts without `.\` for security reasons.
- **Fix:** Prefix the script with `.\`:
  - `.\START_ALL_SYSTEMS.bat` or `.\START_ALL_SYSTEMS.ps1`
  - `.\OPEN_INVENTORY_CLIENT.bat` or `.\OPEN_INVENTORY_CLIENT.ps1`

### Error: `'psql' is not recognized as an internal or external command`
- **Cause:** You tried to run `psql` on the **Client PC (PC-2MU)**.
- **Fix:** The database only lives on the **Server PC**! Do NOT run `psql` on the client. Simply open [http://192.168.0.32:8001](http://192.168.0.32:8001) on the client PC.
