<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pesquisar alojamentos · UniRoom</title>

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
          class="md:hidden rounded border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 aria-expanded:bg-slate-900 aria-expanded:text-white aria-expanded:border-slate-900"
        >
          <span id="menu-icone" aria-hidden="true">☰</span>
          Menu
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
                aria-current="page"
                class="block rounded px-3 py-1.5 bg-sky-700 text-white font-medium"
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

    <main class="flex-1 pt-24">
      <!-- INTRODUÇÃO E PESQUISA -->
      <section class="bg-sky-950 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 py-10 sm:py-12">
          <p
            class="text-sky-200 text-xs font-semibold uppercase tracking-[0.2em] mb-3"
          >
            Pesquisa de alojamento
          </p>

          <h1
            class="font-['Bricolage_Grotesque',sans-serif] text-3xl sm:text-4xl font-bold"
          >
            Encontra um espaço para ti.
          </h1>

          <p class="text-sky-100 mt-2 max-w-2xl">
            Compara quartos e estúdios e encontra uma opção adequada à tua vida
            académica.
          </p>

          <form
            id="pesquisa-form"
            class="mt-6 max-w-3xl flex flex-col sm:flex-row gap-2"
          >
            <label for="pesquisa" class="sr-only">
              Pesquisar por cidade, zona ou universidade
            </label>

            <input
              id="pesquisa"
              name="pesquisa"
              type="search"
              placeholder="Ex.: Coimbra, Polo 2, ISCAC..."
              class="min-w-0 flex-1 rounded-lg bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 outline-none focus:ring-2 focus:ring-sky-300"
            />

            <button
              type="submit"
              class="rounded-lg bg-sky-500 px-6 py-3 text-sm font-semibold text-white hover:bg-sky-400"
            >
              Pesquisar
            </button>
          </form>
        </div>
      </section>

      <!-- FILTROS E RESULTADOS -->
      <section class="mx-auto max-w-7xl px-4 sm:px-6 py-8 sm:py-10">
        <div
          class="grid grid-cols-1 lg:grid-cols-[270px_minmax(0,1fr)] gap-6 lg:gap-8 items-start"
        >
          <!-- FILTROS -->
          <aside
            class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm lg:sticky lg:top-28"
          >
            <div class="flex items-center justify-between mb-5">
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-xl font-bold"
              >
                Filtros
              </h2>

              <button
                id="limpar-filtros"
                type="button"
                class="text-xs font-medium text-sky-700 hover:text-sky-900 underline"
              >
                Limpar
              </button>
            </div>

            <div class="space-y-5">
              <!-- DISTRITO -->
              <div>
                <label
                  for="filtro-distrito"
                  class="block text-sm font-semibold mb-2"
                >
                  Distrito
                </label>

                <select
                  id="filtro-distrito"
                  class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600"
                >
                  <option value="">Todos os distritos</option>
                  <option value="Coimbra">Coimbra</option>
                  <option value="Aveiro">Aveiro</option>
                  <option value="Faro">Faro</option>
                  <option value="Porto">Porto</option>
                </select>
              </div>

              <!-- TIPO DE ALOJAMENTO -->
              <div>
                <label
                  for="filtro-tipo"
                  class="block text-sm font-semibold mb-2"
                >
                  Tipo de alojamento
                </label>

                <select
                  id="filtro-tipo"
                  class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600"
                >
                  <option value="">Todos os tipos</option>
                  <option value="quarto">Quarto</option>
                  <option value="estudio">Estúdio</option>
                  <option value="apartamento">Apartamento</option>
                  <option value="casa">Casa</option>
                </select>
              </div>

              <!-- PREÇO -->
              <div>
                <p class="block text-sm font-semibold mb-2">Preço mensal</p>

                <div class="grid grid-cols-2 gap-2">
                  <div>
                    <label for="preco-min" class="sr-only">
                      Preço mínimo
                    </label>

                    <input
                      id="preco-min"
                      type="number"
                      min="0"
                      step="10"
                      placeholder="Mín. €"
                      class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600"
                    />
                  </div>

                  <div>
                    <label for="preco-max" class="sr-only">
                      Preço máximo
                    </label>

                    <input
                      id="preco-max"
                      type="number"
                      min="0"
                      step="10"
                      placeholder="Máx. €"
                      class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600"
                    />
                  </div>
                </div>
              </div>

              <!-- APLICAR FILTROS -->
              <button
                id="aplicar-filtros"
                type="button"
                class="w-full rounded-lg bg-sky-700 px-4 py-3 text-sm font-semibold text-white hover:bg-sky-800 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2"
              >
                Aplicar filtros
              </button>
            </div>

            <p class="text-xs leading-relaxed text-slate-500 mt-5">
              Os filtros disponíveis correspondem aos dados dos alojamentos de
              demonstração. Poderemos acrescentar duração e comodidades quando
              esses campos forem incluídos nos anúncios.
            </p>
          </aside>

          <!-- RESULTADOS -->
          <div class="min-w-0">
            <div
              class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-5"
            >
              <div>
                <h2
                  class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold"
                >
                  Alojamentos disponíveis
                </h2>

                <p
                  id="contador-resultados"
                  class="text-sm text-slate-600 mt-1"
                  aria-live="polite"
                >
                  A carregar alojamentos...
                </p>
              </div>

              <!-- ORDENAÇÃO -->
              <div class="flex items-center gap-2">
                <label
                  for="ordenar"
                  class="text-sm text-slate-600 whitespace-nowrap"
                >
                  Ordenar por
                </label>

                <select
                  id="ordenar"
                  class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600"
                >
                  <option value="relevancia">Relevância</option>
                  <option value="preco-asc">Preço: mais baixo</option>
                  <option value="preco-desc">Preço: mais alto</option>
                </select>
              </div>
            </div>

            <!-- LISTA DE ALOJAMENTOS -->
            <div id="lista-alojamentos" class="space-y-4">
              <!-- Os alojamentos são apresentados aqui pelo JavaScript. -->
            </div>

            <!-- MENSAGEM SEM RESULTADOS -->
            <div
              id="sem-resultados"
              class="hidden rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center"
            >
              <div class="text-3xl mb-3" aria-hidden="true">⌕</div>

              <h3 class="font-semibold text-lg">
                Não encontrámos alojamentos.
              </h3>

              <p class="text-sm text-slate-600 mt-2">
                Experimenta alterar a localização ou remover alguns filtros.
              </p>

              <button
                id="limpar-sem-resultados"
                type="button"
                class="mt-4 rounded-lg bg-sky-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-800"
              >
                Limpar filtros
              </button>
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

    <!-- JAVASCRIPT -->
    <script>
      // Dados provisórios dos cinco alojamentos apresentados na página inicial.
      // Futuramente, esta lista será substituída pelos dados recebidos da base de dados.

      const alojamentos = [
        {
          id: "quarto-1",
          titulo: "Quarto (T3)",
          tipo: "quarto",
          cidade: "Coimbra",
          distrito: "Coimbra",
          zona: "São Martinho do Bispo",
          universidade: "ISCAC / ESAC",
          preco: 250,
          imagem: "imagens/quarto-1.1.webp",
          ordem: 1,
        },

        {
          id: "estudio-1",
          titulo: "Estúdio",
          tipo: "estudio",
          cidade: "Coimbra",
          distrito: "Coimbra",
          zona: "Polo 2",
          universidade: "Polo 2",
          preco: 500,
          imagem: "imagens/estudio-1.1.webp",
          ordem: 2,
        },

        {
          id: "quarto-2",
          titulo: "Quarto (T4)",
          tipo: "quarto",
          cidade: "Aveiro",
          distrito: "Aveiro",
          zona: "São Bernardo",
          universidade: "",
          preco: 320,
          imagem: "imagens/quarto-2.1.webp",
          ordem: 3,
        },

        {
          id: "quarto-3",
          titulo: "Quarto (T2)",
          tipo: "quarto",
          cidade: "Faro",
          distrito: "Faro",
          zona: "Penha",
          universidade: "",
          preco: 350,
          imagem: "imagens/quarto-3.1.webp",
          ordem: 4,
        },

        {
          id: "estudio-2",
          titulo: "Estúdio",
          tipo: "estudio",
          cidade: "Porto",
          distrito: "Porto",
          zona: "FAUP",
          universidade: "FAUP",
          preco: 460,
          imagem: "imagens/estudio-2.1.webp",
          ordem: 5,
        },
      ];

      // ELEMENTOS HTML

      const lista = document.getElementById("lista-alojamentos");

      const contador = document.getElementById("contador-resultados");

      const semResultados = document.getElementById("sem-resultados");

      const campoPesquisa = document.getElementById("pesquisa");

      const filtroDistrito = document.getElementById("filtro-distrito");

      const filtroTipo = document.getElementById("filtro-tipo");

      const precoMin = document.getElementById("preco-min");

      const precoMax = document.getElementById("preco-max");

      const ordenar = document.getElementById("ordenar");

      // CRIAR CARTÃO DE CADA ALOJAMENTO

      function criarCartao(alojamento) {
        const artigo = document.createElement("article");

        artigo.className =
          "grid grid-cols-1 sm:grid-cols-[220px_minmax(0,1fr)] bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow";

        // IMAGEM

        const imagem = document.createElement("img");

        imagem.src = alojamento.imagem;

        imagem.alt = `${alojamento.titulo} em ${alojamento.cidade}`;

        imagem.loading = "lazy";

        imagem.className =
          "w-full h-52 sm:h-full min-h-48 object-cover bg-slate-200";

        // CONTEÚDO

        const conteudo = document.createElement("div");

        conteudo.className = "p-5 flex flex-col justify-between gap-4";

        // PARTE SUPERIOR

        const topo = document.createElement("div");

        const localizacao = document.createElement("p");

        localizacao.className =
          "text-xs font-semibold uppercase tracking-wider text-sky-700";

        localizacao.textContent = `${alojamento.cidade} · ${alojamento.zona}`;

        const titulo = document.createElement("h3");

        titulo.className =
          "font-['Bricolage_Grotesque',sans-serif] text-xl font-bold mt-2";

        titulo.textContent = alojamento.titulo;

        const detalhes = document.createElement("p");

        detalhes.className = "text-sm text-slate-600 mt-2";

        detalhes.textContent = alojamento.universidade
          ? `Proximidade: ${alojamento.universidade}`
          : `Alojamento em ${alojamento.cidade}`;

        topo.append(localizacao, titulo, detalhes);

        // PARTE INFERIOR

        const rodape = document.createElement("div");

        rodape.className =
          "flex flex-col xs:flex-row sm:flex-row sm:items-center sm:justify-between gap-3 border-t border-slate-100 pt-4";

        // PREÇO

        const preco = document.createElement("p");

        preco.className = "text-xl font-bold text-sky-800";

        preco.textContent = `${alojamento.preco}€`;

        const periodo = document.createElement("span");

        periodo.className = "text-xs font-normal text-slate-500";

        periodo.textContent = "/ mês";

        preco.appendChild(periodo);

        // LINK PARA O ALOJAMENTO

        const link = document.createElement("a");

        link.href = `quartos.php?id=${encodeURIComponent(alojamento.id)}`;

        link.className =
          "inline-flex justify-center rounded-lg bg-sky-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-sky-800";

        link.textContent = "Ver alojamento";

        rodape.append(preco, link);

        conteudo.append(topo, rodape);

        artigo.append(imagem, conteudo);

        return artigo;
      }

      // APLICAR FILTROS

      function aplicarFiltros() {
        const termo = campoPesquisa.value.trim().toLocaleLowerCase("pt-PT");

        const distrito = filtroDistrito.value;

        const tipo = filtroTipo.value;

        const minimo = precoMin.value === "" ? null : Number(precoMin.value);

        const maximo = precoMax.value === "" ? null : Number(precoMax.value);

        let resultados = alojamentos.filter((alojamento) => {
          const texto =
            `${alojamento.titulo} ${alojamento.cidade} ${alojamento.distrito} ${alojamento.zona} ${alojamento.universidade}`.toLocaleLowerCase(
              "pt-PT",
            );

          const correspondePesquisa = !termo || texto.includes(termo);

          const correspondeDistrito =
            !distrito || alojamento.distrito === distrito;

          const correspondeTipo = !tipo || alojamento.tipo === tipo;

          const correspondeMinimo =
            minimo === null || alojamento.preco >= minimo;

          const correspondeMaximo =
            maximo === null || alojamento.preco <= maximo;

          return (
            correspondePesquisa &&
            correspondeDistrito &&
            correspondeTipo &&
            correspondeMinimo &&
            correspondeMaximo
          );
        });

        // ORDENAÇÃO DOS RESULTADOS

        if (ordenar.value === "preco-asc") {
          resultados.sort((a, b) => a.preco - b.preco);
        } else if (ordenar.value === "preco-desc") {
          resultados.sort((a, b) => b.preco - a.preco);
        } else {
          resultados.sort((a, b) => a.ordem - b.ordem);
        }

        // ATUALIZAR RESULTADOS NA PÁGINA

        lista.replaceChildren(...resultados.map(criarCartao));

        // ATUALIZAR CONTADOR

        contador.textContent = `${resultados.length} ${
          resultados.length === 1
            ? "alojamento encontrado"
            : "alojamentos encontrados"
        }`;

        // MOSTRAR OU ESCONDER MENSAGEM DE AUSÊNCIA DE RESULTADOS

        semResultados.classList.toggle("hidden", resultados.length !== 0);

        lista.classList.toggle("hidden", resultados.length === 0);
      }

      // LIMPAR FILTROS

      function limparFiltros() {
        campoPesquisa.value = "";

        filtroDistrito.value = "";

        filtroTipo.value = "";

        precoMin.value = "";

        precoMax.value = "";

        ordenar.value = "relevancia";

        aplicarFiltros();
      }

      // EVENTOS DOS BOTÕES E CAMPOS

      document
        .getElementById("pesquisa-form")
        .addEventListener("submit", (evento) => {
          evento.preventDefault();

          aplicarFiltros();
        });

      document
        .getElementById("aplicar-filtros")
        .addEventListener("click", aplicarFiltros);

      document
        .getElementById("limpar-filtros")
        .addEventListener("click", limparFiltros);

      document
        .getElementById("limpar-sem-resultados")
        .addEventListener("click", limparFiltros);

      ordenar.addEventListener("change", aplicarFiltros);

      [filtroDistrito, filtroTipo, precoMin, precoMax].forEach((campo) => {
        campo.addEventListener("change", aplicarFiltros);
      });

      campoPesquisa.addEventListener("input", aplicarFiltros);

      // PERMITIR PESQUISA ENVIADA PELA PÁGINA INICIAL

      const parametros = new URLSearchParams(window.location.search);

      if (parametros.has("pesquisa")) {
        campoPesquisa.value = parametros.get("pesquisa");
      }

      // CARREGAR ALOJAMENTOS INICIALMENTE

      aplicarFiltros();
    </script>
  </body>
</html>
