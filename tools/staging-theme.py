"""Build a test-only ZIP with preview content scoped to the supplied staging hostname."""
from pathlib import Path
import re,sys,zipfile
host,out=sys.argv[1:]
if not re.fullmatch('[a-z0-9.-]+',host) or host.rstrip('.').endswith('scconservationaction.org'):
    raise SystemExit('Supply a staging hostname only')
root=Path(__file__).resolve().parents[1]/'theme/scca-action'
with zipfile.ZipFile(out,'w',zipfile.ZIP_DEFLATED) as z:
    for f in root.iterdir():
        if f.is_file() and f.suffix in {'.php','.css','.js','.webp','.json'} and f.name!='staging-preview.php':
            z.write(f,'scca-action/'+f.name)
    z.writestr('scca-action/staging-preview.php',"<?php defined('ABSPATH') || exit; return '"+host+"';")
    # Reuse the exact approved study assets. Never fetch or alter production media.
    import base64
    study=(root.parents[1]/'design/hybrid/SCCA-Hybrid.html').read_text()
    for key in ('train','p2','p6','p7'):
        image=re.search('"'+key+'": "data:image/webp;base64,([^"]+)"',study)
        if not image:
            raise ValueError('Missing study asset '+key)
        data=base64.b64decode(image.group(1),validate=True)
        if data[8:12]!=b'WEBP':
            raise ValueError('Invalid WebP')
        z.writestr('scca-action/study-'+key+'.webp',data)
    z.write(Path(__file__).with_name('visitor-preview.php'),'scca-action/visitor-preview.php')
