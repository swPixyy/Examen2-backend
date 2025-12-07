<?php
declare(strict_types=1);

function db(): PDO {
  $host = 'localhost';
  $dbname = 'backend2test';
  $user = 'root';
  $pass = '';
  $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

  $opts = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ];

  return new PDO($dsn, $user, $pass, $opts);
}
