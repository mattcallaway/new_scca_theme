"""Offline test for domain-scoped demo assets. No live site required."""
from pathlib import Path
import subprocess,sys,tempfile,zipfile
root=Path(__file__).resolve().parents[1]
with tempfile.TemporaryDirectory() as tmp:
    out=Path(tmp)/'test.zip'
    cmd=[sys.executable,str(root/'tools/staging-theme.py')]
    assert subprocess.run(cmd+['scconservationaction.org',str(out)],capture_output=True).returncode
    assert not out.exists()
    subprocess.run(cmd+['preview.example',str(out)],check=True)
    with zipfile.ZipFile(out) as z:
        assert not z.testzip()
        assert b"return 'preview.example'" in z.read('scca-action/staging-preview.php')
        for key in ['train','p2','p6','p7']:
            assert z.read('scca-action/study-'+key+'.webp')[8:12]==b'WEBP'
        for name in z.namelist():
            assert name.startswith('scca-action/') and '..' not in name
            if name.endswith(('.php','.css','.js')):
                assert b'gomadr.com' not in z.read(name)
        assert z.read('scca-action/footer-content.php')
        assert b'credentialless' in z.read('scca-action/visitor-preview.php')
print('Staging packaging checks passed')
