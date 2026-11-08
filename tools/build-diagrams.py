#!/usr/bin/env python3
"""Формирует SVG-схемы Блокнот.ORG из реестра файлов и схемы данных."""
from pathlib import Path
import json,html,xml.etree.ElementTree as ET,copy,re
ROOT=Path(__file__).resolve().parents[1];ASSETS=ROOT/'docs/assets'
DARK='#073365';BLUE='#0B6C8C';TEAL='#087B83';PALE='#F4F8FC';WHITE='#FFFFFF';MUTED='#456277'
def counted(number,forms):
 number=int(number);last=abs(number)%10;last_two=abs(number)%100
 word=forms[2] if 11<=last_two<=14 else forms[0] if last==1 else forms[1] if 2<=last<=4 else forms[2]
 return str(number)+' '+word
class Canvas:
 def __init__(self,title,subtitle,height=700,width=1200):
  self.width=width;self.height=height;self.parts=[f'<svg xmlns="http://www.w3.org/2000/svg" width="{width}" height="{height}" viewBox="0 0 {width} {height}" role="img" aria-labelledby="title desc">',f'<title id="title">{html.escape(title)}</title><desc id="desc">{html.escape(subtitle)}</desc>',f'<rect width="{width}" height="{height}" rx="20" fill="{PALE}"/>','<defs><marker id="arrow" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto"><path d="M0 0 L8 4 L0 8Z" fill="'+TEAL+'"/></marker></defs>',f'<g font-family="Segoe UI,Arial,sans-serif" fill="{DARK}">'];self.text(36,48,title,30,True);self.text(36,80,subtitle,17,color=MUTED)
 def text(self,x,y,text,size=18,bold=False,color=DARK,anchor='start'):
  self.parts.append(f'<text x="{x}" y="{y}" fill="{color}" font-size="{size}" font-weight="{700 if bold else 400}" text-anchor="{anchor}">{html.escape(str(text))}</text>')
 def box(self,x,y,w,h,title,lines=(),accent=False):
  self.parts.append(f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="12" fill="{WHITE}" stroke="{TEAL if accent else BLUE}" stroke-width="2"/>');self.text(x+18,y+33,title,20,True)
  for i,line in enumerate(lines):self.text(x+18,y+63+26*i,line,17,color=MUTED)
 def arrow(self,x1,y1,x2,y2,label='',dashed=False,via=()):
  points=[(x1,y1),*via,(x2,y2)];p='M'+' L'.join(f'{x},{y}' for x,y in points);dash=' stroke-dasharray="7 5"' if dashed else '';self.parts.append(f'<path d="{p}" fill="none" stroke="{TEAL}" stroke-width="2"{dash} marker-end="url(#arrow)"/>')
  if label:self.text((x1+x2)/2,(y1+y2)/2-10,label,15,color=TEAL,anchor='middle')
 def save(self,name):ASSETS.mkdir(parents=True,exist_ok=True);(ASSETS/name).write_text(''.join(self.parts)+'</g></svg>\n',encoding='utf8',newline='\n')
def platform():
 c=Canvas('Архитектура Блокнот.ORG','Роли, рабочие разделы и данные приложения',780)
 for x,title,lines in [(40,'Посетитель',['Главная и показатели','Блог и документы']),(440,'Пользователь',['Заметки и избранное','Уведомления и поддержка']),(840,'Администратор',['Пользователи и материалы','Показатели и настройки'])]:c.box(x,120,320,126,title,lines);c.arrow(x+160,246,x+160,320)
 c.box(40,320,1120,116,'Веб-приложение PHP',['Проверка сессии и прав • формы и выдача файлов • подготовленные SQL-запросы'],True)
 c.arrow(360,436,360,520,'SQL');c.arrow(840,436,840,520,'Чтение файлов')
 c.box(40,520,600,142,'MySQL 8.0',['15 таблиц • 90 столбцов','Заметки, ответы, публикации, обращения и настройки'])
 c.box(720,520,440,142,'Внешние вложения',['Вложения записей и публикаций','Не входят в репозиторий'])
 c.text(40,725,'В браузере: HTML, CSS, JavaScript, график Chart.js и локальные иконки Font Awesome.',17,color=MUTED);c.save('readme-platform-architecture.svg')
def server():
 c=Canvas('Серверная часть Блокнот.ORG','Путь HTTP-запроса и границы хранения',820)
 c.box(40,130,280,125,'Браузер',['Страница, фильтры и формы','Сессионная cookie']);c.arrow(320,192,440,192,'HTTPS')
 c.box(440,130,320,125,'Nginx 1.30',['Корень сайта: web/','Закрытые служебные пути']);c.arrow(760,192,880,192,'FastCGI')
 c.box(880,130,280,125,'PHP-FPM 8.3',['Сессия и права доступа','Обработчик страницы'])
 c.arrow(1020,255,1020,350);c.box(880,350,280,125,'Приложение PHP',['Чтение данных и файлов','Формирование HTML'])
 c.arrow(880,410,760,410,'SQL');c.box(440,350,320,125,'MySQL 8.0',['Демонстрационная база','Индексы и внешние ключи'])
 c.arrow(1020,475,1020,575);c.box(880,575,280,130,'Приватные файлы',['Конфигурация и сессии','Вложения вне web/'])
 c.arrow(600,255,600,575,via=[(600,300),(375,300),(375,525),(600,525)])
 c.text(470,285,'Ошибка Nginx',15,color=TEAL,anchor='middle')
 c.box(440,575,320,130,'Статические ошибки',['Русские страницы 400–503','Ответы PHP не перехватываются'])
 c.box(40,350,280,220,'Варианты запуска',['Nginx + PHP-FPM','Локально: PHP CLI server','Расписания не требуются','Внешние API не используются'])
 c.text(40,770,'Конфигурация базы и рабочие сессии размещаются вне публичного корня сайта.',17,color=MUTED);c.save('readme-server-architecture.svg')
def tree():
 inv=ROOT/'docs/REPOSITORY_INVENTORY.json'
 if not inv.exists():return
 d=json.loads(inv.read_text(encoding='utf8'));directories={e['path']:e for e in d['directories']};c=Canvas('Структура Блокнот.ORG',f"{counted(d['files_count'],('файл','файла','файлов'))} • {counted(d['directories_count_excluding_root'],('каталог','каталога','каталогов'))} без корня • состав выпуска {d['release']}",790)
 entries=[('web','Веб-приложение'),('database','Демонстрационная база'),('docs','Документация и схемы'),('screenshots','Снимки интерфейса'),('deploy','Развёртывание'),('tools','Инструменты сопровождения')]
 for i,(name,title) in enumerate(entries):
  x=40+(i%3)*390;y=125+(i//3)*200;row=directories.get(name,{'recursive_files':0});c.box(x,y,340,145,name+'/',[title,counted(row['recursive_files'],('файл','файла','файлов'))+' в поддереве'])
 c.text(435,635,'Корневые файлы',20,True);c.text(435,669,'README, версия, условия использования',17,color=MUTED);c.text(435,699,'и сопроводительные документы',17,color=MUTED);c.text(40,755,'Полные прямые и рекурсивные количества: docs/DIRECTORY_CATALOG.md',17,color=MUTED);c.save('readme-structure.svg')
def er():
 c=Canvas('База данных Блокнот.ORG','15 таблиц • 90 столбцов • полный каталог дополняет обзор связей',1110)
 items=[(60,145,'users',['id · username · is_admin','Учётные записи']),(340,145,'questions',['id · user_id · status','Личные заметки']),(620,145,'answers',['id · question_id · user_id','Ответы к заметкам']),(900,145,'files',['id · question_id','Метаданные вложений']),(60,420,'blog_posts',['id · user_id · slug','Материалы блога']),(340,420,'blog_likes',['id · blog_id · user_id','Оценки публикаций']),(620,420,'blog_comments',['id · blog_id · parent_id','Комментарии']),(900,420,'blog_attachments',['id · blog_id · stored_name','Вложения публикаций']),(60,695,'support_tickets',['id · user_id · status','Обращения']),(340,695,'support_messages',['id · ticket_id · user_id','Переписка']),(620,695,'notifications',['id · title · is_active','Уведомления']),(900,695,'ads',['id · content','Объявления']),(60,930,'site_counters',['id · code','Поля счётчиков']),(340,930,'site_favicon',['id · url','Значок сайта']),(620,930,'site_meta',['id · page · meta_title','Метаданные страниц'])]
 for x,y,title,lines in items:c.box(x,y,240,115,title,lines)
 c.arrow(300,202,340,202);c.arrow(580,202,620,202);c.arrow(460,145,1020,145,via=[(460,120),(1020,120)])
 c.arrow(300,477,340,477);c.arrow(180,260,460,420,via=[(180,320),(460,320)])
 c.arrow(180,260,180,420,dashed=True)
 c.arrow(300,477,740,420,dashed=True,via=[(310,477),(310,395),(740,395)])
 c.arrow(300,477,1020,420,dashed=True,via=[(320,477),(320,375),(1020,375)])
 c.arrow(300,752,340,752,dashed=True)
 c.text(900,960,'Связи',20,True);c.text(900,995,'Сплошная: FOREIGN KEY',16,color=TEAL);c.text(900,1025,'Пунктир: связь приложения',16,color=TEAL)
 c.text(40,1080,'Направление: родительская таблица → дочерняя. Ключи и все столбцы перечислены в docs/DATABASE.md.',16,color=MUTED);c.save('readme-er.svg')
if __name__=='__main__':platform();server();tree();er()
