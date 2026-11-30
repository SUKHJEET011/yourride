<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$configPath = dirname(__DIR__) . '/private/config.local.php';
if (!is_file($configPath)) { fwrite(STDERR, "Create private/config.local.php first.\n"); exit(1); }
$config = require $configPath;
$db = $config['database'];
$pdo = new PDO(sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',$db['host'],$db['port']??3306,$db['name']),$db['username'],$db['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$email = strtolower(trim($argv[1] ?? readline('Admin email: ')));
$name = trim($argv[2] ?? readline('Admin name: '));
$password = (string)readline('Admin password (input may be visible): ');
if (!filter_var($email,FILTER_VALIDATE_EMAIL) || $name==='' || strlen($name)>120 || strlen($password)<12) { fwrite(STDERR,"Use a valid email, a name, and a password of at least 12 characters.\n"); exit(1); }
$stmt=$pdo->prepare('INSERT INTO administrators (name,email,password_hash) VALUES (:name,:email,:hash)');
try{$stmt->execute(['name'=>$name,'email'=>$email,'hash'=>password_hash($password,PASSWORD_DEFAULT)]);fwrite(STDOUT,"Administrator created.\n");}catch(PDOException $e){fwrite(STDERR,"Could not create admin. The email may already exist.\n");exit(1);}
