"""Phase 2.5 *offline experiment*, not a WordPress reader or writer.

Compare two sets of fictional, already-collected observations. Source and native
ID identify an observation, not a permanent meeting. A changed observation is
a review task, never authorization to publish or alter staff-reviewed facts.
No network, database, scheduler, credentials, or persistent storage.
"""
from collections import Counter, defaultdict

FIELDS = ("body", "date", "start_time", "title", "status", "agenda_url", "agenda_sha256")


def index(rows):
    """Keep provider namespaces distinct; inconsistent duplicate identities hold."""
    indexed = defaultdict(list)
    for row in rows:
        key = (row["source"], row["native_id"])
        if not all(isinstance(part, str) and part.strip() for part in key):
            raise ValueError("Missing source or native identifier")
        if row not in indexed[key]:
            indexed[key].append(row)
    return indexed


def review(previous, current, checks):
    """Return deterministic private rehearsal tasks from two observation snapshots.

    checks maps known source IDs to observed collection state: read, failed or
    unchecked. 'read' does not certify coverage. Missing rows are uncertain,
    never a substitute for an explicit cancellation. No input is modified.
    """
    if not set(checks.values()) <= {"read", "failed", "unchecked"}:
        raise ValueError("Unknown collection state")
    old, new = index(previous), index(current)
    if any(key[0] not in checks for key in old.keys() | new.keys()):
        raise ValueError("Unknown source; review source registration first")

    tasks = []
    for source, state in sorted(checks.items()):
        if state != "read":
            tasks.append((source, "", "verify_source", state))

    for key in sorted(old.keys() | new.keys()):
        source, native_id = key
        if checks[source] != "read":
            continue  # stale/error result cannot be interpreted as removal
        before, after = old.get(key, []), new.get(key, [])
        if len(before) > 1 or len(after) > 1:
            tasks.append((*key, "verify_source", "conflicting_native_id"))
        elif not after:
            tasks.append((*key, "verify_source", "missing_from_listing"))
        elif not before:
            tasks.append((*key, "verify_source", "new_observation"))
        else:
            changed = tuple(field for field in FIELDS if before[0].get(field) != after[0].get(field))
            if changed:
                tasks.append((*key, "correct_record", ",".join(changed)))
    return tasks


def summary(tasks):
    """Count rehearsal reasons, without treating task counts as meetings."""
    return dict(sorted(Counter(task[2] for task in tasks).items()))
