<?php

require_once  __DIR__ . '/../vendor/autoload.php';

use Ingressos\Compartilhado\Infraestrutura\Roteador;

header('Content-Type: application/json');

$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

$roteador = new Roteador();
$roteador->run($requestMethod, $requestUri);
