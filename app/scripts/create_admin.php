<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli')exit;
require dirname(__DIR__).'/bootstrap.php';
try{
    $pass=getenv('SUT_ADMIN_PASSWORD');ensure(is_string($pass)&&$pass!=='','Задайте SUT_ADMIN_PASSWORD.');
    $hash=makeHash($pass);$s=run("INSERT INTO users(login,password_hash,role) VALUES ('admin',?,'admin') ON CONFLICT(login) DO NOTHING",[$hash]);
    ensure($s->rowCount()===1,'Логин admin уже существует.');echo "Администратор создан.\n";
}catch(Throwable $e){fwrite(STDERR,($e instanceof InputError?$e->getMessage():'Ошибка создания. Проверьте подключение и схему.')."\n");exit(1);}
