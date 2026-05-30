# Docker Lab (Nginx Reverse Proxy)

localhost:80 => apache:80
localhost:8080 => apache2:80
localhost\apache2 => apache2:80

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
