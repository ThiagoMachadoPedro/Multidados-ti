<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/../models/DataRequest.php';
    $dr = new DataRequest();

    $tipo = strtolower(trim($_GET['tipo'] ?? 'clientes'));
    switch ($tipo) {
        case 'clientes':
            $rows = $dr->dadosClientes(); // array
            $columns = ['nome','cpf','endereco','telefone','email'];
            break;
        case 'usuarios':
            $rows = $dr->dadosUsuarios();
            $columns = ['nome','cpf','endereco','telefone','usuario'];
            break;
        case 'fornecedores':
            $rows = $dr->dadosFornecedores();
            $columns = ['nome','cpf','cidade','email'];
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Tipo inválido.']);
            exit;
    }

    echo json_encode([
        'tipo'    => $tipo,
        'columns' => $columns,
        'rows'    => $rows,
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro no servidor.']);
}
