Ticket #001 — Ghost in the Template
====================================

The Ministry of Records portal (mpr.mh.gov.et legacy host) still runs its
2011-era PHP "records engine". At 03:12 yesterday it rendered pages nobody
wrote. Nightfall on-call believes the visitor customized their *preferences*
cookie.

Deploy locally: docker compose up  ->  http://localhost:8086
Platform: container port 8080; the flag is dynamic and injected by the platform.

Player handout: the source served at /?view=source (and the source tree on
the CTF platform) — including the "records engine helper classes".
