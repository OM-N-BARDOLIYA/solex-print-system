"""
Solex PrintGuard - Windows Client Print Tracking Agent
Captures all print jobs on the local workstation and reports:
- Document name & extension
- Page count & copies
- Computer User & Hostname
- Client IP Address
- Target Printer IP / Name
Transmits the payload to the central Laravel server.
"""

import os
import sys
import time
import socket
import configparser
import json
import urllib.request
import urllib.error
import getpass

AGENT_VERSION = "1.0.4"
CONFIG_FILE = os.path.join(os.path.dirname(os.path.abspath(__file__)), "config.ini")

def load_config():
    config = configparser.ConfigParser()
    if os.path.exists(CONFIG_FILE):
        config.read(CONFIG_FILE)
    return config

def get_local_ip():
    try:
        s = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
        # Does not actually make a connection, just determines route
        s.connect(("8.8.8.8", 80))
        ip = s.getsockname()[0]
        s.close()
        return ip
    except Exception:
        return "127.0.0.1"

def get_system_info():
    hostname = socket.gethostname()
    username = getpass.getuser()
    ip = get_local_ip()
    return {
        "computer_name": hostname,
        "computer_user": username,
        "client_ip": ip,
    }

def send_print_log(api_url, secret_key, job_data):
    endpoint = f"{api_url}/log-print"
    headers = {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-Agent-Secret": secret_key,
        "X-Agent-Version": AGENT_VERSION,
        "User-Agent": f"SolexPrintAgent/{AGENT_VERSION}"
    }

    payload = json.dumps(job_data).encode("utf-8")
    req = urllib.request.Request(endpoint, data=payload, headers=headers, method="POST")

    try:
        with urllib.request.urlopen(req, timeout=10) as response:
            res_body = response.read().decode("utf-8")
            result = json.loads(res_body)
            print(f"[SUCCESS] Logged print job: {job_data.get('document_name')} ({job_data.get('total_pages')} pages) -> Cost: {result.get('data', {}).get('total_cost')}")
            return result
    except urllib.error.HTTPError as e:
        error_body = e.read().decode('utf-8', errors='ignore')
        print(f"[HTTP ERROR {e.code}] {error_body}")
        return None
    except Exception as e:
        print(f"[NETWORK ERROR] Could not connect to central server at {endpoint}: {e}")
        return None

def send_heartbeat(api_url, secret_key):
    sys_info = get_system_info()
    endpoint = f"{api_url}/heartbeat"
    headers = {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-Agent-Secret": secret_key,
    }
    payload = json.dumps({
        "computer_name": sys_info["computer_name"],
        "computer_user": sys_info["computer_user"],
        "client_ip": sys_info["client_ip"],
        "agent_version": AGENT_VERSION
    }).encode("utf-8")

    req = urllib.request.Request(endpoint, data=payload, headers=headers, method="POST")
    try:
        with urllib.request.urlopen(req, timeout=5) as resp:
            return json.loads(resp.read().decode("utf-8"))
    except Exception as e:
        return None

def run_wmi_monitor(api_url, secret_key):
    print("=======================================================")
    print(f" Solex PrintGuard Client Agent v{AGENT_VERSION} (Python)")
    print("=======================================================")
    sys_info = get_system_info()
    print(f"[*] Computer Name: {sys_info['computer_name']}")
    print(f"[*] Windows User:  {sys_info['computer_user']}")
    print(f"[*] Client IP:     {sys_info['client_ip']}")
    print(f"[*] Server URL:    {api_url}")
    print("[*] Monitoring Windows Print Spooler for active jobs...")
    print("-------------------------------------------------------")

    send_heartbeat(api_url, secret_key)

    try:
        import win32com.client
        wmi = win32com.client.GetObject("winmgmts:")
        raw_wql = "SELECT * FROM __InstanceCreationEvent WITHIN 2 WHERE TargetInstance ISA 'Win32_PrintJob'"
        watcher = wmi.ExecNotificationQuery(raw_wql)

        while True:
            try:
                event = watcher.NextEvent(3000)
                job = event.TargetInstance

                doc_name = job.Document or "Untitled_Document.pdf"
                pages = job.TotalPages or 1
                job_id = f"JOB_WIN_{job.JobId}_{int(time.time())}"
                printer_name = job.Name or "Default Printer"
                
                # Extract printer IP if port contains IP address or fallback to default
                printer_ip = "192.167.0.135"
                if "192.167.0." in printer_name:
                    import re
                    match = re.search(r"192\.167\.0\.\d+", printer_name)
                    if match:
                        printer_ip = match.group(0)

                job_data = {
                    "computer_name": sys_info["computer_name"],
                    "computer_user": sys_info["computer_user"],
                    "client_ip": sys_info["client_ip"],
                    "printer_ip": printer_ip,
                    "printer_name": printer_name,
                    "document_name": doc_name,
                    "pages": pages,
                    "copies": 1,
                    "total_pages": pages,
                    "color_mode": "MONO",
                    "paper_size": "A4",
                    "job_identifier": job_id
                }

                send_print_log(api_url, secret_key, job_data)
            except Exception as loop_e:
                # Timeout or no event in interval
                time.sleep(1)

    except ImportError:
        print("[!] win32com not found. Running in polling/test mode.")
        print("[*] Tip: Use the native PowerShell agent (solex_print_agent.ps1) which requires zero extra Python packages!")
        while True:
            time.sleep(60)
            send_heartbeat(api_url, secret_key)

if __name__ == "__main__":
    config = load_config()
    api_url = config.get("Server", "api_url", fallback="http://127.0.0.1:8000/api/v1/agent")
    secret_key = config.get("Server", "secret_key", fallback="solex_agent_secret_key_2026")

    if "--test" in sys.argv:
        # Simulate a print job as requested by user
        sys_info = get_system_info()
        doc = sys.argv[2] if len(sys.argv) > 2 else "example.pdf"
        pages = int(sys.argv[3]) if len(sys.argv) > 3 else 100
        printer_ip = sys.argv[4] if len(sys.argv) > 4 else "192.167.0.135"

        test_payload = {
            "computer_name": sys_info["computer_name"],
            "computer_user": sys_info["computer_user"],
            "client_ip": sys_info["client_ip"],
            "printer_ip": printer_ip,
            "printer_name": f"Solex Printer ({printer_ip})",
            "document_name": doc,
            "pages": pages,
            "copies": 1,
            "total_pages": pages,
            "color_mode": "MONO",
            "paper_size": "A4",
            "job_identifier": f"TEST_{int(time.time())}"
        }
        send_print_log(api_url, secret_key, test_payload)
    else:
        run_wmi_monitor(api_url, secret_key)
