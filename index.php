<?php
require_once __DIR__ . '/includes/auth.php';

// Se já está logado, vai direto para o painel
if (estaLogado()) {
    header('Location: dashboard.php');
    exit;
}

$mensagensErro = [
    'invalid_credentials' => 'E-mail ou senha incorretos.',
    'user_inactive'       => 'Usuário inativo. Entre em contato com o administrador.',
    'empty_fields'        => 'Por favor, preencha todos os campos.',
    'login_required'      => 'Faça login para acessar o sistema.',
    'session_expired'     => 'Sua sessão expirou. Faça login novamente.',
    'email_exists'        => 'Este e-mail já está cadastrado no sistema.',
    'passwords_dont_match'=> 'As senhas não coincidem.',
    'weak_password'       => 'A senha deve ter pelo menos 6 caracteres.',
    'register_failed'     => 'Não foi possível concluir o cadastro. Tente novamente.',
];
$mensagensSucesso = [
    'logout'       => 'Logout realizado com sucesso.',
    'registered'   => 'Cadastro realizado com sucesso! Faça login para acessar o sistema.',
    'first_admin'  => 'Primeiro administrador cadastrado com sucesso! Você já pode entrar no sistema.',
];

$erro = $mensagensErro[$_GET['error'] ?? ''] ?? null;
$sucesso = $mensagensSucesso[$_GET['success'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Targino Tur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/login_styles.css">
</head>

<body>
    <div class="theme-toggle">
        <i class="fas fa-sun" id="theme-icon"></i>
        <span id="theme-text">Claro</span>
    </div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <div class="brand-row">
                    <div class="brand-icon"><i class="fas fa-bus"></i></div>
                    <h1>TARGINO TUR</h1>
                </div>
                <p>Sistema de Gestão de Viagens</p>
            </div>

            <?php if ($erro): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i><span><?= htmlspecialchars($erro) ?></span></div>
            <?php endif; ?>
            <?php if ($sucesso): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i><span><?= htmlspecialchars($sucesso) ?></span></div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="login.php">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i>E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="voce@empresa.com" required>
                </div>

                <div class="form-group">
                    <label for="senha"><i class="fas fa-lock"></i>Senha</label>
                    <input type="password" id="senha" name="senha" class="form-control" placeholder="Digite sua senha" required>
                    <span class="password-toggle" data-target="senha"><i class="fas fa-eye"></i></span>
                </div>

                <button type="submit" class="btn btn-login">
                    <span class="btn-text"><i class="fas fa-sign-in-alt"></i> Entrar</span>
                    <span class="spinner" style="display: none;"></span>
                </button>
            </form>

            <div class="login-footer">
                <a href="#" class="forgot-password" onclick="showForgotPassword(); return false;">
                    <i class="fas fa-question-circle"></i> Esqueceu sua senha?
                </a>
                <div style="margin: 16px 0 4px;">
                    <a href="#" class="register-link" onclick="openRegisterModal(); return false;">
                        <i class="fas fa-user-plus"></i> Não tem uma conta? Cadastre-se
                    </a>
                </div>
                <div class="system-info"><i class="fas fa-shield-alt"></i>Sistema seguro e confiável</div>
            </div>
        </div>

        <div class="login-background">
            <div class="floating-shape shape-1"></div>
            <div class="floating-shape shape-2"></div>
            <div class="floating-shape shape-3"></div>
            <div class="floating-shape shape-4"></div>
            <div class="pitch">
                <i class="fas fa-map-marked-alt"></i>
                <h2>Gestão completa das suas excursões</h2>
                <p>Controle viagens, clientes, frota e motoristas em um só lugar, com relatórios em tempo real.</p>
            </div>
        </div>
    </div>

    <!-- Modal de cadastro -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-plus"></i> Cadastro de Usuário</h2>
                <button class="close" onclick="closeRegisterModal()"><i class="fas fa-times"></i></button>
            </div>

            <?php if (($_GET['error'] ?? '') && in_array($_GET['error'], ['email_exists', 'passwords_dont_match', 'weak_password', 'register_failed'], true)): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i><span><?= htmlspecialchars($erro) ?></span></div>
            <?php endif; ?>

            <div class="admin-notice-box">
                <i class="fas fa-crown"></i>
                <span>Se for o primeiro usuário do sistema, você receberá privilégios de administrador automaticamente.</span>
            </div>

            <form id="registerForm" method="POST" action="register.php">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nome"><i class="fas fa-user"></i>Nome</label>
                        <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome" required>
                    </div>
                    <div class="form-group">
                        <label for="sobrenome"><i class="fas fa-user"></i>Sobrenome</label>
                        <input type="text" id="sobrenome" name="sobrenome" class="form-control" placeholder="Sobrenome">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email_registro"><i class="fas fa-envelope"></i>E-mail</label>
                    <input type="email" id="email_registro" name="email" class="form-control" placeholder="voce@empresa.com" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="telefone"><i class="fas fa-phone"></i>Telefone</label>
                        <input type="tel" id="telefone" name="telefone" class="form-control" placeholder="(xx) xxxxx-xxxx">
                    </div>
                    <div class="form-group">
                        <label for="cargo"><i class="fas fa-briefcase"></i>Cargo</label>
                        <input type="text" id="cargo" name="cargo" class="form-control" placeholder="Ex: Atendente">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="senha_registro"><i class="fas fa-lock"></i>Senha</label>
                        <input type="password" id="senha_registro" name="senha" class="form-control" placeholder="Mínimo 6 caracteres" required>
                        <span class="password-toggle" data-target="senha_registro"><i class="fas fa-eye"></i></span>
                    </div>
                    <div class="form-group">
                        <label for="confirmar_senha"><i class="fas fa-lock"></i>Confirmar Senha</label>
                        <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control" placeholder="Repita a senha" required>
                        <span class="password-toggle" data-target="confirmar_senha"><i class="fas fa-eye"></i></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <span class="btn-text"><i class="fas fa-user-plus"></i> Cadastrar</span>
                    <span class="spinner" style="display: none;"></span>
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeRegisterModal()">
                    <i class="fas fa-arrow-left"></i> Voltar ao Login
                </button>
            </form>
        </div>
    </div>

    <script src="assets/js/login.js"></script>
    <?php if (in_array($_GET['error'] ?? '', ['email_exists', 'passwords_dont_match', 'weak_password', 'register_failed'], true)): ?>
    <script>document.addEventListener('DOMContentLoaded', () => openRegisterModal());</script>
    <?php endif; ?>
</body>

</html>
