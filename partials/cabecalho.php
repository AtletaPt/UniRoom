<?php
// Estado da sessão
$logado = isset($_SESSION['utilizador_id']);
$inicial = $logado
    ? mb_strtoupper(mb_substr($_SESSION['nome'] ?? '', 0, 1))
    : '';

// Página ativa (definida em cada página antes do include)
$ativa = $paginaAtiva ?? '';

// Classes dos links do menu
$base   = 'block rounded px-3 py-1.5';
$normal = $base . ' text-slate-600 hover:bg-slate-100 hover:text-slate-900';
$ativo  = $base . ' text-sky-700 font-medium bg-sky-50';
?>
<!-- CABEÇALHO -->
<header
  class="fixed top-0 left-0 w-full z-50 bg-white border-b border-slate-200 shadow-sm"
>
  <div
    class="mx-auto max-w-6xl px-4 py-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-3"
  >
    <a href="index.php" class="flex items-baseline gap-2">
      <span
        class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold tracking-tight"
        >UniRoom</span
      >
      <span
        class="hidden sm:inline text-xs uppercase tracking-widest text-slate-500"
        >encontra o teu quarto ideal</span
      >
    </a>
    <button
      type="button"
      id="menu-botao"
      aria-expanded="false"
      aria-controls="menu-principal"
      class="md:hidden rounded border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600"
    >
      <span id="menu-icone" aria-hidden="true">☰</span> Menu
    </button>
    <nav
      id="menu-principal"
      aria-label="Principal"
      class="hidden md:block w-full md:w-auto"
    >
      <ul
        class="flex flex-col md:flex-row md:items-center gap-1 text-sm border-t border-slate-200 pt-3 md:border-0 md:pt-0"
      >
        <li>
          <a href="index.php" class="<?= $ativa === 'inicio' ? $ativo : $normal ?>">Início</a>
        </li>
        <li>
          <a href="pesquisar.php" class="<?= $ativa === 'pesquisar' ? $ativo : $normal ?>">Pesquisar</a>
        </li>
        <li>
          <a href="anunciar.php" class="<?= $ativa === 'anunciar' ? $ativo : $normal ?>">Anunciar</a>
        </li>
        <li>
          <a href="como-funciona.php" class="<?= $ativa === 'como-funciona' ? $ativo : $normal ?>">Como funciona?</a>
        </li>

        <?php if ($logado): ?>
          <li class="flex items-center gap-2">
            <a
              href="perfil.php"
              title="O meu perfil"
              aria-label="O meu perfil"
              class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-700 text-white font-semibold hover:bg-sky-800"
              ><?= htmlspecialchars($inicial) ?></a
            >
            <a href="logout.php" class="<?= $normal ?>">Sair</a>
          </li>
        <?php else: ?>
          <li>
            <a
              href="entrar-uniroom.php"
              class="block rounded px-3 py-1.5 bg-sky-700 text-white font-medium hover:bg-sky-800"
              >Entrar</a
            >
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>