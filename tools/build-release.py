#!/usr/bin/env python3
"""Обновляет контрольные суммы всех файлов выпуска, кроме самого манифеста."""
from pathlib import Path
import json,hashlib,subprocess
ROOT=Path(__file__).resolve().parents[1]
files=subprocess.run(['git','ls-files','--cached','--others','--exclude-standard','-z'],cwd=ROOT,check=True,capture_output=True).stdout
paths=sorted({p.decode() for p in files.split(b'\0') if p and p.decode()!='RELEASE-MANIFEST.json' and (ROOT/p.decode()).is_file()})
record={'release':(ROOT/'VERSION').read_text().strip(),'date':'2026-11-08','scope':'Все файлы выпуска, кроме самого RELEASE-MANIFEST.json; полный перечень включает его в docs/REPOSITORY_INVENTORY.json.','files':[{'path':p,'bytes':(ROOT/p).stat().st_size,'sha256':hashlib.sha256((ROOT/p).read_bytes()).hexdigest()} for p in paths]}
(ROOT/'RELEASE-MANIFEST.json').write_text(json.dumps(record,ensure_ascii=False,indent=2)+'\n',encoding='utf8',newline='\n')
print('Updated',len(paths),'checksums')
