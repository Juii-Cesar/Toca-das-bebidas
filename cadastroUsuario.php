<?php 
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // captura e limpa os dados
    $email           = trim($_POST['email']);
    $nome            = trim($_POST['nome']);
    $data_nascimento = trim($_POST['data_nascimento']);
    $sexo            = trim($_POST['sexo']);
    $nome_materno    = trim($_POST['nome_materno']);
    $cpf             = trim($_POST['cpf']);
    $celular         = trim($_POST['celular']);
    $telefone_fixo   = trim($_POST['telefone_fixo']);
    $endereco        = trim($_POST['endereco']);
    $login           = trim($_POST['login']);
    $senha           = trim($_POST['senha_hash']);
    $confirmar_senha = trim($_POST['confirmar_senha']);

    // ====================
    // VALIDAÇÕES
    // ====================
    if (
        empty($email) || empty($nome) || empty($data_nascimento) || empty($sexo) ||
        empty($nome_materno) || empty($cpf) || empty($celular) || empty($endereco) ||
        empty($login) || empty($senha)
    ) {
        echo "<p style='color:red;'>Preencha todos os campos obrigatórios!</p>";
        exit;
    }

    if ($senha !== $confirmar_senha) {
        echo "<p style='color:red;'>As senhas não coincidem!</p>";
        exit;
    }

    // ====================
    // VERIFICA DUPLICIDADES (email, cpf, login)
    // ====================
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ? OR cpf = ? OR login = ?");
    $check->bind_param("sss", $email, $cpf, $login);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<p style='color:red;'>Já existe um usuário com esse e-mail, CPF ou login!</p>";
        $check->close();
        exit;
    }
    $check->close();

    // ====================
    // INSERÇÃO
    // ====================
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios 
        (email, nome, data_nascimento, sexo, nome_materno, cpf, celular, telefone_fixo, endereco, login, senha_hash) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("<p style='color:red;'>Erro na preparação da query: " . $conn->error . "</p>");
    }

    $stmt->bind_param(
        "sssssssssss",
        $email,
        $nome,
        $data_nascimento,
        $sexo,
        $nome_materno,
        $cpf,
        $celular,
        $telefone_fixo,
        $endereco,
        $login,
        $senha_hash
    );

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Usuário cadastrado com sucesso!</p>";
        echo "<a href='index.html'>Voltar</a>";
    } else {
        echo "<p style='color:red;'>Erro ao cadastrar: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

$conn->close();
?>