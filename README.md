# Solex PrintGuard - Network Print Cost Tracking & Management System

An enterprise print auditing and cost management system developed for **Solex Energy Ltd.**, designed to track every print job across **3–4 network printers** and **300–400 client computers** on the corporate LAN.

---

## 🚀 Key Features

- **Document Metadata Tracking**: Automatically captures document file name with extension (`.pdf`, `.xlsx`, `.docx`, etc.), total pages printed, number of copies, paper size, and color mode (B&W vs Color).
- **User & Workstation Identification**: Records the active Windows username, computer hostname, and client LAN IP address for every print request.
- **Multi-Printer Routing & Monitoring**:
  - `Printer-1` — `192.167.0.135` (Ground Floor / Reception)
  - `Printer-2` — `192.167.0.136` (1st Floor / Accounts & Finance)
  - `Printer-3` — `192.167.0.137` (2nd Floor / Engineering & R&D)
  - `Printer-4` — `192.167.0.138` (Plant Operations)
- **Automated Cost Calculation**: Per-page rates for B&W and Color printing per printer, with instant job cost computation.
- **Department Cost Allocation & Budgets**: Track monthly print spending against department budgets with visual progress indicators.
- **Solex Corporate UI Theme**: Styled with the signature Solex brand theme (`#F6821F` solar orange, `#0B192C` deep navy, crisp data tables, metric cards, and Chart.js analytics).
- **Lightweight Client Agent**: Background daemon (available in both native PowerShell and Python) deployed across client machines that monitors the Windows Print Spooler and reports jobs silently without employee interruption.
- **Export & Auditing**: Instant CSV export of complete print audit logs for accounting and management review.

---

## 🛠️ Tech Stack

- **Framework**: Laravel 13 (PHP 8.5)
- **Styling**: Tailwind CSS 4 with Solex theme extensions
- **Database**: MySQL (`solex_print_system`)
- **Visuals**: Chart.js for volume and expenditure trends
- **Client Agent**: Native Windows PowerShell daemon (`solex_print_agent.ps1`) & Python agent (`solex_print_agent.py`)

---

## 📂 Project Structure

```
solex-print-system/
├── agent/                         # Client agent for 300-400 user PCs
│   ├── config.ini                 # Server URL and secret key config
│   ├── solex_print_agent.ps1      # Native Windows PowerShell agent
│   ├── solex_print_agent.py       # Python 3 print spooler agent
│   └── install_agent_service.bat  # 1-click silent startup installer
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/PrintAgentController.php  # High-throughput ingestion API
│   │   └── DashboardController.php       # Web dashboard, printers, reports
│   └── Models/
│       ├── Printer.php            # Network printers & billing rates
│       ├── ClientMachine.php      # 300-400 monitored workstations
│       ├── PrintLog.php           # Audit records of every print job
│       ├── Department.php         # Department budgets & cost centers
│       └── Setting.php            # System configuration & API tokens
├── database/
│   ├── migrations/                # Database schema migrations
│   └── seeders/DatabaseSeeder.php # Initial printers, departments & sample logs
├── resources/views/
│   ├── layouts/app.blade.php      # Solex corporate layout & navigation
│   └── admin/
│       ├── dashboard.blade.php    # Live analytics & print audit table
│       ├── printers/index.blade.php # Rate configuration & printer fleet
│       ├── computers/index.blade.php # Workstation inventory & consumption
│       └── reports/index.blade.php   # Department budget allocation & CSV export
└── routes/
    ├── web.php                    # Admin web interface routes
    └── api.php                    # Agent ingestion API endpoints
```

---

## 🖥️ How to Run the Web Application

### 1. Database Setup
Ensure MySQL is running on `127.0.0.1:3306` with database `solex_print_system`:
```bash
php artisan migrate:fresh --seed
```

### 2. Start the Development Server
```bash
php artisan serve
```
Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your web browser.

---

## 📡 Client Agent Deployment (on 300–400 User PCs)

### Option A: Native Windows PowerShell Agent (Recommended)
No Python or third-party software required! Works on any Windows 10, 11, or Windows Server:
1. Copy the `agent/` folder to the client PC (or place it on a shared network drive e.g., `\\192.167.0.10\solex-agent\`).
2. Edit `config.ini` to set the server IP address:
   ```ini
   api_url = http://192.167.0.10:8000/api/v1/agent
   secret_key = solex_agent_secret_key_2026
   ```
3. Run `install_agent_service.bat` as Administrator (or deploy via Windows Group Policy / GPO startup script).

### Option B: Test Print Simulation
You can test the full pipeline immediately without any physical printer:
- **From Web UI**: Click **"Simulate Print"** on the top header, enter document name (`example.pdf`), page count (`100`), select a printer, and submit.
- **From PowerShell**:
  ```powershell
  powershell -ExecutionPolicy Bypass -File agent/solex_print_agent.ps1 -Test -TestDoc "example.pdf" -TestPages 100 -TestPrinterIp "192.167.0.135"
  ```

---

## 👤 Author & Credentials

- **Repository**: [https://github.com/OM-N-BARDOLIYA/solex-print-system](https://github.com/OM-N-BARDOLIYA/solex-print-system)
- **Author**: Om Bardoliya (`OM-N-BARDOLIYA`)
- **Email**: ombardoliya871@gmail.com
- **Company**: Solex Energy Ltd.
