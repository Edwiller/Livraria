<?php
require_once __DIR__ . '/../seguranca/Sessao.php';
Sessao::protegerPagina();

require_once __DIR__ . '/../servicos/UsuarioServico.php';

$status = $_SESSION['status'] ?? '';
$ehAdmin = strcasecmp($status, 'adm') === 0 || strcasecmp($status, 'admin') === 0;
if (!$ehAdmin || empty($_SESSION['id_usuario'])) {
    header('Location: home.php');
    exit;
}

$usuarios = (new UsuarioServico())->listar();
$totalAdministradores = count(array_filter($usuarios, function ($usuario) {
    return strcasecmp($usuario['status'], 'adm') === 0 || strcasecmp($usuario['status'], 'admin') === 0;
}));
$totalLeitores = count($usuarios) - $totalAdministradores;
$idUsuarioLogado = (int) $_SESSION['id_usuario'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários e cargos | Livraria Aurora</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <script type="module" src="../assets/js/sessao.js"></script>
</head>
<body class="app-page admin-view">
    <header class="app-header">
        <div class="app-header-inner">
            <a class="brand" href="home.php">
                <img src="../assets/logo-aurora.png" alt="Livraria Aurora">
                <span class="brand-copy"><strong>Livraria Aurora</strong><span>Painel administrativo</span></span>
            </a>
            <div class="header-actions">
                <span class="user-pill"><?php echo htmlspecialchars($_SESSION['nome_usuario'] ?? 'Administrador'); ?></span>
                <a class="button button-secondary" href="../controladores/rota.php?acao=logout">Sair</a>
            </div>
        </div>
    </header>

    <main class="users-container">
        <a class="back-link" href="home.php">← Voltar para o painel</a>

        <section class="users-hero">
            <div>
                <p class="eyebrow">Controle de acesso</p>
                <h1>Usuários e <span class="gradient-text">cargos</span></h1>
                <p class="muted">Cadastre novos membros da equipe e defina quem pode administrar a Livraria Aurora.</p>
            </div>
            <div class="users-summary" aria-label="Resumo de usuários">
                <div><strong><?php echo count($usuarios); ?></strong><span>Total</span></div>
                <div><strong><?php echo $totalAdministradores; ?></strong><span>Administradores</span></div>
                <div><strong><?php echo $totalLeitores; ?></strong><span>Leitores</span></div>
            </div>
        </section>

        <?php if (($_GET['sucesso'] ?? '') === 'cadastro'): ?>
            <div class="toast-message is-success">Novo usuário cadastrado com sucesso.</div>
        <?php elseif (($_GET['sucesso'] ?? '') === 'cargo'): ?>
            <div class="toast-message is-success">Cargo atualizado com sucesso.</div>
        <?php elseif (isset($_GET['erro'])): ?>
            <div class="toast-message is-error">Não foi possível concluir a alteração. Verifique os dados e tente novamente.</div>
        <?php endif; ?>

        <div class="users-layout">
            <section class="card create-user-card">
                <div class="section-title">
                    <span class="section-icon">＋</span>
                    <div><p class="eyebrow">Nova conta</p><h2>Cadastrar usuário</h2></div>
                </div>
                <p class="muted">Crie uma conta de administrador ou leitor. A senha deverá ter pelo menos 6 caracteres.</p>
                <form action="../controladores/rota.php?acao=salvarUsuarioAdmin" method="POST">
                    <div class="form-group">
                        <label for="nome">Nome de acesso</label>
                        <input id="nome" name="nome" type="text" minlength="2" maxlength="120" placeholder="Ex.: Maria Aurora" required>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input id="email" name="email" type="email" placeholder="maria@aurora.com" required>
                    </div>
                    <div class="form-group">
                        <label for="senha">Senha inicial</label>
                        <input id="senha" name="senha" type="password" minlength="6" placeholder="Mínimo de 6 caracteres" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Cargo</label>
                        <select id="status" name="status" required>
                            <option value="adm">Administrador</option>
                            <option value="comum">Leitor</option>
                        </select>
                    </div>
                    <button class="primary-submit" type="submit">Criar conta</button>
                </form>
            </section>

            <section class="card users-list-card">
                <div class="users-list-heading">
                    <div><p class="eyebrow">Equipe e clientes</p><h2>Contas cadastradas</h2></div>
                    <span><?php echo count($usuarios); ?> usuários</span>
                </div>
                <div class="user-management-list">
                    <?php foreach ($usuarios as $usuario): ?>
                        <?php
                            $usuarioEhAdmin = strcasecmp($usuario['status'], 'adm') === 0 || strcasecmp($usuario['status'], 'admin') === 0;
                            $ehProprioUsuario = (int) $usuario['id'] === $idUsuarioLogado;
                        ?>
                        <article class="managed-user">
                            <div class="user-avatar <?php echo $usuarioEhAdmin ? 'is-admin' : ''; ?>">
                                <?php echo htmlspecialchars(mb_strtoupper(mb_substr($usuario['nome'], 0, 1))); ?>
                            </div>
                            <div class="managed-user-copy">
                                <div>
                                    <strong><?php echo htmlspecialchars($usuario['nome']); ?></strong>
                                    <?php if ($ehProprioUsuario): ?><span class="you-tag">Você</span><?php endif; ?>
                                </div>
                                <span><?php echo htmlspecialchars($usuario['email']); ?></span>
                            </div>
                            <span class="role-badge <?php echo $usuarioEhAdmin ? 'is-admin' : ''; ?>">
                                <?php echo $usuarioEhAdmin ? 'Administrador' : 'Leitor'; ?>
                            </span>
                            <form action="../controladores/rota.php?acao=alterarCargoUsuario" method="POST">
                                <input type="hidden" name="id_usuario" value="<?php echo (int) $usuario['id']; ?>">
                                <input type="hidden" name="status" value="<?php echo $usuarioEhAdmin ? 'comum' : 'adm'; ?>">
                                <button class="role-action <?php echo $usuarioEhAdmin ? 'is-demote' : ''; ?>" type="submit" <?php echo $ehProprioUsuario ? 'disabled title="Você não pode alterar o próprio cargo"' : ''; ?>>
                                    <?php echo $usuarioEhAdmin ? 'Tornar leitor' : 'Promover a admin'; ?>
                                </button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
