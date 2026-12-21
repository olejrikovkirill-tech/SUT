<?php
declare(strict_types=1);
function db():PDO {
    global $cfg;
    static $conn;
    if(!$conn){
        $conn=new PDO($cfg['dsn'],$cfg['user'],$cfg['password'],[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_STRINGIFY_FETCHES=>false]);
        $conn->prepare("SELECT set_config('TimeZone',?,false)")->execute([$cfg['timezone']]);
    }
    return $conn;
}
function run(string $sql,array $args=[]):PDOStatement {
    $s=db()->prepare($sql);$s->execute($args);return $s;
}
function one(string $sql,array $args=[]):mixed {return run($sql,$args)->fetchColumn();}
function rows(string $sql,array $args=[]):array {return run($sql,$args)->fetchAll();}
