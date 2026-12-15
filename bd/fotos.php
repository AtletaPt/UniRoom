<?php

// UniRoom - Funções de tratamento das fotografias

const PASTA_FOTOS     = __DIR__ . '/../uploads/fotos';
const FOTO_MAX_BYTES  = 2 * 1024 * 1024; // 2 MB
const FOTO_MAX_PIXEIS = 25_000_000;      // 25 megapíxeis
const GRANDE_MAX      = 1200;
const MINI_LARGURA    = 400;
const MINI_ALTURA     = 300;
const QUALIDADE_JPEG  = 82;


// Recebe uma fotografia, valida-a e guarda-a.
// Devolve o ID da fotografia ou uma mensagem de erro.

function carregarFoto(PDO $bd, int $alojamentoId, array $ficheiro): int|string
{
    // 1. Verificar se a extensão GD está disponível

    if (!function_exists('imagecreatetruecolor')) {
        return 'O servidor não tem a extensão GD ativa.';
    }


    // 2. Verificar erros no envio

    if (
        $ficheiro['error'] === UPLOAD_ERR_INI_SIZE ||
        $ficheiro['error'] === UPLOAD_ERR_FORM_SIZE
    ) {
        return 'A fotografia não pode ultrapassar 2 MB.';
    }

    if ($ficheiro['error'] === UPLOAD_ERR_PARTIAL) {
        return 'O envio da fotografia ficou incompleto.';
    }

    if (
        $ficheiro['error'] !== UPLOAD_ERR_OK ||
        !is_uploaded_file($ficheiro['tmp_name'])
    ) {
        return 'Não foi possível receber a fotografia.';
    }


    // 3. Verificar o tamanho do ficheiro

    if ($ficheiro['size'] > FOTO_MAX_BYTES) {
        return 'A fotografia não pode ultrapassar 2 MB.';
    }


    // 4. Verificar o formato REAL da imagem

    $info = @getimagesize($ficheiro['tmp_name']);

    if (
        $info === false ||
        !in_array(
            $info['mime'],
            ['image/jpeg', 'image/png', 'image/webp'],
            true
        )
    ) {
        return 'A fotografia tem de ser JPEG, PNG ou WebP.';
    }


    // 5. Verificar as dimensões da imagem

    if ($info[0] * $info[1] > FOTO_MAX_PIXEIS) {
        return 'A fotografia tem dimensões demasiado grandes.';
    }


    // 6. Guardar a fotografia na base de dados e no servidor

    $novaFoto = null;

    $bd->beginTransaction();

    try {

        // Determinar a próxima posição na galeria
        // e verificar se já existe uma fotografia de capa.

        $consulta = $bd->prepare(
            'SELECT
                COALESCE(MAX(ordem), 0) + 1 AS ordem,
                COALESCE(MAX(capa), 0) AS tem_capa
             FROM fotos
             WHERE alojamento_id = :alojamento'
        );

        $consulta->execute([
            'alojamento' => $alojamentoId
        ]);

        $atual = $consulta->fetch(PDO::FETCH_ASSOC);


        // Inserir a fotografia na base de dados

        $consulta = $bd->prepare(
            'INSERT INTO fotos
                (alojamento_id, ordem, capa)
             VALUES
                (:alojamento, :ordem, :capa)'
        );

        $consulta->execute([
            'alojamento' => $alojamentoId,
            'ordem' => $atual['ordem'],
            'capa' => $atual['tem_capa'] ? 0 : 1
        ]);


        // Obter o ID da fotografia

        $novaFoto = (int) $bd->lastInsertId();


        // Criar as versões da fotografia

        if (
            !gravarVersoes(
                $ficheiro['tmp_name'],
                $info['mime'],
                $novaFoto
            )
        ) {
            throw new RuntimeException('Não foi possível gravar as imagens.');
        }


        // Confirmar a operação

        $bd->commit();

        return $novaFoto;

    } catch (Throwable $erro) {

        if ($bd->inTransaction()) {
            $bd->rollBack();
        }

        if ($novaFoto !== null) {
            apagarFicheirosFoto($novaFoto);
        }

        return 'Não foi possível guardar a fotografia.';
    }
}


