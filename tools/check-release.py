#!/usr/bin/env python3
"""Проверка согласованности документации, исходников и состава выпуска."""
from pathlib import Path
from html.parser import HTMLParser
import hashlib,json,re,subprocess,urllib.parse,xml.etree.ElementTree as ET
ROOT=Path(__file__).resolve().parents[1]
EXPECTED=['overview', 'demo', 'install', 'screens', 'architecture', 'structure', 'public', 'accounts', 'admin', 'components', 'stack', 'data', 'history', 'docs']
class Markup(HTMLParser):
 def __init__(self):super().__init__();self.tables=0;self.details=0;self.images=[]
 def handle_starttag(self,tag,attrs):
  a=dict(attrs)
  if tag=='table':assert a.get('width')=='100%','Таблица не на полную ширину';self.tables+=1
  if tag=='details':self.details+=1
  if tag=='img':assert a.get('alt'),'У изображения нет описания';self.images.append(a.get('src'))
 def handle_endtag(self,tag):
  if tag=='details':self.details-=1;assert self.details>=0,'Некорректная вложенность details'
readme=(ROOT/'README.md').read_text(encoding='utf8');assert len(re.findall(r'^## ',readme,re.M))==14,'Должно быть 14 основных разделов'
for anchor in EXPECTED:assert f'<a id="{anchor}"></a>' in readme and f'href="#{anchor}"' in readme,'Нет якоря '+anchor
menu=re.search(r'<table align="center".*?</table>',readme,re.S);assert menu and len(re.findall('<td ',menu.group()))==14,'Меню должно содержать 14 ссылок'
parser=Markup();parser.feed(readme);assert parser.details==0,'Не закрыт details'
links=0
for doc in ROOT.rglob('*.md'):
 if '.git' in doc.parts:continue
 text=doc.read_text(encoding='utf8')
 targets=re.findall(r'(?:href|src)=["\']([^"\']+)',text)+re.findall(r'!?\[[^\]]*\]\(([^\s)]+)(?:\s+[^)]*)?\)',text)
 for target in targets:
  target=urllib.parse.unquote(target)
  if re.match(r'^(?:[a-z]+:|//)',target,re.I):continue
  path,_,anchor=target.partition('#');dest=(doc.parent/path).resolve() if path else doc
  assert dest.is_relative_to(ROOT),'Ссылка вышла за репозиторий: '+target
  assert dest.exists(),str(doc.relative_to(ROOT))+': не найдена цель '+target
  if anchor and dest.is_file() and dest.suffix=='.md':
   content=dest.read_text(encoding='utf8');explicit=re.findall(r'<a\s+(?:id|name)=["\']([^"\']+)',content)
   headings=[re.sub(r'[^\w\- ]','',h.lower()).replace(' ','-') for h in re.findall(r'^#+ (.+)$',content,re.M)]
   assert anchor in explicit+headings,'Нет якоря '+target
  links+=1
svg=[]
for path in (ROOT/'docs/assets').rglob('*.svg'):ET.parse(path);svg.append(path)
for name in ['platform-architecture','server-architecture','structure','technologies','er']:assert (ROOT/'docs/assets'/('readme-'+name+'.svg')).is_file()
modules=json.loads((ROOT/'docs/MODULE_CATALOG.json').read_text(encoding='utf8'));assert {x['path'] for x in modules['php_files']}=={p.relative_to(ROOT).as_posix() for p in (ROOT/'web').rglob('*.php')}
catalog=json.loads((ROOT/'database/catalog.json').read_text(encoding='utf8'));assert len(catalog['tables'])==15 and sum(len(t['columns']) for t in catalog['tables'])==90 and sum(t['rows'] for t in catalog['tables'])==1161
assert len(re.findall(r'CREATE TABLE `', (ROOT/'database/schema.sql').read_text(encoding='utf8')))==15
screens=json.loads((ROOT/'screenshots/INDEX.json').read_text(encoding='utf8'))['screens'];assert len(screens)==len(list((ROOT/'screenshots').rglob('*.jpg')))
for item in screens:assert (ROOT/'screenshots'/item['file']).is_file()
files=subprocess.run(['git','ls-files','--cached','--others','--exclude-standard','-z'],cwd=ROOT,check=True,capture_output=True).stdout
paths=sorted({s.decode() for s in files.split(b'\0') if s and (ROOT/s.decode()).is_file()})
for p in paths:
 assert not p.startswith(('demo-storage/','privateuploads/','private-uploads/','web/uploads/','web/blog_uploads/','.private/')),'Вложение или приватный файл в поставке: '+p
 if (ROOT/p).suffix.lower() in ('.php','.py','.md','.json','.sql','.html','.svg','.css','.js','.yml','.yaml','.txt','.example'):
  data=(ROOT/p).read_bytes();assert b'\r\n' not in data,'Текст не нормализованLF: '+p
  text=data.decode('utf8')
  assert not re.search(r'-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----|gh[pousr]_[A-Za-z0-9]{30,}|github_pat_[A-Za-z0-9_]{30,}|AKIA[0-9A-Z]{16}|AIza[0-9A-Za-z_-]{30,}',text),'Найден возможный секрет: '+p
inventory=json.loads((ROOT/'docs/REPOSITORY_INVENTORY.json').read_text(encoding='utf8'));assert sorted(i['path'] for i in inventory['files'])==paths,'Реестр файлов устарел'
manifest=ROOT/'RELEASE-MANIFEST.json'
if manifest.exists():
 data=json.loads(manifest.read_text(encoding='utf8'))
 assert sorted(e['path'] for e in data['files'])==[p for p in paths if p!='RELEASE-MANIFEST.json'],'Контрольные суммы неполны'
 for e in data['files']:assert hashlib.sha256((ROOT/e['path']).read_bytes()).hexdigest()==e['sha256'],'Изменён файл '+e['path']
print(json.dumps({'status':'PASS','files':len(paths),'links':links,'tables':parser.tables,'svg':len(svg),'screenshots':len(screens),'php_components':len(modules['php_files']),'database_tables':15,'database_columns':90,'demo_rows':1161},ensure_ascii=False))
