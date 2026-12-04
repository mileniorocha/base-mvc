<?php

namespace App\Controllers;

use App\Lib\Auth;
use App\Lib\Conexao;
use App\Lib\Env;
use Throwable;

/**
 * Página de diagnóstico: mostra se a aplicação e o banco estão funcionando.
 * Acesse /status (ou /status/json para a versão em JSON).
 *
 * Detalhes técnicos (versões, host do banco) só aparecem para usuários logados,
 * para não dar pistas a atacantes.
 */
class StatusController extends Controller
{
    public function index(): void
    {
        $this->render('status/index', [
            'titulo'   => 'Status',
            'status'   => $this->verificar(),
            'detalhes' => $this->podeVerDetalhes(),
        ]);
    }

    public function json(): void
    {
        $status = $this->verificar();

        if (!$this->podeVerDetalhes()) {
            $status = [
                'aplicacao' => ['ok' => true],
                'banco'     => ['ok' => $status['banco']['ok']],
                'data_hora' => $status['data_hora'],
            ];
        }

        http_response_code($status['banco']['ok'] ? 200 : 503);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($status, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function podeVerDetalhes(): bool
    {
        return Auth::estaLogado();
    }

    private function verificar(): array
    {
        $banco = ['ok' => false, 'mensagem' => '', 'versao' => null];

        try {
            $pdo = Conexao::getConexao();
            $banco['versao']   = $pdo->query('SELECT VERSION()')->fetchColumn();
            $banco['ok']       = true;
            $banco['mensagem'] = 'Conectado';
        } catch (Throwable $e) {
            $banco['mensagem'] = APP_DEBUG && $e->getPrevious()
                ? $e->getPrevious()->getMessage()
                : 'Não foi possível conectar ao banco de dados.';
        }

        return [
            'aplicacao' => [
                'ok'       => true,
                'nome'     => APP_NAME,
                'ambiente' => Env::get('APP_ENV', 'local'),
                'debug'    => APP_DEBUG,
                'url'      => APP_URL,
            ],
            'php' => [
                'versao'    => PHP_VERSION,
                'pdo_mysql' => extension_loaded('pdo_mysql'),
            ],
            'banco' => $banco + [
                'host' => Env::get('DB_HOST'),
                'nome' => Env::get('DB_NAME'),
            ],
            'data_hora' => date('d/m/Y H:i:s'),
        ];
    }
}
