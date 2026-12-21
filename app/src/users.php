<?php
declare(strict_types=1);
function makeHash(string $password):string {
    ensure(strlen($password)<=72 && preg_match('/^.{10,}$/usD',$password)&&preg_match('/\p{L}/u',$password)&&preg_match('/[0-9]/',$password)&&!str_contains($password,"\0"),'Пароль: от 10 символов, буквы и цифры, максимум 72 байта.');
    return password_hash($password,PASSWORD_DEFAULT);
}
function account(array $p,array $u):void {
    $id=identity($p);$login=strtolower(field($p,'login',32));$role=field($p,'role');$active=field($p,'active');
    ensure(preg_match('/^[a-z0-9._-]{3,32}$/D',$login),'Проверьте логин.');
    ensure(in_array($active,['1','0'],true)&&in_array($role,['admin','technician','viewer'],true));
    ensure($id!==$u['id']||($role==='admin'&&$active==='1'),'Нельзя отключить себя или изменить свою роль.');
    $password=$p['password']??'';ensure(is_string($password));
    if($id){
        ensure(one('SELECT login FROM users WHERE id=?',[$id])===$login);
        $hash=$password!==''?makeHash($password):null;
        $epoch=one('UPDATE users SET role=?,active=?::boolean,password_hash=COALESCE(?,password_hash),epoch=epoch+1 WHERE id=? RETURNING epoch',[$role,$active,$hash,$id]);
        if($id===$u['id'])$_SESSION['epoch']=$epoch;
    }else run('INSERT INTO users(login,role,active,password_hash) VALUES(?,?,?::boolean,?)',[$login,$role,$active,makeHash($password)]);
    audit($u['login'],'Учётная запись',$login.' · '.$role.($active?'':' · Блокировка'));
}
