<?php

namespace Tests;

use Ingressos\Compartilhado\Infraestrutura\Resposta;
use Ingressos\Compartilhado\Infraestrutura\Roteador;
use PHPUnit\Framework\TestCase;

class RoteadorTest extends TestCase
{
    public function test_rota_saude()
    {
        $roteador = new Roteador();
        $resposta = $roteador->run('GET', '/saude');

        $this->assertInstanceOf(Resposta::class, $resposta);
        $this->assertSame(Resposta::STATUS_OK, $resposta->status());

        $dadosRetornados = $resposta->corpo();

        $this->assertArrayHasKey('status', $dadosRetornados);
        $this->assertArrayHasKey('data', $dadosRetornados);
        $this->assertSame(Resposta::STATUS_OK, $dadosRetornados['status']);
        $this->assertArrayHasKey('status', $dadosRetornados['data']);
        $this->assertArrayHasKey('versao', $dadosRetornados['data']);
        $this->assertSame('ok', $dadosRetornados['data']['status']);
        $this->assertSame(getenv('VERSAO'), $dadosRetornados['data']['versao']);
    }

    public function test_rota_listar_eventos()
    {
        $roteador = new Roteador();
        $resposta = $roteador->run('GET', '/eventos');

        $this->assertInstanceOf(Resposta::class, $resposta);
        $this->assertSame(Resposta::STATUS_OK, $resposta->status());
    }

    public function test_rota_mostrar_evento_existente()
    {
        $roteador = new Roteador();
        $resposta = $roteador->run('GET', '/eventos/1');

        $this->assertInstanceOf(Resposta::class, $resposta);
        $this->assertSame(Resposta::STATUS_OK, $resposta->status());
    }

    public function test_rota_mostrar_evento_inexistente()
    {
        $roteador = new Roteador();
        $resposta = $roteador->run('GET', '/eventos/999');

        $this->assertInstanceOf(Resposta::class, $resposta);
        $this->assertSame(Resposta::STATUS_NOT_FOUND, $resposta->status());
    }

    public function test_rota_mostrar_evento_com_id_invalido()
    {
        $roteador = new Roteador();
        $resposta = $roteador->run('GET', '/eventos/abc');

        $this->assertInstanceOf(Resposta::class, $resposta);
        $this->assertSame(Resposta::STATUS_NOT_FOUND, $resposta->status());
    }

    public function test_rota_metodo_nao_permitido()
    {
        $roteador = new Roteador();
        $resposta = $roteador->run('DELETE', '/eventos/1');

        $this->assertInstanceOf(Resposta::class, $resposta);
        $this->assertSame(Resposta::STATUS_METHOD_NOT_ALLOWED, $resposta->status());

        $cabecalhos = $resposta->cabecalhos();

        $this->assertArrayHasKey('Allow', $cabecalhos);
        $this->assertStringContainsString('GET', $cabecalhos['Allow']);
    }

    public function test_rota_not_found()
    {
        $roteador = new Roteador();
        $resposta = $roteador->run('GET', '/rota-que-nao-existe');

        $this->assertInstanceOf(Resposta::class, $resposta);
        $this->assertSame(Resposta::STATUS_NOT_FOUND, $resposta->status());
    }
}
