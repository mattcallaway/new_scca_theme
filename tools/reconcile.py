"""Offline, read-only triage. Redirect stdout to a private JSON file."""
import csv
import json
from pathlib import Path
from urllib.parse import urlsplit

def preview(value, origin, destination):
    """Suggest an internal path for manual review. Never rewrite stored data."""
    try:
        target = urlsplit(value)
        source = urlsplit(origin)
        dest = urlsplit(destination)
        if (source.scheme != 'https' or dest.scheme != 'https'
                or not dest.hostname or dest.netloc != dest.hostname
                or dest.path not in ('', '/') or dest.query or dest.fragment
                or target.scheme not in ('http', 'https')
                or target.netloc != source.hostname or not source.hostname
                or any(c.isspace() or c in '\\<>"' for c in value)):
            return None
        return target._replace(scheme='https', netloc=dest.netloc).geturl()
    except ValueError:
        return None

def inventory(rows):
    seen = set()
    for r in rows:
        key = int(r['WP ID'])
        if key in seen:
            raise ValueError(f'Duplicate WP ID {key}')
        seen.add(key)
        original = int(r['Original REST text characters'])
        stage = int(r['Staging REST text characters'])
        flags = []
        if r['Same slug'] != 'True':
            flags.append('route')
        if r['REST text comparison'] != 'Same':
            flags.append('compare text')
        if not stage:
            flags.append('inspect rendered body and builder')
        if int(r['Source domain anchors in HTML'] or 0):
            flags.append('review link destinations')
        yield dict(id=key, kind=r['Type'], delta=stage-original, checks=flags,
                   html=r['HTML check'], locations=r['Nimble body locations'] or None,
                   notes=r['Review'])

if __name__ == '__main__':
    path = Path(__file__).resolve().parents[1]/'docs/audit-2026-12-27/public-record-checks.csv'
    with path.open(encoding='utf-8-sig',newline='') as stream:
        print(json.dumps(list(inventory(csv.DictReader(stream))),indent=2))
