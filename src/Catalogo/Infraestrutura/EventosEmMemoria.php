<?php

namespace Ingressos\Catalogo\Infraestrutura;

use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Dominio\Eventos;

class EventosEmMemoria implements Eventos
{
    public array $eventos = [
        1 => [
            'nome' => 'Vingadores: Doomsday',
            'data' => '17/12/2026'
        ],
        2 => [
            'nome' => 'Barbie',
            'data' => '11/11/2025'
        ],
        3 => [
            'nome' => 'Vingadores: Guerra Infinita',
            'data' => '17/12/2018'
        ],
        4 => [
            'nome' => 'Kimetsu no Yaiba',
            'data' => '08/09/2025'
        ],
    ];

    public function listar() : array 
    {
        return $this->eventos;
    }

    public function listarUm() : Evento 
    {
        return new Evento();
    }
}