import sys, json, subprocess
from pathlib import Path
base = Path(__file__).resolve().parents[1]
sys.path.insert(0,str(base/'tools'))
from reconcile import preview
rows=json.loads(subprocess.check_output([sys.executable,str(base/'tools/reconcile.py')]))
assert len(rows)==263
assert sum('compare text' in r['checks'] for r in rows)==9
assert sum('inspect rendered body and builder' in r['checks'] for r in rows)==63
assert min(rows,key=lambda r:r['delta'])['id']==27
src='https://old.example'
dst='https://new.example'
assert preview(src+'/event/?a=1#info',src,dst)==dst+'/event/?a=1#info'
for url in ('/event/',src+'.invalid/',src+'@other.example/', 'mailto:user@example.org','https://[','https://provider.example/',src+'/"'):
    assert preview(url,src,dst) is None
theme=base/'theme/scca-action'
front=(theme/'front-page.php').read_text()
assert 'array_shift($news)' not in front
assert 'status_header(404)' in (theme/'404.php').read_text()
print('Inventory, URL preview and template source checks passed')
