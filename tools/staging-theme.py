"""Build a test-only ZIP with preview content scoped to the supplied staging hostname."""
from pathlib import Path
import re,sys,zipfile
host,out=sys.argv[1:]
if not re.fullmatch('[a-z0-9.-]+',host) or host.endswith('scconservationaction.org'):
    raise SystemExit('Supply a staging hostname only')
root=Path(__file__).resolve().parents[1]/'theme/scca-action'
with zipfile.ZipFile(out,'w',zipfile.ZIP_DEFLATED) as z:
    for f in root.iterdir():
        if f.is_file() and f.suffix in {'.php','.css','.js','.webp','.json'} and f.name!='staging-preview.php':
            z.write(f,'scca-action/'+f.name)
    z.writestr('scca-action/staging-preview.php',"<?php defined('ABSPATH') || exit; return '"+host+"';")
