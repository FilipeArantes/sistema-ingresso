<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

use Ingressos\Catalogo\Infraestrutura\Http\Controller\EventosController;

class Roteador
{
    private array $rotas = [];
    private array $request = [];
    
    public function __construct()
    {
        $this->adicionarRota('GET', 'teste/{caralho}/', EventosController::class, 'index');
    }

    private function adicionarRota(string $metodoHttp, string $uri, string $controller, string $metodoController)
    {
        $this->rotas[] = [
            'uri' => $uri,
            'controller' => $controller,
            'metodo_controller' => $metodoController,
            'metodo_http' => $metodoHttp,
        ];
    }

    public function run(string $metodoHttp, string $uri)
    {
        $uriTratada = parse_url($uri, PHP_URL_PATH);
        $queryParams = parse_url($uri, PHP_URL_QUERY);

        foreach ($this->rotas as $rota) {
            if (!$this->verificarRota($rota, $metodoHttp, $uriTratada)) {
                continue;
            }
            $this->request['query_params'] = $queryParams;
            $controller = new $rota['controller']();
            $metodoController = $rota['metodo_controller'];
            $dados = $controller->$metodoController($this->request);
            $dados = json_encode($dados, JSON_PRETTY_PRINT);

            print $dados;
        }
    }

    private function verificarRota(array $rota, string $metodoHttp, string $uri)
    {
        if ($rota['uri'] === $uri && $rota['metodo_http'] === $metodoHttp) {
            return true;
        }
        $rotaDoSistema = explode('/', trim($rota['uri'], '/'));
        $rotaDaRequisicao = explode('/', trim($uri, '/'));
        if (count($rotaDoSistema) === count($rotaDaRequisicao) && $rota['metodo_http'] === $metodoHttp) {
            $this->request[str_replace(['{', '}'], '', end($rotaDoSistema))] = end($rotaDaRequisicao);
            return true;
        }

        return false;
    }
}