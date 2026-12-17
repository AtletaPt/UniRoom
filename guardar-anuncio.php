<?php

require_once __DIR__ . '/partials/sessao.php';
require_once __DIR__ . '/bd/ligacao.php';
require_once __DIR__ . '/bd/fotos.php';

// Só aceitar submissões através de POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: anunciar.php');
    exit;
}
if (!isset($_SESSION['utilizador_id'])) 
    {
        header('Location: entrar-uniroom.php'); 
        exit;
    }

// Função para obter texto do formulário.
function campoTexto(string $nome): string
{
    return trim((string) ($_POST[$nome] ?? ''));
}

// Função para obter números opcionais.
function campoNumeroOpcional(string $nome): ?float
{
    $valor = trim((string) ($_POST[$nome] ?? ''));

    if ($valor === '') {
        return null;
    }

    if (!is_numeric($valor)) {
        throw new RuntimeException("O campo $nome tem de conter um número válido.");
    }

    return (float) $valor;
}

// Função para obter valores das checkboxes.
function campoCheckbox(string $nome): int
{
    return isset($_POST[$nome]) ? 1 : 0;
}

try {
    // 1. Recolher os dados do formulário.
    $titulo = campoTexto('titulo');
    $tipo = campoTexto('tipo');
    $tipologia = campoTexto('tipologia');
    $descricao = campoTexto('descricao');

    $cidade = campoTexto('cidade');
    $distrito = campoTexto('distrito');
    $morada = campoTexto('morada');
    $universidade = campoTexto('universidade');

    $preco = campoNumeroOpcional('preco');

    $despesasExtra = campoTexto('despesas-extra');

    $area = campoNumeroOpcional('area');
    $quartos = campoNumeroOpcional('quartos');
    $banhos = campoNumeroOpcional('banhos');
    $disponiveis = campoNumeroOpcional('disponiveis');

    $dataDisponibilidade = campoTexto('data');
    $duracao = campoTexto('duracao');

    $nomeAnunciante = campoTexto('nome');
    $emailAnunciante = campoTexto('email');
    $telefoneAnunciante = campoTexto('telefone');

    // 2. Validar os campos obrigatórios.
    if (
        $titulo === '' ||
        $tipo === '' ||
        $descricao === '' ||
        $cidade === '' ||
        $morada === '' ||
        $preco === null ||
        $dataDisponibilidade === '' ||
        $nomeAnunciante === '' ||
        $emailAnunciante === ''
    ) {
        throw new RuntimeException('Preenche todos os campos obrigatórios.');
    }

    if (!in_array($tipo, ['quarto', 'apartamento', 'estudio', 'casa'], true)) {
        throw new RuntimeException('O tipo de alojamento selecionado não é válido.');
    }

    if ($preco < 0) {
        throw new RuntimeException('O preço não pode ser negativo.');
    }

    if (!filter_var($emailAnunciante, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('O endereço de email não é válido.');
    }

    // Validar a data.
    $data = DateTime::createFromFormat('Y-m-d', $dataDisponibilidade);

    if (!$data || $data->format('Y-m-d') !== $dataDisponibilidade) {
        throw new RuntimeException('A data de disponibilidade não é válida.');
    }

    // 3. Inserir o alojamento na base de dados.
    $sql = "
        INSERT INTO alojamentos (
            titulo,
            tipo,
            tipologia,
            descricao,
            cidade,
            distrito,
            morada,
            universidade,
            preco,
            agua,
            eletricidade,
            gas,
            internet,
            limpeza,
            despesas_extra,
            area,
            quartos,
            banhos,
            disponiveis,
            mobilado,
            wifi,
            elevador,
            exterior,
            cozinha,
            transportes,
            data_disponibilidade,
            duracao,
            nome_anunciante,
            email_anunciante,
            telefone_anunciante,
            utilizador_id
        ) VALUES (
            :titulo,
            :tipo,
            :tipologia,
            :descricao,
            :cidade,
            :distrito,
            :morada,
            :universidade,
            :preco,
            :agua,
            :eletricidade,
            :gas,
            :internet,
            :limpeza,
            :despesas_extra,
            :area,
            :quartos,
            :banhos,
            :disponiveis,
            :mobilado,
            :wifi,
            :elevador,
            :exterior,
            :cozinha,
            :transportes,
            :data_disponibilidade,
            :duracao,
            :nome_anunciante,
            :email_anunciante,
            :telefone_anunciante,
            :utilizador_id
        )
    ";

    $stmt = $bd->prepare($sql);

    $stmt->execute([
        ':titulo' => $titulo,
        ':tipo' => $tipo,
        ':tipologia' => $tipologia !== '' ? $tipologia : null,
        ':descricao' => $descricao,
        ':cidade' => $cidade,
        ':distrito' => $distrito !== '' ? $distrito : null,
        ':morada' => $morada,
        ':universidade' => $universidade !== '' ? $universidade : null,
        ':preco' => $preco,

        ':agua' => campoCheckbox('agua'),
        ':eletricidade' => campoCheckbox('eletricidade'),
        ':gas' => campoCheckbox('gas'),
        ':internet' => campoCheckbox('internet'),
        ':limpeza' => campoCheckbox('limpeza'),

        ':despesas_extra' => $despesasExtra !== '' ? $despesasExtra : null,

        ':area' => $area,
        ':quartos' => $quartos !== null ? (int) $quartos : null,
        ':banhos' => $banhos !== null ? (int) $banhos : null,
        ':disponiveis' => $disponiveis !== null ? (int) $disponiveis : null,

        ':mobilado' => campoCheckbox('mobilado'),
        ':wifi' => campoCheckbox('wifi'),
        ':elevador' => campoCheckbox('elevador'),
        ':exterior' => campoCheckbox('exterior'),
        ':cozinha' => campoCheckbox('cozinha'),
        ':transportes' => campoCheckbox('transportes'),

        ':data_disponibilidade' => $dataDisponibilidade,
        ':duracao' => $duracao !== '' ? $duracao : null,

        ':nome_anunciante' => $nomeAnunciante,
        ':email_anunciante' => $emailAnunciante,
        ':telefone_anunciante' => $telefoneAnunciante !== '' ? $telefoneAnunciante : null,
        ':utilizador_id' => $_SESSION['utilizador_id']
    ]);

    // Obter o ID do alojamento acabado de inserir.
    $alojamentoId = (int) $bd->lastInsertId();

    // 4. Processar as fotografias, caso tenham sido selecionadas.
    $avisosFotos = [];

    if (
        isset($_FILES['fotografias']) &&
        is_array($_FILES['fotografias']['name'])
    ) {
        $totalFotos = count($_FILES['fotografias']['name']);

        for ($i = 0; $i < $totalFotos; $i++) {
            $ficheiro = [
                'name' => $_FILES['fotografias']['name'][$i],
                'type' => $_FILES['fotografias']['type'][$i],
                'tmp_name' => $_FILES['fotografias']['tmp_name'][$i],
                'error' => $_FILES['fotografias']['error'][$i],
                'size' => $_FILES['fotografias']['size'][$i]
            ];

            // Ignorar posições sem ficheiro selecionado.
            if ($ficheiro['error'] === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            // A função de bd/fotos.php valida e guarda cada imagem.
            $resultado = carregarFoto($bd, $alojamentoId, $ficheiro);

            // A função devolve o ID da fotografia ou uma mensagem de erro.
            if (is_string($resultado)) {
                $avisosFotos[] = $resultado;
            }
        }
    }

    // 5. Apresentar o resultado.
    ?>
    <!doctype html>
    <html lang="pt-PT">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Anúncio submetido | UniRoom</title>
        <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    </head>

    <body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
        <main class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">

            <?php if (count($avisosFotos) === 0): ?>

                <div class="mb-4 text-5xl">✓</div>

                <h1 class="text-2xl font-bold text-slate-900 mb-3">
                    Anúncio publicado com sucesso!
                </h1>

                <p class="text-slate-600 mb-6">
                    O alojamento foi guardado na base de dados da UniRoom.
                </p>

            <?php else: ?>

                <div class="mb-4 text-5xl">!</div>

                <h1 class="text-2xl font-bold text-slate-900 mb-3">
                    Anúncio guardado com avisos
                </h1>

                <p class="text-slate-600 mb-4">
                    Os dados do alojamento foram guardados, mas algumas fotografias não foram processadas.
                </p>

                <ul class="text-left text-sm text-red-700 bg-red-50 rounded-lg p-4 mb-6">
                    <?php foreach ($avisosFotos as $aviso): ?>
                        <li class="mb-1">
                            <?= htmlspecialchars($aviso, ENT_QUOTES, 'UTF-8') ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

            <?php endif; ?>

            <a
                href="anunciar.php"
                class="inline-block rounded-lg bg-sky-700 px-6 py-3 font-semibold text-white hover:bg-sky-800"
            >
                Criar outro anúncio
            </a>

            <a
                href="index.php"
                class="inline-block ml-2 rounded-lg border border-slate-300 px-6 py-3 font-semibold text-slate-700 hover:bg-slate-100"
            >
                Voltar ao início
            </a>

        </main>
    </body>
    </html>
    <?php

} catch (Throwable $erro) {
    http_response_code(400);

    $mensagem = $erro->getMessage();
    ?>
    <!doctype html>
    <html lang="pt-PT">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erro ao publicar | UniRoom</title>
        <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    </head>

    <body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
        <main class="w-full max-w-xl rounded-2xl border border-red-200 bg-white p-8 text-center shadow-sm">

            <div class="mb-4 text-5xl">!</div>

            <h1 class="text-2xl font-bold text-slate-900 mb-3">
                Não foi possível publicar o anúncio
            </h1>

            <p class="text-slate-600 mb-6">
                <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
            </p>

            <a
                href="anunciar.php"
                class="inline-block rounded-lg bg-sky-700 px-6 py-3 font-semibold text-white hover:bg-sky-800"
            >
                Voltar ao formulário
            </a>

        </main>
    </body>
    </html>
    <?php
}
