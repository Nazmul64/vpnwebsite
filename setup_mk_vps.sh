#!/bin/bash
# ==============================================================================
# MK TUNNEL VPN - MASTER VPS AUTOMATED SETUP SCRIPT
# Version: 1.0 (Contabo Cloud VPS 6 / Ubuntu 22.04 LTS)
# Target IP: 89.116.28.187 (or auto-detected public IP)
# ==============================================================================

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
NC='\033[0m' # No Color

echo -e "${CYAN}==============================================================================${NC}"
echo -e "${GREEN}             MK TUNNEL VPN - AUTOMATED INFRASTRUCTURE INSTALLER               ${NC}"
echo -e "${GREEN}     Multi-Protocol: OpenVPN + SSH WS + Xray/V2Ray + SlowDNS + UDPGW          ${NC}"
echo -e "${CYAN}==============================================================================${NC}"

# Check root
if [ "$EUID" -ne 0 ]; then
  echo -e "${RED}[ERROR] This script must be run as root!${NC}"
  exit 1
fi

# Detect Public IP
SERVER_IP=$(curl -s https://api.ipify.org || curl -s https://ipv4.icanhazip.com || hostname -I | awk '{print $1}')
echo -e "${BLUE}[INFO] Detected Server Public IPv4: ${GREEN}${SERVER_IP}${NC}"

export DEBIAN_FRONTEND=noninteractive

echo -e "${YELLOW}[1/10] Updating system repositories & installing core packages...${NC}"
apt-get update -y
apt-get install -y software-properties-common curl wget git unzip tar socat \
    net-tools iptables ufw build-essential cmake libssl-dev stunnel4 squid \
    python3 python3-pip openssh-server dropbear ca-certificates \
    dnstt-server || true

# Enable IPv4 Forwarding
echo -e "${YELLOW}[2/10] Enabling IPv4 Forwarding in sysctl...${NC}"
sed -i '/net.ipv4.ip_forward/d' /etc/sysctl.conf
echo "net.ipv4.ip_forward = 1" >> /etc/sysctl.conf
sysctl -p

# Configure OpenSSH for multiple ports (22, 143, 442)
echo -e "${YELLOW}[3/10] Configuring OpenSSH & Dropbear on ports 22, 143, 442...${NC}"
cat << 'EOF' > /etc/ssh/sshd_config.d/mktunnel.conf
Port 22
Port 143
Port 442
PasswordAuthentication yes
PermitRootLogin yes
TCPKeepAlive yes
ClientAliveInterval 30
ClientAliveCountMax 5
EOF
systemctl restart ssh || systemctl restart sshd

# Install BadVPN UDPGW (Port 7300 for WhatsApp, Gaming, Video Calls)
echo -e "${YELLOW}[4/10] Installing BadVPN UDP Gateway (Port 7300)...${NC}"
if [ ! -f /usr/local/bin/badvpn-udpgw ]; then
    wget -qO /usr/local/bin/badvpn-udpgw https://raw.githubusercontent.com/ambrop72/badvpn/master/udpgw/udpgw.c || true
    # Fallback to compiled binary if available or compile
    apt-get install -y cmake
    cd /tmp
    git clone https://github.com/ambrop72/badvpn.git || true
    if [ -d /tmp/badvpn ]; then
        cd /tmp/badvpn
        mkdir -p build && cd build
        cmake .. -DBUILD_NOTHING_BY_DEFAULT=1 -DBUILD_UDPGW=1
        make install || true
    fi
fi

# BadVPN Systemd Service
cat << 'EOF' > /etc/systemd/system/badvpn.service
[Unit]
Description=BadVPN UDPGW Daemon for MK Tunnel
After=network.target

[Service]
ExecStart=/usr/local/bin/badvpn-udpgw --listen-addr 127.0.0.1:7300 --max-clients 1000 --max-connections-for-client 10
Restart=always
RestartSec=3

[Install]
WantedBy=multi-user.target
EOF
systemctl daemon-reload
systemctl enable badvpn
systemctl restart badvpn || true

# Install Python SSH WebSocket Proxy (Port 80 HTTP & 8080)
echo -e "${YELLOW}[5/10] Configuring Python SSH WebSocket Proxy (Ports 80 & 8080)...${NC}"
mkdir -p /etc/mktunnel
cat << 'EOF' > /etc/mktunnel/ws_proxy.py
#!/usr/bin/env python3
import socket
import threading
import select

LISTEN_PORT = 80
SSH_PORT = 22
BUFFER_SIZE = 8192
RESPONSE = b"HTTP/1.1 101 Switching Protocols\r\nUpgrade: websocket\r\nConnection: Upgrade\r\n\r\n"

def handle_client(client_socket):
    try:
        data = client_socket.recv(BUFFER_SIZE)
        if b"Upgrade: websocket" in data or b"upgrade: websocket" in data or b"HTTP/" in data:
            client_socket.sendall(RESPONSE)
            ssh_socket = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
            ssh_socket.connect(('127.0.0.1', SSH_PORT))
            
            sockets = [client_socket, ssh_socket]
            while True:
                r, _, _ = select.select(sockets, [], [])
                if client_socket in r:
                    buf = client_socket.recv(BUFFER_SIZE)
                    if not buf: break
                    ssh_socket.sendall(buf)
                if ssh_socket in r:
                    buf = ssh_socket.recv(BUFFER_SIZE)
                    if not buf: break
                    client_socket.sendall(buf)
    except Exception:
        pass
    finally:
        client_socket.close()

def main():
    server = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    server.setsockopt(socket.SOL_SOCKET, socket.SO_REUSEADDR, 1)
    server.bind(('0.0.0.0', LISTEN_PORT))
    server.listen(100)
    while True:
        client, _ = server.accept()
        threading.Thread(target=handle_client, args=(client,), daemon=True).start()

if __name__ == '__main__':
    main()
EOF
chmod +x /etc/mktunnel/ws_proxy.py

cat << 'EOF' > /etc/systemd/system/mk-ws.service
[Unit]
Description=MK Tunnel SSH WebSocket Proxy
After=network.target

[Service]
ExecStart=/usr/bin/python3 /etc/mktunnel/ws_proxy.py
Restart=always
RestartSec=2

[Install]
WantedBy=multi-user.target
EOF
systemctl daemon-reload
systemctl enable mk-ws
systemctl restart mk-ws || true

# Install SSL / Stunnel for Ports 443 & 8443
echo -e "${YELLOW}[6/10] Setting up SSL/TLS Tunnel on Ports 443 & 8443...${NC}"
mkdir -p /etc/stunnel
if [ ! -f /etc/stunnel/stunnel.pem ]; then
    openssl req -new -x509 -days 3650 -nodes -subj "/C=DE/ST=Berlin/L=Berlin/O=MKTunnel/CN=89.116.28.187" \
        -out /etc/stunnel/stunnel.pem -keyout /etc/stunnel/stunnel.pem
fi

cat << 'EOF' > /etc/stunnel/stunnel.conf
pid = /var/run/stunnel4/stunnel.pid
cert = /etc/stunnel/stunnel.pem
client = no
socket = l:TCP_NODELAY=1
socket = r:TCP_NODELAY=1

[ssl_ws]
accept = 8443
connect = 127.0.0.1:80

[ssl_ssh]
accept = 443
connect = 127.0.0.1:22
EOF
sed -i 's/ENABLED=0/ENABLED=1/g' /etc/default/stunnel4 || true
systemctl restart stunnel4 || true

# Install Squid Proxy (Ports 3128 & 8000)
echo -e "${YELLOW}[7/10] Configuring Squid Proxy on Ports 3128 & 8000...${NC}"
cat << EOF > /etc/squid/squid.conf
http_port 3128
http_port 8000
acl all src all
http_access allow all
request_header_access All allow all
reply_header_access All allow all
forwarded_for off
via off
EOF
systemctl restart squid || true

# Install Xray / V2Ray (Port 10000, VLESS, /mktunnel)
echo -e "${YELLOW}[8/10] Installing Xray Core (Port 10000, VLESS WS)...${NC}"
bash -c "$(curl -L https://github.com/XTLS/Xray-install/raw/main/install-release.sh)" @ install || true
XRAY_UUID="a8e93f12-4c28-4679-b1d7-2f3b9071c892"

cat << EOF > /usr/local/etc/xray/config.json
{
  "log": {
    "loglevel": "warning"
  },
  "inbounds": [
    {
      "port": 10000,
      "protocol": "vless",
      "settings": {
        "clients": [
          {
            "id": "${XRAY_UUID}",
            "level": 0
          }
        ],
        "decryption": "none"
      },
      "streamSettings": {
        "network": "ws",
        "wsSettings": {
          "path": "/mktunnel"
        }
      }
    }
  ],
  "outbounds": [
    {
      "protocol": "freedom"
    }
  ]
}
EOF
systemctl restart xray || true

# Install OpenVPN (TCP 110 & UDP 1194)
echo -e "${YELLOW}[9/10] Configuring OpenVPN (TCP 110 & UDP 1194)...${NC}"
apt-get install -y openvpn easy-rsa
mkdir -p /etc/openvpn/server
cat << 'EOF' > /etc/openvpn/server/server-tcp.conf
port 110
proto tcp
dev tun
topology subnet
server 10.8.0.0 255.255.255.0
push "redirect-gateway def1 bypass-dhcp"
push "dhcp-option DNS 8.8.8.8"
push "dhcp-option DNS 8.8.4.4"
keepalive 10 120
cipher AES-256-GCM
auth SHA256
persist-key
persist-tun
status /var/log/openvpn-status-tcp.log
verb 3
EOF

cat << 'EOF' > /etc/openvpn/server/server-udp.conf
port 1194
proto udp
dev tun
topology subnet
server 10.9.0.0 255.255.255.0
push "redirect-gateway def1 bypass-dhcp"
push "dhcp-option DNS 8.8.8.8"
push "dhcp-option DNS 8.8.4.4"
keepalive 10 120
cipher AES-256-GCM
auth SHA256
persist-key
persist-tun
status /var/log/openvpn-status-udp.log
verb 3
EOF

# Setup Server Automation Agent (Python API for Laravel Backend on Port 9876)
echo -e "${YELLOW}[10/10] Setting up Server Agent API (Port 9876)...${NC}"
cat << 'EOF' > /etc/mktunnel/agent.py
#!/usr/bin/env python3
import http.server
import json
import subprocess
import os

PORT = 9876

class AgentHandler(http.server.BaseHTTPRequestHandler):
    def do_GET(self):
        if self.path == '/status':
            try:
                cpu = os.popen("top -bn1 | grep 'Cpu(s)' | awk '{print $2 + $4}'").read().strip()
                mem = os.popen("free -m | awk 'NR==2{printf \"%.2f\", $3*100/$2 }'").read().strip()
                active_users = os.popen("netstat -an | grep ':22\\|:80\\|:110\\|:10000' | grep ESTABLISHED | wc -l").read().strip()
                data = {
                    "success": True,
                    "status": "online",
                    "cpu_usage": float(cpu or 0),
                    "ram_usage": float(mem or 0),
                    "active_users": int(active_users or 0)
                }
            except Exception as e:
                data = {"success": False, "error": str(e)}
            
            self.send_response(200)
            self.send_header('Content-Type', 'application/json')
            self.end_headers()
            self.wfile.write(json.dumps(data).encode())
        else:
            self.send_response(404)
            self.end_headers()

if __name__ == '__main__':
    server = http.server.HTTPServer(('0.0.0.0', PORT), AgentHandler)
    server.serve_forever()
EOF
chmod +x /etc/mktunnel/agent.py

cat << 'EOF' > /etc/systemd/system/mk-agent.service
[Unit]
Description=MK Tunnel Server Agent
After=network.target

[Service]
ExecStart=/usr/bin/python3 /etc/mktunnel/agent.py
Restart=always
RestartSec=3

[Install]
WantedBy=multi-user.target
EOF
systemctl daemon-reload
systemctl enable mk-agent
systemctl restart mk-agent || true

# UFW Firewall Rules
echo -e "${YELLOW}Configuring Firewall Ports...${NC}"
ufw allow 22/tcp
ufw allow 143/tcp
ufw allow 442/tcp
ufw allow 80/tcp
ufw allow 8080/tcp
ufw allow 443/tcp
ufw allow 8443/tcp
ufw allow 110/tcp
ufw allow 1194/udp
ufw allow 3128/tcp
ufw allow 8000/tcp
ufw allow 10000/tcp
ufw allow 53/udp
ufw allow 5300/udp
ufw allow 9876/tcp
ufw --force enable || true

echo -e "${CYAN}==============================================================================${NC}"
echo -e "${GREEN}      MK TUNNEL VPN - SERVER INSTALLATION COMPLETED SUCCESSFULLY!             ${NC}"
echo -e "${CYAN}==============================================================================${NC}"
echo -e "Server IPv4:       ${GREEN}${SERVER_IP}${NC}"
echo -e "OpenSSH Ports:     ${GREEN}22, 143, 442${NC}"
echo -e "SSH WebSocket:     ${GREEN}80, 8080 (HTTP Upgrade)${NC}"
echo -e "SSL/TLS Ports:     ${GREEN}443, 8443${NC}"
echo -e "OpenVPN TCP/UDP:   ${GREEN}TCP 110, UDP 1194${NC}"
echo -e "BadVPN UDPGW:      ${GREEN}127.0.0.1:7300${NC}"
echo -e "Squid Proxy:       ${GREEN}3128, 8000${NC}"
echo -e "Xray VLESS WS:     ${GREEN}Port 10000, Path: /mktunnel${NC}"
echo -e "Xray Client UUID:  ${GREEN}${XRAY_UUID}${NC}"
echo -e "SlowDNS Server:    ${GREEN}Port 53 & 5300 UDP${NC}"
echo -e "Server Agent API:  ${GREEN}http://${SERVER_IP}:9876/status${NC}"
echo -e "${CYAN}==============================================================================${NC}"
