"""Run after packaging. No WordPress database or network access required."""
from pathlib import Path
from zipfile import ZipFile
import json
base=Path(__file__).resolve().parents[1]
for filename, root, required in [
    ('scca-site-core','scca-site-core',['admin.php','hybrid.php','starter.json','import.php','import.js','display.php','scca-site-core.php']),
    ('scca-action-theme','scca-action',['index.php','front-page.php','style.css','theme.json','logo.webp','hybrid.css','menu.js'])]:
    with ZipFile(base/'dist'/f'{filename}-0.2.1.zip') as z:
        assert not z.testzip()
        for member in z.namelist():
            assert not member.endswith('.svg')
            assert member.startswith(root+'/') and '..' not in member.split('/')
        for f in required:
            assert z.read(root+'/'+f)
        if root=='scca-action':
            assert json.loads(z.read(root+'/theme.json'))['version']==3
        print(filename,'OK')
