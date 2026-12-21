<?php
declare(strict_types=1);
function movement(string $action,array $p,array $u):void {
    $id=identity($p);$e=equipment($id);
    $loan=one('SELECT id FROM movements WHERE eid=? AND returned_at IS NULL FOR UPDATE',[$id]);
    if($action==='back'){
        ensure($loan,'Нет открытой выдачи.');
        run('UPDATE movements SET returned_at=clock_timestamp(),back=? WHERE id=?',[field($p,'back',800,false),$loan]);$ev='Возврат';
    }else{
        ensure(!$loan,'Сначала оформите возврат.');
        if($action==='retire'){
            run('UPDATE equipment SET retired=now(),reason=? WHERE id=?',[field($p,'reason',800),$id]);$ev='Списание';
        }else{
            $due=field($p,'due',10);$d=DateTimeImmutable::createFromFormat('!Y-m-d',$due);
            ensure($d&&$d->format('Y-m-d')===$due&&$due>=date('Y-m-d'),'Укажите срок не раньше сегодняшней даты.');
            run('INSERT INTO movements(eid,person,due,note) VALUES(?,?,?,?)',[$id,field($p,'person'),$due,field($p,'note',800,false)]);$ev='Выдача';
        }
    }
    audit($u['login'],$ev,$e['inv_number']);
}
