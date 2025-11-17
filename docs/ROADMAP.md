# BlackCat Crypto KMS – Roadmap

## Stage 1 – HTTP Daemon Skeleton ✅
- PSR-15 server s endpointy `/wrap`, `/unwrap`, `/healthz`.
- In-memory key store + audit log, JWT auth pro klienty.

## Stage 2 – Storage & Multi-Tenant (planned)
- Persistované klíče (SQLite/Postgres), rotace + import/export.
- Tenanti, role, kvóty, rate-limit.

## Stage 3 – HSM/Hybrid modules (planned)
- Adaptéry pro lokální HSM (PKCS#11), cloud (AWS/GCP) a post-quantum (Kyber->AES hybrid).
- Integrace s telemetry/exportem (Prometheus, OpenTelemetry).

## Stage 4 – HA & Control Plane (planned)
- Clustering, leader election, gossip health.
- UI pro správu klíčů + API tokens.
