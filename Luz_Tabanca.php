<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luz Di Tabanca - Sistema de Apoio às Crianças com Deficiência</title>
    <link rel="icon" type="image/png" href="Luz_Di_Tabanca.JPG"> 
    <style>
        :root {
            --azul-principal: #1B3B8B;
            --azul-escuro: #122863;
            --azul-claro: #EEF3FF;
            --dourado: #F5B014;
            --dourado-hover: #E09E0B;
            --verde: #198754;
            --vermelho: #DC3545;
            --cinza-fundo: #F3F5F9;
            --cinza-borda: #DCE1EB;
            --texto-escuro: #1F2937;
            --texto-suave: #6B7280;
            --branco: #FFFFFF;
            --sombra: 0 6px 20px rgba(18, 40, 99, 0.08);
            --raio: 14px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--cinza-fundo);
            color: var(--texto-escuro);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .oculto { display: none !important; }

        /* TELA DE LOGIN */
        .tela-login {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, var(--azul-principal), var(--azul-escuro));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 100;
            overflow-y: auto;
        }

        .cartao-login {
            background: var(--branco);
            width: 100%;
            max-width: 420px;
            border-radius: 18px;
            padding: 34px 28px;
            border-top: 8px solid var(--dourado);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
        }

        .logo-login { width: 86px; height: 86px; margin: 0 auto 12px; }

        .titulo-login {
            text-align: center;
            color: var(--azul-principal);
            font-size: 1.55rem;
            font-weight: 800;
        }

        .subtitulo-login {
            text-align: center;
            color: var(--texto-suave);
            font-size: 0.85rem;
            margin-bottom: 24px;
        }

        .grupo-campo { margin-bottom: 14px; }

        .grupo-campo label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--texto-suave);
            margin-bottom: 5px;
        }

        .controle {
            width: 100%;
            padding: 10px 13px;
            border: 1.5px solid var(--cinza-borda);
            border-radius: 10px;
            font-size: 0.9rem;
            color: var(--texto-escuro);
            background: var(--branco);
        }

        .controle:focus {
            outline: none;
            border-color: var(--azul-principal);
            box-shadow: 0 0 0 3px rgba(27, 59, 139, 0.12);
        }

        .btn {
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.86rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-primario { background: var(--azul-principal); color: var(--branco); }
        .btn-primario:hover { background: var(--azul-escuro); }
        .btn-dourado { background: var(--dourado); color: var(--azul-escuro); }
        .btn-dourado:hover { background: var(--dourado-hover); }
        .btn-verde { background: var(--verde); color: var(--branco); }
        .btn-vermelho { background: var(--vermelho); color: var(--branco); }
        .btn-secundario { background: #E5E7EB; color: var(--texto-escuro); }
        .btn-bloco { width: 100%; padding: 12px; font-size: 0.94rem; }

        .alerta-erro {
            margin-top: 14px;
            background: #FEE2E2;
            color: #991B1B;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.84rem;
            text-align: center;
            font-weight: 600;
        }

        /* CABEÇALHO */
        .cabecalho {
            background: var(--azul-principal);
            color: var(--branco);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        }

        .cabecalho-conteudo {
            max-width: 1280px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .marca { display: flex; align-items: center; gap: 12px; }

        .marca-icone {
            width: 46px;
            height: 46px;
            background: var(--branco);
            border-radius: 50%;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .marca h1 { font-size: 1.15rem; color: var(--dourado); font-weight: 900; }
        .marca p { font-size: 0.74rem; color: #CBD5E1; }

        .navegacao {
            display: flex;
            gap: 6px;
            background: rgba(18, 40, 99, 0.7);
            padding: 6px;
            border-radius: 12px;
        }

        .aba-btn {
            background: transparent;
            color: var(--branco);
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.84rem;
            font-weight: 700;
            cursor: pointer;
        }

        .aba-btn.ativa { background: var(--dourado); color: var(--azul-escuro); }

        .painel-utilizador { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .status-tempo-real {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(25, 135, 84, 0.22);
            border: 1px solid rgba(110, 231, 183, 0.45);
            color: #A7F3D0;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
        }

        .ponto-vivo {
            width: 8px;
            height: 8px;
            background: #34D399;
            border-radius: 50%;
            animation: pulsar 1.6s infinite;
        }

        @keyframes pulsar {
            0% { transform: scale(0.95); opacity: 1; }
            50% { transform: scale(1.35); opacity: 0.5; }
            100% { transform: scale(0.95); opacity: 1; }
        }

        .perfil-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--azul-escuro);
            padding: 6px 12px;
            border-radius: 999px;
        }

        .perfil-chip img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--dourado);
        }

        .perfil-info strong { display: block; font-size: 0.8rem; }
        .perfil-info span { display: block; font-size: 0.68rem; color: var(--dourado); text-transform: uppercase; font-weight: 700; }

        /* CONTEÚDO */
        .container { max-width: 1280px; width: 100%; margin: 24px auto; padding: 0 20px; flex: 1; }

        .banner-destaque {
            background: linear-gradient(120deg, var(--azul-principal), var(--azul-escuro));
            color: var(--branco);
            padding: 24px 26px;
            border-radius: 18px;
            border-bottom: 5px solid var(--dourado);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 22px;
            box-shadow: var(--sombra);
        }

        .etiqueta-banner {
            display: inline-block;
            background: var(--dourado);
            color: var(--azul-escuro);
            font-size: 0.72rem;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 999px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .banner-destaque h2 { font-size: 1.55rem; margin-bottom: 6px; }
        .banner-destaque p { color: #DBEAFE; font-size: 0.9rem; max-width: 640px; }

        .grade-metricas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .cartao-metrica {
            background: var(--branco);
            padding: 18px;
            border-radius: var(--raio);
            box-shadow: var(--sombra);
            border-left: 5px solid var(--azul-principal);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cartao-metrica.dourado { border-left-color: var(--dourado); }
        .cartao-metrica.verde { border-left-color: var(--verde); }
        .cartao-metrica.vermelho { border-left-color: var(--vermelho); }

        .cartao-metrica span { font-size: 0.74rem; font-weight: 700; text-transform: uppercase; color: var(--texto-suave); }
        .cartao-metrica h3 { font-size: 1.8rem; font-weight: 900; margin-top: 4px; color: var(--azul-principal); }
        .cartao-metrica.dourado h3 { color: #B47B00; }
        .cartao-metrica.verde h3 { color: var(--verde); }
        .cartao-metrica.vermelho h3 { color: var(--vermelho); }

        .icone-metrica {
            font-size: 1.5rem;
            background: var(--azul-claro);
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .grade-graficos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }

        .cartao { background: var(--branco); border-radius: var(--raio); box-shadow: var(--sombra); padding: 20px; }
        .cartao-titulo { font-size: 0.92rem; font-weight: 800; text-transform: uppercase; color: var(--azul-principal); margin-bottom: 12px; }
        .caixa-canvas { width: 100%; height: 220px; display: flex; align-items: center; justify-content: center; }

        .caixa-tabela { background: var(--branco); border-radius: var(--raio); box-shadow: var(--sombra); overflow: hidden; }
        .topo-tabela {
            padding: 16px 20px;
            background: #F8FAFC;
            border-bottom: 1px solid var(--cinza-borda);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .acoes-tabela { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .tabela-responsiva { width: 100%; overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: #F1F5F9; color: var(--texto-suave); font-size: 0.73rem; text-transform: uppercase; padding: 12px 14px; border-bottom: 1px solid var(--cinza-borda); }
        td { padding: 12px 14px; border-bottom: 1px solid #EEF2F6; font-size: 0.86rem; vertical-align: middle; }
        tr:hover td { background: #F9FBFF; }

        .foto-crianca-mini {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 1.5px solid var(--cinza-borda);
        }

        .selo { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.73rem; font-weight: 700; }
        .selo-normal { background: #DBEAFE; color: #1E40AF; }
        .selo-urgente { background: #FFEDD5; color: #9A3412; }
        .selo-alta { background: #FEE2E2; color: #991B1B; }
        .selo-ativo { background: #DCFCE7; color: #166534; }
        .selo-bloqueado { background: #FEE2E2; color: #991B1B; }

        .link-acao { background: none; border: none; font-size: 0.8rem; font-weight: 700; cursor: pointer; margin: 0 3px; text-decoration: underline; }
        .cor-editar { color: var(--azul-principal); }
        .cor-imprimir { color: var(--verde); }
        .cor-excluir { color: var(--vermelho); }

        .barra-filtro-membros {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--cinza-borda);
            width: 100%;
        }

        .grade-membros { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; margin-top: 20px; }
        .cartao-membro { background: var(--branco); border-radius: var(--raio); box-shadow: var(--sombra); padding: 20px; border-top: 4px solid var(--azul-principal); }
        .topo-membro { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
        .topo-membro img { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid var(--azul-principal); }
        .dados-bi { border-top: 1px solid var(--cinza-borda); padding-top: 12px; font-size: 0.82rem; color: var(--texto-suave); line-height: 1.65; }
        .rodape-membro { margin-top: 12px; padding-top: 10px; border-top: 1px solid #EEF2F6; display: flex; justify-content: flex-end; gap: 8px; }

        /* MODAIS */
        .modal-fundo {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 200;
        }
        .modal-caixa {
            background: var(--branco);
            width: 100%;
            max-width: 680px;
            max-height: 92vh;
            overflow-y: auto;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.25);
        }
        .modal-caixa.pequena { max-width: 440px; }

        .modal-topo { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--cinza-borda); padding-bottom: 12px; margin-bottom: 16px; }
        .modal-topo h3 { color: var(--azul-principal); font-size: 1.12rem; }
        .btn-fechar { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--texto-suave); }

        .grade-form-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
        .grade-form-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; }

        .caixa-apoios {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            background: #F8FAFC;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid var(--cinza-borda);
            font-size: 0.84rem;
        }

        .modal-rodape { display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid var(--cinza-borda); padding-top: 14px; margin-top: 16px; }

        .toast {
            position: fixed;
            bottom: 22px;
            right: 22px;
            background: var(--azul-escuro);
            color: var(--branco);
            border-left: 5px solid var(--dourado);
            padding: 14px 18px;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
            font-size: 0.86rem;
            font-weight: 600;
            z-index: 300;
        }

        /* ÁREA DE IMPRESSÃO - METADE DE UMA FOLHA A4 (148.5mm de altura) */
        #areaImpressao { display: none; }

        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm;
            }
            body * { visibility: hidden; }
            #areaImpressao, #areaImpressao * { visibility: visible; }
            #areaImpressao {
                display: block !important;
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 140mm;
            }
            .ficha-meia-a4 {
                width: 100%;
                height: 140mm;
                max-height: 140mm;
                border: 2px solid var(--azul-principal);
                border-radius: 10px;
                padding: 14px 18px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow: hidden;
                page-break-inside: avoid;
                break-inside: avoid;
            }
            .cabecalho-meia-a4 {
                text-align: center;
                border-bottom: 2px solid var(--dourado);
                padding-bottom: 8px;
                margin-bottom: 10px;
            }
            .cabecalho-meia-a4 h1 {
                color: var(--azul-principal);
                font-size: 1.2rem;
                font-weight: 900;
            }
            .cabecalho-meia-a4 p {
                font-size: 0.72rem;
                color: var(--texto-suave);
            }
            .corpo-meia-a4 {
                display: flex;
                gap: 16px;
                align-items: flex-start;
                flex: 1;
                font-size: 0.82rem;
                line-height: 1.45;
            }
            .foto-meia-a4 {
                width: 82px;
                height: 96px;
                object-fit: cover;
                border-radius: 8px;
                border: 1.5px solid var(--azul-principal);
                flex-shrink: 0;
            }
            .campos-meia-a4 {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 5px 14px;
                flex: 1;
            }
            .campo-inteiro {
                grid-column: 1 / -1;
            }
            .rodape-meia-a4 {
                border-top: 1px dashed #9CA3AF;
                padding-top: 8px;
                margin-top: 8px;
                display: flex;
                justify-content: space-between;
                font-size: 0.72rem;
                color: var(--texto-suave);
            }
        }
    </style>
</head>
<body>

    <!-- TELA DE LOGIN EXCLUSIVA -->
    <section id="telaLogin" class="tela-login">
        <div class="cartao-login">
            <div class="logo-login">
                <svg viewBox="0 0 200 200" width="100%" height="100%">
                    <polygon points="100,15 15,65 185,65" fill="#1B3B8B"/>
                    <polygon points="100,20 25,60 175,60" fill="#F5B014"/>
                    <path d="M60,75 C60,65 140,65 140,75 C140,95 155,115 140,135 C130,148 120,155 120,165 L80,165 C80,155 70,148 60,135 C45,115 60,95 60,75 Z" fill="#F5B014" stroke="#1B3B8B" stroke-width="6"/>
                    <rect x="85" y="165" width="30" height="10" rx="3" fill="#1B3B8B"/>
                </svg>
            </div>
            <h1 class="titulo-login">LUZ DI TABANCA</h1>
            <p class="subtitulo-login">Sistema de Apoio às Crianças com Deficiência</p>

            <form id="formLogin">
                <div class="grupo-campo">
                    <label for="loginEmail">E-mail</label>
                    <input type="email" id="loginEmail" class="controle" required>
                </div>
                <div class="grupo-campo">
                    <label for="loginSenha">Palavra-passe</label>
                    <input type="password" id="loginSenha" class="controle" required>
                </div>
                <button type="submit" class="btn btn-primario btn-bloco">Entrar no Sistema</button>
            </form>

            <div id="erroLogin" class="alerta-erro oculto"></div>
        </div>
    </section>

    <!-- APLICAÇÃO PRINCIPAL -->
    <div id="appPrincipal" class="oculto">
        <header class="cabecalho">
            <div class="cabecalho-conteudo">
                <div class="marca">
                    <div class="marca-icone">
                        <svg viewBox="0 0 200 200" width="100%" height="100%">
                            <polygon points="100,15 15,65 185,65" fill="#1B3B8B"/>
                            <polygon points="100,20 25,60 175,60" fill="#F5B014"/>
                            <path d="M60,75 C60,65 140,65 140,75 C140,95 155,115 140,135 C130,148 120,155 120,165 L80,165 C80,155 70,148 60,135 C45,115 60,95 60,75 Z" fill="#F5B014" stroke="#1B3B8B" stroke-width="6"/>
                            <rect x="85" y="165" width="30" height="10" rx="3" fill="#1B3B8B"/>
                        </svg>
                    </div>
                    <div>
                        <h1>LUZ DI TABANCA</h1>
                        <p>Apoio às Crianças com Deficiência • Guiné-Bissau</p>
                    </div>
                </div>

                <nav class="navegacao">
                    <button id="btnAbaDashboard" class="aba-btn ativa" onclick="mudarAba('dashboard')">Dashboard</button>
                    <button id="btnAbaMembros" class="aba-btn" onclick="mudarAba('membros')">Cadastrar os membros</button>
                    <button id="btnAbaUtilizadores" class="aba-btn" onclick="mudarAba('utilizadores')">Utilizadores</button>
                </nav>

                <div class="painel-utilizador">
                    <div class="status-tempo-real">
                        <span class="ponto-vivo"></span>
                        <span id="textoSincronizacao">Tempo Real • --:--:--</span>
                    </div>

                    <div class="perfil-chip">
                        <img id="avatarCabecalho" src="" alt="Perfil">
                        <div class="perfil-info">
                            <strong id="nomeCabecalho">Utilizador</strong>
                            <span id="funcaoCabecalho">Operador</span>
                        </div>
                        <button class="btn btn-vermelho" style="padding:6px 10px;font-size:0.75rem;" onclick="terminarSessao()">Sair</button>
                    </div>
                </div>
            </div>
        </header>

        <main class="container">
            <!-- ABA 1: REGISTO E LISTA DE CRIANÇAS -->
            <section id="abaDashboard">
                <div class="banner-destaque">
                    <div>
                        <span class="etiqueta-banner" id="etiquetaPerfilBanner">Painel de Registo</span>
                        <h2 id="tituloPainelPrincipal">Centro de Apoio Luz Di Tabanca</h2>
                        <p id="descricaoPainelPrincipal">Registo e acompanhamento de crianças com deficiência em tempo real.</p>
                    </div>
                    <button class="btn btn-dourado" onclick="abrirModalCrianca()">+ Registar Nova Criança</button>
                </div>

                <div id="blocoEstatisticasAdmin">
                    <div class="grade-metricas">
                        <div class="cartao-metrica">
                            <div><span>Total Registados</span><h3 id="statTotal">0</h3></div>
                            <div class="icone-metrica">👥</div>
                        </div>
                        <div class="cartao-metrica dourado">
                            <div><span>Apoio Escolar</span><h3 id="statEscolar">0</h3></div>
                            <div class="icone-metrica">📚</div>
                        </div>
                        <div class="cartao-metrica verde">
                            <div><span>Apoio Saúde</span><h3 id="statSaude">0</h3></div>
                            <div class="icone-metrica">🏥</div>
                        </div>
                        <div class="cartao-metrica vermelho">
                            <div><span>Prioridade Alta / Urgente</span><h3 id="statPrioridade">0</h3></div>
                            <div class="icone-metrica">🚨</div>
                        </div>
                    </div>

                    <div class="grade-graficos">
                        <div class="cartao">
                            <h3 class="cartao-titulo">Distribuição por Tipo de Deficiência</h3>
                            <div class="caixa-canvas"><canvas id="canvasDeficiencia" width="420" height="220"></canvas></div>
                        </div>
                        <div class="cartao">
                            <h3 class="cartao-titulo">Necessidades de Apoio</h3>
                            <div class="caixa-canvas"><canvas id="canvasApoios" width="420" height="220"></canvas></div>
                        </div>
                    </div>
                </div>

                <div class="caixa-tabela">
                    <div class="topo-tabela">
                        <h3 class="cartao-titulo" id="tituloListaCriancas" style="margin:0;">📋 Lista de Crianças Cadastradas</h3>
                        <div class="acoes-tabela">
                            <input type="text" id="campoPesquisa" class="controle" style="width:240px;" placeholder="Pesquisar..." oninput="filtrarCriancas()">
                            <button id="btnExportarCsv" class="btn btn-verde" onclick="exportarCSV()">Exportar CSV</button>
                        </div>
                    </div>
                    <div class="tabela-responsiva">
                        <table>
                            <thead>
                                <tr>
                                    <th>Foto</th>
                                    <th>Criança / Idade</th>
                                    <th>Encarregado & Contacto</th>
                                    <th>Deficiência</th>
                                    <th>Apoios</th>
                                    <th>Prioridade</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="tabelaCriancas"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ABA 2: CADASTRAR OS MEMBROS + FILTRO (APENAS ADMINISTRADOR) -->
            <section id="abaMembros" class="oculto">
                <div class="cartao">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
                        <div>
                            <h3 class="cartao-titulo" style="margin-bottom:4px;">Cadastrar os membros</h3>
                            <p style="font-size:0.84rem;color:var(--texto-suave);">Registo oficial conforme o Bilhete de Identidade da Guiné-Bissau.</p>
                        </div>
                        <button class="btn btn-primario" onclick="abrirModalMembro()">+ Cadastrar Novo Membro</button>
                    </div>

                    <div class="barra-filtro-membros">
                        <input type="text" id="filtroMembroTexto" class="controle" style="flex:1;min-width:220px;" placeholder="Filtrar por nome, nº do B.I., função ou morada..." oninput="filtrarMembros()">
                        <select id="filtroMembroFuncao" class="controle" style="width:210px;" onchange="filtrarMembros()">
                            <option value="">Todas as funções</option>
                        </select>
                        <button type="button" class="btn btn-secundario" onclick="limparFiltroMembros()">Limpar</button>
                    </div>
                </div>
                <div id="gradeMembros" class="grade-membros"></div>
            </section>

            <!-- ABA 3: UTILIZADORES (APENAS ADMINISTRADOR) -->
            <section id="abaUtilizadores" class="oculto">
                <div class="cartao" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
                    <div>
                        <h3 class="cartao-titulo" style="margin-bottom:4px;">Gestão de Utilizadores</h3>
                        <p style="font-size:0.84rem;color:var(--texto-suave);">Criar, atualizar dados, bloquear ou eliminar contas de utilizadores.</p>
                    </div>
                    <button class="btn btn-primario" onclick="abrirModalCriarUtilizador()">+ Criar Novo Utilizador</button>
                </div>
                <div class="caixa-tabela">
                    <div class="tabela-responsiva">
                        <table>
                            <thead>
                                <tr>
                                    <th>Utilizador</th>
                                    <th>E-mail</th>
                                    <th>Função</th>
                                    <th>Estado</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="tabelaUtilizadores"></tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- MODAL CRIANÇA -->
    <div id="modalCrianca" class="modal-fundo oculto">
        <div class="modal-caixa">
            <div class="modal-topo">
                <h3 id="tituloModalCrianca">Registar Nova Criança</h3>
                <button class="btn-fechar" onclick="fecharModalCrianca()">&times;</button>
            </div>
            <form id="formCrianca" onsubmit="guardarCrianca(event)">
                <input type="hidden" id="criancaId">
                <div class="grade-form-2">
                    <div class="grupo-campo">
                        <label>Nome Completo</label>
                        <input type="text" id="cNome" class="controle" required>
                    </div>
                    <div class="grupo-campo">
                        <label>Idade (anos)</label>
                        <input type="number" id="cIdade" class="controle" min="0" max="18" required>
                    </div>
                </div>
                <div class="grade-form-3">
                    <div class="grupo-campo">
                        <label>Encarregado</label>
                        <input type="text" id="cEncarregado" class="controle" required>
                    </div>
                    <div class="grupo-campo">
                        <label>Relação</label>
                        <select id="cRelacao" class="controle">
                            <option value="Mãe">Mãe</option>
                            <option value="Pai">Pai</option>
                            <option value="Avó/Avô">Avó/Avô</option>
                            <option value="Tutor">Tutor</option>
                        </select>
                    </div>
                    <div class="grupo-campo">
                        <label>Contacto Telefónico</label>
                        <input type="text" id="cContacto" class="controle" required>
                    </div>
                </div>
                <div class="grade-form-2">
                    <div class="grupo-campo">
                        <label>Tipo de Deficiência</label>
                        <select id="cDeficiencia" class="controle">
                            <option value="Motora">Motora</option>
                            <option value="Visual">Visual</option>
                            <option value="Auditiva">Auditiva</option>
                            <option value="Intelectual">Intelectual</option>
                            <option value="Autismo">Autismo (TEA)</option>
                            <option value="Múltipla">Múltipla</option>
                        </select>
                    </div>
                    <div class="grupo-campo">
                        <label>Prioridade</label>
                        <select id="cPrioridade" class="controle">
                            <option value="Normal">Normal</option>
                            <option value="Urgente">Urgente</option>
                            <option value="Alta Prioridade">Alta Prioridade</option>
                        </select>
                    </div>
                </div>
                <div class="grupo-campo">
                    <label>Foto da Criança</label>
                    <input type="file" id="cFoto" class="controle" accept="image/*">
                </div>
                <div class="grupo-campo">
                    <label>Apoios Necessários</label>
                    <div class="caixa-apoios">
                        <label><input type="checkbox" name="apoio" value="Apoio Escolar"> Apoio Escolar</label>
                        <label><input type="checkbox" name="apoio" value="Material Escolar"> Material Escolar</label>
                        <label><input type="checkbox" name="apoio" value="Apoio Médico"> Apoio Médico</label>
                        <label><input type="checkbox" name="apoio" value="Fisioterapia"> Fisioterapia</label>
                        <label><input type="checkbox" name="apoio" value="Cadeira de Rodas"> Cadeira de Rodas</label>
                    </div>
                </div>
                <div class="grupo-campo">
                    <label>Observações</label>
                    <textarea id="cObservacoes" rows="2" class="controle"></textarea>
                </div>
                <div class="modal-rodape">
                    <button type="button" class="btn btn-secundario" onclick="fecharModalCrianca()">Cancelar</button>
                    <button type="submit" class="btn btn-primario">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL MEMBRO (B.I.) -->
    <div id="modalMembro" class="modal-fundo oculto">
        <div class="modal-caixa">
            <div class="modal-topo">
                <h3>Cadastrar Novo Membro (B.I.)</h3>
                <button class="btn-fechar" onclick="fecharModalMembro()">&times;</button>
            </div>
            <form id="formMembro" onsubmit="guardarMembro(event)">
                <div class="grade-form-2">
                    <div class="grupo-campo">
                        <label>Nome Completo</label>
                        <input type="text" id="mNome" class="controle" required>
                    </div>
                    <div class="grupo-campo">
                        <label>Nº do B.I.</label>
                        <input type="text" id="mNumeroBi" class="controle" required>
                    </div>
                </div>
                <div class="grade-form-3">
                    <div class="grupo-campo">
                        <label>Data de Nascimento</label>
                        <input type="date" id="mNascimento" class="controle" required>
                    </div>
                    <div class="grupo-campo">
                        <label>Data de Emissão</label>
                        <input type="date" id="mEmissao" class="controle" required>
                    </div>
                    <div class="grupo-campo">
                        <label>Local de Emissão</label>
                        <input type="text" id="mLocalEmissao" class="controle" value="Bissau" required>
                    </div>
                </div>
                <div class="grade-form-2">
                    <div class="grupo-campo">
                        <label>Filiação (Pai e Mãe)</label>
                        <input type="text" id="mFiliacao" class="controle" required>
                    </div>
                    <div class="grupo-campo">
                        <label>Morada / Bairro</label>
                        <input type="text" id="mMorada" class="controle" required>
                    </div>
                </div>
                <div class="grade-form-2">
                    <div class="grupo-campo">
                        <label>Função no Projeto</label>
                        <input type="text" id="mFuncao" class="controle" required>
                    </div>
                    <div class="grupo-campo">
                        <label>Fotografia</label>
                        <input type="file" id="mFoto" class="controle" accept="image/*">
                    </div>
                </div>
                <div class="modal-rodape">
                    <button type="button" class="btn btn-secundario" onclick="fecharModalMembro()">Cancelar</button>
                    <button type="submit" class="btn btn-primario">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL CRIAR / ATUALIZAR UTILIZADOR -->
    <div id="modalUtilizador" class="modal-fundo oculto">
        <div class="modal-caixa pequena">
            <div class="modal-topo">
                <h3 id="tituloModalUtilizador">Criar Novo Utilizador</h3>
                <button class="btn-fechar" onclick="fecharModalUtilizador()">&times;</button>
            </div>
            <form id="formUtilizador" onsubmit="guardarUtilizador(event)">
                <input type="hidden" id="uId">
                <div class="grupo-campo">
                    <label>Nome</label>
                    <input type="text" id="uNome" class="controle" required>
                </div>
                <div class="grupo-campo">
                    <label>E-mail</label>
                    <input type="email" id="uEmail" class="controle" required>
                </div>
                <div class="grupo-campo">
                    <label id="labelUSenha">Palavra-passe</label>
                    <input type="password" id="uSenha" class="controle">
                </div>
                <div class="grupo-campo">
                    <label>Função</label>
                    <select id="uFuncao" class="controle">
                        <option value="Operador">Operador</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                </div>
                <div class="grupo-campo">
                    <label>Foto de Perfil</label>
                    <input type="file" id="uAvatar" class="controle" accept="image/*">
                </div>
                <div class="modal-rodape">
                    <button type="button" class="btn btn-secundario" onclick="fecharModalUtilizador()">Cancelar</button>
                    <button type="submit" id="btnGuardarUtilizador" class="btn btn-primario">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ÁREA DE IMPRESSÃO - METADE DE UMA FOLHA A4 -->
    <div id="areaImpressao">
        <div class="ficha-meia-a4">
            <div class="cabecalho-meia-a4">
                <h1>LUZ DI TABANCA</h1>
                <p id="subtituloImpressao">Projeto de Apoio às Crianças com Deficiência • Guiné-Bissau (1/2 A4)</p>
            </div>
            <div id="conteudoImpressao" class="corpo-meia-a4"></div>
            <div class="rodape-meia-a4">
                <span>Assinatura da Coordenação: _________________________</span>
                <span>Emitido em: <span id="dataImpressao"></span></span>
            </div>
        </div>
    </div>

    <div id="notificacaoToast" class="toast oculto"></div>

    <script>
        const API_URL = "api.php";
        const AVATAR_PADRAO = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120'><rect width='120' height='120' fill='%231B3B8B'/><text x='50%' y='55%' dominant-baseline='middle' text-anchor='middle' fill='%23F5B014' font-family='Arial' font-size='44' font-weight='bold'>LT</text></svg>";

        let utilizadorAtual = null;
        let listaCriancas = [];
        let listaMembros = [];
        let listaUtilizadores = [];
        let assinaturaAnterior = "";
        let temporizadorTempoReal = null;

        function ehAdministrador() {
            return utilizadorAtual && utilizadorAtual.funcao === "Administrador";
        }

        document.getElementById("formLogin").addEventListener("submit", async (e) => {
            e.preventDefault();
            const erroEl = document.getElementById("erroLogin");
            erroEl.classList.add("oculto");
            try {
                const res = await fetch(`${API_URL}?acao=login`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        email: document.getElementById("loginEmail").value.trim(),
                        senha: document.getElementById("loginSenha").value
                    })
                });
                const dados = await res.json();
                if (!res.ok || !dados.sucesso) throw new Error(dados.erro || "Falha no login.");
                iniciarSessao(dados.utilizador);
            } catch (erro) {
                erroEl.textContent = erro.message;
                erroEl.classList.remove("oculto");
            }
        });

        function iniciarSessao(utilizador) {
            utilizadorAtual = utilizador;
            sessionStorage.setItem("luz_sessao", JSON.stringify(utilizador));

            document.getElementById("telaLogin").classList.add("oculto");
            document.getElementById("appPrincipal").classList.remove("oculto");
            document.getElementById("nomeCabecalho").textContent = utilizador.nome;
            document.getElementById("funcaoCabecalho").textContent = utilizador.funcao;
            document.getElementById("avatarCabecalho").src = utilizador.avatar || AVATAR_PADRAO;

            aplicarPermissoesPorFuncao();
            sincronizarDados(true);
            clearInterval(temporizadorTempoReal);
            temporizadorTempoReal = setInterval(() => sincronizarDados(false), 3000);
        }

        function aplicarPermissoesPorFuncao() {
            const admin = ehAdministrador();
            document.getElementById("btnAbaMembros").classList.toggle("oculto", !admin);
            document.getElementById("btnAbaUtilizadores").classList.toggle("oculto", !admin);
            document.getElementById("blocoEstatisticasAdmin").classList.toggle("oculto", !admin);
            document.getElementById("btnExportarCsv").classList.toggle("oculto", !admin);

            if (!admin) {
                mudarAba("dashboard");
                document.getElementById("etiquetaPerfilBanner").textContent = "Painel do Operador";
                document.getElementById("tituloPainelPrincipal").textContent = "Registo de Crianças";
                document.getElementById("descricaoPainelPrincipal").textContent = "Registe novas crianças e consulte apenas a lista das crianças que registou.";
                document.getElementById("tituloListaCriancas").textContent = "📋 Crianças Registadas por Mim";
            } else {
                document.getElementById("etiquetaPerfilBanner").textContent = "Painel do Administrador";
                document.getElementById("tituloPainelPrincipal").textContent = "Centro de Apoio Luz Di Tabanca";
                document.getElementById("descricaoPainelPrincipal").textContent = "Gestão completa, membros, utilizadores e acompanhamento em tempo real.";
                document.getElementById("tituloListaCriancas").textContent = "📋 Lista Geral de Crianças Cadastradas";
            }
        }

        function terminarSessao() {
            sessionStorage.removeItem("luz_sessao");
            clearInterval(temporizadorTempoReal);
            location.reload();
        }

        window.addEventListener("DOMContentLoaded", () => {
            const sessaoSalva = sessionStorage.getItem("luz_sessao");
            if (sessaoSalva) iniciarSessao(JSON.parse(sessaoSalva));
        });

        async function sincronizarDados(primeiraCarga = false) {
            try {
                const res = await fetch(`${API_URL}?acao=sincronizar&_t=${Date.now()}`);
                if (!res.ok) return;
                const dados = await res.json();
                if (!dados.sucesso) return;

                document.getElementById("textoSincronizacao").textContent = `Tempo Real • ${dados.hora_servidor}`;

                const novaAssinatura = JSON.stringify({ c: dados.criancas, m: dados.membros, u: dados.utilizadores });
                if (primeiraCarga || novaAssinatura !== assinaturaAnterior) {
                    const totalAnterior = listaCriancas.length;
                    assinaturaAnterior = novaAssinatura;

                    listaCriancas = dados.criancas;
                    listaMembros = dados.membros;
                    listaUtilizadores = dados.utilizadores;

                    if (!primeiraCarga && listaCriancas.length > totalAnterior) {
                        const maisRecente = listaCriancas[0];
                        mostrarNotificacao(`Novo registo em tempo real: ${maisRecente.nome} (${maisRecente.criado_por})`);
                    }

                    filtrarCriancas();
                    if (ehAdministrador()) {
                        atualizarMetricasEGraficos(listaCriancas);
                        atualizarOpcoesFiltroFuncoes(listaMembros);
                        filtrarMembros();
                        renderizarUtilizadores(listaUtilizadores);
                    }
                }
            } catch (erro) {
                document.getElementById("textoSincronizacao").textContent = "A reconectar...";
            }
        }

        function mostrarNotificacao(mensagem) {
            const toast = document.getElementById("notificacaoToast");
            toast.textContent = mensagem;
            toast.classList.remove("oculto");
            setTimeout(() => toast.classList.add("oculto"), 4500);
        }

        function mudarAba(aba) {
            if ((aba === "membros" || aba === "utilizadores") && !ehAdministrador()) {
                aba = "dashboard";
            }
            const mapa = {
                dashboard: ["abaDashboard", "btnAbaDashboard"],
                membros: ["abaMembros", "btnAbaMembros"],
                utilizadores: ["abaUtilizadores", "btnAbaUtilizadores"]
            };
            Object.keys(mapa).forEach((chave) => {
                document.getElementById(mapa[chave][0]).classList.add("oculto");
                document.getElementById(mapa[chave][1]).classList.remove("ativa");
            });
            document.getElementById(mapa[aba][0]).classList.remove("oculto");
            document.getElementById(mapa[aba][1]).classList.add("ativa");
        }

        // CRIANÇAS
        function criancasVisiveisParaUtilizador() {
            if (ehAdministrador()) return listaCriancas;
            return listaCriancas.filter((c) =>
                (c.criado_email && c.criado_email === utilizadorAtual.email) ||
                c.criado_por === utilizadorAtual.nome
            );
        }

        function abrirModalCrianca(id = null) {
            document.getElementById("modalCrianca").classList.remove("oculto");
            document.getElementById("cFoto").value = "";

            if (id) {
                const c = listaCriancas.find((item) => Number(item.id) === Number(id));
                if (!c) return;
                document.getElementById("tituloModalCrianca").textContent = "Editar Criança";
                document.getElementById("criancaId").value = c.id;
                document.getElementById("cNome").value = c.nome;
                document.getElementById("cIdade").value = c.idade;
                document.getElementById("cEncarregado").value = c.encarregado;
                document.getElementById("cRelacao").value = c.relacao;
                document.getElementById("cContacto").value = c.contacto;
                document.getElementById("cDeficiencia").value = c.deficiencia;
                document.getElementById("cPrioridade").value = c.prioridade;
                document.getElementById("cObservacoes").value = c.observacoes || "";
                document.querySelectorAll('input[name="apoio"]').forEach((cb) => {
                    cb.checked = Array.isArray(c.apoios) && c.apoios.includes(cb.value);
                });
            } else {
                document.getElementById("tituloModalCrianca").textContent = "Registar Nova Criança";
                document.getElementById("formCrianca").reset();
                document.getElementById("criancaId").value = "";
            }
        }

        function fecharModalCrianca() {
            document.getElementById("modalCrianca").classList.add("oculto");
        }

        async function guardarCrianca(e) {
            e.preventDefault();
            const ficheiroFoto = document.getElementById("cFoto").files[0];
            const fotoBase64 = ficheiroFoto ? await converterParaBase64(ficheiroFoto) : null;
            const apoiosSelecionados = Array.from(document.querySelectorAll('input[name="apoio"]:checked')).map((el) => el.value);

            const payload = {
                id: document.getElementById("criancaId").value || null,
                nome: document.getElementById("cNome").value,
                idade: document.getElementById("cIdade").value,
                encarregado: document.getElementById("cEncarregado").value,
                relacao: document.getElementById("cRelacao").value,
                contacto: document.getElementById("cContacto").value,
                deficiencia: document.getElementById("cDeficiencia").value,
                prioridade: document.getElementById("cPrioridade").value,
                apoios: apoiosSelecionados,
                observacoes: document.getElementById("cObservacoes").value,
                foto: fotoBase64,
                criado_por: utilizadorAtual ? utilizadorAtual.nome : "Utilizador",
                criado_email: utilizadorAtual ? utilizadorAtual.email : ""
            };

            const res = await fetch(`${API_URL}?acao=guardar_crianca`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });

            if (res.ok) {
                fecharModalCrianca();
                await sincronizarDados(true);
            }
        }

        async function eliminarCrianca(id) {
            if (!confirm("Eliminar este registo?")) return;
            await fetch(`${API_URL}?acao=eliminar_crianca`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id })
            });
            await sincronizarDados(true);
        }

        function filtrarCriancas() {
            const termo = document.getElementById("campoPesquisa").value.toLowerCase().trim();
            const base = criancasVisiveisParaUtilizador();
            const filtradas = base.filter((c) =>
                c.nome.toLowerCase().includes(termo) ||
                c.encarregado.toLowerCase().includes(termo) ||
                c.deficiencia.toLowerCase().includes(termo)
            );
            renderizarCriancas(filtradas);
        }

        function renderizarCriancas(dados) {
            const tbody = document.getElementById("tabelaCriancas");
            if (dados.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:#6B7280;padding:24px;">Nenhuma criança registada.</td></tr>`;
                return;
            }

            const admin = ehAdministrador();
            tbody.innerHTML = dados.map((c) => {
                const classeSelo = c.prioridade === "Alta Prioridade" ? "selo-alta" : (c.prioridade === "Urgente" ? "selo-urgente" : "selo-normal");
                const apoiosTexto = Array.isArray(c.apoios) && c.apoios.length ? c.apoios.join(", ") : "—";
                const fotoSrc = c.foto || AVATAR_PADRAO;

                const botoesAcao = admin
                    ? `<button class="link-acao cor-editar" onclick="abrirModalCrianca(${c.id})">Editar</button>
                       <button class="link-acao cor-imprimir" onclick="imprimirCriancaMeiaA4(${c.id})">Imprimir</button>
                       <button class="link-acao cor-excluir" onclick="eliminarCrianca(${c.id})">Excluir</button>`
                    : `<button class="link-acao cor-editar" onclick="abrirModalCrianca(${c.id})">Editar</button>
                       <button class="link-acao cor-imprimir" onclick="imprimirCriancaMeiaA4(${c.id})">Imprimir</button>`;

                return `
                    <tr>
                        <td><img src="${fotoSrc}" alt="${escaparHtml(c.nome)}" class="foto-crianca-mini"></td>
                        <td>
                            <strong>${escaparHtml(c.nome)}</strong><br>
                            <small style="color:#6B7280;">${c.idade} anos • por ${escaparHtml(c.criado_por)}</small>
                        </td>
                        <td>
                            <strong>${escaparHtml(c.encarregado)}</strong> (${escaparHtml(c.relacao)})<br>
                            <small style="color:#1B3B8B;font-weight:600;">${escaparHtml(c.contacto)}</small>
                        </td>
                        <td><strong>${escaparHtml(c.deficiencia)}</strong></td>
                        <td><small>${escaparHtml(apoiosTexto)}</small></td>
                        <td><span class="selo ${classeSelo}">${escaparHtml(c.prioridade)}</span></td>
                        <td>${botoesAcao}</td>
                    </tr>
                `;
            }).join("");
        }

        function atualizarMetricasEGraficos(dados) {
            document.getElementById("statTotal").textContent = dados.length;
            document.getElementById("statEscolar").textContent = dados.filter((c) => (c.apoios || []).includes("Apoio Escolar")).length;
            document.getElementById("statSaude").textContent = dados.filter((c) => (c.apoios || []).includes("Apoio Médico")).length;
            document.getElementById("statPrioridade").textContent = dados.filter((c) => c.prioridade === "Alta Prioridade" || c.prioridade === "Urgente").length;
            desenharGraficoDeficiencia(dados);
            desenharGraficoApoios(dados);
        }

        function desenharGraficoDeficiencia(dados) {
            const canvas = document.getElementById("canvasDeficiencia");
            const ctx = canvas.getContext("2d");
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const contagem = {};
            dados.forEach((c) => { contagem[c.deficiencia] = (contagem[c.deficiencia] || 0) + 1; });
            const chaves = Object.keys(contagem);
            const cores = ["#1B3B8B", "#F5B014", "#198754", "#DC3545", "#0DCAF0", "#6F42C1"];

            if (chaves.length === 0) {
                ctx.fillStyle = "#6B7280";
                ctx.font = "14px sans-serif";
                ctx.fillText("Sem dados registados ainda", 125, 110);
                return;
            }

            const total = dados.length;
            let anguloInicial = -Math.PI / 2;
            const cx = 110, cy = 110, raio = 78;

            chaves.forEach((chave, i) => {
                const fatia = (contagem[chave] / total) * Math.PI * 2;
                ctx.beginPath();
                ctx.moveTo(cx, cy);
                ctx.arc(cx, cy, raio, anguloInicial, anguloInicial + fatia);
                ctx.closePath();
                ctx.fillStyle = cores[i % cores.length];
                ctx.fill();
                anguloInicial += fatia;

                const ly = 35 + i * 28;
                ctx.fillStyle = cores[i % cores.length];
                ctx.fillRect(225, ly - 10, 14, 14);
                ctx.fillStyle = "#1F2937";
                ctx.font = "bold 12px sans-serif";
                ctx.fillText(`${chave}: ${contagem[chave]}`, 246, ly + 1);
            });
        }

        function desenharGraficoApoios(dados) {
            const canvas = document.getElementById("canvasApoios");
            const ctx = canvas.getContext("2d");
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const categorias = ["Apoio Escolar", "Material Escolar", "Apoio Médico", "Fisioterapia", "Cadeira de Rodas"];
            const valores = categorias.map((cat) => dados.filter((c) => (c.apoios || []).includes(cat)).length);
            const maximo = Math.max(...valores, 1);

            categorias.forEach((cat, i) => {
                const y = 20 + i * 38;
                const larguraBarra = (valores[i] / maximo) * 200;

                ctx.fillStyle = "#374151";
                ctx.font = "bold 12px sans-serif";
                ctx.fillText(cat, 10, y + 15);

                ctx.fillStyle = "#E5E7EB";
                ctx.fillRect(145, y + 2, 200, 18);

                ctx.fillStyle = i % 2 === 0 ? "#1B3B8B" : "#F5B014";
                ctx.fillRect(145, y + 2, larguraBarra, 18);

                ctx.fillStyle = "#111827";
                ctx.fillText(String(valores[i]), 355, y + 15);
            });
        }

        function imprimirCriancaMeiaA4(id) {
            const c = listaCriancas.find((item) => Number(item.id) === Number(id));
            if (!c) return;
            document.getElementById("subtituloImpressao").textContent = "Ficha de Registo de Criança • Metade de Folha A4";
            document.getElementById("conteudoImpressao").innerHTML = `
                <img src="${c.foto || AVATAR_PADRAO}" alt="${escaparHtml(c.nome)}" class="foto-meia-a4">
                <div class="campos-meia-a4">
                    <div><strong>Nome:</strong> ${escaparHtml(c.nome)}</div>
                    <div><strong>Idade:</strong> ${c.idade} anos</div>
                    <div><strong>Encarregado:</strong> ${escaparHtml(c.encarregado)} (${escaparHtml(c.relacao)})</div>
                    <div><strong>Contacto:</strong> ${escaparHtml(c.contacto)}</div>
                    <div><strong>Deficiência:</strong> ${escaparHtml(c.deficiencia)}</div>
                    <div><strong>Prioridade:</strong> ${escaparHtml(c.prioridade)}</div>
                    <div class="campo-inteiro"><strong>Apoios:</strong> ${escaparHtml((c.apoios || []).join(", ") || "Nenhum")}</div>
                    <div class="campo-inteiro"><strong>Observações:</strong> ${escaparHtml(c.observacoes || "Sem observações")}</div>
                </div>
            `;
            document.getElementById("dataImpressao").textContent = new Date().toLocaleDateString("pt-PT");
            window.print();
        }

        function imprimirMembroMeiaA4(id) {
            const m = listaMembros.find((item) => Number(item.id) === Number(id));
            if (!m) return;
            document.getElementById("subtituloImpressao").textContent = "Ficha de Membro (B.I.) • Metade de Folha A4";
            document.getElementById("conteudoImpressao").innerHTML = `
                <img src="${m.foto || AVATAR_PADRAO}" alt="${escaparHtml(m.nome)}" class="foto-meia-a4">
                <div class="campos-meia-a4">
                    <div><strong>Nome:</strong> ${escaparHtml(m.nome)}</div>
                    <div><strong>Nº do B.I.:</strong> ${escaparHtml(m.numero_bi)}</div>
                    <div><strong>Função:</strong> ${escaparHtml(m.funcao)}</div>
                    <div><strong>Nascimento:</strong> ${escaparHtml(m.data_nascimento)}</div>
                    <div><strong>Emissão:</strong> ${escaparHtml(m.data_emissao)} (${escaparHtml(m.local_emissao)})</div>
                    <div><strong>Morada:</strong> ${escaparHtml(m.morada)}</div>
                    <div class="campo-inteiro"><strong>Filiação:</strong> ${escaparHtml(m.filiacao)}</div>
                </div>
            `;
            document.getElementById("dataImpressao").textContent = new Date().toLocaleDateString("pt-PT");
            window.print();
        }

        function exportarCSV() {
            if (!ehAdministrador()) return;
            let csv = "\uFEFFNome;Idade;Encarregado;Relacao;Contacto;Deficiencia;Prioridade;Apoios;RegistadoPor\n";
            listaCriancas.forEach((c) => {
                csv += `"${c.nome}";${c.idade};"${c.encarregado}";"${c.relacao}";"${c.contacto}";"${c.deficiencia}";"${c.prioridade}";"${(c.apoios || []).join(", ")}";"${c.criado_por}"\n`;
            });
            const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = "luz_di_tabanca_criancas.csv";
            link.click();
        }

        // MEMBROS + FILTRO
        function abrirModalMembro() {
            if (!ehAdministrador()) return;
            document.getElementById("modalMembro").classList.remove("oculto");
        }
        function fecharModalMembro() { document.getElementById("modalMembro").classList.add("oculto"); }

        function atualizarOpcoesFiltroFuncoes(dados) {
            const select = document.getElementById("filtroMembroFuncao");
            const valorAtual = select.value;
            const funcoesUnicas = [...new Set(dados.map((m) => (m.funcao || "").trim()).filter(Boolean))].sort();
            select.innerHTML = `<option value="">Todas as funções</option>` +
                funcoesUnicas.map((f) => `<option value="${escaparHtml(f)}">${escaparHtml(f)}</option>`).join("");
            if (funcoesUnicas.includes(valorAtual)) {
                select.value = valorAtual;
            }
        }

        function filtrarMembros() {
            const texto = document.getElementById("filtroMembroTexto").value.toLowerCase().trim();
            const funcaoSelecionada = document.getElementById("filtroMembroFuncao").value;

            const filtrados = listaMembros.filter((m) => {
                const correspondeFuncao = !funcaoSelecionada || m.funcao === funcaoSelecionada;
                const correspondeTexto = !texto ||
                    (m.nome || "").toLowerCase().includes(texto) ||
                    (m.numero_bi || "").toLowerCase().includes(texto) ||
                    (m.funcao || "").toLowerCase().includes(texto) ||
                    (m.morada || "").toLowerCase().includes(texto);
                return correspondeFuncao && correspondeTexto;
            });

            renderizarMembros(filtrados);
        }

        function limparFiltroMembros() {
            document.getElementById("filtroMembroTexto").value = "";
            document.getElementById("filtroMembroFuncao").value = "";
            filtrarMembros();
        }

        async function guardarMembro(e) {
            e.preventDefault();
            if (!ehAdministrador()) return;
            const ficheiro = document.getElementById("mFoto").files[0];
            const fotoBase64 = ficheiro ? await converterParaBase64(ficheiro) : null;

            const res = await fetch(`${API_URL}?acao=guardar_membro`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    solicitante_email: utilizadorAtual.email,
                    nome: document.getElementById("mNome").value,
                    numero_bi: document.getElementById("mNumeroBi").value,
                    data_nascimento: document.getElementById("mNascimento").value,
                    data_emissao: document.getElementById("mEmissao").value,
                    local_emissao: document.getElementById("mLocalEmissao").value,
                    filiacao: document.getElementById("mFiliacao").value,
                    morada: document.getElementById("mMorada").value,
                    funcao: document.getElementById("mFuncao").value,
                    foto: fotoBase64
                })
            });

            if (res.ok) {
                document.getElementById("formMembro").reset();
                fecharModalMembro();
                await sincronizarDados(true);
            }
        }

        async function eliminarMembro(id) {
            if (!ehAdministrador() || !confirm("Remover este membro?")) return;
            await fetch(`${API_URL}?acao=eliminar_membro`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id, solicitante_email: utilizadorAtual.email })
            });
            await sincronizarDados(true);
        }

        function renderizarMembros(dados) {
            const grade = document.getElementById("gradeMembros");
            if (dados.length === 0) {
                grade.innerHTML = `<p style="color:#6B7280;grid-column:1/-1;text-align:center;padding:24px;">Nenhum membro encontrado.</p>`;
                return;
            }
            grade.innerHTML = dados.map((m) => `
                <article class="cartao-membro">
                    <div class="topo-membro">
                        <img src="${m.foto || AVATAR_PADRAO}" alt="${escaparHtml(m.nome)}">
                        <div>
                            <h4 style="font-size:1rem;color:#111827;">${escaparHtml(m.nome)}</h4>
                            <span class="selo selo-normal" style="margin-top:4px;">${escaparHtml(m.funcao)}</span>
                        </div>
                    </div>
                    <div class="dados-bi">
                        <p><strong>Nº B.I.:</strong> ${escaparHtml(m.numero_bi)}</p>
                        <p><strong>Nascimento:</strong> ${escaparHtml(m.data_nascimento)}</p>
                        <p><strong>Emissão:</strong> ${escaparHtml(m.data_emissao)} (${escaparHtml(m.local_emissao)})</p>
                        <p><strong>Filiação:</strong> ${escaparHtml(m.filiacao)}</p>
                        <p><strong>Morada:</strong> ${escaparHtml(m.morada)}</p>
                    </div>
                    <div class="rodape-membro">
                        <button class="link-acao cor-imprimir" onclick="imprimirMembroMeiaA4(${m.id})">Imprimir (1/2 A4)</button>
                        <button class="link-acao cor-excluir" onclick="eliminarMembro(${m.id})">Eliminar</button>
                    </div>
                </article>
            `).join("");
        }

        // UTILIZADORES
        function abrirModalCriarUtilizador() {
            if (!ehAdministrador()) return;
            document.getElementById("formUtilizador").reset();
            document.getElementById("uId").value = "";
            document.getElementById("tituloModalUtilizador").textContent = "Criar Novo Utilizador";
            document.getElementById("labelUSenha").textContent = "Palavra-passe";
            document.getElementById("uSenha").required = true;
            document.getElementById("modalUtilizador").classList.remove("oculto");
        }

        function abrirModalAtualizarUtilizador(id) {
            if (!ehAdministrador()) return;
            const u = listaUtilizadores.find((item) => Number(item.id) === Number(id));
            if (!u) return;
            document.getElementById("formUtilizador").reset();
            document.getElementById("uId").value = u.id;
            document.getElementById("uNome").value = u.nome;
            document.getElementById("uEmail").value = u.email;
            document.getElementById("uFuncao").value = u.funcao;
            document.getElementById("tituloModalUtilizador").textContent = "Atualizar Utilizador";
            document.getElementById("labelUSenha").textContent = "Nova Palavra-passe (deixe em branco para manter)";
            document.getElementById("uSenha").required = false;
            document.getElementById("modalUtilizador").classList.remove("oculto");
        }

        function fecharModalUtilizador() {
            document.getElementById("modalUtilizador").classList.add("oculto");
        }

        async function guardarUtilizador(e) {
            e.preventDefault();
            if (!ehAdministrador()) return;

            const id = document.getElementById("uId").value;
            const ficheiroAvatar = document.getElementById("uAvatar").files[0];
            const avatarBase64 = ficheiroAvatar ? await converterParaBase64(ficheiroAvatar) : null;

            const acao = id ? "atualizar_utilizador" : "criar_utilizador";
            const payload = {
                solicitante_email: utilizadorAtual.email,
                id: id || null,
                nome: document.getElementById("uNome").value.trim(),
                email: document.getElementById("uEmail").value.trim(),
                senha: document.getElementById("uSenha").value,
                funcao: document.getElementById("uFuncao").value,
                avatar: avatarBase64
            };

            const res = await fetch(`${API_URL}?acao=${acao}`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            const dados = await res.json();
            if (!res.ok || !dados.sucesso) {
                alert(dados.erro || "Erro ao guardar utilizador.");
                return;
            }

            fecharModalUtilizador();
            await sincronizarDados(true);
        }

        async function alternarBloqueio(id) {
            if (!ehAdministrador()) return;
            await fetch(`${API_URL}?acao=alternar_bloqueio`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id, solicitante_email: utilizadorAtual.email })
            });
            await sincronizarDados(true);
        }

        async function eliminarUtilizador(id) {
            if (!ehAdministrador() || !confirm("Eliminar este utilizador permanentemente?")) return;
            const res = await fetch(`${API_URL}?acao=eliminar_utilizador`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id, solicitante_email: utilizadorAtual.email })
            });
            if (res.ok) await sincronizarDados(true);
        }

        function renderizarUtilizadores(dados) {
            const tbody = document.getElementById("tabelaUtilizadores");
            tbody.innerHTML = dados.map((u) => {
                const bloqueado = Number(u.bloqueado) === 1;
                return `
                    <tr>
                        <td style="display:flex;align-items:center;gap:10px;">
                            <img src="${u.avatar || AVATAR_PADRAO}" style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
                            <strong>${escaparHtml(u.nome)}</strong>
                        </td>
                        <td>${escaparHtml(u.email)}</td>
                        <td><span class="selo selo-normal">${escaparHtml(u.funcao)}</span></td>
                        <td><span class="selo ${bloqueado ? 'selo-bloqueado' : 'selo-ativo'}">${bloqueado ? 'Bloqueado' : 'Ativo'}</span></td>
                        <td>
                            <button class="link-acao cor-editar" onclick="abrirModalAtualizarUtilizador(${u.id})">Atualizar</button>
                            <button class="link-acao ${bloqueado ? 'cor-imprimir' : 'cor-excluir'}" onclick="alternarBloqueio(${u.id})">
                                ${bloqueado ? 'Desbloquear' : 'Bloquear'}
                            </button>
                            <button class="link-acao cor-excluir" onclick="eliminarUtilizador(${u.id})">Eliminar</button>
                        </td>
                    </tr>
                `;
            }).join("");
        }

        function converterParaBase64(ficheiro) {
            return new Promise((resolve, reject) => {
                const leitor = new FileReader();
                leitor.readAsDataURL(ficheiro);
                leitor.onload = () => resolve(leitor.result);
                leitor.onerror = (erro) => reject(erro);
            });
        }

        function escaparHtml(texto) {
            return String(texto ?? "")
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    </script>
</body>
</html>