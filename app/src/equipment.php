<?php
declare(strict_types=1);
function equipment(int $id):array {
    $e=run('SELECT * FROM equipment WHERE id=? FOR UPDATE',[$id])->fetch();
    ensure($e&&!$e['retired'],'Карточка не найдена или уже списана.');return $e;
}
function saveEquipment(array $p,array $u):void {
    $id=identity($p);$inv=field($p,'inv',50);if($id)equipment($id);
    ensure(!one('SELECT id FROM equipment WHERE lower(btrim(inv_number))=lower(?) AND id<>?',[$inv,$id]),'Инвентарный номер уже существует.',409);
    $a=[$inv,field($p,'name'),field($p,'type'),field($p,'model'),field($p,'room'),field($p,'owner'),field($p,'note',800,false)];
    if($id)run('UPDATE equipment SET inv_number=?,name=?,type=?,model=?,room=?,owner=?,note=? WHERE id=?',[...$a,$id]);
    else run('INSERT INTO equipment(inv_number,name,type,model,room,owner,note) VALUES(?,?,?,?,?,?,?)',$a);
    audit($u['login'],$id?'Изменение':'Регистрация',$inv);
}
function service(array $p,array $u):void {
    $e=equipment(identity($p));$kind=field($p,'kind');ensure(in_array($kind,['Осмотр','Ремонт','Настройка','Инвентаризация'],true));
    run('INSERT INTO service(eid,login,kind,note) VALUES(?,?,?,?)',[$e['id'],$u['login'],$kind,field($p,'note',800)]);
    audit($u['login'],$kind,$e['inv_number']);
}
