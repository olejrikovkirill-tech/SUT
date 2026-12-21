<?php
declare(strict_types=1);
function allowed(array $u):bool {
    global $cfg;return $u['role']!=='admin'||in_array($_SERVER['REMOTE_ADDR'],$cfg['admin_ips'],true);
}
function currentUser():?array {
    global $cfg;
    if(empty($_SESSION['uid']))return null;
    $u=run('SELECT id,login,role FROM users WHERE id=? AND epoch=? AND active',[$_SESSION['uid'],$_SESSION['epoch']])->fetch();
    if(!$u||!allowed($u)||time()-$_SESSION['last']>$cfg['idle_seconds']){renew();return null;}
    $_SESSION['last']=time();return $u;
}
function login(array $p):void {
    $ip=$_SERVER['REMOTE_ADDR'];$name=strtolower(field($p,'login',32));$pass=$p['password']??'';
    ensure(is_string($pass)&&strlen($pass)<=512);
    run("DELETE FROM login_failures WHERE at_time < now()-interval '10 minutes'");
    ensure((int)one('SELECT count(*) FROM login_failures WHERE ip=?',[$ip])<5,'Пять неудачных попыток. Подождите 10 минут.',429);
    $u=run('SELECT * FROM users WHERE login=?',[$name])->fetch();
    if(!$u||!$u['active']||!password_verify($pass,$u['password_hash'])||!allowed($u)){
        run('INSERT INTO login_failures(ip) VALUES(?)',[$ip]);audit($name,'Вход отклонён',$ip);
        db()->commit();throw new InputError('Неверный логин, пароль или рабочее место.',401);
    }
    renew();$_SESSION['uid']=$u['id'];$_SESSION['epoch']=$u['epoch'];$_SESSION['last']=time();
    run('DELETE FROM login_failures WHERE ip=?',[$ip]);audit($name,'Вход',$ip);
}
function permit(array $u,array $roles):void {ensure(in_array($u['role'],$roles,true),'Доступ запрещён.',403);}
