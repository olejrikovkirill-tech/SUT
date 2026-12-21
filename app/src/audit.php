<?php
declare(strict_types=1);
function audit(string $login,string $event,string $detail=''):void {
    run('INSERT INTO audit_log(login,event,detail) VALUES(?,?,?)',[$login,$event,$detail]);
}
