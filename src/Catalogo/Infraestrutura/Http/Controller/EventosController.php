<?php

namespace Ingressos\Catalogo\Infraestrutura\Http\Controller;

class EventosController
{
    public function __construct() {
    }

    public function index()
    {
        return ['data' => ['teste' => 15], 'message' => 'testando'];
    }
}