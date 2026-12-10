# Deploy katalog (Docker, AlmaLinux 9.5 atau Debian 13)

Prasyarat: server sudah disiapkan sesuai repo `vps-infra` (Docker, jaringan `proxy`/`db`, MySQL, Caddy).

Image: `ghcr.io/muhammadikhsan94/new-katalog`, dibangun oleh GitHub Actions setiap push ke `master`. VPS hanya mengunduh image.

## Data persisten

| Volume | Path di container (`/var/www/html/...`) |
|---|---|
| `katalog_storage` | `storage/app` |
| `katalog_sessions` | `storage/framework/sessions` |

## Deploy pertama

```bash
# sekali saja di VPS, bila paket GHCR privat (token dengan scope read:packages)
docker login ghcr.io -u muhammadikhsan94

mkdir -p /srv/apps/katalog && cd /srv/apps/katalog
# salin docker-compose.yml dan .env.production.example dari repo ini
cp .env.production.example .env && chmod 600 .env   # lalu isi
docker compose pull && docker compose up -d
docker compose logs -f
```

Database dan user dibuat oleh `vps-infra/mysql`. Restore data lama dan salin folder upload mengikuti `vps-infra/MIGRATION.md`.

## Update

```bash
docker compose pull && docker compose up -d
docker compose exec katalog-app php artisan migrate --force   # hanya bila ada migrasi baru
docker image prune -f
```

Ambil dump database sebelum menjalankan migrasi (`vps-infra/backup/backup.sh`).

## Rollback

Isi `IMAGE_TAG=<sha commit lama>` di `.env`, lalu `docker compose up -d`. Migrasi database tidak ikut mundur.

## Queue dan scheduler

Saat ini `QUEUE_CONNECTION=sync` dan tidak ada jadwal aktif, jadi tidak ada container tambahan. Bila nanti diperlukan, tambahkan di `docker-compose.yml`:

```yaml
  katalog-worker:
    image: ghcr.io/muhammadikhsan94/new-katalog:${IMAGE_TAG:-latest}
    command: ["php", "/var/www/html/artisan", "queue:work", "--tries=3"]
    stop_signal: SIGTERM
    env_file: .env
    restart: unless-stopped
    mem_limit: 256m
    volumes: [ "storage:/var/www/html/storage/app" ]
    networks: [proxy, db]
    healthcheck: { disable: true }
```

Untuk scheduler, pakai `command: ["php", "/var/www/html/artisan", "schedule:work"]`.

## Catatan khusus

- Repo lokal tidak punya `.env`: salin nama database, `APP_KEY`, dan pengaturan lain dari server lama.
- `public/storage/images` adalah aset yang ter-commit dan ikut masuk image. Tidak ada kode upload di `app/`.

## Utang teknis

Laravel 9 sudah tidak didukung. Rencana: L9 → L11. Periksa paket pihak ketiga dan `app/helpers.php`. Belum dikerjakan.
