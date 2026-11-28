# Solex PrintGuard - Native Windows PowerShell Print Tracking Agent
# Runs silently on any Windows 10 / 11 / Server without installing Python or 3rd party runtimes!

param(
    [string]$ServerUrl = "http://127.0.0.1:8000/api/v1/agent",
    [string]$SecretKey = "solex_agent_secret_key_2026",
    [switch]$Test = $false,
    [string]$TestDoc = "example.pdf",
    [int]$TestPages = 100,
    [string]$TestPrinterIp = "192.167.0.135"
)

$AgentVersion = "1.0.4"
$HostName = [System.Net.Dns]::GetHostName()
$UserName = [System.Environment]::UserName

# Get local LAN IPv4 address
function Get-LocalIP {
    try {
        $ip = (Get-NetIPAddress -AddressFamily IPv4 -InterfaceAlias "Wi-Fi*", "Ethernet*", "vEthernet*" -ErrorAction SilentlyContinue |
               Where-Object { $_.IPAddress -notlike "127.*" -and $_.IPAddress -notlike "169.254.*" } |
               Select-Object -First 1).IPAddress
        if (-not $ip) { $ip = "127.0.0.1" }
        return $ip
    } catch {
        return "127.0.0.1"
    }
}

$ClientIP = Get-LocalIP

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host " Solex PrintGuard - Windows Print Tracking Agent v$AgentVersion" -ForegroundColor Yellow
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "[*] Computer Hostname : $HostName"
Write-Host "[*] Windows User      : $UserName"
Write-Host "[*] Client IP Address : $ClientIP"
Write-Host "[*] Central Server    : $ServerUrl"
Write-Host "----------------------------------------------------------"

function Send-PrintLog {
    param($Payload)

    $Headers = @{
        "Content-Type"    = "application/json"
        "Accept"          = "application/json"
        "X-Agent-Secret"  = $SecretKey
        "X-Agent-Version" = $AgentVersion
        "User-Agent"      = "SolexPrintAgent-PS/$AgentVersion"
    }

    $JsonBody = $Payload | ConvertTo-Json -Depth 5

    try {
        $Response = Invoke-RestMethod -Uri "$ServerUrl/log-print" -Method Post -Headers $Headers -Body $JsonBody -TimeoutSec 10
        Write-Host "[SUCCESS] Logged Job: $($Payload.document_name) ($($Payload.total_pages) pgs) -> Printer: $($Payload.printer_ip) | Total Cost: ₹$($Response.data.total_cost)" -ForegroundColor Green
        return $Response
    } catch {
        Write-Host "[ERROR] Failed to send print log: $($_.Exception.Message)" -ForegroundColor Red
        return $null
    }
}

function Send-Heartbeat {
    $Headers = @{
        "Content-Type"   = "application/json"
        "X-Agent-Secret" = $SecretKey
    }
    $Body = @{
        computer_name = $HostName
        computer_user = $UserName
        client_ip     = $ClientIP
        agent_version = $AgentVersion
    } | ConvertTo-Json

    try {
        Invoke-RestMethod -Uri "$ServerUrl/heartbeat" -Method Post -Headers $Headers -Body $Body -TimeoutSec 5 | Out-Null
    } catch {}
}

# If in test mode, trigger sample print immediately
if ($Test) {
    Write-Host "[!] RUNNING TEST PRINT SIMULATION..." -ForegroundColor Magenta
    $TestPayload = @{
        computer_name  = $HostName
        computer_user  = $UserName
        client_ip      = $ClientIP
        printer_ip     = $TestPrinterIp
        printer_name   = "Solex Network Printer ($TestPrinterIp)"
        document_name  = $TestDoc
        pages          = $TestPages
        copies         = 1
        total_pages    = $TestPages
        color_mode     = "MONO"
        paper_size     = "A4"
        job_identifier = "TEST_PS_" + (Get-Date -Format "yyyyMMddHHmmss")
    }
    Send-PrintLog -Payload $TestPayload
    exit
}

# Send initial heartbeat
Send-Heartbeat

Write-Host "[*] Listening for Windows Print Spooler Events..." -ForegroundColor Cyan

# Register WMI Event for Print Jobs
$Query = "SELECT * FROM __InstanceCreationEvent WITHIN 2 WHERE TargetInstance ISA 'Win32_PrintJob'"
Register-WmiEvent -Query $Query -SourceIdentifier "SolexPrintWatcher" -Action {
    $Job = $EventArgs.NewEvent.TargetInstance
    $DocName = if ($Job.Document) { $Job.Document } else { "Untitled_Document.pdf" }
    $Pages = if ($Job.TotalPages -gt 0) { $Job.TotalPages } else { 1 }
    $JobId = "JOB_WMI_" + $Job.JobId + "_" + (Get-Date -Format "yyyyMMddHHmmss")
    
    # Check target printer port/name
    $PrinterName = $Job.Name
    $TargetIp = "192.167.0.135" # Default printer
    if ($PrinterName -match "192\.167\.0\.\d+") {
        $TargetIp = $Matches[0]
    }

    $LogPayload = @{
        computer_name  = $HostName
        computer_user  = $UserName
        client_ip      = $ClientIP
        printer_ip     = $TargetIp
        printer_name   = $PrinterName
        document_name  = $DocName
        pages          = $Pages
        copies         = 1
        total_pages    = $Pages
        color_mode     = "MONO"
        paper_size     = "A4"
        job_identifier = $JobId
    }

    Send-PrintLog -Payload $LogPayload
} | Out-Null

# Keep agent alive and send heartbeat every 5 minutes
$HeartbeatCounter = 0
while ($true) {
    Start-Sleep -Seconds 5
    $HeartbeatCounter += 5
    if ($HeartbeatCounter -ge 300) {
        Send-Heartbeat
        $HeartbeatCounter = 0
    }
}
