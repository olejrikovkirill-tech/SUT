<?php
declare(strict_types=1);
return [
    'dsn' => getenv('SUT_DSN') ?: 'pgsql:host=127.0.0.1;port=5433;dbname=equipment_accounting',
    'user' => getenv('SUT_DB_USER') ?: 'equipment_app',
    'password' => getenv('SUT_DB_PASSWORD') ?: '',
    'timezone' => 'Europe/Moscow',
    'https' => true,
    'admin_ips' => ['127.0.0.1','::1'], // реальные адреса рабочих мест администратора
    'idle_seconds' => 1800,
];
