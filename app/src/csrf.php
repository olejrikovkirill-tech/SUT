<?php
declare(strict_types=1);
function token():string {return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function csrf():void {
    ensure(strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0]))==='application/json','Ожидается JSON.',415);
    ensure(($_SERVER['HTTP_SEC_FETCH_SITE']??'same-origin')!=='cross-site','Доступ запрещён.',403);
    ensure(hash_equals(token(),$_SERVER['HTTP_X_CSRF']??''),'Сессия устарела. Обновите страницу.',403);
}
function renew():void {$_SESSION=[];session_regenerate_id(true);token();}
