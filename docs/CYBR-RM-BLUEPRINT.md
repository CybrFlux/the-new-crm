# CYBR-RM Monster CRM Blueprint

## Product direction

CYBR-RM uses Krayin as the stable sales-CRM foundation and adds an independent,
agent-first intelligence layer. The agent is allowed to propose, explain and
schedule work; CRM authorization and customer records remain under Krayin.

The design deliberately ports ideas rather than copying incompatible product
code. That keeps the fork upgradeable and lets each borrowed feature fit
Krayin's package, repository and ACL conventions.

## Feature map

| Source | Feature worth carrying forward | CYBR-RM treatment |
| --- | --- | --- |
| [Comp CRM](https://github.com/trycompai/crm) | Durable research queue, self-scheduling, evidence ledger, bounded vendor budget, primary-source requirement | Implemented in `Webkul/CybrRm`; provider-specific agent runtime remains separate |
| [Krayin](https://github.com/krayin/laravel-crm) | Leads, contacts, activities, quotes, products, roles, workflows, web forms and modular Laravel packages | Product foundation; upstream core stays unmodified wherever possible |
| [Twenty](https://github.com/twentyhq/twenty) | Custom objects, field-level permissions, dashboards, workflows, APIs, webhooks and role-scoped agents | Add object/field ACL enforcement to agent tools, a dashboard builder and versioned workflow recipes |
| [Relaticle](https://github.com/relaticle/relaticle) | MCP tools, schema discovery, multi-team isolation and agent-safe access | Add a scoped MCP server generated from the same service layer as the REST API |
| [Frappe CRM](https://github.com/frappe/crm) | One-page deal workspace, Kanban, custom views, Twilio and WhatsApp | Build a unified account workspace and channel adapters after the intelligence layer is stable |
| [Atomic CRM](https://github.com/marmelab/atomic-crm) | Fast modern interaction design, relationship timeline and Supabase-friendly patterns | Use its interaction density as UI inspiration without replacing Krayin's backend |
| [EspoCRM](https://github.com/espocrm/espocrm) | Cases, campaigns, customer portal and strong reporting | Add service desk and campaign modules as separate packages |
| [SuiteCRM](https://github.com/SuiteCRM/SuiteCRM) | Enterprise sales, marketing and support breadth | Use as a completeness checklist, not an architecture template |

## Implemented foundation

The `Webkul/CybrRm` package currently includes:

1. **Durable research tasks**
   - one outstanding task per subject and research kind;
   - priority and due date;
   - expiring leases for crash recovery;
   - bounded attempts and retry delay;
   - a per-task vendor-call budget;
   - human-readable reasons and outcomes.

2. **Explainable intelligence**
   - fact proposals separate from canonical CRM fields;
   - every proposal retains its evidence, source, method and observation date;
   - evidence weights are configured in code and never supplied by the model;
   - `verified` requires a primary source;
   - contradictions cap the score and prevent automatic application eligibility.

3. **Control surfaces**
   - an ACL-protected admin control center at `/{admin_path}/cybr-rm`;
   - Sanctum-protected worker endpoints at `/api/cybr-rm/v1`;
   - events for task scheduling, claiming, retries, completion and fact recording.

## API contract

All endpoints require a valid Sanctum identity. Production worker tokens should
be dedicated to the agent and rotated independently from user sessions.

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/api/cybr-rm/v1/tasks` | Filter and inspect tasks |
| `POST` | `/api/cybr-rm/v1/tasks` | Schedule or reschedule one task |
| `POST` | `/api/cybr-rm/v1/tasks/claim` | Lease due work atomically |
| `POST` | `/api/cybr-rm/v1/tasks/{id}/complete` | Close a task idempotently |
| `POST` | `/api/cybr-rm/v1/tasks/{id}/fail` | Retry or retire failed work |
| `GET` | `/api/cybr-rm/v1/facts` | List reviewable fact proposals |
| `POST` | `/api/cybr-rm/v1/facts` | Record a fact with observed evidence |

## Build phases

### Phase 1 — Intelligence kernel

- [x] Upgrade-safe package registration
- [x] Durable task schema and leasing service
- [x] Budget and retry enforcement
- [x] Evidence scorer and proposal ledger
- [x] Authenticated REST worker surface
- [x] Admin status dashboard
- [x] Run the package migration, route registration, service smoke and automated tests on PHP 8.3+

### Phase 2 — Human review and safe write-back

- Proposal inbox with approve, edit, dismiss and supersede actions
- Strict per-subject field allowlists
- Before/after audit entries for every accepted fact
- Role checks for human decisions and agent tokens
- Provenance panels on Person, Organization and Lead pages

### Phase 3 — Research worker

- Provider-neutral worker contract
- CRM-history-first research tools
- Google mailbox/calendar evidence adapters
- Optional web, LinkedIn and company-data adapters
- Cost ledger and per-provider rate limits
- Sandboxed execution with deny-by-default egress

### Phase 4 — Agent and automation platform

- Scoped MCP server with CRM schema discovery
- Workflow actions that schedule research or request human approval
- Meeting-preparation and stale-deal agents
- Job-change and champion-movement alerts
- Conversation transcripts and eval datasets

### Phase 5 — Monster CRM experience

- Unified company/deal/contact workspace
- Custom dashboards and saved views
- WhatsApp, SMS and calling adapters with consent controls
- Service cases and customer portal
- Campaign journeys and attribution
- Quotes, subscriptions, invoices and payments
- Multi-team isolation and record-level access rules

## Security rules

- A model can submit observations but cannot submit its own confidence score.
- No proposal writes to canonical CRM fields until a field handler and an ACL
  decision exist.
- Weak evidence remains a proposal. Only primary evidence can become verified.
- A contradiction is never averaged away.
- Vendor calls spend task budget before the call is made.
- Agent tokens must use the smallest available role and may not inherit an
  administrator's browser session in production.
- Email, SMS and WhatsApp delivery require separate consent, opt-out and delivery
  verification gates.

## Local prerequisites

- PHP 8.3+
- Composer 2.5+
- MySQL 8.0.32+
- Node.js and npm for the admin assets

After dependencies and `.env` are configured:

```bash
composer install
php artisan migrate
php artisan test --compact
./vendor/bin/pint
```
