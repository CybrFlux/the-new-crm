# CYBR-RM Intelligence Package

This upgrade-safe Krayin package is the bridge between a mature CRM and an
agent-first operating model.

It currently provides:

- a durable research-task queue with leases, bounded retries and per-task budgets;
- an evidence ledger where scores are derived from observations rather than asserted by a model;
- fact proposals that retain source, method, rationale and review status;
- Sanctum-protected worker endpoints under `/api/cybr-rm/v1`;
- an ACL-protected admin control center for task and proposal visibility.

No model provider is hard-coded. A worker can claim a task, perform research
with the approved provider, record facts with evidence, then complete or retry
the task. This keeps CRM data and authorization in Krayin while allowing the
agent runtime to evolve independently.

Create a dedicated worker token with only the package ability:

```php
$token = $user->createToken('cybr-rm-worker', ['cybr-rm:agent'])->plainTextToken;
```

The API rejects inactive users and tokens without `cybr-rm:agent`.

See [`docs/CYBR-RM-BLUEPRINT.md`](../../../docs/CYBR-RM-BLUEPRINT.md) for the
product roadmap and source feature map.
