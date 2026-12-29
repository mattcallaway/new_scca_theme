"""Build only the two release folders, with WordPress-compatible ZIP roots."""
from pathlib import Path
import re, zipfile, sys, hashlib, subprocess, os
base = Path(__file__).resolve().parents[1]
out = Path(sys.argv[1] if len(sys.argv)>1 else base / 'dist')
out.mkdir(parents=True, exist_ok=True)
components = [('plugins/scca-site-core','scca-site-core'),('theme/scca-action','scca-action-theme')]
mode = sys.argv[2:]
starter_files = {'import.php', 'import.js', 'starter.json'}
staging_plugin = mode == ['--staging-plugin-only']
if staging_plugin:
    components = [('plugins/scca-site-core','scca-site-core-staging')]
elif mode == ['--plugin-only']:
    components = components[:1]
elif mode:
    raise SystemExit('Usage: package.py [output-directory] [--plugin-only | --staging-plugin-only]')
for folder, name in components:
    root = base / folder
    header = root/('style.css' if name=='scca-action-theme' else 'scca-site-core.php')
    version = re.search(r'(?m)^ *\*? *Version: *([0-9a-zA-Z.-]+)',header.read_text()).group(1)
    dest = out / (name + '-' + version + '.zip')
    if dest.exists():
        raise FileExistsError(f'Preserve {dest}. Supply a fresh output directory.')
    if list(root.rglob('visitor-preview.php')) or list(root.rglob('staging-preview.php')) or list(root.rglob('study-*.webp')):
        raise ValueError('Preview assets must stay out of release packages')
    with zipfile.ZipFile(dest,'w',zipfile.ZIP_DEFLATED) as archive:
        for path in sorted(root.rglob('*')):
            if not path.is_file() or path.suffix not in {'.css','.js','.php','.json','.webp'}:
                continue
            if not staging_plugin and path.name in starter_files and root.name == 'scca-site-core':
                continue
            if path.suffix=='.php':
                subprocess.run([os.environ.get('PHP','php'),'-l',str(path)],check=True)
            info=zipfile.ZipInfo(path.relative_to(root.parent).as_posix(), (2026,12,27,0,0,0))
            info.external_attr=0o100644<<16
            archive.writestr(info,path.read_bytes(),compress_type=zipfile.ZIP_DEFLATED)
    with zipfile.ZipFile(dest) as archive:
        assert archive.testzip() is None
        assert all(p.startswith(root.name + '/') for p in archive.namelist())
    print(hashlib.sha256(dest.read_bytes()).hexdigest(),dest.name)
