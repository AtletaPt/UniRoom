<?php

require_once __DIR__ . '/partials/sessao.php';
require_once __DIR__ . '/bd/ligacao.php';

// Só aceitar pedidos através de POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: entrar-uniroom.php');
    exit;
}

// Obter os dados do formulário.
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validar campos.
if ($email === '' || $password === '') {
    header('Location: entrar-uniroom.php?erro=campos');
    exit;
}

try {
    // Procurar o utilizador pelo email.
    $sql = "SELECT id, nome, email, palavra_passe, tipo_conta, is_admin
            FROM utilizadores
            WHERE email = :email";

    $stmt = $bd->prepare($sql);
    $stmt->execute(['email' => $email]);

    $utilizador = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar se o utilizador existe e se a palavra-passe está correta.
    if (!$utilizador || !password_verify($password, $utilizador['palavra_passe'])) {
        header('Location: entrar-uniroom.php?erro=credenciais');
        exit;
    }

    // Criar uma nova sessão segura.
    session_regenerate_id(true);

    $_SESSION['utilizador_id'] = $utilizador['id'];
    $_SESSION['nome'] = $utilizador['nome'];
    $_SESSION['email'] = $utilizador['email'];
    $_SESSION['tipo_conta'] = $utilizador['tipo_conta'];
    $_SESSION['is_admin'] = (int) $utilizador['is_admin'];

    // Encaminhar consoante as permissões.
    if ((int) $utilizador['is_admin'] === 1) {
        header('Location: admin/index.php');
        exit;
    }

    header('Location: perfil.php');
    exit;

} catch (PDOException $erro) {
    http_response_code(500);
    error_log($erro->getMessage());
    exit('Ocorreu um erro ao tentar iniciar sessão.');
}
