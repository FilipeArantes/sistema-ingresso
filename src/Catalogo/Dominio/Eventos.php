<?php

namespace Ingressos\Catalogo\Dominio;

interface Eventos
{
    public function listar(): array;
    public function listarUm(): Evento;
    // public function listar(): array;
    // public function listar(): array;
}