// Cria uma versão grande e uma miniatura da fotografia.

function gravarVersoes(
    string $temporario,
    string $tipo,
    int $id
): bool {

    // Criar a pasta de fotografias caso não exista

    if (
        !is_dir(PASTA_FOTOS) &&
        !mkdir(PASTA_FOTOS, 0755, true)
    ) {
        return false;
    }


    // Abrir a imagem conforme o formato

    $imagem = match ($tipo) {

        'image/jpeg' => @imagecreatefromjpeg($temporario),

        'image/png' => @imagecreatefrompng($temporario),

        'image/webp' => function_exists('imagecreatefromwebp')
            ? @imagecreatefromwebp($temporario)
            : false,

        default => false

    };

    if ($imagem === false) {
        return false;
    }


    // Corrigir a orientação das fotografias de telemóvel

    if (
        $tipo === 'image/jpeg' &&
        function_exists('exif_read_data')
    ) {
        $exif = @exif_read_data($temporario);

        $orientacao = is_array($exif)
            ? (int) ($exif['Orientation'] ?? 1)
            : 1;

        $graus = match ($orientacao) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => null
        };

        if ($graus !== null) {
            $imagemRodada = imagerotate($imagem, $graus, 0);

            if ($imagemRodada === false) {
                return false;
            }

            $imagem = $imagemRodada;
        }
    }


    // Obter as dimensões da imagem (já com a orientação corrigida)

    $largura = imagesx($imagem);

    $altura = imagesy($imagem);

    $branco = 0xFFFFFF;


    // Criar a versão grande

    $fator = min(
        GRANDE_MAX / $largura,
        GRANDE_MAX / $altura,
        1
    );

    $larguraNova = (int) round($largura * $fator);

    $alturaNova = (int) round($altura * $fator);

    $grande = imagecreatetruecolor(
        $larguraNova,
        $alturaNova
    );

    imagefill($grande, 0, 0, $branco);

    imagecopyresampled(
        $grande,
        $imagem,
        0,
        0,
        0,
        0,
        $larguraNova,
        $alturaNova,
        $largura,
        $altura
    );


    // Criar a miniatura de 400 x 300 píxeis

    $fator = max(
        MINI_LARGURA / $largura,
        MINI_ALTURA / $altura
    );

    $larguraUsada = (int) round(MINI_LARGURA / $fator);

    $alturaUsada = (int) round(MINI_ALTURA / $fator);

    $x = (int) (($largura - $larguraUsada) / 2);

    $y = (int) (($altura - $alturaUsada) / 2);

    $mini = imagecreatetruecolor(
        MINI_LARGURA,
        MINI_ALTURA
    );

    imagefill($mini, 0, 0, $branco);

    imagecopyresampled(
        $mini,
        $imagem,
        0,
        0,
        $x,
        $y,
        MINI_LARGURA,
        MINI_ALTURA,
        $larguraUsada,
        $alturaUsada
    );


    // Guardar as duas versões em JPEG

    $grandeGuardada = imagejpeg(
        $grande,
        PASTA_FOTOS . "/$id.jpg",
        QUALIDADE_JPEG
    );

    $miniGuardada = imagejpeg(
        $mini,
        PASTA_FOTOS . "/$id-mini.jpg",
        QUALIDADE_JPEG
    );


    // A memória das imagens é libertada automaticamente pelo PHP.

    return $grandeGuardada && $miniGuardada;
}


// Apaga os ficheiros associados a uma fotografia.

function apagarFicheirosFoto(int $id): void
{
    foreach (["$id.jpg", "$id-mini.jpg"] as $nome) {

        $caminho = PASTA_FOTOS . '/' . $nome;

        if (file_exists($caminho)) {
            unlink($caminho);
        }

    }
}

?>