<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NGINX Architecture - DockerLabII</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      padding: 20px;
    }
    .container { max-width: 1200px; margin: 0 auto; }
    header { 
      background: rgba(255,255,255,0.95); 
      padding: 30px; 
      border-radius: 10px; 
      margin-bottom: 30px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    h1 { color: #667eea; margin-bottom: 10px; }
    .subtitle { color: #666; font-size: 16px; }
    .badge { 
      display: inline-block;
      background: #1D9E75; 
      color: #fff; 
      padding: 6px 12px; 
      border-radius: 20px; 
      font-size: 12px;
      margin-top: 10px;
      font-weight: 600;
    }
    .section {
      background: rgba(255,255,255,0.95);
      padding: 30px;
      margin-bottom: 20px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    h2 { color: #667eea; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 3px solid #667eea; }
    h3 { color: #764ba2; margin-top: 20px; margin-bottom: 10px; }
    .architecture {
      background: #f8f9fa;
      border: 2px solid #667eea;
      border-radius: 8px;
      padding: 20px;
      margin: 20px 0;
      font-family: 'Courier New', monospace;
      overflow-x: auto;
    }
    .flow-item {
      display: flex;
      align-items: center;
      margin: 15px 0;
      padding: 15px;
      background: #f8f9fa;
      border-left: 4px solid #667eea;
      border-radius: 4px;
    }
    .flow-number {
      background: #667eea;
      color: white;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      font-weight: bold;
      flex-shrink: 0;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 15px;
      margin: 20px 0;
    }
    .feature-card {
      background: #f8f9fa;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      padding: 20px;
      transition: all 0.3s ease;
    }
    .feature-card:hover {
      border-color: #667eea;
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
    }
    .feature-card h4 { color: #667eea; margin-bottom: 8px; }
    .feature-card p { color: #666; font-size: 14px; line-height: 1.6; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 15px 0;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #667eea;
      color: white;
      font-weight: 600;
    }
    tr:nth-child(even) { background: #f8f9fa; }
    .code-block {
      background: #2d2d2d;
      color: #f8f8f2;
      padding: 15px;
      border-radius: 8px;
      overflow-x: auto;
      margin: 10px 0;
      font-family: 'Courier New', monospace;
      font-size: 13px;
      line-height: 1.4;
    }
    .port { 
      background: #fff3cd; 
      padding: 2px 6px; 
      border-radius: 3px;
      font-weight: 600;
      color: #856404;
    }
    .server-name {
      background: #d1ecf1;
      padding: 2px 6px;
      border-radius: 3px;
      font-weight: 600;
      color: #0c5460;
    }
    .diagram-box {
      background: #e7f3ff;
      border: 2px solid #667eea;
      border-radius: 8px;
      padding: 15px;
      margin: 10px 0;
      text-align: center;
    }
    .arrow { color: #667eea; font-weight: bold; margin: 0 5px; }
    .info-box {
      background: #d1ecf1;
      border-left: 4px solid #0c5460;
      padding: 15px;
      border-radius: 4px;
      margin: 15px 0;
    }
    .success-box {
      background: #d4edda;
      border-left: 4px solid #155724;
      padding: 15px;
      border-radius: 4px;
      margin: 15px 0;
    }
    .warning-box {
      background: #fff3cd;
      border-left: 4px solid #856404;
      padding: 15px;
      border-radius: 4px;
      margin: 15px 0;
    }
    footer {
      text-align: center;
      color: white;
      margin-top: 40px;
      padding: 20px;
    }
    .docker-info {
      background: #f8f9fa;
      border: 2px solid #f0ad4e;
      border-radius: 8px;
      padding: 15px;
      margin: 15px 0;
    }
    .docker-info h4 { color: #f0ad4e; margin-bottom: 10px; }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <h1>🏗️ NGINX Architecture Overview</h1>
      <p class="subtitle">Understanding NGINX's Role in DockerLabII</p>
      <span class="badge">✓ Reverse Proxy • Load Balancing • Multi-Port Routing</span>
    </header>

    <div class="section">
      <h2>📋 Project Overview</h2>
      <p>DockerLabII is a containerized microservices architecture that demonstrates:</p>
      <ul style="margin: 15px 0 0 20px; line-height: 1.8;">
        <li><strong>NGINX:</strong> Reverse proxy and entry point (Ports 80 & 8080 & /apache2)</li>
        <li><strong>Apache (Port 1):</strong> Main PHP application server (accessed via :80)</li>
        <li><strong>Apache 2 (Port 2):</strong> Secondary PHP application server (accessed via :8080)</li>
        <li><strong>Apache 2 (Port 3):</strong> Secondary PHP application server (accessed via :80/apache2)</li>
        <li><strong>MySQL:</strong> Database service for persistent data storage</li>
      </ul>
    </div>

    <div class="section">
      <h2>🔄 How NGINX Works in This Project</h2>
      
      <h3>Core Function: Reverse Proxy</h3>
      <p>NGINX acts as a <strong>reverse proxy</strong> - it receives client requests and forwards them to backend Apache servers, then returns responses to clients.</p>
      
      <div class="architecture">
        Client Request
           ↓
        NGINX (Entry Point)
           ↓
        Apache or Apache2 (Backend)
           ↓
        PHP Processing
           ↓
        Response → Client
      </div>

      <h3>Dual-Port Configuration</h3>
      <p>NGINX listens on two ports, each routing to different Apache instances:</p>

      <table>
        <thead>
          <tr>
            <th>Port</th>
            <th>Protocol</th>
            <th>Backend Server</th>
            <th>Purpose</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><span class="port">:80</span></td>
            <td>HTTP</td>
            <td><span class="server-name">apache</span></td>
            <td>Primary application - Production endpoint</td>
          </tr>
          <tr>
            <td><span class="port">:8080</span></td>
            <td>HTTP</td>
            <td><span class="server-name">apache2</span></td>
            <td>Secondary application - Testing/Development endpoint</td>
          </tr>
          <tr>
            <td><span class="port">:80/apache2</span></td>
            <td>HTTP</td>
            <td><span class="server-name">apache2</span></td>
            <td>Secondary application - Testing/Development endpoint</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="section">
      <h2>🌐 Network Flow & Request Routing</h2>
      
      <div class="flow-item">
        <div class="flow-number">1</div>
        <div><strong>Client Request Arrives</strong> - Browser makes HTTP request to server:80 or server:8080</div>
      </div>

      <div class="flow-item">
        <div class="flow-number">2</div>
        <div><strong>NGINX Receives Request</strong> - Listens on both ports via Docker port mapping</div>
      </div>

      <div class="flow-item">
        <div class="flow-number">3</div>
        <div><strong>Route Decision</strong> - NGINX checks which port received the request
          <div style="margin-top: 8px; margin-left: 20px; padding: 10px; background: white; border-left: 3px solid #667eea;">
            • Port 80 → Forward to <code style="background: #f0f0f0; padding: 2px 4px;">http://apache:80</code><br>
            • Port 8080 → Forward to <code style="background: #f0f0f0; padding: 2px 4px;">http://apache2:80</code><br>
            • Port 80/apache2 → Forward to <code style="background: #f0f0f0; padding: 2px 4px;">http://apache2:80</code>
          </div>
        </div>
      </div>

      <div class="flow-item">
        <div class="flow-number">4</div>
        <div><strong>Add Proxy Headers</strong> - NGINX adds metadata headers for backend processing</div>
      </div>

      <div class="flow-item">
        <div class="flow-number">5</div>
        <div><strong>Backend Processing</strong> - Apache processes PHP code and queries MySQL</div>
      </div>

      <div class="flow-item">
        <div class="flow-number">6</div>
        <div><strong>Response Returned</strong> - NGINX receives response and sends back to client</div>
      </div>
    </div>

    <div class="section">
      <h2>⚙️ NGINX Configuration Details</h2>
      
      <h3>Server Block 1: Port 80 (Production)</h3>
      <div class="code-block">server {
    listen 80;
    
    location / {
        proxy_pass         http://apache:80;
        proxy_set_header   Host $host;
        proxy_set_header   X-Real-IP $remote_addr;
    }
}</div>

      <h3>Server Block 2: Port 8080 or Port 80/apache2 (Secondary)</h3>
      <div class="code-block">server {
    listen 8080;
    
    location / {
        proxy_pass         http://apache2:80;
        proxy_set_header   Host $host;
        proxy_set_header   X-Real-IP $remote_addr;
        proxy_set_header   X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header   X-Forwarded-Proto $scheme;
    }
}</div>

      <div class="info-box">
        <strong>📌 Note:</strong> Port 8080 & Port 80/apache2 include additional headers (X-Forwarded-For, X-Forwarded-Proto) for better client tracking and protocol awareness in the backend.
      </div>
    </div>

    <div class="section">
      <h2>🔑 Key NGINX Proxy Headers</h2>
      
      <div class="feature-grid">
        <div class="feature-card">
          <h4>Host</h4>
          <p>Preserves original host name so backend knows requested domain</p>
        </div>
        <div class="feature-card">
          <h4>X-Real-IP</h4>
          <p>Passes client's real IP address (not NGINX's IP)</p>
        </div>
        <div class="feature-card">
          <h4>X-Forwarded-For</h4>
          <p>List of IPs in the request chain (proxy trail)</p>
        </div>
        <div class="feature-card">
          <h4>X-Forwarded-Proto</h4>
          <p>Original request protocol (HTTP/HTTPS)</p>
        </div>
      </div>
    </div>

    <div class="section">
      <h2>🐳 Docker Networking</h2>
      
      <p>All containers communicate via a custom bridge network <code style="background: #f0f0f0; padding: 2px 6px;">lab-network</code>:</p>

      <div class="docker-info">
        <h4>Internal DNS Resolution</h4>
        <p>Docker automatically resolves container names to IPs:</p>
        <ul style="margin: 10px 0 0 20px;">
          <li><code style="background: #f0f0f0; padding: 2px 4px;">apache:80</code> → Apache container internal IP</li>
          <li><code style="background: #f0f0f0; padding: 2px 4px;">apache2:80</code> → Apache2 container internal IP</li>
          <li><code style="background: #f0f0f0; padding: 2px 4px;">mysql:3306</code> → MySQL container (if needed)</li>
        </ul>
      </div>

      <div class="diagram-box">
        <strong>Service Dependencies:</strong><br><br>
        NGINX <span class="arrow">→</span> Apache<br>
        NGINX <span class="arrow">→</span> Apache2<br>
        Apache <span class="arrow">→</span> MySQL<br>
      </div>
    </div>

    <div class="section">
      <h2>✨ Benefits of This Architecture</h2>
      
      <div class="success-box">
        <h3 style="margin-top: 0; color: #155724;">✓ Load Distribution</h3>
        <p>Requests can be routed to different backend servers based on ports</p>
      </div>

      <div class="success-box">
        <h3 style="margin-top: 0; color: #155724;">✓ Separation of Concerns</h3>
        <p>Apache1 and Apache2 can run different applications independently</p>
      </div>

      <div class="success-box">
        <h3 style="margin-top: 0; color: #155724;">✓ Service Abstraction</h3>
        <p>Clients interact with NGINX; backend servers remain isolated</p>
      </div>

      <div class="success-box">
        <h3 style="margin-top: 0; color: #155724;">✓ Scalability</h3>
        <p>New Apache instances can be added without changing client access</p>
      </div>

      <div class="success-box">
        <h3 style="margin-top: 0; color: #155724;">✓ Request Metadata</h3>
        <p>Backend receives client IP and original request details via headers</p>
      </div>
    </div>

    <div class="section">
      <h2>🔧 Accessing the Services</h2>
      
      <table>
        <thead>
          <tr>
            <th>URL</th>
            <th>Routes To</th>
            <th>Container</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><code>http://localhost/</code></td>
            <td>NGINX Port 80</td>
            <td>Apache (Primary)</td>
          </tr>
          <tr>
            <td><code>http://localhost:8080/</code></td>
            <td>NGINX Port 8080</td>
            <td>Apache2 (Secondary)</td>
          </tr>
          <tr>
            <td><code>http://localhost/apache2</code></td>
            <td>NGINX Port 80</td>
            <td>Apache2 (Secondary)</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="section">
      <h2>📊 Architecture Diagram</h2>
      
      <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center; font-family: monospace;">
        <div style="margin-bottom: 20px;">
          <div style="background: #667eea; color: white; padding: 10px; border-radius: 5px; display: inline-block; margin: 5px;">
            🌐 Client Browser
          </div>
        </div>
        
        <div style="margin: 15px 0;">↓</div>
        
        <div style="background: #f0ad4e; color: #333; padding: 10px; border-radius: 5px; display: inline-block; margin: 5px; font-weight: bold;">
          NGINX (Reverse Proxy)
        </div>
        <div style="margin: 5px 0; font-size: 12px; color: #666;">Port 80 & 8080 & 80/apache2</div>
        
        <div style="margin: 15px 0;">=====================>↙︎ Port 80 ↘︎ Port 8080 & 80/apache2</div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
          <div>
            <div style="background: #1D9E75; color: white; padding: 10px; border-radius: 5px; display: inline-block; width: 100%;">
              Apache 1<br><span style="font-size: 12px;">(Port 80)</span>
            </div>
          </div>
          <div>
            <div style="background: #1D9E75; color: white; padding: 10px; border-radius: 5px; display: inline-block; width: 100%;">
              Apache 2<br><span style="font-size: 12px;">(Port 8080 & 80/apache2)</span>
            </div>
          </div>
        </div>
        
        <div style="margin: 15px 0;">↓</div>
        
        <div style="background: #17a2b8; color: white; padding: 10px; border-radius: 5px; display: inline-block; margin: 5px;">
          MySQL Database
        </div>
      </div>
    </div>

    <div class="section">
      <h2>🚀 Current Server Status</h2>
      <p><strong>This Page:</strong> <span class="badge">Apache2 • PHP Only</span></p>
      <p>This page is running on <strong>Apache2</strong> container via NGINX port 8080 or 80/apache2</p>
      <div class="info-box">
        <strong>Access via:</strong> <code>http://localhost:8080/</code>
      </div>
    </div>

    <footer>
      <p>DockerLabII - NGINX Reverse Proxy Architecture</p>
      <p style="font-size: 12px; margin-top: 10px; opacity: 0.8;">Generated: <?php echo date('Y-m-d H:i:s'); ?></p>
    </footer>
  </div>
</body>
</html>