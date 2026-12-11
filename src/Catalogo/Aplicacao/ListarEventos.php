<?php

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Eventos;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;

class ListarEventos
{
    public function __construct(Eventos $evento = new EventosEmMemoria)
    {
    }
}