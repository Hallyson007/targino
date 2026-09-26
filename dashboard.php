<?php
require_once __DIR__ . '/includes/auth.php';
exigirLogin();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$usuario = usuarioAtual();
$iniciais = strtoupper(mb_substr($usuario['nome'], 0, 1) . mb_substr(trim(strrchr($usuario['nome'], ' ') ?: ''), 1, 1));

$veiculos = listarVeiculosAtivos($conn);
$motoristas = listarMotoristasAtivos($conn);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Targino Tur - Sistema de Gestão</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div id="toast-container"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app">
        <nav class="sidebar" id="sidebar">
            <div class="brand">
                <div class="brand-icon"><i class="fas fa-bus"></i></div>
                <div>
                    <h1>TARGINO TUR</h1>
                    <p>Sistema de Gestão</p>
                </div>
            </div>

            <ul class="menu">
                <li class="menu-section-title">Geral</li>
                <li><a href="#" class="menu-link active" data-section="dashboard" data-title="Dashboard"><i class="fas fa-th-large"></i>Dashboard</a></li>

                <li class="menu-section-title">Operação</li>
                <li><a href="#" class="menu-link" data-section="viagens" data-title="Viagens"><i class="fas fa-route"></i>Viagens</a></li>
                <li><a href="#" class="menu-link" data-section="clientes" data-title="Clientes"><i class="fas fa-users"></i>Clientes</a></li>
                <li><a href="#" class="menu-link" data-section="veiculos" data-title="Frota de Veículos"><i class="fas fa-car"></i>Veículos</a></li>
                <li><a href="#" class="menu-link" data-section="motoristas" data-title="Motoristas"><i class="fas fa-id-card"></i>Motoristas</a></li>
                <li><a href="#" class="menu-link" data-section="manutencao" data-title="Manutenção"><i class="fas fa-wrench"></i>Manutenção</a></li>

                <li class="menu-section-title">Gestão</li>
                <li><a href="#" class="menu-link" data-section="relatorios" data-title="Relatórios"><i class="fas fa-chart-bar"></i>Relatórios</a></li>
                <li><a href="#" class="menu-link" data-section="configuracoes" data-title="Configurações"><i class="fas fa-cog"></i>Configurações</a></li>
                <?php if (isAdmin()): ?>
                <li><a href="#" class="menu-link" data-section="permissoes" data-title="Permissões"><i class="fas fa-user-shield"></i>Permissões</a></li>
                <?php endif; ?>
            </ul>

            <div class="sidebar-footer">
                <div class="user-chip">
                    <div class="avatar"><?= htmlspecialchars($iniciais ?: 'U') ?></div>
                    <div class="info">
                        <div class="name"><?= htmlspecialchars($usuario['nome']) ?></div>
                        <div class="role"><?= $usuario['tipo'] === 'admin' ? 'Administrador' : 'Funcionário' ?></div>
                    </div>
                    <a href="logout.php" class="logout" title="Sair"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
        </nav>

        <main class="main">
            <header class="topbar">
                <div style="display:flex; align-items:center; gap:14px;">
                    <button class="icon-btn menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
                    <div class="title">
                        <h2 id="pageTitle">Dashboard</h2>
                        <p id="datetime"></p>
                    </div>
                </div>
                <div class="topbar-actions">
                    <button class="icon-btn" id="themeToggle" title="Alternar tema"><i class="fas fa-moon" id="theme-icon"></i></button>
                </div>
            </header>

            <div class="content">

                <!-- DASHBOARD -->
                <section id="dashboard" class="section active">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-title">Viagens Hoje</span>
                                <span class="stat-icon icon-indigo"><i class="fas fa-route"></i></span>
                            </div>
                            <div class="stat-value" id="viagensHoje">0</div>
                            <div class="stat-sub" id="viagensPendentes">0 pendente(s)</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-title">Clientes Ativos</span>
                                <span class="stat-icon icon-green"><i class="fas fa-users"></i></span>
                            </div>
                            <div class="stat-value" id="clientesAtivos">0</div>
                            <div class="stat-sub" id="clientesNovos">0 esta semana</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-title">Veículos Disponíveis</span>
                                <span class="stat-icon icon-cyan"><i class="fas fa-car"></i></span>
                            </div>
                            <div class="stat-value" id="veiculosDisponiveis">0</div>
                            <div class="stat-sub" id="veiculosTotal">de 0 no total</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-top">
                                <span class="stat-title">Receita Mensal</span>
                                <span class="stat-icon icon-amber"><i class="fas fa-sack-dollar"></i></span>
                            </div>
                            <div class="stat-value" id="receitaMensal">R$ 0,00</div>
                            <div class="stat-sub" id="receitaVariacao">0% vs mês anterior</div>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel-header">
                            <h3>Viagens Recentes</h3>
                            <button class="btn btn-primary" onclick="window.location.href='nova_viagem_form.php'"><i class="fas fa-plus"></i> Nova Viagem</button>
                        </div>
                        <div class="panel-body">
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr><th>ID</th><th>Cliente</th><th>Destino</th><th>Data</th><th>Status</th><th>Valor</th></tr>
                                    </thead>
                                    <tbody id="viagensRecentes">
                                        <tr><td colspan="6" class="text-center">Carregando...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- VIAGENS -->
                <section id="viagens" class="section">
                    <div class="toolbar">
                        <div class="search-box"><i class="fas fa-search"></i><input type="text" id="searchViagens" placeholder="Buscar viagens..."></div>
                        <button class="btn btn-primary" onclick="window.location.href='nova_viagem_form.php'"><i class="fas fa-plus"></i> Nova Viagem</button>
                    </div>
                    <div class="panel">
                        <div class="panel-body" style="padding-top: 20px;">
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr><th>ID</th><th>Cliente</th><th>Destino</th><th>Data/Hora</th><th>Veículo</th><th>Motorista</th><th>Status</th><th class="text-right">Ações</th></tr>
                                    </thead>
                                    <tbody id="viagensTable">
                                        <?php buscarViagens($conn); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- CLIENTES -->
                <section id="clientes" class="section">
                    <div class="toolbar">
                        <div class="search-box"><i class="fas fa-search"></i><input type="text" id="searchClientes" placeholder="Buscar clientes..."></div>
                        <?php if (isAdmin()): ?>
                        <button class="btn btn-primary" onclick="window.location.href='novo_cliente_form.php'"><i class="fas fa-plus"></i> Novo Cliente</button>
                        <?php else: ?>
                        <span class="badge-readonly" title="Seu perfil tem acesso somente leitura a Clientes"><i class="fas fa-eye"></i> Somente leitura</span>
                        <?php endif; ?>
                    </div>
                    <div class="panel">
                        <div class="panel-body" style="padding-top: 20px;">
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr><th>ID</th><th>Nome</th><th>Telefone</th><th>Email</th><th>Viagens</th><th>Última Viagem</th><th class="text-right">Ações</th></tr>
                                    </thead>
                                    <tbody id="clientesTable">
                                        <?php buscarClientes($conn, isAdmin()); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- VEÍCULOS -->
                <section id="veiculos" class="section">
                    <div class="panel">
                        <div class="panel-header" style="display:flex; align-items:center; justify-content:space-between;">
                            <h3>Frota de Veículos</h3>
                            <button class="btn btn-primary btn-sm" onclick="abrirModalVeiculo()"><i class="fas fa-plus"></i> Novo Veículo</button>
                        </div>
                        <div class="panel-body" style="padding-top: 20px;">
                            <div class="tile-grid">
                                <?php if ($veiculos->num_rows === 0): ?>
                                    <p class="text-muted">Nenhum veículo cadastrado.</p>
                                <?php else: while ($v = $veiculos->fetch_assoc()): ?>
                                    <div class="tile">
                                        <div class="tile-icon"><i class="fas fa-car"></i></div>
                                        <div style="flex:1;">
                                            <div class="tile-name"><?= htmlspecialchars($v['nome']) ?></div>
                                            <div class="tile-meta">
                                                <?= htmlspecialchars($v['placa'] ?: 'Sem placa') ?> · <?= (int) $v['capacidade'] ?> lugares
                                                <?= $v['modelo_nome'] ? ' · ' . htmlspecialchars($v['modelo_nome']) : '' ?>
                                            </div>
                                            <span class="status <?= $v['status'] ?>"><?= ucfirst(str_replace('_', ' ', $v['status'])) ?></span>
                                        </div>
                                        <div class="tile-actions">
                                            <button class="btn btn-icon" title="Editar" onclick='abrirModalVeiculo(<?= json_encode($v, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fas fa-pen"></i></button>
                                            <button class="btn btn-icon btn-danger" title="Remover" onclick="removerVeiculo(<?= (int) $v['id'] ?>)"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </div>
                                <?php endwhile; endif; ?>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Modal Veículo -->
                <div class="modal-overlay" id="modalVeiculo">
                    <div class="modal">
                        <div class="modal-header">
                            <h3><i class="fas fa-car"></i> <span id="modalVeiculoTitulo">Novo Veículo</span></h3>
                            <button class="modal-close" onclick="fecharModal('modalVeiculo')"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="veiculoId">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="veiculoNome">Nome *</label>
                                    <input type="text" id="veiculoNome" placeholder="Ex: Sedan Branco">
                                </div>
                                <div class="form-group">
                                    <label for="veiculoModelo">Modelo</label>
                                    <select id="veiculoModelo">
                                        <option value="">Sem modelo definido</option>
                                        <?php
                                        $modelosSelect = listarModelosVeiculos($conn, true);
                                        while ($mdl = $modelosSelect->fetch_assoc()):
                                        ?>
                                            <option value="<?= (int) $mdl['id'] ?>"><?= htmlspecialchars($mdl['nome']) ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="veiculoPlaca">Placa</label>
                                    <input type="text" id="veiculoPlaca" placeholder="ABC-1A23">
                                </div>
                                <div class="form-group">
                                    <label for="veiculoCapacidade">Capacidade (lugares)</label>
                                    <input type="number" id="veiculoCapacidade" min="1" placeholder="Ex: 5">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="veiculoStatus">Status</label>
                                    <select id="veiculoStatus">
                                        <option value="disponivel">Disponível</option>
                                        <option value="em_uso">Em uso</option>
                                        <option value="manutencao">Manutenção</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn" onclick="fecharModal('modalVeiculo')">Cancelar</button>
                            <button class="btn btn-success" onclick="salvarVeiculo()"><i class="fas fa-save"></i> Salvar</button>
                        </div>
                    </div>
                </div>

                <!-- MOTORISTAS -->
                <section id="motoristas" class="section">
                    <div class="panel">
                        <div class="panel-header" style="display:flex; align-items:center; justify-content:space-between;">
                            <h3>Motoristas</h3>
                            <button class="btn btn-primary btn-sm" onclick="abrirModalMotorista()"><i class="fas fa-plus"></i> Novo Motorista</button>
                        </div>
                        <div class="panel-body" style="padding-top: 20px;">
                            <div class="tile-grid">
                                <?php if ($motoristas->num_rows === 0): ?>
                                    <p class="text-muted">Nenhum motorista cadastrado.</p>
                                <?php else: while ($m = $motoristas->fetch_assoc()): ?>
                                    <div class="tile">
                                        <div class="tile-icon"><i class="fas fa-id-card"></i></div>
                                        <div style="flex:1;">
                                            <div class="tile-name"><?= htmlspecialchars($m['nome']) ?></div>
                                            <div class="tile-meta"><?= htmlspecialchars($m['telefone'] ?: 'Sem telefone') ?></div>
                                            <span class="status <?= $m['status'] ?>"><?= ucfirst(str_replace('_', ' ', $m['status'])) ?></span>
                                        </div>
                                        <div class="tile-actions">
                                            <button class="btn btn-icon" title="Editar" onclick='abrirModalMotorista(<?= json_encode($m, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fas fa-pen"></i></button>
                                            <button class="btn btn-icon btn-danger" title="Remover" onclick="removerMotorista(<?= (int) $m['id'] ?>)"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </div>
                                <?php endwhile; endif; ?>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Modal Motorista -->
                <div class="modal-overlay" id="modalMotorista">
                    <div class="modal">
                        <div class="modal-header">
                            <h3><i class="fas fa-id-card"></i> <span id="modalMotoristaTitulo">Novo Motorista</span></h3>
                            <button class="modal-close" onclick="fecharModal('modalMotorista')"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="motoristaId">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="motoristaNome">Nome *</label>
                                    <input type="text" id="motoristaNome" placeholder="Nome completo">
                                </div>
                                <div class="form-group">
                                    <label for="motoristaCnh">CNH</label>
                                    <input type="text" id="motoristaCnh" placeholder="Número da CNH">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="motoristaTelefone">Telefone</label>
                                    <input type="tel" id="motoristaTelefone" placeholder="(xx) xxxxx-xxxx">
                                </div>
                                <div class="form-group">
                                    <label for="motoristaStatus">Status</label>
                                    <select id="motoristaStatus">
                                        <option value="disponivel">Disponível</option>
                                        <option value="em_viagem">Em viagem</option>
                                        <option value="folga">Folga</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn" onclick="fecharModal('modalMotorista')">Cancelar</button>
                            <button class="btn btn-success" onclick="salvarMotorista()"><i class="fas fa-save"></i> Salvar</button>
                        </div>
                    </div>
                </div>

                <!-- MANUTENÇÃO -->
                <section id="manutencao" class="section">
                    <div class="panel">
                        <div class="panel-header" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                            <h3>Gestão de Manutenção</h3>
                            <button class="btn btn-primary btn-sm" id="btnNovaManutencao" onclick="abrirModalManutencao()" style="display:none;">
                                <i class="fas fa-plus"></i> Nova Manutenção
                            </button>
                        </div>
                        <div class="panel-body" style="padding-top: 20px;">
                            <div class="report-filters">
                                <div class="form-group">
                                    <label for="filtroManutencaoCategoria">Categoria</label>
                                    <select id="filtroManutencaoCategoria" onchange="carregarManutencoes()">
                                        <option value="">Todas</option>
                                        <?php foreach (categoriasManutencao() as $chave => $label): ?>
                                            <option value="<?= $chave ?>"><?= htmlspecialchars($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="filtroManutencaoTipoFrota">Tipo de Frota</label>
                                    <select id="filtroManutencaoTipoFrota" onchange="carregarManutencoes()">
                                        <option value="">Todos</option>
                                        <?php foreach (tiposFrota() as $chave => $label): ?>
                                            <option value="<?= $chave ?>"><?= htmlspecialchars($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="filtroManutencaoStatus">Status</label>
                                    <select id="filtroManutencaoStatus" onchange="carregarManutencoes()">
                                        <option value="">Todos</option>
                                        <option value="agendada">Agendada</option>
                                        <option value="concluida">Concluída</option>
                                        <option value="cancelada">Cancelada</option>
                                    </select>
                                </div>
                            </div>
                            <div style="overflow-x:auto;">
                                <table class="table">
                                    <thead>
                                        <tr><th>Veículo</th><th>Tipo Frota</th><th>Categoria</th><th>Tipo</th><th>Data</th><th>Próx. Data/Km</th><th>Custo</th><th>Status</th><th class="text-right">Ações</th></tr>
                                    </thead>
                                    <tbody id="manutencaoCorpo">
                                        <tr><td colspan="9" class="text-center">Carregando...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Modal Manutenção -->
                <div class="modal-overlay" id="modalManutencao">
                    <div class="modal">
                        <div class="modal-header">
                            <h3><i class="fas fa-wrench"></i> <span id="modalManutencaoTitulo">Nova Manutenção</span></h3>
                            <button class="modal-close" onclick="fecharModal('modalManutencao')"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="manutencaoId">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="manutencaoVeiculo">Veículo *</label>
                                    <select id="manutencaoVeiculo" onchange="preencherTipoFrotaAutomatico()">
                                        <option value="">Selecione um veículo</option>
                                        <?php
                                        $veiculosManutencao = listarVeiculosAtivos($conn);
                                        while ($vm = $veiculosManutencao->fetch_assoc()):
                                        ?>
                                            <option value="<?= (int) $vm['id'] ?>" data-tipo-frota="<?= htmlspecialchars($vm['tipo_frota'] ?? '') ?>">
                                                <?= htmlspecialchars($vm['nome']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="manutencaoTipoFrota">Tipo de Frota *</label>
                                    <select id="manutencaoTipoFrota">
                                        <?php foreach (tiposFrota() as $chave => $label): ?>
                                            <option value="<?= $chave ?>"><?= htmlspecialchars($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="manutencaoCategoria">Categoria *</label>
                                    <select id="manutencaoCategoria"></select>
                                </div>
                                <div class="form-group">
                                    <label for="manutencaoTipoManutencao">Tipo *</label>
                                    <select id="manutencaoTipoManutencao">
                                        <option value="preventiva">Preventiva</option>
                                        <option value="corretiva">Corretiva</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row full-width">
                                <div class="form-group">
                                    <label for="manutencaoDescricao">Descrição *</label>
                                    <input type="text" id="manutencaoDescricao" placeholder="Ex: Troca de óleo e filtro">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="manutencaoData">Data de execução *</label>
                                    <input type="date" id="manutencaoData">
                                </div>
                                <div class="form-group">
                                    <label for="manutencaoKm">Quilometragem</label>
                                    <input type="number" id="manutencaoKm" min="0" placeholder="Km atual">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="manutencaoCusto">Custo (R$)</label>
                                    <input type="number" id="manutencaoCusto" step="0.01" min="0" placeholder="0,00">
                                </div>
                                <div class="form-group">
                                    <label for="manutencaoStatus">Status</label>
                                    <select id="manutencaoStatus">
                                        <option value="concluida">Concluída</option>
                                        <option value="agendada">Agendada</option>
                                        <option value="cancelada">Cancelada</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="manutencaoProximaData">Próxima manutenção (data)</label>
                                    <input type="date" id="manutencaoProximaData">
                                </div>
                                <div class="form-group">
                                    <label for="manutencaoProximaKm">Próxima manutenção (km)</label>
                                    <input type="number" id="manutencaoProximaKm" min="0" placeholder="Km previsto">
                                </div>
                            </div>
                            <div class="form-row full-width">
                                <div class="form-group">
                                    <label for="manutencaoObservacoes">Observações</label>
                                    <textarea id="manutencaoObservacoes" rows="2" placeholder="Observações adicionais..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn" onclick="fecharModal('modalManutencao')">Cancelar</button>
                            <button class="btn btn-success" onclick="salvarManutencao()"><i class="fas fa-save"></i> Salvar</button>
                        </div>
                    </div>
                </div>


                <?php if (isAdmin()): ?>
                <!-- PERMISSÕES (somente Administrador) -->
                <section id="permissoes" class="section">
                    <div class="panel">
                        <div class="panel-header">
                            <h3>Permissões de Manutenção por Funcionário</h3>
                        </div>
                        <div class="panel-body" style="padding-top: 20px;">
                            <p class="text-muted" style="margin-top: -8px; margin-bottom: 16px;">
                                Defina, para cada funcionário, quais categorias de manutenção ele pode visualizar, criar ou editar.
                                Administradores sempre têm acesso total e não aparecem nesta lista.
                            </p>
                            <table class="table">
                                <thead>
                                    <tr><th>Funcionário</th><th>E-mail</th><th>Cargo</th><th>Situação</th><th class="text-right">Ações</th></tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $funcionarios = listarFuncionarios($conn);
                                    if (!$funcionarios || $funcionarios->num_rows === 0):
                                    ?>
                                        <tr><td colspan="5" class="text-center">Nenhum funcionário cadastrado.</td></tr>
                                    <?php else: while ($f = $funcionarios->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars(trim($f['nome'] . ' ' . $f['sobrenome'])) ?></td>
                                            <td><?= htmlspecialchars($f['email']) ?></td>
                                            <td><?= htmlspecialchars($f['cargo'] ?: '—') ?></td>
                                            <td><span class="status <?= $f['ativo'] ? 'disponivel' : 'cancelada' ?>"><?= $f['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                                            <td class="text-right">
                                                <button class="btn btn-sm" onclick="abrirPermissoes(<?= (int) $f['id'] ?>, '<?= htmlspecialchars(addslashes(trim($f['nome'] . ' ' . $f['sobrenome'])), ENT_QUOTES) ?>')">
                                                    <i class="fas fa-user-shield"></i> Gerenciar permissões
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Modal de permissões de manutenção -->
                <div class="modal-overlay" id="modalPermissoes">
                    <div class="modal">
                        <div class="modal-header">
                            <h3><i class="fas fa-user-shield"></i> Permissões de <span id="modalPermissoesNome">—</span></h3>
                            <button class="modal-close" onclick="fecharModalPermissoes()"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <table class="table permissoes-table">
                                <thead>
                                    <tr><th>Categoria</th><th class="text-center">Ver</th><th class="text-center">Criar</th><th class="text-center">Editar</th></tr>
                                </thead>
                                <tbody id="permissoesTableBody">
                                    <tr><td colspan="4" class="text-center">Carregando...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button class="btn" onclick="fecharModalPermissoes()">Cancelar</button>
                            <button class="btn btn-success" onclick="salvarPermissoes()"><i class="fas fa-save"></i> Salvar permissões</button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- RELATÓRIOS -->
                <section id="relatorios" class="section">
                    <div class="panel">
                        <div class="panel-header"><h3>Relatórios</h3></div>
                        <div class="panel-body" style="padding-top: 20px;">
                            <div class="report-filters">
                                <div class="form-group">
                                    <label for="relatorioTipo">Relatório</label>
                                    <select id="relatorioTipo" onchange="atualizarFiltroStatusRelatorio()">
                                        <?php foreach (tiposRelatorio() as $chave => $info): ?>
                                            <option value="<?= $chave ?>"><?= htmlspecialchars($info['label']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="relatorioInicio">De</label>
                                    <input type="date" id="relatorioInicio" value="<?= date('Y-m-d', strtotime('-30 days')) ?>">
                                </div>
                                <div class="form-group">
                                    <label for="relatorioFim">Até</label>
                                    <input type="date" id="relatorioFim" value="<?= date('Y-m-d') ?>">
                                </div>
                                <div class="form-group" id="grupoStatusRelatorio">
                                    <label for="relatorioStatus">Status</label>
                                    <select id="relatorioStatus">
                                        <option value="">Todos</option>
                                        <option value="pendente">Pendente</option>
                                        <option value="confirmada">Confirmada</option>
                                        <option value="em_andamento">Em andamento</option>
                                        <option value="concluida">Concluída</option>
                                        <option value="cancelada">Cancelada</option>
                                    </select>
                                </div>
                                <div class="form-group report-filters-actions">
                                    <button class="btn btn-primary" onclick="gerarRelatorio()"><i class="fas fa-play"></i> Gerar</button>
                                    <button class="btn btn-success" onclick="exportarRelatorio()"><i class="fas fa-file-csv"></i> Exportar CSV</button>
                                </div>
                            </div>

                            <div style="overflow-x:auto;">
                                <table class="table" id="tabelaRelatorio">
                                    <thead><tr id="relatorioCabecalho"></tr></thead>
                                    <tbody id="relatorioCorpo">
                                        <tr><td class="text-center">Escolha os filtros e clique em "Gerar".</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>


                <!-- CONFIGURAÇÕES -->
                <section id="configuracoes" class="section">
                    <div class="panel">
                        <div class="panel-header" style="display:flex; align-items:center; justify-content:space-between;">
                            <h3>Modelos de Veículos</h3>
                            <button class="btn btn-primary btn-sm" onclick="abrirModalModelo()"><i class="fas fa-plus"></i> Novo Modelo</button>
                        </div>
                        <div class="panel-body" style="padding-top: 20px;">
                            <table class="table">
                                <thead>
                                    <tr><th>Nome</th><th>Tipo de Frota</th><th>Capacidade Padrão</th><th>Situação</th><th class="text-right">Ações</th></tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $modelos = listarModelosVeiculos($conn);
                                    $tipos = tiposFrota();
                                    if (!$modelos || $modelos->num_rows === 0):
                                    ?>
                                        <tr><td colspan="5" class="text-center">Nenhum modelo cadastrado.</td></tr>
                                    <?php else: while ($mdl = $modelos->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($mdl['nome']) ?></td>
                                            <td><?= htmlspecialchars($tipos[$mdl['tipo_frota']] ?? $mdl['tipo_frota']) ?></td>
                                            <td><?= $mdl['capacidade_padrao'] ? (int) $mdl['capacidade_padrao'] . ' lugares' : '—' ?></td>
                                            <td><span class="status <?= $mdl['ativo'] ? 'disponivel' : 'cancelada' ?>"><?= $mdl['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                                            <td class="text-right">
                                                <button class="btn btn-icon" title="Editar" onclick='abrirModalModelo(<?= json_encode($mdl, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fas fa-pen"></i></button>
                                                <button class="btn btn-icon btn-danger" title="Remover" onclick="removerModelo(<?= (int) $mdl['id'] ?>)"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    <?php endwhile; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Modal Modelo de Veículo -->
                <div class="modal-overlay" id="modalModelo">
                    <div class="modal">
                        <div class="modal-header">
                            <h3><i class="fas fa-cog"></i> <span id="modalModeloTitulo">Novo Modelo de Veículo</span></h3>
                            <button class="modal-close" onclick="fecharModal('modalModelo')"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="modeloId">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="modeloNome">Nome *</label>
                                    <input type="text" id="modeloNome" placeholder="Ex: Sedan Executivo">
                                </div>
                                <div class="form-group">
                                    <label for="modeloTipoFrota">Tipo de Frota *</label>
                                    <select id="modeloTipoFrota">
                                        <?php foreach (tiposFrota() as $chave => $label): ?>
                                            <option value="<?= $chave ?>"><?= htmlspecialchars($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="modeloCapacidade">Capacidade padrão (lugares)</label>
                                    <input type="number" id="modeloCapacidade" min="1" placeholder="Ex: 5">
                                </div>
                                <div class="form-group">
                                    <label for="modeloAtivo">Situação</label>
                                    <select id="modeloAtivo">
                                        <option value="1">Ativo</option>
                                        <option value="0">Inativo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row full-width">
                                <div class="form-group">
                                    <label for="modeloDescricao">Descrição</label>
                                    <textarea id="modeloDescricao" rows="2" placeholder="Observações sobre este modelo..."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn" onclick="fecharModal('modalModelo')">Cancelar</button>
                            <button class="btn btn-success" onclick="salvarModelo()"><i class="fas fa-save"></i> Salvar</button>
                        </div>
                    </div>
                </div>


            </div>
        </main>
    </div>

    <script>
        const USUARIO_IS_ADMIN = <?= isAdmin() ? 'true' : 'false' ?>;
    </script>
    <script src="assets/js/main.js"></script>
</body>

</html>
<?php $conn->close(); ?>
