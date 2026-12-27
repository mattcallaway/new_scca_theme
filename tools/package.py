"""Build only the two release folders, with WordPress-compatible ZIP roots."""
from pathlib import Path
import zipfile, sys, hashlib, subprocess, os
base = Path(__file__).resolve().parents[1]
out = Path(sys.argv[1] if len(sys.argv)>1 else base / 'dist')
out.mkdir(parents=True, exist_ok=True)
for folder, name in [('plugins/scca-site-core','scca-site-core'),('theme/scca-action','scca-action-theme')]:
    root = base / folder
    dest = out / (name + '-0.1.1.zip')
    with zipfile.ZipFile(dest,'w',zipfile.ZIP_DEFLATED) as archive:
        for path in sorted(root.rglob('*')):
            if not path.is_file() or path.suffix not in {'.css','.js','.php','.json','.svg','.webp'}:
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
