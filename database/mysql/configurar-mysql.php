<?php
/**
 * Liga a instalação Laravel da NovaLens Store a um servidor MySQL/MariaDB.
 *
 * Executa na pasta novalens-laravel:
 *   php database/mysql/configurar-mysql.php --host=127.0.0.1 --port=3306 --database=novalens --user=root --password=
 *
 * 1. Testa a ligação ao servidor.
 * 2. Cria a base de dados (utf8mb4) se ainda não existir.
 * 3. Atualiza o ficheiro .env (guarda uma cópia em .env.bak).
 * Não apaga dados: se a base de dados já existir, é usada tal como está.
 */
$opt = getopt('', ['host::', 'port::', 'database::', 'user::', 'password::', 'driver::']);
$cfg = [
    'host' => $opt['host'] ?? '127.0.0.1',
    'port' => (int) ($opt['port'] ?? 3306),
    'database' => $opt['database'] ?? 'novalens',
    'user' => $opt['user'] ?? 'root',
    'password' => (string) ($opt['password'] ?? ''),
];

if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $cfg['database'])) {
    fwrite(STDERR, "Nome de base de dados inválido. Usa só letras, números e _.\n");
    exit(1);
}
if (!extension_loaded('pdo_mysql')) {
    fwrite(STDERR, "Falta a extensão pdo_mysql. No php.ini ativa a linha: extension=pdo_mysql\n");
    exit(1);
}
if (!is_file('.env')) {
    fwrite(STDERR, "Não encontrei o ficheiro .env. Executa este script dentro da pasta novalens-laravel.\n");
    exit(1);
}

try {
    $pdo = new PDO("mysql:host={$cfg['host']};port={$cfg['port']};charset=utf8mb4", $cfg['user'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    fwrite(STDERR, "Não foi possível ligar ao MySQL em {$cfg['host']}:{$cfg['port']} com o utilizador {$cfg['user']}.\n");
    fwrite(STDERR, "Confirma que o MySQL está ligado (ex.: XAMPP > Start em MySQL) e que a palavra-passe está certa.\n");
    fwrite(STDERR, 'Detalhe: '.$e->getMessage()."\n");
    exit(1);
}

$version = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
$driver = $opt['driver'] ?? (stripos($version, 'mariadb') !== false ? 'mariadb' : 'mysql');
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$cfg['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "Ligado a {$version}. Base de dados `{$cfg['database']}` pronta.\n";

$quote = fn (string $v) => ($v === '' || preg_match('/^[A-Za-z0-9_.\-]+$/', $v)) ? $v : '"'.addcslashes($v, '"\\$').'"';
$values = [
    'DB_CONNECTION' => $driver,
    'DB_HOST' => $cfg['host'],
    'DB_PORT' => (string) $cfg['port'],
    'DB_DATABASE' => $cfg['database'],
    'DB_USERNAME' => $cfg['user'],
    'DB_PASSWORD' => $cfg['password'],
];
$env = file_get_contents('.env');
copy('.env', '.env.bak');
foreach ($values as $key => $value) {
    $line = $key.'='.$quote($value);
    $pattern = '/^#?\s*'.preg_quote($key, '/').'=.*$/m';
    $env = preg_match($pattern, $env) ? preg_replace($pattern, str_replace(['\\', '$'], ['\\\\', '\\$'], $line), $env, 1) : rtrim($env)."\n".$line."\n";
}
file_put_contents('.env', $env);
echo "Ficheiro .env atualizado (DB_CONNECTION={$driver}). Cópia anterior: .env.bak\n";
