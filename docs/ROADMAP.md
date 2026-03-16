# BlackCat Crypto KMS – Roadmap

## Stage 1 – HTTP Daemon Skeleton ✅
- PSR-15 server s endpointy `/wrap`, `/unwrap`, `/healthz`.
- In-memory key store + audit log, JWT auth pro klienty.

## Stage 2 – Storage & Multi-Tenant (planned)
- Persistované klíče (SQLite/Postgres), rotace + import/export.
- Tenanti, role, kvóty, rate-limit.

## Next TODO (gateway/darkmesh enablement)
- Expose read-only public key/manifest endpoint for gateway to fetch allowed slots; sign responses.
- Optional hosted KMS mode for gateway/worker: wrap/unlock slot keys defined in `blackcat-crypto-manifests` with short-lived tokens.
- Add contract test with sample manifest + JS SDK to ensure wrap/unwrap interop for `core.crypto.default`.
- Provide minimal docker-compose profile (KMS + sample manifest) to validate encrypted checkout flow end-to-end.

## Stage 3 – HSM/Hybrid modules (planned)
- Adaptéry pro lokální HSM (PKCS#11), cloud (AWS/GCP) a post-quantum (Kyber->AES hybrid).
- Integrace s telemetry/exportem (Prometheus, OpenTelemetry).

## Stage 4 – HA & Control Plane (planned)
- Clustering, leader election, gossip health.
- UI pro správu klíčů + API tokens.

## Stage 5 – PQ Rollout & Observability
- PQC/hybrid AEAD sloty (Kyber+AES), health probes, Prometheus/Otel metriku wrap/unwrap latency a chyb.
- CLI/REST `rotation plan` + audit log s key lineage, rotation windows a evidence o wrap queue.

## Stage 6 – Policy Mesh & Governance
- Manifest-driven key contexts (sync z `blackcat-crypto-manifests`), enforcement na serveru, deny/allow listy.
- Per-tenant/region policy enforcement, auto-fencing nezdravých peers, signed audit events pro SIEM.

## Stage 7 – Multi-Cloud Routing & BYOK
- Router s váhami/geo, hot failover mezi on-prem HSM a cloud KMS (AWS/GCP/Azure) bez výpadku.
- BYOK/BYO-KMS registrace (self-service), kvóty, limit plány, attestation při registraci klienta.

## Stage 8 – Wrap Queue Orchestration
- Persistentní wrap queue (DB/Redis) s retry/backoff, prioritizací per tenant/class.
- API pro plánování rewrap/migrate, „kill-switch“ pro podezřelé klienty, web UI pro backlog.

## Stage 9 – Federated Secrets Governance
- Cross-tenant policy mesh: sdílení kontextů bez sdílení klíčů, Merkle-signed audit feed.
- Tenant-aware throttling/quotas, event hooks do governance/support při porušení politik.

## Stage 10 – Disaster Readiness & DR Drills
- Geo-redundant clusters, scripted DR (promote/replicate), chaos testy (latence/výpadky/DoS).
- Exporty pro compliance (SOC2/ISO/NIS2): evidence rotací, KMS health, DR runbooky.

## Stage 11 – Attested Edge & HSM Federation
- Attestation-first klienti (TEE/HSM) – wrap/unwrap jen po ověření prostředí.
- Federace HSM/KMS: threshold/air-gap policies, rotace s předem schváleným plány.

## Stage 12 – Zero-Trust Operations
- Request-level proofs (sign+Merkle) o splnění politiky; „prove-before-run“ pro citlivé operace.
- Adaptive routing podle rizika (geo, workload class), auto-suspend při anomáliích.

## Stage 13 – MPC / Threshold Fabric
- Experimenty s threshold signing/encryption (FROST/Shamir) pro high-value keys.
- Recovery playbooks s multiparty approvals, auditované recovery tokens.

## Stage 14 – Privacy-Preserving Analytics
- Anonymizované/agg telemetry do analytics/AI bez leaků plaintextu.
- Dual-control queries (risk score + approval) pro decrypt/export use-cases.

## Stage 15 – Continuous Assurance
- Live posture score, simulated outages, auto-hardening doporučení (config lints, rate policies).
- Certifikační bundle pro regulated sektory (fin/health/public) s předpřipravenými politikami.

## Stage 16 – Clean Rooms & Federated Compute
- Standard envelopes/tokeny pro clean-room výpočty, export policy feed do data clean-room nástrojů.
- SMPC/FHE piloty pro agregace (count/sum) řízené náklady/rizikem.

## Stage 17 – Quantum Resilience Benchmark Suite
- Test vectors + benchmarky pro PQ/hybrid algorithms, zveřejněný scorecard.
- Chaos/DR scénáře s reportingem pro governance/SRE.

## Stage 18 – Policy-as-Code & Explainability
- Policy-as-code (OPA/rego) s impact preview; explainable router (proč/kolik to stálo, jaké riziko).
- Shadow routing: test nových politik paralelně, publikace metrik.

## Stage 19 – Zero-Knowledge Control Plane
- ZK proofs, že request dodržel politiku bez odhalení obsahu.
- ZK+attestation pro klienty, prokazatelné plnění compliance požadavků.

## Stage 20 – AI-Augmented Operations
- AI asistenti pro incidenty (reroute, rewrap, fence client) s dopadovými odhady.
- Predictive scaling (load/latence) a cost-aware routing.

## Stage 21 – Autopilot Compliance
- Automatické PR/runbooky do manifestů/politik při zjištěném driftu.
- Governance tickets + approvals end-to-end bez manuálního zásahu SRE.

## Stage 22 – Partner & Marketplace Enablement
- Self-service onboarding partnerů (sandbox→prod), automatická validace jejich kontextů/slotů.
- Marketplace plug-iny (routing policies, DR packs) s telemetrickým feedbackem.

## Stage 23 – Customer Control & Leasing
- Plný customer-controlled KMS tenancy (leases, revocation, geo controls) při zachování central governance.
- „Crypto leasing“ model s metrikami spotřeby a SLA reportingem.

## Stage 24 – Autonomous Resilience Mesh
- Multi-cloud autonomous routing s důkazy (attestation + ZK) a bezvýpadkovým upgradem.
- Self-healing KMS fabric: anomálie → reroute → regenerate proofs → notify governance.
