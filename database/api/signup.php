<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../classes/Usuario.php';

// Garante que o método seja POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido. Use POST.'
    ]);
    exit;
}

// Captura os dados JSON
$input = file_get_contents("php://input");
$data = json_decode($input);

if (!$data) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Requisição inválida. Envie os dados em formato JSON.'
    ]);
    exit;
}

// Validação de campos obrigatórios
$camposObrigatorios = ['fullName', 'email', 'password'];
foreach ($camposObrigatorios as $campo) {
    if (empty($data->$campo)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Todos os campos são obrigatórios.'
        ]);
        exit;
    }
}

// Validação de email
if (!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Email inválido.'
    ]);
    exit;
}

// Validação de senha (ajustar para 12 caracteres como no frontend)
if (strlen($data->password) < 12) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'A senha deve ter no mínimo 12 caracteres.'
    ]);
    exit;
}

try {
    // Criação do usuário
    $usuario = new Usuario();
    $usuario->nome = trim($data->fullName);
    $usuario->email = trim($data->email);
    $usuario->senha_hash = $data->password; // ✅ Sem hash aqui, o Usuario.php fará

    // Verifica se email já existe
    if ($usuario->emailExiste()) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'Este email já está cadastrado.'
        ]);
        exit;
    }

    // Registra o usuário
    if ($usuario->registrar()) {
        session_start();
        $_SESSION['id_usuario'] = $usuario->id_usuario;
        $_SESSION['nome'] = $usuario->nome;
        $_SESSION['email'] = $usuario->email;

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Usuário cadastrado com sucesso.',
            'user' => [
                'id_usuario' => $usuario->id_usuario,
                'nome' => $usuario->nome,
                'email' => $usuario->email
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao cadastrar o usuário. Tente novamente.'
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ]);
}
?>