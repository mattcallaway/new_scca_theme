"""Run after packaging. No WordPress database or network access required."""
from pathlib import Path
from zipfile import ZipFile
import json, re, sys
base=Path(__file__).resolve().parents[1]
historical=len(sys.argv)==1
folder=base/'dist' if historical else Path(sys.argv[1])
staging_plugin=sys.argv[2:]==['--staging-plugin-only']
starter_files={'starter.json','import.php','import.js'}
components=[
    ('scca-site-core','scca-site-core',['admin.php','hybrid.php','display.php','scca-site-core.php']),
    ('scca-action-theme','scca-action',['index.php','front-page.php','style.css','theme.json','logo.webp','hybrid.css','menu.js'])]
if staging_plugin:
    _, root, required=components[0]
    components=[('scca-site-core-staging',root,required)]
for filename, root, required in components:
    source=base/('theme' if root=='scca-action' else 'plugins')/root
    header='style.css' if root=='scca-action' else 'scca-site-core.php'
    version='0.2.1' if historical else re.search(r'(?m)^ *\*? *Version: *([0-9a-zA-Z.-]+)',(source/header).read_text()).group(1)
    with ZipFile(folder/f'{filename}-{version}.zip') as z:
        if root=='scca-site-core':
            if historical or staging_plugin:
                required += sorted(starter_files)
            else:
                assert not starter_files.intersection(Path(member).name for member in z.namelist())
        if not historical:
            assert z.read(root+'/'+header)==(source/header).read_bytes()
            if root=='scca-site-core':
                required += ['selection.php','organizing.php','organizing-admin.php','companion.php','companion-store.php','companion-admin.php','companion.schema.json','activity.php','activity-admin.php','desk-actions.php','desk.php','desk.css','desk.js']
            if root=='scca-action':
                required += ['public.css','public.php','functions.php','header.php','footer.php','footer-content.php','404.php','activity.php','activity.css','activity.js']
        assert not z.testzip()
        for member in z.namelist():
            assert not member.endswith('.svg')
            assert Path(member).name not in ('staging-preview.php','visitor-preview.php')
            assert not Path(member).name.startswith('study-')
            if not historical:
                assert z.read(member)==(source/Path(member).relative_to(root)).read_bytes()
            assert member.startswith(root+'/') and '..' not in member.split('/')
        for f in required:
            assert z.read(root+'/'+f)
        if root=='scca-action':
            assert json.loads(z.read(root+'/theme.json'))['version']==3
        print(filename,'OK')
