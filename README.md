## Port Mapping & Routing

The following table outlines how local host requests are routed to the internal Apache web services.

| Local Access (Host) | Destination Service | Internal Port | Routing Type | Description |
| :--- | :--- | :--- | :--- | :--- |
| `http://localhost:80` | **apache** | `80` | Port Forward | Primary web server entry point. |
| `http://localhost:8080` | **apache2** | `80` | Port Forward | Secondary web server entry point. |
| `http://localhost/apache2` | **apache2** | `80` | Reverse Proxy | Path-based routing to the secondary server. |

### Configuration Note
* **Port Routing:** Host ports `80` and `8080` are bound directly to the respective container/service ports.
* **Path Routing:** Requests hitting `localhost/apache2` require a reverse proxy configuration (such as an Nginx `location` block or Apache `ProxyPass`) to seamlessly map the subdirectory path to the internal `apache2` service.

## Stack

| Service | Image | Role |
|---|---|---|
| nginx | nginx:alpine | Reverse proxy (port 80, 8080-to-apache2, 80:apache2-to-apache-2) |
| apache | php:8.2-apache | Web server + PHP |
| apache2 | php:8.2-apache | Web server + PHP |
| mysql | mysql:8.0 | Database |

## Structure

```
docker-lab/
├── docker-compose.yml
├── nginx/
│   └── default.conf
├── apache/
│   └── src/
│       └── index.php
├── apache2/
│   └── src/
│       └── index.php
└── mysql/
    └── init.sql
```

## Quick Start

```bash
docker compose up -d
```

Open http://localhost in your browser.
Open http://localhost:8080 in your browser.
Open http://localhost/apache2 in your browser.

## Why no Dockerfile?

Apache is replaced with the official `php:8.2-apache` image.
PHP source code is mounted via a volume — no build step needed.

## Useful Commands

```bash
docker compose ps                                              # status
docker compose logs -f apache                                  # PHP logs
docker exec -it lab-mysql mysql -u labuser -plabpass labdb     # MySQL shell
docker compose down                                            # stop
docker compose down -v                                         # stop + remove data
```
