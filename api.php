<?php
declare(strict_types=1);
require_once __DIR__ . "/conexao.php";

$acao = $_GET['acao'] ?? '';
$corpo = file_get_contents("php://input");
$dados = json_decode($corpo, true) ?? [];

function exigirAdministrador(PDO $pdo, array $dados): void {
    $emailAdmin = trim($dados['solicitante_email'] ?? ($_GET['solicitante_email'] ?? ''));
    if ($emailAdmin === '') {
        http_response_code(403);
        echo json_encode(["sucesso" => false, "erro" => "Acesso restrito a Administrador."]);
        exit;
    }
    $stmt = $pdo->prepare("SELECT funcao, bloqueado FROM utilizadores WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $emailAdmin]);
    $u = $stmt->fetch();
    if (!$u || (int)$u['bloqueado'] === 1 || $u['funcao'] !== 'Administrador') {
        http_response_code(403);
        echo json_encode(["sucesso" => false, "erro" => "Apenas o Administrador pode executar esta ação."]);
        exit;
    }
}

try {
    switch ($acao) {
        case 'login':
            $email = trim($dados['email'] ?? '');
            $senha = (string)($dados['senha'] ?? '');

            $stmt = $pdo->prepare("SELECT id, nome, email, senha_hash, funcao, avatar, bloqueado FROM utilizadores WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $utilizador = $stmt->fetch();

            if (!$utilizador || !password_verify($senha, $utilizador['senha_hash'])) {
                http_response_code(401);
                echo json_encode(["sucesso" => false, "erro" => "E-mail ou palavra-passe inválidos."]);
                exit;
            }

            if ((int)$utilizador['bloqueado'] === 1) {
                http_response_code(403);
                echo json_encode(["sucesso" => false, "erro" => "Esta conta encontra-se bloqueada."]);
                exit;
            }

            unset($utilizador['senha_hash']);
            echo json_encode(["sucesso" => true, "utilizador" => $utilizador]);
            break;

        case 'registar_conta':
            $nome = trim($dados['nome'] ?? '');
            $email = trim($dados['email'] ?? '');
            $senha = (string)($dados['senha'] ?? '');
            $funcao = ($dados['funcao'] ?? 'Operador') === 'Administrador' ? 'Administrador' : 'Operador';
            $avatar = $dados['avatar'] ?? null;

            if ($nome === '' || $email === '' || $senha === '') {
                http_response_code(400);
                echo json_encode(["sucesso" => false, "erro" => "Preencha nome, e-mail e palavra-passe."]);
                exit;
            }

            $verifica = $pdo->prepare("SELECT id FROM utilizadores WHERE email = :email LIMIT 1");
            $verifica->execute([':email' => $email]);
            if ($verifica->fetch()) {
                http_response_code(409);
                echo json_encode(["sucesso" => false, "erro" => "Este e-mail já está registado."]);
                exit;
            }

            $hash = password_hash($senha, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO utilizadores (nome, email, senha_hash, funcao, avatar, bloqueado) VALUES (:nome, :email, :senha_hash, :funcao, :avatar, 0)");
            $stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':senha_hash' => $hash,
                ':funcao' => $funcao,
                ':avatar' => $avatar
            ]);

            $novoId = (int)$pdo->lastInsertId();
            echo json_encode([
                "sucesso" => true,
                "utilizador" => [
                    "id" => $novoId,
                    "nome" => $nome,
                    "email" => $email,
                    "funcao" => $funcao,
                    "avatar" => $avatar,
                    "bloqueado" => 0
                ]
            ]);
            break;

        case 'sincronizar':
            $criancas = $pdo->query("SELECT * FROM criancas ORDER BY id DESC")->fetchAll();
            foreach ($criancas as &$c) {
                $c['apoios'] = !empty($c['apoios']) ? json_decode($c['apoios'], true) : [];
            }

            $membros = $pdo->query("SELECT * FROM membros ORDER BY id DESC")->fetchAll();
            $utilizadores = $pdo->query("SELECT id, nome, email, funcao, avatar, bloqueado FROM utilizadores ORDER BY id DESC")->fetchAll();

            echo json_encode([
                "sucesso" => true,
                "criancas" => $criancas,
                "membros" => $membros,
                "utilizadores" => $utilizadores,
                "hora_servidor" => date("H:i:s")
            ]);
            break;

        case 'guardar_crianca':
            $id = !empty($dados['id']) ? (int)$dados['id'] : null;
            $apoiosJson = json_encode($dados['apoios'] ?? [], JSON_UNESCAPED_UNICODE);
            $foto = $dados['foto'] ?? null;

            if ($id) {
                if ($foto !== null && $foto !== '') {
                    $sql = "UPDATE criancas SET
                                nome = :nome, idade = :idade, encarregado = :encarregado,
                                relacao = :relacao, contacto = :contacto, deficiencia = :deficiencia,
                                prioridade = :prioridade, apoios = :apoios, observacoes = :observacoes, foto = :foto
                            WHERE id = :id";
                    $params = [
                        ':nome' => trim($dados['nome']),
                        ':idade' => (int)$dados['idade'],
                        ':encarregado' => trim($dados['encarregado']),
                        ':relacao' => trim($dados['relacao']),
                        ':contacto' => trim($dados['contacto']),
                        ':deficiencia' => trim($dados['deficiencia']),
                        ':prioridade' => trim($dados['prioridade']),
                        ':apoios' => $apoiosJson,
                        ':observacoes' => trim($dados['observacoes'] ?? ''),
                        ':foto' => $foto,
                        ':id' => $id
                    ];
                } else {
                    $sql = "UPDATE criancas SET
                                nome = :nome, idade = :idade, encarregado = :encarregado,
                                relacao = :relacao, contacto = :contacto, deficiencia = :deficiencia,
                                prioridade = :prioridade, apoios = :apoios, observacoes = :observacoes
                            WHERE id = :id";
                    $params = [
                        ':nome' => trim($dados['nome']),
                        ':idade' => (int)$dados['idade'],
                        ':encarregado' => trim($dados['encarregado']),
                        ':relacao' => trim($dados['relacao']),
                        ':contacto' => trim($dados['contacto']),
                        ':deficiencia' => trim($dados['deficiencia']),
                        ':prioridade' => trim($dados['prioridade']),
                        ':apoios' => $apoiosJson,
                        ':observacoes' => trim($dados['observacoes'] ?? ''),
                        ':id' => $id
                    ];
                }
                $pdo->prepare($sql)->execute($params);
            } else {
                $sql = "INSERT INTO criancas (nome, idade, encarregado, relacao, contacto, deficiencia, prioridade, apoios, observacoes, foto, criado_por, criado_email)
                        VALUES (:nome, :idade, :encarregado, :relacao, :contacto, :deficiencia, :prioridade, :apoios, :observacoes, :foto, :criado_por, :criado_email)";
                $pdo->prepare($sql)->execute([
                    ':nome' => trim($dados['nome']),
                    ':idade' => (int)$dados['idade'],
                    ':encarregado' => trim($dados['encarregado']),
                    ':relacao' => trim($dados['relacao']),
                    ':contacto' => trim($dados['contacto']),
                    ':deficiencia' => trim($dados['deficiencia']),
                    ':prioridade' => trim($dados['prioridade']),
                    ':apoios' => $apoiosJson,
                    ':observacoes' => trim($dados['observacoes'] ?? ''),
                    ':foto' => $foto,
                    ':criado_por' => trim($dados['criado_por'] ?? 'Utilizador'),
                    ':criado_email' => trim($dados['criado_email'] ?? '')
                ]);
                $id = (int)$pdo->lastInsertId();
            }

            echo json_encode(["sucesso" => true, "id" => $id]);
            break;

        case 'eliminar_crianca':
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM criancas WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(["sucesso" => true]);
            break;

        case 'guardar_membro':
            exigirAdministrador($pdo, $dados);
            $sql = "INSERT INTO membros (nome, numero_bi, data_nascimento, data_emissao, local_emissao, filiacao, morada, funcao, foto)
                    VALUES (:nome, :numero_bi, :data_nascimento, :data_emissao, :local_emissao, :filiacao, :morada, :funcao, :foto)";
            $pdo->prepare($sql)->execute([
                ':nome' => trim($dados['nome']),
                ':numero_bi' => trim($dados['numero_bi']),
                ':data_nascimento' => $dados['data_nascimento'],
                ':data_emissao' => $dados['data_emissao'],
                ':local_emissao' => trim($dados['local_emissao']),
                ':filiacao' => trim($dados['filiacao']),
                ':morada' => trim($dados['morada']),
                ':funcao' => trim($dados['funcao']),
                ':foto' => $dados['foto'] ?? null
            ]);
            echo json_encode(["sucesso" => true, "id" => (int)$pdo->lastInsertId()]);
            break;

        case 'eliminar_membro':
            exigirAdministrador($pdo, $dados);
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM membros WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(["sucesso" => true]);
            break;

        case 'criar_utilizador':
            exigirAdministrador($pdo, $dados);
            $email = trim($dados['email'] ?? '');
            $verifica = $pdo->prepare("SELECT id FROM utilizadores WHERE email = :email LIMIT 1");
            $verifica->execute([':email' => $email]);
            if ($verifica->fetch()) {
                http_response_code(409);
                echo json_encode(["sucesso" => false, "erro" => "Este e-mail já está registado."]);
                exit;
            }

            $hash = password_hash((string)$dados['senha'], PASSWORD_BCRYPT);
            $sql = "INSERT INTO utilizadores (nome, email, senha_hash, funcao, avatar, bloqueado)
                    VALUES (:nome, :email, :senha_hash, :funcao, :avatar, 0)";
            $pdo->prepare($sql)->execute([
                ':nome' => trim($dados['nome']),
                ':email' => $email,
                ':senha_hash' => $hash,
                ':funcao' => trim($dados['funcao'] ?? 'Operador'),
                ':avatar' => $dados['avatar'] ?? null
            ]);
            echo json_encode(["sucesso" => true, "id" => (int)$pdo->lastInsertId()]);
            break;

        case 'atualizar_utilizador':
            exigirAdministrador($pdo, $dados);
            $id = (int)($dados['id'] ?? 0);
            $nome = trim($dados['nome'] ?? '');
            $email = trim($dados['email'] ?? '');
            $funcao = trim($dados['funcao'] ?? 'Operador');
            $senha = (string)($dados['senha'] ?? '');
            $avatar = $dados['avatar'] ?? null;

            if ($id <= 0 || $nome === '' || $email === '') {
                http_response_code(400);
                echo json_encode(["sucesso" => false, "erro" => "Dados inválidos para atualizar."]);
                exit;
            }

            if ($senha !== '') {
                $hash = password_hash($senha, PASSWORD_BCRYPT);
                if ($avatar) {
                    $sql = "UPDATE utilizadores SET nome = :nome, email = :email, funcao = :funcao, senha_hash = :senha_hash, avatar = :avatar WHERE id = :id";
                    $pdo->prepare($sql)->execute([':nome' => $nome, ':email' => $email, ':funcao' => $funcao, ':senha_hash' => $hash, ':avatar' => $avatar, ':id' => $id]);
                } else {
                    $sql = "UPDATE utilizadores SET nome = :nome, email = :email, funcao = :funcao, senha_hash = :senha_hash WHERE id = :id";
                    $pdo->prepare($sql)->execute([':nome' => $nome, ':email' => $email, ':funcao' => $funcao, ':senha_hash' => $hash, ':id' => $id]);
                }
            } else {
                if ($avatar) {
                    $sql = "UPDATE utilizadores SET nome = :nome, email = :email, funcao = :funcao, avatar = :avatar WHERE id = :id";
                    $pdo->prepare($sql)->execute([':nome' => $nome, ':email' => $email, ':funcao' => $funcao, ':avatar' => $avatar, ':id' => $id]);
                } else {
                    $sql = "UPDATE utilizadores SET nome = :nome, email = :email, funcao = :funcao WHERE id = :id";
                    $pdo->prepare($sql)->execute([':nome' => $nome, ':email' => $email, ':funcao' => $funcao, ':id' => $id]);
                }
            }

            echo json_encode(["sucesso" => true]);
            break;

        case 'eliminar_utilizador':
            exigirAdministrador($pdo, $dados);
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM utilizadores WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(["sucesso" => true]);
            break;

        case 'alternar_bloqueio':
            exigirAdministrador($pdo, $dados);
            $id = (int)($dados['id'] ?? 0);
            $stmt = $pdo->prepare("UPDATE utilizadores SET bloqueado = IF(bloqueado = 1, 0, 1) WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(["sucesso" => true]);
            break;

        default:
            http_response_code(400);
            echo json_encode(["sucesso" => false, "erro" => "Ação desconhecida."]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["sucesso" => false, "erro" => $e->getMessage()]);
}