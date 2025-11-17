# BlackCat Crypto KMS

Referenční implementace KMS backendů pro BlackCat ekosystém. Obsahuje:

- HTTP daemon (`bin/kms-http`) – jednoduchý REST KMS s podporou více tenantů, politik a audit logů.
- gRPC / CLI klienty pro snadné napojení do `blackcat-crypto` (`HttpKmsClient`).
- Integrace s lokální HSM simulací (AES-GCM-SIV, hybrid Kyber+AES) a rozhraní pro skutečná HSM / cloud KMS.
- Health-checky, audit log, throttling, podpory pro multi-region routing.

Repository slouží jak pro produkční nasazení (menší prostředí), tak pro testy či vývoj.
