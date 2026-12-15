<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Início · UniRoom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap"
    />
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/menu.js" defer></script>
  </head>
  <body
    class="bg-slate-100 text-slate-900 font-['IBM_Plex_Sans',sans-serif] antialiased min-h-screen flex flex-col"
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
        <!-- Botão do menu: só visível em ecrãs pequenos; o comportamento está em js/menu.js -->
        <button
          type="button"
          id="menu-botao"
          aria-expanded="false"
          aria-controls="menu-principal"
          class="md:hidden rounded border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 aria-expanded:bg-slate-900 aria-expanded:text-white aria-expanded:border-slate-900"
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
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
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
    <main class="flex-1 pt-10">
      <section
        class="bg-[url('imagens/fundo.jpeg')] bg-cover bg-center bg-no-repeat border-b border-slate-300"
      >
        <div
          class="relative z-10 min-h-[500px] flex items-center justify-center px-4 py-12"
        >
          <div
            class="w-full max-w-2xl bg-sky-950/75 backdrop-blur-sm rounded-3xl p-8 sm:p-12 flex flex-col items-center text-center gap-6 shadow-xl"
          >
            <h1
              class="font-['Bricolage_Grotesque',sans-serif] text-3xl sm:text-4xl font-bold tracking-tight text-white"
            >
              Encontra o teu próximo quarto
            </h1>

            <!-- Barra de pesquisa -->
            <form
              action="pesquisar.php"
              method="get"
              class="w-full max-w-md flex items-center bg-white border border-slate-300 rounded shadow-sm focus-within:ring-2 focus-within:ring-sky-600"
            >
              <input
                type="search"
                name="pesquisa"
                placeholder="Zona, universidade, localização ..."
                aria-label="Pesquisar por zona, universidade ou localização"
                class="flex-1 min-w-0 px-3 py-3 text-sm bg-transparent outline-none"
              />

              <button
                type="submit"
                aria-label="Pesquisar"
                class="px-4 py-3 text-sky-700 hover:text-sky-900"
              >
                <!-- Ícone de pesquisa -->
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  width="21"
                  height="21"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <circle cx="11" cy="11" r="7" />
                  <path d="m20 20-4-4" />
                </svg>
              </button>
            </form>

            <p class="text-base sm:text-lg font-semibold text-white">
              "Alojamento universitário mais simples"
            </p>
          </div>
        </div>
      </section>

      <!-- DESTAQUES RECENTES -->

      <section class="bg-slate-50 border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-6 py-16">
          <h2
            class="font-['Bricolage_Grotesque',sans-serif] text-2xl sm:text-3xl font-bold text-center mb-10"
          >
            Destaques recentes
          </h2>

          <div
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-6"
          >
            <article
              class="relative bg-white border border-slate-300 rounded-xl overflow-visible shadow-sm hover:shadow-md transition-shadow h-full"
            >
              <span
                class="absolute -top-3 left-0 rounded bg-slate-600 text-white text-sm font-semibold px-4 py-1"
              >
                Coimbra
              </span>

              <a href="quartos.php?id=quarto-1" class="block pt-7 h-full">
                <div
                  class="h-40 flex items-center justify-center bg-slate-100 text-sm text-slate-500 rounded-t-lg"
                >
                  <img
                    src="imagens/quarto-1.1.webp"
                    alt="Imagem de quarto em T3 - São Martinho do Bispo, Coimbra"
                    class="w-full h-full object-cover"
                  />
                </div>

                <div class="p-4 text-sm leading-relaxed">
                  <h3 class="font-semibold text-base mb-1">Quarto (T3)</h3>
                  <p class="text-slate-600">ISCAC/ESAC</p>
                  <p class="font-bold text-sky-800 text-base mt-2">250€/mês</p>
                </div>
              </a>
            </article>

            <article
              class="relative bg-white border border-slate-300 rounded-xl overflow-visible shadow-sm hover:shadow-md transition-shadow h-full"
            >
              <span
                class="absolute -top-3 left-0 rounded bg-slate-600 text-white text-sm font-semibold px-4 py-1"
              >
                Coimbra
              </span>

              <a href="quartos.php?id=estudio-1" class="block pt-7 h-full">
                <div
                  class="h-40 flex items-center justify-center bg-slate-100 text-sm text-slate-500 rounded-t-lg"
                >
                  <img
                    src="imagens/estudio-1.1.webp"
                    alt="Imagem de Estúdio - Polo 2, Coimbra"
                    class="w-full h-full object-cover"
                  />
                </div>

                <div class="p-4 text-sm leading-relaxed">
                  <h3 class="font-semibold text-base mb-1">Estúdio</h3>
                  <p class="text-slate-600">Polo 2</p>
                  <p class="font-bold text-slate-800 text-base mt-2">
                    500€/mês
                  </p>
                </div>
              </a>
            </article>

            <article
              class="relative bg-white border border-slate-300 rounded-xl overflow-visible shadow-sm hover:shadow-md transition-shadow h-full"
            >
              <span
                class="absolute -top-3 left-0 rounded bg-slate-600 text-white text-sm font-semibold px-4 py-1"
              >
                Aveiro
              </span>

              <a href="quartos.php?id=quarto-2" class="block pt-7 h-full">
                <div
                  class="h-40 flex items-center justify-center bg-slate-100 text-sm text-slate-500 rounded-t-lg"
                >
                  <img
                    src="imagens/quarto-2.1.webp"
                    alt="Imagem de quarto em T4 - São Bernardo, Aveiro"
                    class="w-full h-full object-cover"
                  />
                </div>

                <div class="p-4 text-sm leading-relaxed">
                  <h3 class="font-semibold text-base mb-1">Quarto (T4)</h3>
                  <p class="text-slate-600">São Bernardo</p>
                  <p class="font-bold text-slate-800 text-base mt-2">
                    320€/mês
                  </p>
                </div>
              </a>
            </article>

            <article
              class="relative bg-white border border-slate-300 rounded-xl overflow-visible shadow-sm hover:shadow-md transition-shadow h-full"
            >
              <span
                class="absolute -top-3 left-0 rounded bg-slate-600 text-white text-sm font-semibold px-4 py-1"
              >
                Faro
              </span>

              <a href="quartos.php?id=quarto-3" class="block pt-7 h-full">
                <div
                  class="h-40 flex items-center justify-center bg-slate-100 text-sm text-slate-500 rounded-t-lg"
                >
                  <img
                    src="imagens/quarto-3.1.webp"
                    alt="Imagem de quarto em T2 - Penha, Faro"
                    class="w-full h-full object-cover"
                  />
                </div>

                <div class="p-4 text-sm leading-relaxed">
                  <h3 class="font-semibold text-base mb-1">Quarto (T2)</h3>
                  <p class="text-slate-600">Penha</p>
                  <p class="font-bold text-slate-800 text-base mt-2">
                    350€/mês
                  </p>
                </div>
              </a>
            </article>

            <article
              class="relative bg-white border border-slate-300 rounded-xl overflow-visible shadow-sm hover:shadow-md transition-shadow h-full"
            >
              <span
                class="absolute -top-3 left-0 rounded bg-slate-600 text-white text-sm font-semibold px-4 py-1"
              >
                Porto
              </span>

              <a href="quartos.php?id=estudio-2" class="block pt-7 h-full">
                <div
                  class="h-40 flex items-center justify-center bg-slate-100 text-sm text-slate-500 rounded-t-lg"
                >
                  <img
                    src="imagens/estudio-2.1.webp"
                    alt="Imagem de estúdio - Amial, Porto"
                    class="w-full h-full object-cover"
                  />
                </div>

                <div class="p-4 text-sm leading-relaxed">
                  <h3 class="font-semibold text-base mb-1">Estúdio</h3>
                  <p class="text-slate-600">FAUP</p>
                  <p class="font-bold text-slate-800 text-base mt-2">
                    460€/mês
                  </p>
                </div>
              </a>
            </article>
          </div>

          <div class="flex justify-center mt-10">
            <a
              href="pesquisar.php"
              class="rounded-lg bg-sky-700 text-white font-semibold px-7 py-3 hover:bg-sky-800 transition-colors"
            >
              Ver mais
            </a>
          </div>
        </div>
      </section>

      <!-- TESTEMUNHOS -->
      <section class="bg-blue-100 border-b border-slate-300">
        <div class="mx-auto max-w-6xl px-4 py-8">
          <h2
            class="font-['Bricolage_Grotesque',sans-serif] text-xl font-bold text-center mb-10"
          >
            Testemunhos
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
            <article class="py-3">
              <h3
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                Estudante
              </h3>

              <p class="text-sm mt-3 text-slate-700">
                "Estava com imensas dificuldades em encontrar um quarto perto da
                universidade, até descobrir o UniRoom. Consegui comparar vários
                alojamentos, consultar os preços e contactar diretamente os
                proprietários. Em poucos dias encontrei o quarto ideal para mim!
                Tornou todo o processo muito mais simples e rápido."
              </p>
            </article>

            <article class="py-3">
              <h3
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                Estudante
              </h3>

              <p class="text-sm mt-3 text-slate-700">
                "Mudar de cidade para estudar foi um grande desafio,
                especialmente na procura de alojamento. Com o UniRoom consegui
                encontrar várias opções dentro do meu orçamento e numa
                localização conveniente. Gostei bastante da facilidade de
                utilização da plataforma e da possibilidade de falar diretamente
                com os senhorios. Recomendo a todos os estudantes!"
              </p>
            </article>

            <article class="py-3">
              <h3
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                Senhorio
              </h3>

              <p class="text-sm mt-3 text-slate-700">
                "O UniRoom facilitou bastante o processo de arrendamento dos
                meus quartos. Consegui divulgar os meus imóveis de forma
                simples, chegar a mais estudantes interessados e contactar
                diretamente com potenciais inquilinos. A plataforma é intuitiva
                e poupa-me muito tempo na procura de pessoas para os meus
                alojamentos. Sem dúvida, uma excelente ferramenta para
                senhorios!"
              </p>
            </article>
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

            <a href="contactos.php" class="hover:text-sky-800">
              Contacte-nos
            </a>

            <p>Todos os direitos reservados</p>
          </div>

          <div class="flex flex-col gap-2">
            <h3 class="font-semibold text-sm">Social</h3>

            <a href="#" class="hover:text-sky-800"> Instagram </a>

            <a href="#" class="hover:text-sky-800"> Facebook </a>
          </div>
        </div>
      </div>
    </footer>
  </body>
</html>
