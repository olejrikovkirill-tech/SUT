<?php
declare(strict_types=1);
ini_set('display_errors','0');
header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');header('Referrer-Policy: no-referrer');
$nonce=base64_encode(random_bytes(20));
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$nonce'; style-src 'self' 'unsafe-inline'; object-src 'none'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
if(!is_file(dirname(__DIR__).'/config.php')){http_response_code(503);exit('Сначала создайте app/config.php по инструкции README.md.');}
require dirname(__DIR__).'/bootstrap.php';
if($_SERVER['REQUEST_METHOD']==='GET'){require dirname(__DIR__).'/views/layout.php';exit;}
try{
    ensure($_SERVER['REQUEST_METHOD']==='POST','Используйте POST.',405);
    $raw=file_get_contents('php://input',false,null,0,32769);ensure(strlen($raw)<=32768,'Запрос слишком большой.',413);
    $p=json_decode($raw,true,8);ensure(is_array($p));$action=field($p,'action',20);
    if($action!=='state')csrf();
    $db=db();$db->beginTransaction();
    // Записи сериализуются, чтение допускает параллельные снимки.
    $lock=in_array($action,['state','logout'],true)?'SHARE':'UPDATE';
    $rev=(int)one('SELECT rev FROM revision WHERE id=1 FOR '.$lock);
    if($action==='login')login($p);
    $u=currentUser();
    if($action==='logout'){
        if($u)audit($u['login'],'Выход');renew();$u=null;
    }elseif(!in_array($action,['state','login'],true)){
        ensure($u,'Сессия завершена. Обновите страницу.',401);
        permit($u,in_array($action,['dict','account'],true)?['admin']:['admin','technician']);
        ensure(($p['rev']??null)===$rev,'Данные изменились. Обновите страницу и повторите действие.',409);
        switch($action){
            case 'save': saveEquipment($p,$u);break;
            case 'issue':case 'back':case 'retire': movement($action,$p,$u);break;
            case 'service': service($p,$u);break;
            case 'dict': changeDictionary($p,$u);break;
            case 'account': account($p,$u);break;
            default:throw new InputError('Неизвестная операция.',400);
        }
        run('UPDATE revision SET rev=rev+1 WHERE id=1');
    }
    $response=['me'=>$u,'csrf'=>token(),'data'=>$u?snapshot($u):null];$db->commit();reply($response);
}catch(Throwable $e){
    if(isset($db)&&$db->inTransaction())$db->rollBack();
    if($e instanceof InputError)reply(['error'=>$e->getMessage()],$e->getCode());
    if($e instanceof PDOException&&$e->getCode()==='23505')reply(['error'=>'Такой номер, логин или запись уже существует.'],409);
    if($e instanceof PDOException&&$e->getCode()==='23503')reply(['error'=>'Значение используется в реестре или отсутствует в справочнике.'],409);
    error_log('SUT '.get_class($e).' '.$e->getCode().' '.basename($e->getFile()).':'.$e->getLine());
    reply(['error'=>'Ошибка сервера. Проверьте настройки и журнал PHP.'],500);
}
