<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$senha = (string) ($_POST['senha'] ?? '');

if ($email === '' || $senha === '') {
    header('Location: index.php?error=empty_fields');
    exit;
}

$stmt = $conn->prepare('SELECT id, nome, sobrenome, email, senha, tipo, ativo FROM usuarios WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario || !password_verify($senha, $usuario['senha'])) {
    header('Location: index.php?error=invalid_credentials');
    exit;
}

if (!$usuario['ativo']) {
    header('Location: index.php?error=user_inactive');
    exit;
}

session_regenerate_id(true);
$_SESSION['usuario_id']    = $usuario['id'];
$_SESSION['usuario_nome']  = trim($usuario['nome'] . ' ' . $usuario['sobrenome']);
$_SESSION['usuario_email'] = $usuario['email'];
$_SESSION['usuario_tipo']  = $usuario['tipo'];

header('Location: dashboard.php');
exit;
