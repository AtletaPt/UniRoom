<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Como funciona? | UniRoom</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tipografia UniRoom -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=IBM+Plex+Sans:wght@400;500;600&display=swap"
      rel="stylesheet"
    />
    <script src="js/menu.js" defer></script>
  </head>

  <body
    class="bg-slate-50 font-['IBM_Plex_Sans',sans-serif] text-slate-900 min-h-screen flex flex-col"
  >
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
              <a
                href="index.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                >Início</a
              >
            </li>
            <li>
              <a
                href="pesquisar.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                >Pesquisar</a
              >
            </li>
            <li>
              <a
                href="anunciar.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                >Anunciar</a
              >
            </li>
            <li>
              <a
                href="como-funciona.php"
                class="block rounded px-3 py-1.5 text-sky-700 font-medium bg-sky-50"
                >Como funciona?</a
              >
            </li>
            <li>
              <a
                href="entrar-uniroom.php"
                class="block rounded px-3 py-1.5 bg-sky-700 text-white font-medium hover:bg-sky-800"
                >Entrar</a
              >
            </li>
          </ul>
        </nav>
      </div>
    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="flex-1 pt-24">
      <!-- Zona de Introdução -->
      <section class="bg-slate-50 border-b border-slate-200">
        <div class="mx-auto max-w-6xl px-4 py-16 text-center">
          <span
            class="inline-block text-sm font-semibold text-sky-700 bg-sky-100 px-4 py-2 rounded-full mb-5"
          >
            GUIA UNIROOM
          </span>
          <h1
            class="font-['Bricolage_Grotesque',sans-serif] text-3xl sm:text-4xl font-bold text-slate-900 mb-5"
          >
            Como funciona o UniRoom?
          </h1>
          <p
            class="max-w-2xl mx-auto text-base sm:text-lg text-slate-600 leading-relaxed mb-8"
          >
            Encontrar alojamento para estudar longe de casa não tem de ser
            complicado. O UniRoom aproxima estudantes e anunciantes, facilitando
            a procura e divulgação de quartos e alojamentos universitários.
          </p>
          <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a
              href="pesquisar.php"
              class="rounded-lg bg-sky-700 text-white font-semibold px-6 py-3 hover:bg-sky-800 transition-colors"
            >
              Procurar alojamento
            </a>
            <a
              href="anunciar.php"
              class="rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold px-6 py-3 hover:bg-slate-100 transition-colors"
            >
              Publicar anúncio
            </a>
          </div>
        </div>
      </section>

      <!-- Passo a Passo -->
      <section class="py-16 bg-white border-b border-slate-200">
        <div class="mx-auto max-w-6xl px-4">
          <h2
            class="font-['Bricolage_Grotesque',sans-serif] text-2xl sm:text-3xl font-bold text-center mb-12"
          >
            Simples, rápido e transparente
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div
              class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center"
            >
              <div
                class="w-12 h-12 mx-auto rounded-full bg-sky-700 text-white flex items-center justify-center font-bold text-lg mb-4"
              >
                1
              </div>
              <h3 class="font-semibold text-lg mb-2">Pesquisa e Compara</h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Usa a barra de pesquisa para encontrar quartos ou estúdios perto
                da tua universidade, filtrando por localização e preço.
              </p>
            </div>

            <div
              class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center"
            >
              <div
                class="w-12 h-12 mx-auto rounded-full bg-sky-700 text-white flex items-center justify-center font-bold text-lg mb-4"
              >
                2
              </div>
              <h3 class="font-semibold text-lg mb-2">Analisa os Detalhes</h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Vê fotografias detalhadas, descrições, despesas e consulta a
                localização exata no mapa.
              </p>
            </div>

            <div
              class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center"
            >
              <div
                class="w-12 h-12 mx-auto rounded-full bg-sky-700 text-white flex items-center justify-center font-bold text-lg mb-4"
              >
                3
              </div>
              <h3 class="font-semibold text-lg mb-2">Contacta o Senhorio</h3>
              <p class="text-sm text-slate-600 leading-relaxed">
                Usa o formulário de contacto direto na página do quarto para
                tirar dúvidas e combinar os pormenores da estadia.
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- PERGUNTAS FREQUENTES (Q&A) -->
      <section class="py-16 bg-slate-50">
        <div class="mx-auto max-w-4xl px-4">
          <h2
            class="font-['Bricolage_Grotesque',sans-serif] text-2xl sm:text-3xl font-bold text-center mb-4"
          >
            Perguntas Frequentes (Q&A)
          </h2>
          <p class="text-center text-slate-600 mb-10 text-sm">
            Tens alguma dúvida sobre a plataforma? Encontra aqui as respostas
            principais.
          </p>

          <div class="space-y-4" id="faq-container">
            <!-- Pergunta 1 -->
            <div
              class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-sm"
            >
              <button
                onclick="toggleFaq(1)"
                class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center focus:outline-none"
              >
                <span>O UniRoom cobra comissões pelo arrendamento?</span>
                <span id="icon-1" class="text-sky-700 text-xl font-bold"
                  >+</span
                >
              </button>
              <div
                id="content-1"
                class="hidden px-6 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3"
              >
                Não. O UniRoom é uma plataforma gratuita de divulgação e
                contacto. Toda a negociação, contrato e pagamento do alojamento
                é feito diretamente entre o estudante e o senhorio.
              </div>
            </div>

            <!-- Pergunta 2 -->
            <div
              class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-sm"
            >
              <button
                onclick="toggleFaq(2)"
                class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center focus:outline-none"
              >
                <span>Como posso colocar um quarto a arrendar?</span>
                <span id="icon-2" class="text-sky-700 text-xl font-bold"
                  >+</span
                >
              </button>
              <div
                id="content-2"
                class="hidden px-6 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3"
              >
                Basta acederes à página
                <a href="anunciar.php" class="text-sky-700 underline"
                  >Anunciar</a
                >, preencher os dados do imóvel, carregar as fotografias e
                submeter o formulário para ficar visível para os estudantes.
              </div>
            </div>

            <!-- Pergunta 3 -->
            <div
              class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-sm"
            >
              <button
                onclick="toggleFaq(3)"
                class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center focus:outline-none"
              >
                <span>Como sei se o quarto ainda está disponível?</span>
                <span id="icon-3" class="text-sky-700 text-xl font-bold"
                  >+</span
                >
              </button>
              <div
                id="content-3"
                class="hidden px-6 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3"
              >
                Podes enviar uma mensagem diretamente ao anunciante através do
                formulário de contacto presente na página de detalhes de cada
                quarto. O senhorio responder-te-á com a disponibilidade
                atualizada.
              </div>
            </div>

            <!-- Pergunta 4 -->
            <div
              class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-sm"
            >
              <button
                onclick="toggleFaq(4)"
                class="w-full px-6 py-4 text-left font-semibold flex justify-between items-center focus:outline-none"
              >
                <span>O site funciona para que cidades em Portugal?</span>
                <span id="icon-4" class="text-sky-700 text-xl font-bold"
                  >+</span
                >
              </button>
              <div
                id="content-4"
                class="hidden px-6 pb-4 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3"
              >
                Neste momento, o UniRoom destaca alojamentos nas principais
                cidades universitárias do país, tais como Coimbra, Aveiro, Porto
                e Faro, com planos de expansão contínua.
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- RODAPÉ -->
    <footer class="bg-slate-300 border-t border-slate-400">
      <div class="mx-auto max-w-6xl px-4 py-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-xs">
          <div class="flex flex-col gap-2">
            <h3 class="font-semibold text-sm">UniRoom</h3>
            <p>© 2026 UniRoom</p>
          </div>
          <div class="flex flex-col gap-2">
            <h3 class="font-semibold text-sm">Links rápidos</h3>
            <a href="index.php" class="hover:text-sky-800">Início</a>
            <a href="pesquisar.php" class="hover:text-sky-800">Pesquisar</a>
            <a href="anunciar.php" class="hover:text-sky-800">Anunciar</a>
          </div>
          <div class="flex flex-col gap-2">
            <h3 class="font-semibold text-sm">Contactos</h3>
            <a href="contactos.php" class="hover:text-sky-800">Contacte-nos</a>
            <p>Todos os direitos reservados</p>
          </div>
          <div class="flex flex-col gap-2">
            <h3 class="font-semibold text-sm">Social</h3>
            <a href="#" class="hover:text-sky-800">Instagram</a>
            <a href="#" class="hover:text-sky-800">Facebook</a>
          </div>
        </div>
      </div>
    </footer>

    <!-- SCRIPT PARA O FAQ INTERATIVO -->
    <script>
      function toggleFaq(id) {
        const content = document.getElementById(`content-${id}`);
        const icon = document.getElementById(`icon-${id}`);

        if (content.classList.contains("hidden")) {
          content.classList.remove("hidden");
          icon.textContent = "-";
        } else {
          content.classList.add("hidden");
          icon.textContent = "+";
        }
      }
    </script>
  </body>
</html>
