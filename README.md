# Solex PrintGuard - Network Print Cost Tracking & Auditing System

Enterprise print tracking, auditing, and cost-allocation system built for **Solex Energy Ltd.** to monitor and control printing expenditures across **3–4 network printers** and **300–400 client workstations**.

---

## 🌟 Key Features

1. **Automatic Print Event Auditing**:
   - **Document File Name & Extension**: e.g., `example.pdf`, `Monthly_Audit.xlsx`, `Design.docx`.
   - **Page Count & Copies**: Total sheets calculated automatically.
   - **Workstation Identification**: Computer hostname (e.g., `SOLEX-PC-102`) and logged-in Windows username.
   - **Client LAN IP Address**: Detects the local IPv4 address of the computer that initiated the print job.
   - **Target Network Printer IP**: Tracks which printer received the job (`192.167.0.135`, `192.167.0.136`, `192.167.0.137`, etc.).
   - **Dynamic Cost Calculation**: Calculates printing expense based on per-printer B&W and Color rates (e.g. ₹0.50 / page B&W, ₹2.50 / page Color).

2. **Lightweight Windows Client Agent**:
   - **Native PowerShell Agent (`agent/solex_print_agent.ps1`)**: Runs out of the box on Windows 10/11/Server with zero external dependencies.
   - **Python Agent (`agent/solex_print_agent.py`)**: Standalone cross-platform daemon.
   - **Silent Background Task (`agent/install_agent_service.bat`)**: Single-click installation or deployable via Active Directory GPO across 300–400 PCs.

3. **Solex Corporate Dashboard (Laravel 13 + Tailwind CSS + MySQL)**:
   - Built with the **Solex corporate brand theme** (`#F6821F` solar orange, `#0B192C` deep navy).
   - Real-time stat cards (Today's Pages, Cost Incurred, Monthly Accumulation).
   - Live printer fleet health cards with live page counters.
   - Daily cost trend visualization using Chart.js.
   - Live searchable print audit stream with file extension badges (.pdf, .xlsx, .docx).
   - Built-in **Simulate Print Job** tool for instant live testing without physical paper.
   - CSV / Excel export for finance and audit compliance.

---

## 🖨️ Configured Network Printers

| Printer Name | IP Address | Location | B&W Rate | Color Rate | Status |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Printer-1** | `192.167.0.135` | Ground Floor Reception Bay | ₹0.50 / page | ₹2.50 / page | Active |
| **Printer-2** | `192.167.0.136` | 1st Floor Accounts & Finance | ₹0.60 / page | ₹2.80 / page | Active |
| **Printer-3** | `192.167.0.137` | 2nd Floor Engineering & R&D | ₹0.45 / page | ₹2.20 / page | Active |
| **Printer-4** | `192.167.0.138` | Plant Production Bay 3 | ₹0.40 / page | ₹2.00 / page | Active |

---

## 🚀 Setup & Installation

### 1. Central Server Setup (Run on Main Server)
```bash
# Navigate to project directory
cd D:\laravel\solex-print-system

# Ensure environment variables are set in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=solex_print_system
DB_USERNAME=root
DB_PASSWORD=

# Run migrations and database seeder
php artisan migrate
php artisan db:seed

# Start the Laravel application
php artisan serve --host=0.0.0.0 --port=8000
```

Access the dashboard at: **`http://localhost:8000`** (or your server's LAN IP).

---

### 2. Deploying Client Agent to User Computers (300–400 PCs)

#### Option A: Quick 1-Click Install on Workstations
1. Copy the `agent` folder to the client machine (or host it on a network share `\\SERVER\SolexAgent`).
2. Right-click `install_agent_service.bat` and select **Run as Administrator**.
3. The agent is now installed as a silent Windows background service that automatically starts on logon.

#### Option B: Active Directory GPO Deployment
Distribute `agent/install_agent_service.bat` as a GPO Computer Startup or User Logon script.

#### Option C: Test Printing via Command Line
```powershell
# Simulate User A printing example.pdf (100 pages) to Printer 1 (192.167.0.135)
powershell -ExecutionPolicy Bypass -File D:\laravel\solex-print-system\agent\solex_print_agent.ps1 -Test -TestDoc "example.pdf" -TestPages 100 -TestPrinterIp "192.167.0.135"
```

---

## 📡 Agent API Ingestion Endpoint

```http
POST /api/v1/agent/log-print
Content-Type: application/json
X-Agent-Secret: solex_agent_secret_key_2026
```

### Sample Payload:
```json
{
  "computer_user": "User_A",
  "computer_name": "SOLEX-ACC-PC04",
  "client_ip": "192.167.0.45",
  "printer_ip": "192.167.0.135",
  "printer_name": "Printer-1 (Ground Floor)",
  "document_name": "example.pdf",
  "pages": 100,
  "copies": 1,
  "color_mode": "MONO",
  "paper_size": "A4"
}
```

### Sample Response:
```json
{
  "status": "success",
  "message": "Print job logged successfully.",
  "data": {
    "log_id": 38,
    "document": "example.pdf",
    "user": "User_A",
    "machine": "SOLEX-ACC-PC04",
    "printer": "Printer-1 (Ground Floor)",
    "total_pages": 100,
    "rate_per_page": "0.50",
    "total_cost": "50.00",
    "printed_at": "2026-11-28 18:55:30"
  }
}
```
