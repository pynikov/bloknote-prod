#!/usr/bin/env python3
"""Проверяет страницы и демо-доступ без изменения прикладных данных."""
import argparse,json,re,urllib.request,urllib.error,urllib.parse,http.cookiejar,html
parser=argparse.ArgumentParser();parser.add_argument('--base-url',required=True);args=parser.parse_args();BASE=args.base_url.rstrip('/')
if urllib.parse.urlparse(BASE).scheme not in ('http','https'):raise SystemExit('Требуется HTTP или HTTPS адрес')
checks=[]
def client():return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def request(opener,path,form=None,origin=None):
 url=urllib.parse.urljoin(BASE+'/',path)
 if urllib.parse.urlparse(url).netloc!=urllib.parse.urlparse(BASE).netloc:raise AssertionError('Внешний адрес не допускается')
 data=None if form is None else urllib.parse.urlencode(form).encode()
 req=urllib.request.Request(url,data=data,headers={'Origin':origin or BASE} if data is not None else {})
 try:
  with opener.open(req,timeout=20) as response:return response.status,response.read(),response.url,dict(response.headers)
 except urllib.error.HTTPError as response:return response.code,response.read(),response.url,dict(response.headers)
def text(body):return html.unescape(body.decode('utf8','replace'))
def token(body):
 m=re.search(r'name=["\']csrf_token["\'][^>]*value=["\']([^"\']+)',text(body));assert m,'CSRF отсутствует';return html.unescape(m.group(1))
def ok(label,condition):
 if not condition:raise AssertionError(label)
 checks.append({'check':label,'ok':True})
public=client()
for path in ['/','/about.php','/blog/index.php','/login.php','/register.php','/privacy.php','/agreement.php']:
 status,body,_,_=request(public,path);ok('Страница '+path,status==200 and 'Создание сайтов WDSR.RU' in text(body))
status,body,_,_=request(public,'/blog/index.php');blog_html=text(body)
slugs=re.findall(r'href=["\']view\.php\?slug=([^"\']+)',blog_html)
assert len(slugs)>=2,'Для проверки canonical нужны две публикации демонстрационной базы'
canonicals=[]
for slug in slugs[:2]:
 status,body,_,_=request(public,'/blog/view.php?slug='+slug)
 canonical=re.findall(r'<link rel="canonical" href="([^"]+)"',text(body))
 expected=BASE+'/blog/view.php?slug='+urllib.parse.quote(urllib.parse.unquote_plus(slug),safe='')
 ok('Canonical конкретной публикации',status==200 and canonical==[expected]);canonicals.extend(canonical)
ok('У разных публикаций разные canonical',len(set(canonicals))==2)
status,body,_,_=request(public,'/blog/index.php?q='+urllib.parse.quote('Квантовые вычисления'))
ok('Пустой поиск сохраняет страницу и сообщение',status==200 and 'Нет публикаций.' in text(body) and '<article class="blog-item">' not in text(body) and 'Создание сайтов WDSR.RU' in text(body))
status,body,_,_=request(public,'/blog/index.php?q='+'a'*120)
ok('Поисковый запрос на границе120 символов',status==200)
status,body,_,_=request(public,'/blog/index.php?q='+'a'*121);error_html=text(body)
ok('Длинный поиск возвращает оформленный400',status==400 and '<!doctype html>' in error_html.lower() and '<h1>Поисковая строка слишком длинная</h1>' in error_html and 'rel="stylesheet"' in error_html and 'Создание сайтов WDSR.RU' in error_html)
for path in ['/config.php','/core/portfolio.php','/templates/header.php','/database/demo.sql','/.private/config.php','/__portfolio_errors/500.html','/missing-install-check']:
 status,_,_,_=request(public,path);ok('Закрытый или отсутствующий адрес '+path,status==404)
for role in ['user','admin']:
 opener=client();_,body,_,_=request(opener,'/login.php');csrf=token(body)
 status,body,url,_=request(opener,'/login.php',{'csrf_token':csrf,'role':role});expected='/admin/index.php' if role=='admin' else '/user/dashboard.php';ok('Вход: '+role,status==200 and urllib.parse.urlparse(url).path==expected)
 ok('Панель: '+role,('Пользователи' if role=='admin' else 'Мои заметки') in text(body) or (role=='user' and 'view_question.php?id=' in text(body)))
 if role=='user':
  note=re.search(r'href=["\']([^"\']*view_question\.php\?id=\d+)',text(body));assert note
  status,body,_,_=request(opener,urllib.parse.urljoin(expected,html.unescape(note.group(1))));ok('Карточка личной заметки',status==200)
  attachment=re.search(r'href=["\']([^"\']*download\.php\?id=\d+)',text(body));assert attachment
  status,data,_,headers=request(opener,urllib.parse.urljoin('/user/view_question.php',html.unescape(attachment.group(1))));ok('Выдача вложения либо ожидаемый404 без внешнего файла',status==404 or (status==200 and len(data)>0 and any(k.lower()=='content-disposition' and 'attachment' in v for k,v in headers.items())))
 status,body,_,_=request(opener,'/logout');ok('Подтверждение выхода: '+role,status==200);csrf=token(body)
 status,_,_,_=request(opener,'/logout',{'csrf_token':'invalid'});ok('Отказ при неверном CSRF: '+role,status==403)
 status,_,_,_=request(opener,'/logout',{'csrf_token':csrf},'https://origin.invalid');ok('Отказ для чужого Origin: '+role,status==403)
 status,_,url,_=request(opener,expected);ok('Сессия сохранена после отказа: '+role,status==200 and urllib.parse.urlparse(url).path==expected)
 status,_,url,_=request(opener,'/logout',{'csrf_token':csrf});ok('Корректный выход: '+role,status==200 and urllib.parse.urlparse(url).path in ('/','/index.php'))
 status,_,url,_=request(opener,expected);ok('Сессия завершена: '+role,status==200 and urllib.parse.urlparse(url).path=='/login.php')
print(json.dumps({'status':'PASS','base_url':BASE,'count':len(checks),'checks':checks},ensure_ascii=False,indent=2))
