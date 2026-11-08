<?php
declare(strict_types=1);
/** Проверяет структуру, строки и вложения демонстрационной базы; данные не изменяет. */
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
try {
    $path=getenv('BLOKNOTE_PRIVATE_CONFIG');
    if(!$path || !is_file($path))throw new RuntimeException('Configuration required');
    $settings=require $path;
    mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
    $db=new mysqli($settings['db_host'],$settings['db_user'],$settings['db_pass'],$settings['db_name']);
    $db->set_charset('utf8mb4');
    $catalog=json_decode(file_get_contents(__DIR__.'/../database/catalog.json'),true,512,JSON_THROW_ON_ERROR);
    $actualTables=$db->query('SHOW TABLES')->fetch_all(MYSQLI_NUM);
    $actualNames=array_column($actualTables,0);$expectedNames=array_column($catalog['tables'],'name');sort($actualNames);sort($expectedNames);
    if($actualNames!==$expectedNames)throw new RuntimeException('Table mismatch');
    $checked=[];$totalRows=0;$totalColumns=0;
    foreach($catalog['tables'] as $table){
        $name=$table['name'];if(!preg_match('/^[a-z_]+$/D',$name))throw new RuntimeException('Invalid table');
        $count=(int)$db->query('SELECT COUNT(*) FROM `'.$name.'`')->fetch_row()[0];
        $columns=$db->query('SHOW COLUMNS FROM `'.$name.'`')->fetch_all(MYSQLI_ASSOC);
        if($count!==$table['rows'] || array_column($columns,'Field')!==array_column($table['columns'],'column'))throw new RuntimeException('Data mismatch');
        $checked[]=['table'=>$name,'rows'=>$count,'columns'=>count($columns)];$totalRows+=$count;$totalColumns+=count($columns);
    }
    $fileCount=0;$missingFiles=0;
    foreach($db->query('SELECT stored_name FROM files')->fetch_all(MYSQLI_ASSOC) as $file){
        $name=$file['stored_name'];$root=realpath($settings['upload_dir']);$path=realpath($settings['upload_dir'].'/'.$name);
        if(basename($name)!==$name)throw new RuntimeException('Invalid attachment name');
        if(!$root || !$path || !is_file($path)){$missingFiles++;continue;}
        if(!str_starts_with($path,$root.DIRECTORY_SEPARATOR))throw new RuntimeException('Invalid attachment path');
        $fileCount++;
    }
    echo json_encode(['status'=>'PASS','tables'=>count($checked),'columns'=>$totalColumns,'rows'=>$totalRows,'available_note_files'=>$fileCount,'missing_optional_note_files'=>$missingFiles,'attachment_bytes_in_repository'=>false,'details'=>$checked],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;
}catch(Throwable $error){fwrite(STDERR,"Проверка демонстрационной базы не пройдена. Проверьте конфигурацию, восстановление дампа ; вложения необязательны и хранятся отдельно.\n");exit(1);}
