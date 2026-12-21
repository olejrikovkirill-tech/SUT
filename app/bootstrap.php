<?php
declare(strict_types=1);
$cfg=require __DIR__.'/config.php';
date_default_timezone_set($cfg['timezone']);
foreach(['db','helpers','csrf','audit','auth','users','equipment','movements','dictionaries','reports'] as $name)require_once __DIR__."/src/$name.php";
if(PHP_SAPI!=='cli'){
    ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');
    session_name('sut_sid');session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$cfg['https'],'httponly'=>true,'samesite'=>'Strict']);session_start();
}
