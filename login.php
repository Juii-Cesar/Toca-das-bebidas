<?php
session_start();
header('Content-Type: application/json');
include("conexao.php");

$response = [
    'success' => false,
    'message' => 'Ocorreu um erro desconhecido.'
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identificador = trim($_POST['identificador']);
    $senha = trim($_POST['senha']);

    if (empty($identificador) || empty($senha)) {
        $response['message'] = 'Preencha todos os campos!';
        echo json_encode($response);
        exit;
    }

// TALVEZ TENHA ELSE AQUI EM \\
    $stmt = $conn->prepare("SELECT id, nome, login, senha_hash FROM usuarios WHERE login = ? OR email = ?");
    $stmt->bind_param("ss", $identificador, $identificador);
    $stmt->execute();
    $result = $stmt->get_result();
    

    if ($result->num_rows === 1) {
        $usuario = $result->fetch_assoc();
        
        if (password_verify($senha, $usuario['senha_hash'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_login'] = $usuario['login'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            
            $response['success'] = true;
            $response['message'] = 'Login realizado com sucesso!';
            $response['usuario'] = [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'login' => $usuario['login']
            ];
        } else {
            $response['message'] = 'Usuário ou senha incorretos!';
        }
    } else {
        $response['message'] = 'Usuário ou senha incorretos!';
    }

    $stmt->close();
}

$conn->close();
echo json_encode($response);
?>