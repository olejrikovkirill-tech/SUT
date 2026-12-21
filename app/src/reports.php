<?php
declare(strict_types=1);
// Единый снимок небольшого реестра. Отчёты и поиск строятся в браузере по этому снимку.
function snapshot(array $u):array {
    $admin=$u['role']==='admin';
    return [
        'rev'=>(int)one('SELECT rev FROM revision WHERE id=1'),
        'dict'=>dictionaries(),
        'items'=>rows("SELECT id, inv_number AS inv,name,type,model,room,owner,note,reason,coalesce(to_char(retired,'YYYY-MM-DD HH24:MI:SS'),'') AS retired FROM equipment ORDER BY id"),
        'moves'=>rows("SELECT id,eid,person,note,back,to_char(issued_at,'YYYY-MM-DD HH24:MI:SS') AS start,due,coalesce(to_char(returned_at,'YYYY-MM-DD HH24:MI:SS'),'') AS finish FROM movements ORDER BY id DESC"),
        'service'=>rows("SELECT id,eid,login,kind,note,to_char(date,'YYYY-MM-DD HH24:MI:SS') AS date FROM service ORDER BY id DESC"),
        'users'=>$admin?rows('SELECT id,login,active,role FROM users ORDER BY login'):[],
        'logs'=>$admin?rows("SELECT login,event,detail,to_char(date,'YYYY-MM-DD HH24:MI:SS') AS date FROM audit_log ORDER BY id DESC LIMIT 2000"):[],
    ];
}
