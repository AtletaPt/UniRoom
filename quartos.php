<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta
      name="description"
      content="Consulta os detalhes deste alojamento no UniRoom."
    />
    <title id="pagina-titulo">Apartamento T3 · UniRoom</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700&family=IBM+Plex+Sans:wght@400;500;600&display=swap"
    />

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="js/menu.js" defer></script>
  </head>

  <body
    class="min-h-screen flex flex-col bg-slate-100 text-slate-900 font-['IBM_Plex_Sans',sans-serif] antialiased"
  >
    <!-- CABEÇALHO -->
    <header class="bg-white border-b border-slate-200">
      <div
        class="mx-auto max-w-7xl px-4 py-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-3"
      >
        <a href="index.php" class="flex items-baseline gap-2">
          <span
            class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold tracking-tight"
          >
            UniRoom
          </span>

          <span
            class="hidden sm:inline text-xs uppercase tracking-widest text-slate-500"
          >
            encontra o teu quarto ideal
          </span>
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
              >
                Início
              </a>
            </li>

            <li>
              <a
                href="pesquisar.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
              >
                Pesquisar
              </a>
            </li>

            <li>
              <a
                href="anunciar.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
              >
                Anunciar
              </a>
            </li>

            <li>
              <a
                href="como-funciona.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
              >
                Como funciona?
              </a>
            </li>

            <li>
              <a
                href="contactos.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
              >
                Contactos
              </a>
            </li>

            <li>
              <a
                href="entrar-uniroom.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
              >
                Entrar
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="flex-1">
      <div class="mx-auto max-w-7xl px-4 py-8">
        <!-- CAMINHO DE NAVEGAÇÃO -->
        <nav
          aria-label="Trilho de navegação"
          class="mb-5 text-sm text-slate-500"
        >
          <a href="index.php" class="hover:text-sky-700">Início</a>

          <span class="mx-2">/</span>

          <a href="pesquisar.php" class="hover:text-sky-700">Pesquisar</a>

          <span class="mx-2">/</span>

          <span
            class="text-slate-800"
            aria-current="page"
            id="breadcrumb-titulo"
          >
            Apartamento T3
          </span>
        </nav>

        <!-- TÍTULO E PREÇO -->
        <section
          class="mb-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-7"
        >
          <div>
            <!-- ID 1: Subtítulo do topo -->
            <p
              id="subtitulo-topo"
              class="mb-2 text-sm font-semibold uppercase tracking-wider text-sky-700"
            >
              Alojamento · Coimbra
            </p>

            <!-- ID 2: Título principal -->
            <h1
              id="titulo-alojamento"
              class="font-['Bricolage_Grotesque',sans-serif] text-3xl sm:text-4xl font-bold tracking-tight"
            >
              Apartamento T3
            </h1>

            <!-- ID 3: Detalhes -->
            <p id="detalhes-quartos-texto" class="mt-2 text-slate-600">
              Apartamento T3 com 1 quarto disponível · 1 casa de banho · Sem
              elevador
            </p>

            <p class="mt-3 text-sm text-slate-600">
              <span aria-hidden="true">📍</span>

              <!-- ID 4: Link do Google Maps -->
              <a
                id="link-morada"
                href="https://www.google.com/maps/search/?api=1&query=Rua+do+ISCAC+Sao+Martinho+do+Bispo+Coimbra"
                target="_blank"
                rel="noopener"
                class="text-sky-700 underline decoration-slate-300 underline-offset-4 hover:text-sky-900"
              >
                Rua do ISCAC, São Martinho do Bispo, Coimbra
              </a>
            </p>
          </div>

          <div class="sm:text-right">
            <p class="text-sm text-slate-500">Preço mensal</p>

            <!-- ID 5: Preço -->
            <p id="preco-alojamento" class="text-3xl font-bold text-sky-800">
              250 €
              <span class="text-base font-normal text-slate-500">/mês</span>
            </p>
          </div>
        </section>

        <!-- GALERIA DE FOTOGRAFIAS -->
        <section
          id="galeria"
          aria-label="Fotografias do alojamento"
          class="mb-8"
        >
          <div
            id="galeria-container"
            class="grid grid-cols-1 gap-3 md:grid-cols-2"
          >
            <!-- A grelha e as imagens serão geridas dinamicamente pelo JavaScript -->
          </div>
        </section>

        <!-- MODAL LIGHTBOX (Ecrã inteiro para ver fotos em grande com setas) -->
        <div
          id="lightbox"
          class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center p-4"
        >
          <!-- Botão Fechar -->
          <button
            onclick="fecharLightbox()"
            class="absolute top-5 right-5 text-white bg-white/10 hover:bg-white/20 rounded-full p-3 transition-colors"
            aria-label="Fechar galeria"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="w-6 h-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>

          <!-- Botão Anterior -->
          <button
            onclick="mudarFoto(-1)"
            class="absolute left-4 md:left-8 text-white bg-white/10 hover:bg-white/20 rounded-full p-3 transition-colors"
            aria-label="Foto anterior"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="w-6 h-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15 19l-7-7 7-7"
              />
            </svg>
          </button>

          <!-- Imagem em Destaque no Modal -->
          <div class="max-w-5xl max-h-[85vh] flex flex-col items-center">
            <img
              id="lightbox-img"
              src=""
              alt="Fotografia em tamanho grande"
              class="max-h-[75vh] max-w-full object-contain rounded-lg shadow-2xl"
            />
            <p
              id="lightbox-counter"
              class="text-white mt-3 text-sm font-medium tracking-wide"
            ></p>
          </div>

          <!-- Botão Seguinte -->
          <button
            onclick="mudarFoto(1)"
            class="absolute right-4 md:right-8 text-white bg-white/10 hover:bg-white/20 rounded-full p-3 transition-colors"
            aria-label="Foto seguinte"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="w-6 h-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9 5l7 7-7 7"
              />
            </svg>
          </button>
        </div>
        <!-- CONTEÚDO PRINCIPAL E PAINEL LATERAL -->
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
          <!-- COLUNA PRINCIPAL -->
          <div class="min-w-0 space-y-6 lg:col-span-2">
            <!-- NAVEGAÇÃO DAS SECÇÕES -->
            <nav
              aria-label="Secções do anúncio"
              class="rounded-xl border border-slate-200 bg-white p-3"
            >
              <ul class="flex flex-wrap gap-2 text-sm font-medium">
                <li>
                  <a
                    href="#descricao"
                    class="inline-block rounded-md bg-sky-700 px-4 py-2 text-white"
                  >
                    Descrição
                  </a>
                </li>

                <li>
                  <a
                    href="#caracteristicas"
                    class="inline-block rounded-md px-4 py-2 text-sky-800 hover:bg-sky-50"
                  >
                    Características
                  </a>
                </li>

                <li>
                  <a
                    href="#despesas"
                    class="inline-block rounded-md px-4 py-2 text-sky-800 hover:bg-sky-50"
                  >
                    Despesas
                  </a>
                </li>

                <li>
                  <a
                    href="#contrato"
                    class="inline-block rounded-md px-4 py-2 text-sky-800 hover:bg-sky-50"
                  >
                    Contrato
                  </a>
                </li>
              </ul>
            </nav>

            <!-- DESCRIÇÃO -->
            <section
              id="descricao"
              class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-7"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                O teu próximo alojamento
              </h2>

              <p
                id="texto-descricao"
                class="mt-4 leading-relaxed text-slate-600"
              >
                Apartamento localizado a cerca de 5 minutos do ISCAC e da ESAC.
                Tem transportes públicos e minimercado nas proximidades,
                permitindo chegar facilmente aos principais serviços da zona.
              </p>
            </section>

            <!-- CARACTERÍSTICAS -->
            <section
              id="caracteristicas"
              class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-7"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                Características do alojamento
              </h2>

              <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-lg bg-slate-50 p-4">
                  <p class="text-sm text-slate-500">Área do quarto</p>
                  <p class="mt-1 font-semibold">19 m²</p>
                </div>

                <div class="rounded-lg bg-slate-50 p-4">
                  <p class="text-sm text-slate-500">Tipologia</p>
                  <p class="mt-1 font-semibold">Apartamento T3</p>
                </div>

                <div class="rounded-lg bg-slate-50 p-4">
                  <p class="text-sm text-slate-500">Quartos disponíveis</p>
                  <p class="mt-1 font-semibold">1 quarto</p>
                </div>

                <div class="rounded-lg bg-slate-50 p-4">
                  <p class="text-sm text-slate-500">Casa de banho</p>
                  <p class="mt-1 font-semibold">1 casa de banho</p>
                </div>

                <div class="rounded-lg bg-slate-50 p-4">
                  <p class="text-sm text-slate-500">Internet</p>
                  <p class="mt-1 font-semibold">Wi-Fi</p>
                </div>

                <div class="rounded-lg bg-slate-50 p-4">
                  <p class="text-sm text-slate-500">Espaço exterior</p>
                  <p class="mt-1 font-semibold">Disponível</p>
                </div>
              </div>
            </section>

            <!-- DESPESAS -->
            <section
              id="despesas"
              class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-7"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                Despesas mensais
              </h2>

              <p class="mt-2 text-sm text-slate-500">
                Consulta quais os encargos incluídos no valor mensal.
              </p>

              <div
                class="mt-5 overflow-hidden rounded-lg border border-slate-200"
              >
                <table class="w-full text-left text-sm">
                  <tbody class="divide-y divide-slate-200">
                    <tr>
                      <th scope="row" class="px-4 py-3 font-medium">Água</th>
                      <td class="px-4 py-3 text-slate-600">
                        Não incluída no preço
                      </td>
                    </tr>

                    <tr>
                      <th scope="row" class="px-4 py-3 font-medium">
                        Eletricidade
                      </th>
                      <td class="px-4 py-3 text-slate-600">
                        Não incluída no preço
                      </td>
                    </tr>

                    <tr>
                      <th scope="row" class="px-4 py-3 font-medium">
                        Internet
                      </th>
                      <td class="px-4 py-3 text-slate-600">
                        Incluída no preço
                      </td>
                    </tr>

                    <tr>
                      <th scope="row" class="px-4 py-3 font-medium">Limpeza</th>
                      <td class="px-4 py-3 text-slate-600">
                        Incluída no preço
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <!-- CONTRATO -->
            <section
              id="contrato"
              class="scroll-mt-6 rounded-xl border border-slate-200 bg-white p-5 sm:p-7"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                Contrato
              </h2>

              <p class="mt-4 leading-relaxed text-slate-600">
                O arrendamento será formalizado através de contrato, onde
                ficarão definidos os detalhes da estadia, as condições de
                pagamento e os direitos e deveres do senhorio e do estudante.
              </p>

              <p class="mt-3 text-sm text-slate-500">
                Para obter informações sobre as condições específicas, contacta
                diretamente o anunciante.
              </p>
            </section>
          </div>

          <!-- PAINEL LATERAL DO ANUNCIANTE -->
          <aside
            class="lg:sticky lg:top-6 rounded-xl border border-sky-200 bg-white p-5 shadow-sm sm:p-6"
          >
            <div class="flex items-center gap-4 border-b border-slate-200 pb-5">
              <div
                class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-2xl text-slate-500"
                aria-hidden="true"
              >
                👤
              </div>

              <div>
                <h2 id="nome-anunciante" class="font-semibold">Alda Santos</h2>

                <p class="mt-1 text-sm text-slate-500">Anunciante particular</p>
              </div>
            </div>

            <div class="py-4">
              <p class="text-sm text-slate-500">
                Tem alguma questão sobre este alojamento?
              </p>

              <h3 class="mt-1 text-xl font-bold">Contacta o anunciante</h3>
            </div>

            <!-- FORMULÁRIO DE CONTACTO -->
            <form action="#" method="post" class="flex flex-col gap-4">
              <div class="flex flex-col gap-1">
                <label for="nome" class="text-sm font-medium">
                  Nome <span class="text-red-600">*</span>
                </label>

                <input
                  id="nome"
                  name="nome"
                  type="text"
                  required
                  autocomplete="name"
                  placeholder="O teu nome"
                  class="w-full rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                />
              </div>

              <div class="flex flex-col gap-1">
                <label for="email" class="text-sm font-medium">
                  E-mail <span class="text-red-600">*</span>
                </label>

                <input
                  id="email"
                  name="email"
                  type="email"
                  required
                  autocomplete="email"
                  placeholder="nome@exemplo.pt"
                  class="w-full rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                />
              </div>

              <div class="flex flex-col gap-1">
                <label for="telefone" class="text-sm font-medium">
                  Número de telemóvel
                </label>

                <input
                  id="telefone"
                  name="telefone"
                  type="tel"
                  autocomplete="tel"
                  placeholder="+351 9xx xxx xxx"
                  class="w-full rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                />
              </div>

              <div class="flex flex-col gap-1">
                <label for="mensagem" class="text-sm font-medium">
                  Mensagem <span class="text-red-600">*</span>
                </label>

                <textarea
                  id="mensagem"
                  name="mensagem"
                  rows="5"
                  required
                  class="w-full resize-y rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                >
                Olá, tenho interesse neste alojamento e gostaria de obter mais informações. Obrigado.</textarea
                >
              </div>

              <p class="text-xs leading-relaxed text-slate-500">
                Os dados serão utilizados apenas para permitir o contacto entre
                o estudante e o anunciante. Esta versão do formulário é
                demonstrativa e ainda não envia mensagens.
              </p>

              <button
                type="submit"
                class="rounded-lg bg-sky-700 px-5 py-3 font-semibold text-white hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-600 focus:ring-offset-2"
              >
                Enviar mensagem
              </button>
            </form>
          </aside>
        </div>

        <!-- DESTAQUES RECENTES -->
        <section class="mt-12 border-t border-slate-200 pt-10">
          <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
            <div>
              <p
                class="text-sm font-semibold uppercase tracking-wider text-sky-700"
              >
                Podes também gostar
              </p>

              <h2
                class="mt-1 font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
              >
                Destaques recentes
              </h2>
            </div>

            <a
              href="pesquisar.php"
              class="text-sm font-semibold text-sky-700 hover:text-sky-900"
            >
              Ver todos os alojamentos →
            </a>
          </div>

          <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-5">
            <!-- CARTÃO 1 -->
            <article
              class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
            >
              <a href="quartos.php?id=quarto-1" class="block">
                <img
                  src="imagens/quarto-1.1.webp"
                  alt="Quarto em Coimbra"
                  class="h-36 w-full object-cover"
                  loading="lazy"
                />

                <div class="p-4">
                  <p class="text-xs font-semibold text-sky-700">COIMBRA</p>

                  <h3 class="mt-1 font-semibold">Quarto (T3)</h3>

                  <p class="text-sm text-slate-500">ISCAC / ESAC</p>

                  <p class="mt-3 font-bold text-sky-800">250 €/mês</p>
                </div>
              </a>
            </article>

            <!-- CARTÃO 2 -->
            <article
              class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
            >
              <a href="quartos.php?id=estudio-1" class="block">
                <img
                  src="imagens/estudio-1.1.webp"
                  alt="Estúdio em Coimbra"
                  class="h-36 w-full object-cover"
                  loading="lazy"
                />

                <div class="p-4">
                  <p class="text-xs font-semibold text-sky-700">COIMBRA</p>

                  <h3 class="mt-1 font-semibold">Estúdio</h3>

                  <p class="text-sm text-slate-500">Polo 2</p>

                  <p class="mt-3 font-bold text-sky-800">500 €/mês</p>
                </div>
              </a>
            </article>

            <!-- CARTÃO 3 -->
            <article
              class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
            >
              <a href="quartos.php?id=quarto-2" class="block">
                <img
                  src="imagens/quarto-2.1.webp"
                  alt="Quarto em Aveiro"
                  class="h-36 w-full object-cover"
                  loading="lazy"
                />

                <div class="p-4">
                  <p class="text-xs font-semibold text-sky-700">AVEIRO</p>

                  <h3 class="mt-1 font-semibold">Quarto (T4)</h3>

                  <p class="text-sm text-slate-500">Universidade de Aveiro</p>

                  <p class="mt-3 font-bold text-sky-800">320 €/mês</p>
                </div>
              </a>
            </article>

            <!-- CARTÃO 4 -->
            <article
              class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
            >
              <a href="quartos.php?id=quarto-3" class="block">
                <img
                  src="imagens/quarto-3.1.webp"
                  alt="Quarto em Faro"
                  class="h-36 w-full object-cover"
                  loading="lazy"
                />

                <div class="p-4">
                  <p class="text-xs font-semibold text-sky-700">FARO</p>

                  <h3 class="mt-1 font-semibold">Quarto (T2)</h3>

                  <p class="text-sm text-slate-500">Penha</p>

                  <p class="mt-3 font-bold text-sky-800">350 €/mês</p>
                </div>
              </a>
            </article>

            <!-- CARTÃO 5 -->
            <article
              class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"
            >
              <a href="quartos.php?id=estudio-2" class="block">
                <img
                  src="imagens/estudio-2.1.webp"
                  alt="Estúdio no Porto"
                  class="h-36 w-full object-cover"
                  loading="lazy"
                />

                <div class="p-4">
                  <p class="text-xs font-semibold text-sky-700">PORTO</p>

                  <h3 class="mt-1 font-semibold">Estúdio</h3>

                  <p class="text-sm text-slate-500">FAUP</p>

                  <p class="mt-3 font-bold text-sky-800">460 €/mês</p>
                </div>
              </a>
            </article>
          </div>
        </section>
      </div>
    </main>

    <!-- RODAPÉ -->
    <footer class="mt-8 border-t border-slate-300 bg-slate-300">
      <div
        class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-8 text-center text-xs sm:grid-cols-4"
      >
        <div class="flex flex-col gap-2">
          <h2 class="text-sm font-semibold">UniRoom</h2>

          <p>© 2026 UniRoom</p>
        </div>

        <div class="flex flex-col gap-2">
          <h2 class="text-sm font-semibold">Links rápidos</h2>

          <a href="index.php" class="hover:text-sky-800">Início</a>

          <a href="pesquisar.php" class="hover:text-sky-800">Pesquisar</a>

          <a href="anunciar.php" class="hover:text-sky-800">Anunciar</a>
        </div>

        <div class="flex flex-col gap-2">
          <h2 class="text-sm font-semibold">Contactos</h2>

          <a href="contactos.php" class="hover:text-sky-800">Contacte-nos</a>

          <p>Todos os direitos reservados</p>
        </div>

        <div class="flex flex-col gap-2">
          <h2 class="text-sm font-semibold">Social</h2>

          <a href="#" class="hover:text-sky-800">Instagram</a>

          <a href="#" class="hover:text-sky-800">Facebook</a>
        </div>
      </div>
    </footer>
    <!-- Javascript para atualizar o conteúdo da página com base no ID do quarto -->
    <script>
      // 1. Dados de todos os alojamentos
      const dadosAlojamentos = {
        "quarto-1": {
          titulo: "Quarto (T3)",
          subtitulo: "Alojamento · Coimbra",
          preco: "250 €",
          moradaTexto: "Rua do ISCAC, São Martinho do Bispo, Coimbra",
          moradaLink:
            "https://www.google.com/maps/search/?api=1&query=Rua+do+ISCAC+Sao+Martinho+do+Bispo+Coimbra",
          detalhes:
            "Apartamento T3 com 1 quarto disponível · 1 casa de banho · Sem elevador",
          descricao:
            "Apartamento localizado a cerca de 5 minutos do ISCAC e da ESAC. Tem transportes públicos e minimercado nas proximidades.",
          anunciante: "Alda Santos",
          imagens: [
            "imagens/quarto-1.1.webp",
            "imagens/quarto-1.2.webp",
            "imagens/quarto-1.3.webp",
            "imagens/quarto-1.4.webp",
            "imagens/quarto-1.5.webp",
            "imagens/quarto-1.6.webp",
          ],
        },
        "estudio-1": {
          titulo: "Estúdio",
          subtitulo: "Alojamento · Coimbra",
          preco: "500 €",
          moradaTexto: "Polo 2, Coimbra",
          moradaLink:
            "https://www.google.com/maps/search/?api=1&query=Polo+2+Coimbra",
          detalhes: "Estúdio moderno · 1 casa de banho · Cozinha privada",
          descricao:
            "Estúdio autónomo e moderno localizado junto ao Polo 2 da Universidade de Coimbra. Ideal para total privacidade.",
          anunciante: "Carlos Ferreira",
          imagens: [
            "imagens/estudio-1.1.webp",
            "imagens/estudio-1.2.webp",
            "imagens/estudio-1.3.webp",
            "imagens/estudio-1.4.webp",
            "imagens/estudio-1.5.webp",
            "imagens/estudio-1.6.webp",
          ],
        },
        "quarto-2": {
          titulo: "Quarto (T4)",
          subtitulo: "Alojamento · Aveiro",
          preco: "320 €",
          moradaTexto: "São Bernardo, Aveiro",
          moradaLink:
            "https://www.google.com/maps/search/?api=1&query=Sao+Bernardo+Aveiro",
          detalhes: "Quarto em apartamento T4 · Totalmente mobilado",
          descricao:
            "Quarto confortável em zona calma de São Bernardo, a poucos minutos da Universidade de Aveiro.",
          anunciante: "Maria João Pires",
          imagens: [
            "imagens/quarto-2.1.webp",
            "imagens/quarto-2.2.webp",
            "imagens/quarto-2.3.webp",
            "imagens/quarto-2.4.webp",
            "imagens/quarto-2.5.webp",
            "imagens/quarto-2.6.webp",
          ],
        },
        "quarto-3": {
          titulo: "Quarto (T2)",
          subtitulo: "Alojamento · Faro",
          preco: "350 €",
          moradaTexto: "Penha, Faro",
          moradaLink:
            "https://www.google.com/maps/search/?api=1&query=Penha+Faro",
          detalhes: "Quarto em T2 · Perto da Penha",
          descricao:
            "Quarto luminoso situado na zona da Penha em Faro, ideal para estudantes da Universidade do Algarve.",
          anunciante: "Manuel Silvestre",
          imagens: [
            "imagens/quarto-3.1.webp",
            "imagens/quarto-3.2.webp",
            "imagens/quarto-3.3.webp",
            "imagens/quarto-3.4.webp",
            "imagens/quarto-3.5.webp",
            "imagens/quarto-3.6.webp",
            "imagens/quarto-3.7.webp",
          ],
        },
        "estudio-2": {
          titulo: "Estúdio",
          subtitulo: "Alojamento · Porto",
          preco: "460 €",
          moradaTexto: "Amial, Porto",
          moradaLink:
            "https://www.google.com/maps/search/?api=1&query=Amial+Porto+FAUP",
          detalhes: "Estúdio independente · Zona do Amial",
          descricao:
            "Estúdio acolhedor e totalmente equipado na zona do Amial, com excelentes acessos para a FAUP e polos do Porto.",
          anunciante: "Ana Rita Sousa",
          imagens: [
            "imagens/estudio-2.1.webp",
            "imagens/estudio-2.2.webp",
            "imagens/estudio-2.3.webp",
            "imagens/estudio-2.4.webp",
          ],
        },
      };

      // 2. Ler ID do URL
      const urlParams = new URLSearchParams(window.location.search);
      const idQuarto = urlParams.get("id") || "quarto-1";
      const alojamento =
        dadosAlojamentos[idQuarto] || dadosAlojamentos["quarto-1"];

      // 3. Preencher textos gerais da página
      document.getElementById("pagina-titulo").textContent =
        `${alojamento.titulo} · UniRoom`;
      document.getElementById("breadcrumb-titulo").textContent =
        alojamento.titulo;
      document.getElementById("subtitulo-topo").textContent =
        alojamento.subtitulo;
      document.getElementById("titulo-alojamento").textContent =
        alojamento.titulo;
      document.getElementById("detalhes-quartos-texto").textContent =
        alojamento.detalhes;

      const linkMorada = document.getElementById("link-morada");
      linkMorada.textContent = alojamento.moradaTexto;
      linkMorada.href = alojamento.moradaLink;

      document.getElementById("preco-alojamento").innerHTML =
        `${alojamento.preco} <span class="text-base font-normal text-slate-500">/mês</span>`;
      document.getElementById("texto-descricao").textContent =
        alojamento.descricao;
      document.getElementById("nome-anunciante").textContent =
        alojamento.anunciante;

      // 4. Renderizar a Galeria Dinamicamente com base no número de fotos
      const galeriaContainer = document.getElementById("galeria-container");
      const fotos = alojamento.imagens;
      const totalFotos = fotos.length;

      let htmlGaleria = "";

      if (totalFotos >= 5) {
        // Caso tenha 5 ou mais fotos: Mostra 1 principal + 4 secundárias (a última com o botão "Ver todas")
        htmlGaleria = `
      <figure class="overflow-hidden rounded-xl bg-slate-200 md:row-span-2 cursor-pointer" onclick="abrirLightbox(0)">
        <img src="${fotos[0]}" alt="Foto principal" class="h-64 w-full object-cover sm:h-80 md:h-full md:min-h-[420px] transition-transform duration-300" />
      </figure>
      <div class="grid grid-cols-2 gap-3">
        <figure class="overflow-hidden rounded-xl bg-slate-200 cursor-pointer" onclick="abrirLightbox(1)">
          <img src="${fotos[1]}" alt="Foto 2" class="h-40 w-full object-cover sm:h-48  transition-transform duration-300" loading="lazy" />
        </figure>
        <figure class="overflow-hidden rounded-xl bg-slate-200 cursor-pointer" onclick="abrirLightbox(2)">
          <img src="${fotos[2]}" alt="Foto 3" class="h-40 w-full object-cover sm:h-48  transition-transform duration-300" loading="lazy" />
        </figure>
        <figure class="overflow-hidden rounded-xl bg-slate-200 cursor-pointer" onclick="abrirLightbox(3)">
          <img src="${fotos[3]}" alt="Foto 4" class="h-40 w-full object-cover sm:h-48  transition-transform duration-300" loading="lazy" />
        </figure>
        <figure class="relative overflow-hidden rounded-xl bg-slate-200 cursor-pointer" onclick="abrirLightbox(4)">
          <img src="${fotos[4]}" alt="Foto 5" class="h-40 w-full object-cover sm:h-48" loading="lazy" />
          <div class="absolute inset-0 flex items-center justify-center bg-slate-950/55 text-center font-semibold text-white hover:bg-slate-950/65 transition-colors">
            Ver todas as fotografias (${totalFotos})
          </div>
        </figure>
      </div>`;
      } else {
        // Caso tenha menos de 5 fotos: Mostra apenas os quadrados correspondentes
        htmlGaleria = `
      <figure class="overflow-hidden rounded-xl bg-slate-200 md:row-span-2 cursor-pointer" onclick="abrirLightbox(0)">
        <img src="${fotos[0]}" alt="Foto principal" class="h-64 w-full object-cover sm:h-80 md:h-full md:min-h-[420px] transition-transform duration-300" />
      </figure>
      <div class="grid grid-cols-2 gap-3">`;
        for (let i = 1; i < totalFotos; i++) {
          htmlGaleria += `
        <figure class="overflow-hidden rounded-xl bg-slate-200 cursor-pointer" onclick="abrirLightbox(${i})">
          <img src="${fotos[i]}" alt="Foto ${i + 1}" class="h-40 w-full object-cover sm:h-48  transition-transform duration-300" loading="lazy" />
        </figure>`;
        }
        htmlGaleria += `</div>`;
      }

      galeriaContainer.innerHTML = htmlGaleria;

      // 5. Lógica do Modal / Lightbox
      let indiceAtual = 0;

      function abrirLightbox(index) {
        indiceAtual = index;
        atualizarLightboxImg();
        document.getElementById("lightbox").classList.remove("hidden");
        document.getElementById("lightbox").classList.add("flex");
        document.body.style.overflow = "hidden"; // Evita scroll por trás do modal
      }

      function fecharLightbox() {
        document.getElementById("lightbox").classList.add("hidden");
        document.getElementById("lightbox").classList.remove("flex");
        document.body.style.overflow = "auto";
      }

      function mudarFoto(direcao) {
        indiceAtual += direcao;
        if (indiceAtual < 0) {
          indiceAtual = fotos.length - 1;
        } else if (indiceAtual >= fotos.length) {
          indiceAtual = 0; // Volta à primeira se estiver na última
        }
        atualizarLightboxImg();
      }
      function atualizarLightboxImg() {
        document.getElementById("lightbox-img").src = fotos[indiceAtual];
        document.getElementById("lightbox-counter").textContent =
          `${indiceAtual + 1} / ${fotos.length}`;
      }

      // Fechar modal ao pressionar a tecla 'Esc' ou mudar com as setas do teclado
      document.addEventListener("keydown", function (e) {
        if (document.getElementById("lightbox").classList.contains("flex")) {
          if (e.key === "Escape") fecharLightbox();
          if (e.key === "ArrowLeft") mudarFoto(-1);
          if (e.key === "ArrowRight") mudarFoto(1);
        }
      });
    </script>
  </body>
</html>
