<?php
declare(strict_types=1);
final class InputError extends RuntimeException {}
function ensure($ok,string $msg='Проверьте введённые данные.',int $code=422):void {
    if(!$ok)throw new InputError($msg,$code);
}
function field(array $p,string $name,int $limit=160,bool $required=true):string {
    $v=$p[$name]??'';ensure(is_string($v));$v=trim($v);
    ensure((!$required||$v!=='') && !str_contains($v,"\0") && preg_match('/^.{0,'.$limit.'}$/usD',$v)===1,'Пустое поле или превышена допустимая длина.');return $v;
}
function identity(array $p):int {
    $v=$p['id']??'';if($v==='')return 0;
    ensure(is_scalar($v)&&preg_match('/^[1-9][0-9]{0,8}$/D',(string)$v));return (int)$v;
}
function reply(array $v,int $status=200):never {
    http_response_code($status);header('Content-Type: application/json; charset=utf-8');
    echo json_encode($v,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);exit;
}
