# Cloudflare GitHub org: repositories to build on

Compiled 2026-12-13 from GitHub's search API (`org:cloudflare archived:false`): **418 non-archived repositories**. Archived repos are excluded.

**Purpose:** find open-source code from Cloudflare that Vespra can fork, embed or study to build *new* capabilities, rather than only calling Cloudflare's managed products.

**How to read this:**
- Stars, language and license are as GitHub reports them. `NOASSERTION` means a custom or unrecognized license: read the repo's LICENSE before reusing code.
- "Last push" is not a reliable activity signal. Hundreds of repos show a push in 2026-04, which looks like a bulk update across the org.
- I read names, descriptions and metadata only, **not the code**. Treat "use for" as a lead to check.
- Repos with **no description** whose purpose I could not tell are marked "unknown". Open them before relying on anything.

Ideas referenced (from `handoff-cloudflare-containers-research.md`): Git forge on Cloudflare, large-file layer, database branching, durable stateful containers, Compose for Cloudflare, TCP gateway for containers, cost copilot, client-side encryption.

## Top picks for Vespra

| Repo | Stars | License | What it is | Use for |
|---|---|---|---|---|
| [workerd](https://github.com/cloudflare/workerd) | 9.8k | Apache-2.0 | The open-source runtime behind Workers | Self-host Workers-compatible apps on your own servers through Coolify. The basis for a portability layer (same app on Cloudflare or a VPS). |
| [containers](https://github.com/cloudflare/containers) | 281 | Apache-2.0 | `Container` class helper for Workers (forked as Vespra-Company/containers) | Base layer for durable stateful containers, Postgres/Redis containers, Compose for Cloudflare. |
| [sandbox-sdk](https://github.com/cloudflare/sandbox-sdk) | 1.2k | NOASSERTION | Sandboxed code environments on Containers | Reference for container lifecycle, exec, files and ports. Check license before reuse. |
| [artifact-fs](https://github.com/cloudflare/artifact-fs) | 1.2k | Apache-2.0 | Filesystem driver that mounts large Git repos quickly | Directly relevant to the Git forge: mount repos inside Gitea's container without a full restore at boot. |
| [ci](https://github.com/cloudflare/ci) | 620 | Apache-2.0 | Cloudflare-native CI on Workflows and Sandbox | CI for the Git forge, and push-to-preview. Compare with Armada. |
| [forge](https://github.com/cloudflare/forge) | 1.2k | Apache-2.0 | Unknown (no description) | Name suggests a code forge. **Check first**: it may overlap with or compete with the Gitea idea. |
| [workers-for-platforms-example](https://github.com/cloudflare/workers-for-platforms-example) | 477 | NOASSERTION | Starter for multi-tenant platforms on Workers | How to host customer code per tenant. Core pattern for a Coolify-for-Cloudflare. |
| [pingora](https://github.com/cloudflare/pingora) | 28.5k | Apache-2.0 | Rust framework for fast network services and proxies | Build the TCP gateway for Postgres/Redis, or a connection pooler, on a VPS. |
| [cloudflared](https://github.com/cloudflare/cloudflared) | 17k | Apache-2.0 | Cloudflare Tunnel client | Connect Coolify-managed servers to Cloudflare. Possible path for TCP into private services. |
| [serverless-registry](https://github.com/cloudflare/serverless-registry) | 1.6k | Apache-2.0 | Container registry on Workers + R2 | Private image registry for Vespra builds. |
| [utahfs](https://github.com/cloudflare/utahfs) | 812 | BSD-3-Clause | Encrypted storage system with a FUSE drive backed by object storage | Client-side encryption on R2, and a model for persistent disks backed by R2. |
| [actors](https://github.com/cloudflare/actors) | 465 | MIT | Easier way to build with Durable Objects | Control-plane state per app or database. |
| [agents](https://github.com/cloudflare/agents) | 6.3k | MIT | Build and deploy AI agents on Cloudflare | Agent features in the control plane. |
| [cloudflare-php](https://github.com/cloudflare/cloudflare-php) | 673 | BSD-3-Clause | PHP library for the Cloudflare v4 API | Coolify is Laravel/PHP. Check whether it's maintained; otherwise call the REST API directly. |

## Compute, runtimes and containers

| Repo | Stars | License | What it is | Use for |
|---|---|---|---|---|
| workerd | 9.8k | Apache-2.0 | Workers runtime | See top picks |
| workerd-tools | 8 | - | Build tools for workerd | Only if building workerd from source |
| containers | 281 | Apache-2.0 | Container helper | See top picks |
| containers-demos | 213 | - | Container examples | Patterns to copy |
| hello-world-container-image | 2 | NOASSERTION | Example image for Cloudflare's container runtime | Minimal image reference |
| sandbox-sdk | 1.2k | NOASSERTION | Sandboxes on Containers | See top picks |
| computer | 10k | MIT | "Give your agent a computer" | Agent workspace reference |
| cloudflare-os | 12k | Apache-2.0 | Agent workspace on Workers (documents, apps) | Study for agent UX |
| cloudflare-os-starter, cloudflare-os-workshop | 363 / 9 | Apache-2.0 | Customizing Cloudflare OS | Examples |
| workers-rs | 3.8k | Apache-2.0 | Workers in Rust via Wasm | Performance-critical Workers |
| workers-py | 124 | MIT | Workers in Python via Pyodide | Python Workers |
| python-workers-examples | 347 | Apache-2.0 | Python examples | Examples |
| workers-wasi | 165 | BSD-3-Clause | WASI on Workers | Running Wasm binaries |
| workers-types | 384 | Apache-2.0 | TypeScript types | Required for TS Workers |
| vinext | 9.5k | MIT | Vite plugin reimplementing Next.js API, deploy anywhere | Deploy Next.js apps without Vercel lock-in. A strong template for Coolify. |
| kitesurf | 2.9k | Apache-2.0 | Experimental browser engine on Workers | Experimental, low priority |
| browser-run | 384 | Apache-2.0 | Browser Run libraries and examples | Screenshots, testing, scraping in the platform |
| moltworker | 9.9k | Apache-2.0 | Run OpenClaw on Workers | Agent hosting reference |
| claude-managed-agents | 342 | MIT | Unknown (no description) | Check |

## Storage, data and databases

| Repo | Stars | License | What it is | Use for |
|---|---|---|---|---|
| artifact-fs | 1.2k | Apache-2.0 | Mount large Git repos fast | See top picks |
| utahfs | 812 | BSD-3-Clause | Encrypted FUSE drive on object storage | See top picks |
| worker-template-postgres | 94 | Apache-2.0 | Modified PostgreSQL driver to connect Workers to Postgres | Reference for the Postgres wire protocol from Workers |
| postgres-postgrest-cloudflared-example | 69 | MIT | Postgres + REST API exposed via Tunnel | Pattern for exposing a VPS database safely |
| postgrest-worker-example | 20 | MIT | Workers talking to Postgres via PostgREST | Pattern |
| worker-template-mysql | 61 | Apache-2.0 | Modified MySQL driver for Workers | MySQL equivalent |
| hyperdrive-demo | 16 | Apache-2.0 | Hyperdrive demo | Connection pooling to external Postgres |
| d1-northwind | 161 | MIT | D1 demo | D1 patterns |
| mmap-sync | 659 | NOASSERTION | Rust concurrent data access with memory-mapped files | Fast local state in a container. Check license. |
| parquet-tsdb-poc | 43 | Apache-2.0 | Time-series storage on Parquet | Metrics storage on R2 for the cost copilot |
| r2-data-catalog-examples | 6 | - | R2 Data Catalog examples | Analytics over R2 |
| pipelines-starter | 13 | Apache-2.0 | Cloudflare Pipelines starter | Ingest logs and metrics |
| freighter | 160 | - | Rust private registry | Package registry pattern (cargo). Check license. |
| serverless-registry | 1.6k | Apache-2.0 | Container registry | See top picks |
| entropy-map, trie-hard, cardinality-estimator | 47 / 620 / 36 | various | Data structure libraries (Rust) | Performance building blocks |

## Networking and proxies

| Repo | Stars | License | What it is | Use for |
|---|---|---|---|---|
| pingora | 28.5k | Apache-2.0 | Proxy framework (Rust) | See top picks |
| cloudflared | 17k | Apache-2.0 | Tunnel client | See top picks |
| boringtun | 7.3k | BSD-3-Clause | Userspace WireGuard (Rust) | Private network between Coolify servers and containers |
| quiche | 12.9k | BSD-2-Clause | QUIC and HTTP/3 | Only if building custom protocols |
| slirpnetstack | 134 | BSD-3-Clause | slirp4netns on gVisor netstack | Userspace networking inside containers |
| mmproxy | 518 | BSD-3-Clause | PROXY protocol gateway | Preserving client IPs behind a TCP gateway |
| tableflip, shellflip, ecdysis, udpgrm | 3.2k / 539 / 336 / 157 | BSD-3 / BSD-3 / Apache-2.0 / Apache-2.0 | Graceful restarts (Go, Rust, UDP) | Zero-downtime restarts for a gateway or pooler |
| tubular | 340 | BSD-3-Clause | BSD socket API extended (eBPF) | Advanced, low priority |
| proxy-everything | 19 | - | Unknown (no description) | Check |
| mpp-proxy | 65 | Apache-2.0 | Unknown (no description) | Check |
| moq-rs | 191 | - | Media over QUIC | Not relevant unless doing media |
| lol-html | 2.1k | BSD-3-Clause | Streaming HTML rewriter | Edge rewriting features |
| wirefilter | 1.2k | MIT | Wireshark-like filter engine | Policy and routing rules for the control plane |

## Control plane, infrastructure as code, SDKs

| Repo | Stars | License | What it is | Use for |
|---|---|---|---|---|
| workers-sdk | 4.8k | Apache-2.0 | Wrangler | Generate and deploy configs from Coolify |
| cf | 1.2k | Apache-2.0 | Agentic CLI for the whole Cloudflare API | Driving Cloudflare from the control plane |
| cloudflare-typescript, cloudflare-go, cloudflare-python, cloudflare-php | 834 / 2.1k / 524 / 673 | Apache-2.0 / BSD-3 | Official API libraries | API access (PHP for Coolify) |
| terraform-provider-cloudflare | 1.4k | Apache-2.0 | Terraform provider | Infrastructure as code export |
| cf-terraforming | 1.4k | MPL-2.0 | Export existing resources to Terraform | Importing customers' existing setups |
| tf-migrate | 36 | Apache-2.0 | Terraform provider upgrade tool | Low priority |
| cf-product-infrastructure-templates | 5 | - | IaC onboarding templates | Templates |
| wrangler-action | 2k | Apache-2.0 | Deploy Workers from GitHub Actions | CI integration |
| deploy.workers.cloudflare.com | 78 | Apache-2.0 | One-click deploy via GitHub Actions | "Deploy to Vespra" button pattern |
| templates | 2.2k | MIT | Worker templates | Seed templates for one-click services |
| template-registry | 62 | Apache-2.0 | API serving template content | Template catalog pattern |
| api-schemas | 203 | BSD-3-Clause | Cloudflare API schemas | Code generation |
| helm-charts | 143 | Apache-2.0 | Helm charts | If running cloudflared on k3s |
| origin-ca-issuer | 338 | BSD-3-Clause | cert-manager issuer for Origin CA | TLS on k3s or VPS |
| lockbox | 184 | BSD-3-Clause | Offline encryption of Kubernetes secrets | Secrets handling |
| saffron | 250 | BSD-3-Clause | Cron parser used by Cron Triggers | Scheduling in the control plane |
| capnweb | 4.1k | MIT | Object-capability RPC for JS/TS | RPC between control plane, Workers and Durable Objects |
| partykit | 1.3k | ISC | Real-time multiplayer on Workers | Live dashboards and logs |
| chanfana | 778 | MIT | OpenAPI generator and validator for Hono | Typed control-plane API |
| workers-oauth-provider | 1.9k | MIT | OAuth provider for Workers | Auth for the control plane or forge |
| flagship | 81 | NOASSERTION | OpenFeature provider for Cloudflare flags | Feature flags |
| dynamic-workflows, workflows-starter | 46 / 51 | MIT / Apache-2.0 | Workflows examples | Durable multi-step deploys |

## Observability and cost

| Repo | Stars | License | What it is | Use for |
|---|---|---|---|---|
| cloudflare-prometheus-exporter | 187 | MIT | Export Cloudflare metrics to Prometheus (Workers + Durable Objects) | Cost copilot and dashboards |
| ebpf_exporter | 2.7k | MIT | Custom eBPF metrics for Prometheus | Server-level metrics on Coolify hosts |
| pint | 1.1k | Apache-2.0 | Prometheus rule linter | Alert hygiene |
| telescope | 309 | NOASSERTION | Cross-browser performance testing agent | Preview performance checks |
| psi_exporter | 69 | MIT | Linux pressure stall metrics | Server health |
| sciuro | 183 | Apache-2.0 | Alertmanager to Kubernetes node conditions | k3s only |

## Agents, AI and developer UX

| Repo | Stars | License | What it is | Use for |
|---|---|---|---|---|
| agents, agents-starter | 6.3k / 1.4k | MIT | Agents SDK and starter | See top picks |
| vibesdk, vibesdk-templates | 5.5k / 96 | MIT / - | Open-source vibe-coding platform | Reference for building and deploying user apps from prompts |
| mcp-server-cloudflare, mcp, workers-mcp | 4.5k / 1.3k / 648 | Apache-2.0 | MCP servers for Cloudflare | MCP layer over the control plane |
| skills | 3.7k | Apache-2.0 | Agent skills for building on Cloudflare | Agent docs for Vespra |
| security-audit-skill | 86.6k | MIT | Coding-agent security audit skill | Security review of Vespra code |
| crypto-discovery-prompts | 12 | Apache-2.0 | Prompts for crypto discovery and post-quantum migration | Low priority |
| agentic-inbox | 9k | Apache-2.0 | Self-hosted email client with an AI agent on Workers | One-click service candidate |
| ai, ai-utils, langchain-cloudflare | 1.2k / 203 / 47 | MIT / NOASSERTION / MIT | Workers AI tooling | AI features |
| kumo, kumo-astro | 4.4k / 8 | MIT | Cloudflare's component library | UI for a dashboard |
| nimbus | 1.8k | MIT | Docs for humans and agents, on Astro | Vespra documentation site |
| polystella | 31 | MIT | Astro localization and AI translation | Docs translation |

## One-click service candidates (apps that run on Workers)
- **agentic-inbox** (email client with agent), **wildebeest** (ActivityPub/Mastodon server, NOASSERTION), **meet** (unknown, likely video meetings, NOASSERTION), **realtimekit-*** (real-time audio/video UI kits), **workers-graphql-server**, **workers-chat-demo**. Most need checking for maintenance status.

## Security, crypto and privacy (mostly not needed for Vespra)
cfssl, cfssl_trust, certmgr, circl, boring, gokey, gokeyless, opaque-ts, opaque-core, opaque-ea, voprf-ts, blindrsa-ts, privacypass-* (ts, issuer, origin, attester, config), pp-browser-extension, pat-go, pat-app, odoh-rs, odoh-client-rs, privacy-gateway-* (server-go, relay, client-library, client-demo), roughtime, ct-log, azul, plexi, web-bot-auth, svg-hush, dkim, dmarc, dmarc-email-worker, sshcert, migp-go, fourq, bn256, arcnact, advisories, sandbox (seccomp rules), lua/nginx security modules.
- Possibly useful: **gokey** (vaultless password manager), **svg-hush** (sanitize uploaded SVGs), **sandbox** (seccomp rules for hardening containers), **web-bot-auth** (signed agent requests).

## Low-level networking and kernel (not needed)
bpftools, xdpcap, cbpfc, rakelimit, filterforge, pmtud, ipvs, linux, go (patched Go), tls-tris, sslconfig, networkquality-rs, speedtest, bbperf, nel-rs, octopus, bbmp2kafka, py-mmdb-encoder, badupnp, spdget, go-originframe, net-originframe, connection-coalescing-imc22.

## Templates, demos and one-offs (skip unless you need an example)
All `worker-template-*`, `*-worker-hello-world` (Python, PHP, Kotlin, Dart, Scala, Reason, Perl, COBOL), `durable-objects-*` templates, `modules-*` templates, `d1-template-*`, `to-do-list-kv-template*`, `r2-explorer-template*`, `astro-blog-*`, `vite-react-*`, `llm-chat-app-template*`, `openauth-template-24`, `chanfana-openapi-template-11`, `react-router-hono-fullstack-template`, `durable-chat-template`, `websocket-template`, `workers-*-example` repos, `pages-*` demos, `doom`, `doom-wasm`, `cobweb`, `cobol-*`, `fortiche`, `receipt-printer`, `random-employee-chat`, `devweek`, `developer-summer-challenge`, `jgc-talks`, `goser`, `gosession2`, `cloudflare-blog`, `isbgpsafeyet.com`, `research.cloudflare.com`, `cloudflare-docs`, `hugo-cloudflare-docs`, `cloudflare.design`, `typical.design`, `instaflare`, `images.pages.dev`, `stripe.pages.dev`, `submit.pages.dev`.

## Legacy or unrelated (skip)
Nginx/Lua modules (`lua-resty-*`, `ngx_brotli_module`, `mod_cloudflare`, `cf-nocompress`, `lua-upstream-cache-nginx-module`, `raven-lua`, `loom`), CMS plugins (`Cloudflare-WordPress`, `Cloudflare-Magento`, `cloudflare-plugin-frontend`, `ModCloudFlareIIS`, `cf-ip-rewrite`), React UI libraries (`react-gateway`, `react-modal2`, `redux-grim`, `stream-react`, `stream-angular`), JSON-schema tooling, Go utility libraries (`golibs`, `ahocorasick`, `backoff`, `conf`, `buffer`, `bm`, `golz4`, `brotli-go`), exporters for OpenTSDB/Kafka/Nagios, `alertmanager2es`, `complainer`, `pal`, `cf_benchmark`, `hellogopher`, `semver_bash`, Zaraz/WebCM (`webcm`, `webcm-docs`, `managed-component-to-cloudflare-worker`), Atlassian/Sentry Access integrations, Splunk/GCP log tooling, `kv-worker-migrate`, `lasso`, `binast-*`, `tensorflow-nata`, `sqlalchemy-clickhouse`, `cfweb3`, `ipfs-gateway-monitor`, `exim-cve-2019-10149-data`, `the-deep-dive-...` (BGP incident data), `.github`, `community`, `Cloudflare-Policies`, `fedramp`, `homebrew-cloudflare`, `eslint-*`, `oxlint-config`.

## Unknown purpose (no description; check before ruling out)
forge, ai, meet, claude-managed-agents, mpp-proxy, proxy-everything, streamline, streamline-demo, chaussette, aloha-rs, cfdeploy, developer-platform, media-manager, Area1API, cloudflaretv-apps, cf-sealion-api, cf-sealion-demo, fyz.

## Suggested next steps
1. Open **forge**, **artifact-fs** and **ci** first. They could change the Git forge plan (help it, or show Cloudflare is building the same thing).
2. Read **workers-for-platforms-example** for the multi-tenant pattern behind a Coolify-for-Cloudflare.
3. Evaluate **workerd** as a self-hosted runtime Coolify could deploy, for the portability idea.
4. Check licenses on anything marked NOASSERTION before copying code.
