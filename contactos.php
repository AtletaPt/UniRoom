<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contactos | UniRoom</title>

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700&family=IBM+Plex+Sans:wght@400;500;600&display=swap"
    />
    <script src="js/menu.js" defer></script>
  </head>

  <body
    class="bg-slate-50 text-slate-900 font-['IBM_Plex_Sans',sans-serif] antialiased min-h-screen flex flex-col"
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

    <main class="flex-1 pt-24">
      <!-- INTRODUÇÃO -->
      <section class="bg-slate-50 border-b border-slate-200">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:py-16 text-center">
          <span
            class="inline-block text-sm font-semibold text-sky-700 bg-sky-100 px-4 py-2 rounded-full mb-5"
          >
            ESTAMOS AQUI PARA AJUDAR
          </span>

          <h1
            class="font-['Bricolage_Grotesque',sans-serif] text-3xl sm:text-4xl font-bold tracking-tight mb-5"
          >
            Contacta a equipa UniRoom
          </h1>

          <p
            class="max-w-2xl mx-auto text-base sm:text-lg text-slate-600 leading-relaxed"
          >
            Tens alguma dúvida, sugestão ou encontraste algum problema?
            Envia-nos uma mensagem. Queremos tornar a procura de alojamento
            universitário mais simples.
          </p>
        </div>
      </section>

      <!-- CONTACTO E FORMULÁRIO -->
      <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4">
          <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-start">
            <!-- INFORMAÇÕES DE CONTACTO -->
            <aside class="lg:col-span-2 space-y-5">
              <div>
                <h2
                  class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-3"
                >
                  Fala connosco
                </h2>

                <p class="text-sm text-slate-600 leading-relaxed">
                  Utiliza o formulário para nos explicares o que precisas. A tua
                  opinião ajuda-nos a melhorar a plataforma.
                </p>
              </div>

              <!-- CARTÃO 1 -->
              <div
                class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm flex gap-4"
              >
                <div
                  class="w-11 h-11 shrink-0 rounded-lg bg-sky-100 text-sky-800 flex items-center justify-center"
                  aria-hidden="true"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m4 6 8 7 8-7" />
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                  </svg>
                </div>

                <div>
                  <h3 class="font-semibold mb-1">Mensagem</h3>
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Envia a tua questão através do formulário desta página.
                  </p>
                </div>
              </div>

              <!-- CARTÃO 2 -->
              <div
                class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm flex gap-4"
              >
                <div
                  class="w-11 h-11 shrink-0 rounded-lg bg-sky-100 text-sky-800 flex items-center justify-center"
                  aria-hidden="true"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                  </svg>
                </div>

                <div>
                  <h3 class="font-semibold mb-1">Acompanhamento</h3>
                  <p class="text-sm text-slate-600 leading-relaxed">
                    Indica um endereço de email válido para que possamos
                    responder.
                  </p>
                </div>
              </div>

              <!-- CARTÃO 3 -->
              <div class="rounded-xl bg-sky-950 p-6 text-white">
                <h3 class="font-semibold text-lg mb-2">Antes de enviar</h3>

                <p class="text-sm text-sky-100 leading-relaxed">
                  Se a tua questão estiver relacionada com um alojamento
                  específico, inclui a localização ou o título do anúncio na
                  mensagem.
                </p>
              </div>
            </aside>

            <!-- FORMULÁRIO -->
            <div
              class="lg:col-span-3 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Envia-nos uma mensagem
              </h2>

              <p class="text-sm text-slate-600 mb-7">
                Preenche os campos abaixo. Os campos assinalados com * são
                obrigatórios.
              </p>

              <form id="form-contactos" class="space-y-5">
                <!-- NOME E EMAIL -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                  <div>
                    <label
                      for="nome"
                      class="block text-sm font-medium text-slate-700 mb-1.5"
                    >
                      Nome *
                    </label>

                    <input
                      id="nome"
                      name="nome"
                      type="text"
                      autocomplete="name"
                      required
                      class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                      placeholder="O teu nome"
                    />
                  </div>

                  <div>
                    <label
                      for="email"
                      class="block text-sm font-medium text-slate-700 mb-1.5"
                    >
                      Email *
                    </label>

                    <input
                      id="email"
                      name="email"
                      type="email"
                      autocomplete="email"
                      required
                      class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                      placeholder="nome@exemplo.com"
                    />
                  </div>
                </div>

                <!-- ASSUNTO -->
                <div>
                  <label
                    for="assunto"
                    class="block text-sm font-medium text-slate-700 mb-1.5"
                  >
                    Assunto *
                  </label>

                  <select
                    id="assunto"
                    name="assunto"
                    required
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                  >
                    <option value="">Seleciona um assunto</option>
                    <option value="Dúvida sobre a plataforma">
                      Dúvida sobre a plataforma
                    </option>
                    <option value="Problema técnico">Problema técnico</option>
                    <option value="Anúncio ou alojamento">
                      Anúncio ou alojamento
                    </option>
                    <option value="Sugestão de melhoria">
                      Sugestão de melhoria
                    </option>
                    <option value="Outro assunto">Outro assunto</option>
                  </select>
                </div>

                <!-- MENSAGEM -->
                <div>
                  <label
                    for="mensagem"
                    class="block text-sm font-medium text-slate-700 mb-1.5"
                  >
                    Mensagem *
                  </label>

                  <textarea
                    id="mensagem"
                    name="mensagem"
                    rows="6"
                    required
                    class="w-full resize-y rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100"
                    placeholder="Escreve aqui a tua mensagem..."
                  ></textarea>
                </div>

                <!-- BOTÃO -->
                <button
                  type="submit"
                  class="inline-flex items-center justify-center rounded-lg bg-sky-700 px-6 py-3 text-sm font-semibold text-white hover:bg-sky-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 transition-colors"
                >
                  Enviar mensagem

                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 ml-2"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                  </svg>
                </button>

                <!-- AVISO -->
                <p
                  id="form-aviso"
                  class="hidden rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-900"
                  role="status"
                >
                  O formulário está preparado visualmente, mas ainda não está
                  ligado a um sistema de envio. Para receber mensagens, será
                  necessário criar um processamento no servidor (por exemplo, em
                  PHP).
                </p>
              </form>
            </div>
          </div>
        </div>
      </section>

      <!-- AJUDA ADICIONAL -->
      <section class="bg-white border-y border-slate-200">
        <div class="mx-auto max-w-4xl px-4 py-12 sm:py-14 text-center">
          <h2
            class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-3"
          >
            Ainda tens dúvidas?
          </h2>

          <p class="text-sm sm:text-base text-slate-600 mb-6">
            Consulta a página de perguntas frequentes para encontrares respostas
            sobre a utilização do UniRoom.
          </p>

          <a
            href="como-funciona.php"
            class="inline-flex rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-colors"
          >
            Consultar como funciona
          </a>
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
            <a
              href="contactos.php"
              aria-current="page"
              class="text-sky-800 font-semibold"
            >
              Contacte-nos
            </a>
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
      // Demonstração de interface.
      // O envio real exige um endpoint no servidor.
      document
        .getElementById("form-contactos")
        .addEventListener("submit", (event) => {
          event.preventDefault();

          document.getElementById("form-aviso").classList.remove("hidden");
        });
    </script>
  </body>
</html>
