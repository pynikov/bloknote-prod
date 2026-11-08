#!/usr/bin/env python3
"""Проверяет canonical и оформление отказов без подключения к базе данных."""
from pathlib import Path
import argparse
import html
import json
import re
import subprocess
import tempfile

ROOT = Path(__file__).resolve().parents[1]
parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--php', default='php', help='Путь или команда PHP CLI')
args = parser.parse_args()
fixture = r'''
$root=$argv[1];$data=json_decode(stream_get_contents(STDIN),true);
session_save_path($argv[2]);
$_SERVER=['DOCUMENT_ROOT'=>$root,'SCRIPT_NAME'=>$data['script']??'/blog/index.php','REQUEST_URI'=>'/blog/index.php','REQUEST_METHOD'=>$data['method']??'GET','HTTP_HOST'=>'untrusted.invalid','HTTP_ACCEPT'=>'text/html'];
$_GET=$data['query']??[];
$settings=['base_url'=>$data['base_url']??'https://bloknote.wdsr.ru','cookie_secure'=>false];
$conn=null;
register_shutdown_function(function(){fwrite(STDERR,'__STATUS__'.(http_response_code()?:200));});
require $root.'/core/portfolio.php';
if(($data['action']??'canonical')==='message')portfolio_page_message(400,'Поиск недоступен','Введите не более 120 символов.','/blog/index.php');
include $root.'/templates/header.php';
'''
results = []


def run(data, session_path):
    response = subprocess.run(
        [args.php, '-r', fixture, str(ROOT / 'web'), str(session_path)],
        input=json.dumps(data, ensure_ascii=False), text=True,
        encoding='utf8', capture_output=True, check=True,
    )
    marker = re.search(r'__STATUS__(\d+)', response.stderr)
    assert marker, response.stderr
    assert response.stderr.strip() == marker.group(), response.stderr
    return int(marker[1]), html.unescape(response.stdout)


with tempfile.TemporaryDirectory(prefix='bloknote-web-check-') as directory:
    session_path = Path(directory)
    cases = [
        ('главная', {'script': '/index.php'}, 'https://bloknote.wdsr.ru/'),
        ('корень', {'script': ''}, 'https://bloknote.wdsr.ru/'),
        ('страница', {'script': '/about.php'}, 'https://bloknote.wdsr.ru/about.php'),
        ('первая статья', {'script': '/blog/view.php', 'query': {'slug': 'css-297-working-notes'}}, 'https://bloknote.wdsr.ru/blog/view.php?slug=css-297-working-notes'),
        ('другая статья', {'script': '/blog/view.php', 'query': {'slug': 'other-article'}}, 'https://bloknote.wdsr.ru/blog/view.php?slug=other-article'),
        ('кодирование параметра', {'script': '/blog/view.php', 'query': {'slug': 'a"&next=/'}}, 'https://bloknote.wdsr.ru/blog/view.php?slug=a%22%26next%3D%2F'),
        ('без посторонних параметров', {'script': '/blog/view.php', 'query': {'slug': 'article', 'next': 'https://untrusted.invalid/'}}, 'https://bloknote.wdsr.ru/blog/view.php?slug=article'),
        ('каталог без поискового запроса', {'query': {'q': 'CSS', 'page': '2'}}, 'https://bloknote.wdsr.ru/blog/index.php'),
        ('своя установка', {'base_url': 'http://127.0.0.1:8080/', 'script': '/about.php'}, 'http://127.0.0.1:8080/about.php'),
    ]
    for bad_base in ['javascript:alert(1)', 'https://user:password@untrusted.invalid/', 'https://untrusted.invalid/?next=x', 'https://untrusted.invalid/#fragment', 'https://untrusted.invalid/\r\nX-Header:value', ['invalid']]:
        cases.append(('небезопасный base_url', {'base_url': bad_base, 'script': '/about.php'}, 'https://bloknote.wdsr.ru/about.php'))
    for name, data, expected in cases:
        status, body = run(data, session_path)
        canonical = re.findall(r'<link rel="canonical" href="([^"]+)"', body)
        assert status == 200 and canonical == [expected], (name, status, canonical)
        results.append({'check': name, 'pass': True})

    status, body = run({'action': 'message'}, session_path)
    assert status == 400, status
    assert re.search(r'<!doctype html>', body, re.I), body[:200]
    assert '<h1>Поиск недоступен</h1>' in body
    assert '<link rel="stylesheet"' in body
    assert 'Создание сайтов WDSR.RU' in body
    assert 'href="/blog/index.php"' in body
    results.append({'check': 'оформленная ошибка сохраняет400/H1/CSS/ссылку/атрибуцию', 'pass': True})

    for data in [
        {'script': '/user/new_question.php', 'method': 'POST'},
        {'script': '/user/favorite.php'},
        {'script': '/admin/index.php', 'query': {'action': 'delete'}},
    ]:
        status, body = run(data, session_path)
        assert status == 403 and 'Действие недоступно в демоверсии' in body
        results.append({'check': 'серверный запрет прикладного изменения', 'pass': True})

print(json.dumps({'status': 'PASS', 'scope': 'PHP CLI: реальный header/core/renderer, без HTTP и БД', 'checks': len(results), 'results': results}, ensure_ascii=False, indent=2))
