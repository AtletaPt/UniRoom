<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Anunciar alojamento | UniRoom</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>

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
                class="block rounded px-3 py-1.5 bg-sky-50 text-sky-700 font-medium"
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
                href="contactos.php"
                class="block rounded px-3 py-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                >Contactos</a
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
      <!-- INTRODUÇÃO -->
      <section class="bg-slate-50 border-b border-slate-200">
        <div class="mx-auto max-w-6xl px-4 py-12 text-center">
          <span
            class="inline-block text-sm font-semibold text-sky-700 bg-sky-100 px-4 py-2 rounded-full mb-5"
          >
            ANUNCIAR NO UNIROOM
          </span>

          <h1
            class="font-['Bricolage_Grotesque',sans-serif] text-3xl sm:text-4xl font-bold text-slate-900 mb-5"
          >
            Anuncia o teu alojamento
          </h1>

          <p
            class="max-w-2xl mx-auto text-base sm:text-lg text-slate-600 leading-relaxed"
          >
            Tens um quarto, apartamento ou estúdio para estudantes? Preenche o
            formulário abaixo e apresenta o teu alojamento a quem procura casa
            perto da universidade.
          </p>
        </div>
      </section>

      <!-- FORMULÁRIO -->
      <section class="py-12">
        <div class="mx-auto max-w-4xl px-4">
          <!-- FORMULÁRIO -->

          <form
            action="guardar-anuncio.php"
            method="post"
            enctype="multipart/form-data"
            class="flex flex-col gap-8"
          >
            <!-- SECÇÃO 1: INFORMAÇÕES GERAIS -->
            <section
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Informações gerais
              </h2>

              <p class="text-sm text-slate-500 mb-6">
                Começa por identificar o alojamento que pretendes anunciar.
              </p>

              <div class="flex flex-col gap-5">
                <!-- Título -->
                <div class="flex flex-col gap-1">
                  <label for="titulo" class="text-sm font-medium">
                    Título do anúncio
                  </label>

                  <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    required
                    placeholder="Ex.: Quarto mobilado perto do ISCAC"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Tipo de alojamento -->
                <div class="flex flex-col gap-1">
                  <label for="tipo" class="text-sm font-medium">
                    Tipo de alojamento
                  </label>

                  <select
                    id="tipo"
                    name="tipo"
                    required
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  >
                    <option value="">Seleciona uma opção</option>
                    <option value="quarto">Quarto</option>
                    <option value="apartamento">Apartamento</option>
                    <option value="estudio">Estúdio</option>
                    <option value="casa">Casa</option>
                  </select>
                </div>

                <!-- Tipologia -->
                <div class="flex flex-col gap-1">
                  <label for="tipologia" class="text-sm font-medium">
                    Tipologia do imóvel
                  </label>

                  <select
                    id="tipologia"
                    name="tipologia"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  >
                    <option value="">Seleciona uma opção</option>
                    <option value="T0">T0</option>
                    <option value="T1">T1</option>
                    <option value="T2">T2</option>
                    <option value="T3">T3</option>
                    <option value="T4">T4</option>
                    <option value="T5">T5 ou superior</option>
                  </select>
                </div>

                <!-- Descrição -->
                <div class="flex flex-col gap-1">
                  <label for="descricao" class="text-sm font-medium">
                    Descrição do alojamento
                  </label>

                  <textarea
                    id="descricao"
                    name="descricao"
                    rows="5"
                    required
                    placeholder="Descreve o alojamento, a zona, as condições e o que o torna interessante para um estudante..."
                    class="resize-y rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  ></textarea>
                </div>
              </div>
            </section>

            <!-- SECÇÃO 2: LOCALIZAÇÃO -->
            <section
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Localização
              </h2>

              <p class="text-sm text-slate-500 mb-6">
                Indica onde se encontra o alojamento e a universidade mais
                próxima.
              </p>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Cidade -->
                <div class="flex flex-col gap-1">
                  <label for="cidade" class="text-sm font-medium">
                    Cidade
                  </label>

                  <input
                    type="text"
                    id="cidade"
                    name="cidade"
                    required
                    placeholder="Ex.: Coimbra"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Distrito -->
                <div class="flex flex-col gap-1">
                  <label for="distrito" class="text-sm font-medium">
                    Distrito
                  </label>

                  <input
                    type="text"
                    id="distrito"
                    name="distrito"
                    placeholder="Ex.: Coimbra"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Morada -->
                <div class="flex flex-col gap-1 sm:col-span-2">
                  <label for="morada" class="text-sm font-medium">
                    Morada
                  </label>

                  <input
                    type="text"
                    id="morada"
                    name="morada"
                    required
                    placeholder="Rua, número e localidade"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Universidade -->
                <div class="flex flex-col gap-1 sm:col-span-2">
                  <label for="universidade" class="text-sm font-medium">
                    Universidade ou instituição próxima
                  </label>

                  <input
                    type="text"
                    id="universidade"
                    name="universidade"
                    placeholder="Ex.: ISCAC, Universidade de Coimbra..."
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>
              </div>
            </section>

            <!-- SECÇÃO 3: PREÇO E DESPESAS -->
            <section
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Preço e despesas
              </h2>

              <p class="text-sm text-slate-500 mb-6">
                Indica o preço mensal e as despesas associadas ao alojamento.
              </p>

              <div class="flex flex-col gap-5">
                <!-- Preço -->
                <div class="flex flex-col gap-1">
                  <label for="preco" class="text-sm font-medium">
                    Renda mensal (€)
                  </label>

                  <input
                    type="number"
                    id="preco"
                    name="preco"
                    required
                    min="0"
                    step="0.01"
                    placeholder="Ex.: 250"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <p class="font-medium text-sm">Despesas incluídas no preço</p>

                <!-- Água -->
                <div class="flex items-center gap-3">
                  <input
                    type="checkbox"
                    id="agua"
                    name="agua"
                    class="h-4 w-4 accent-sky-700"
                  />

                  <label for="agua" class="text-sm"> Água incluída </label>
                </div>

                <!-- Eletricidade -->
                <div class="flex items-center gap-3">
                  <input
                    type="checkbox"
                    id="eletricidade"
                    name="eletricidade"
                    class="h-4 w-4 accent-sky-700"
                  />

                  <label for="eletricidade" class="text-sm">
                    Eletricidade incluída
                  </label>
                </div>

                <!-- Gás -->
                <div class="flex items-center gap-3">
                  <input
                    type="checkbox"
                    id="gas"
                    name="gas"
                    class="h-4 w-4 accent-sky-700"
                  />

                  <label for="gas" class="text-sm"> Gás incluído </label>
                </div>

                <!-- Internet -->
                <div class="flex items-center gap-3">
                  <input
                    type="checkbox"
                    id="internet"
                    name="internet"
                    class="h-4 w-4 accent-sky-700"
                  />

                  <label for="internet" class="text-sm">
                    Internet incluída
                  </label>
                </div>

                <!-- Limpeza -->
                <div class="flex items-center gap-3">
                  <input
                    type="checkbox"
                    id="limpeza"
                    name="limpeza"
                    class="h-4 w-4 accent-sky-700"
                  />

                  <label for="limpeza" class="text-sm">
                    Limpeza incluída
                  </label>
                </div>

                <!-- Observações -->
                <div class="flex flex-col gap-1">
                  <label for="despesas-extra" class="text-sm font-medium">
                    Observações sobre as despesas
                  </label>

                  <textarea
                    id="despesas-extra"
                    name="despesas-extra"
                    rows="3"
                    placeholder="Indica outras despesas ou condições de pagamento..."
                    class="resize-y rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  ></textarea>
                </div>
              </div>
            </section>

            <!-- SECÇÃO 4: CARACTERÍSTICAS -->
            <section
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Características do alojamento
              </h2>

              <p class="text-sm text-slate-500 mb-6">
                Acrescenta informação que possa ajudar os estudantes na escolha.
              </p>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Área -->
                <div class="flex flex-col gap-1">
                  <label for="area" class="text-sm font-medium">
                    Área (m²)
                  </label>

                  <input
                    type="number"
                    id="area"
                    name="area"
                    min="0"
                    placeholder="Ex.: 19"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Quartos -->
                <div class="flex flex-col gap-1">
                  <label for="quartos" class="text-sm font-medium">
                    Número de quartos
                  </label>

                  <input
                    type="number"
                    id="quartos"
                    name="quartos"
                    min="1"
                    placeholder="Ex.: 3"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Casas de banho -->
                <div class="flex flex-col gap-1">
                  <label for="banhos" class="text-sm font-medium">
                    Número de casas de banho
                  </label>

                  <input
                    type="number"
                    id="banhos"
                    name="banhos"
                    min="1"
                    placeholder="Ex.: 1"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Quartos disponíveis -->
                <div class="flex flex-col gap-1">
                  <label for="disponiveis" class="text-sm font-medium">
                    Quartos disponíveis
                  </label>

                  <input
                    type="number"
                    id="disponiveis"
                    name="disponiveis"
                    min="1"
                    placeholder="Ex.: 1"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>
              </div>

              <div class="mt-6">
                <p class="font-medium text-sm mb-4">Outras características</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <label class="flex items-center gap-3 text-sm">
                    <input
                      type="checkbox"
                      name="mobilado"
                      class="h-4 w-4 accent-sky-700"
                    />
                    Mobilado
                  </label>

                  <label class="flex items-center gap-3 text-sm">
                    <input
                      type="checkbox"
                      name="wifi"
                      class="h-4 w-4 accent-sky-700"
                    />
                    Wi-Fi
                  </label>

                  <label class="flex items-center gap-3 text-sm">
                    <input
                      type="checkbox"
                      name="elevador"
                      class="h-4 w-4 accent-sky-700"
                    />
                    Elevador
                  </label>

                  <label class="flex items-center gap-3 text-sm">
                    <input
                      type="checkbox"
                      name="exterior"
                      class="h-4 w-4 accent-sky-700"
                    />
                    Espaço exterior
                  </label>

                  <label class="flex items-center gap-3 text-sm">
                    <input
                      type="checkbox"
                      name="cozinha"
                      class="h-4 w-4 accent-sky-700"
                    />
                    Cozinha equipada
                  </label>

                  <label class="flex items-center gap-3 text-sm">
                    <input
                      type="checkbox"
                      name="transportes"
                      class="h-4 w-4 accent-sky-700"
                    />
                    Transportes públicos próximos
                  </label>
                </div>
              </div>
            </section>

            <!-- SECÇÃO 5: DISPONIBILIDADE -->
            <section
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Disponibilidade
              </h2>

              <p class="text-sm text-slate-500 mb-6">
                Indica a partir de quando o alojamento poderá ser ocupado.
              </p>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Data -->
                <div class="flex flex-col gap-1">
                  <label for="data" class="text-sm font-medium">
                    Data de disponibilidade
                  </label>

                  <input
                    type="date"
                    id="data"
                    name="data"
                    required
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Duração -->
                <div class="flex flex-col gap-1">
                  <label for="duracao" class="text-sm font-medium">
                    Duração do arrendamento
                  </label>

                  <select
                    id="duracao"
                    name="duracao"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  >
                    <option value="">Seleciona uma opção</option>
                    <option value="curta">Curta duração</option>
                    <option value="semestre">Semestre</option>
                    <option value="ano-letivo">Ano letivo</option>
                    <option value="longa">Longa duração</option>
                    <option value="flexivel">Flexível</option>
                  </select>
                </div>
              </div>
            </section>

            <!-- SECÇÃO 6: FOTOGRAFIAS -->
            <section
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Fotografias
              </h2>

              <p class="text-sm text-slate-500 mb-6">
                As fotografias ajudam os estudantes a conhecer melhor o espaço.
              </p>

              <div class="flex flex-col gap-3">
                <label for="fotografias" class="text-sm font-medium">
                  Selecionar fotografias
                </label>

                <input
                  type="file"
                  id="fotografias"
                  name="fotografias[]"
                  accept="image/*"
                  multiple
                  class="w-full rounded-lg border border-slate-300 bg-slate-50 p-3 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600"
                />

                <p class="text-xs text-slate-500">
                  Podes selecionar várias fotografias ao mesmo tempo.
                </p>
              </div>
            </section>

            <!-- SECÇÃO 7: ANUNCIANTE -->
            <section
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <h2
                class="font-['Bricolage_Grotesque',sans-serif] text-2xl font-bold mb-2"
              >
                Informações do anunciante
              </h2>

              <p class="text-sm text-slate-500 mb-6">
                Estes dados permitem que os estudantes entrem em contacto
                contigo.
              </p>

              <div class="flex flex-col gap-5">
                <!-- Nome -->
                <div class="flex flex-col gap-1">
                  <label for="nome" class="text-sm font-medium"> Nome </label>

                  <input
                    type="text"
                    id="nome"
                    name="nome"
                    required
                    autocomplete="name"
                    placeholder="O teu nome"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Email -->
                <div class="flex flex-col gap-1">
                  <label for="email" class="text-sm font-medium"> Email </label>

                  <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    autocomplete="email"
                    placeholder="nome@exemplo.pt"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>

                <!-- Telefone -->
                <div class="flex flex-col gap-1">
                  <label for="telefone" class="text-sm font-medium">
                    Número de telemóvel
                  </label>

                  <input
                    type="tel"
                    id="telefone"
                    name="telefone"
                    autocomplete="tel"
                    placeholder="+351 9xx xxx xxx"
                    class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-600"
                  />
                </div>
              </div>
            </section>

            <!-- BOTÃO DE SUBMISSÃO -->
            <div
              class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8"
            >
              <p class="text-sm text-slate-500 leading-relaxed mb-6">
                Ao submeter o formulário, os dados do alojamento serão
                utilizados para criar o anúncio na plataforma UniRoom. Nesta
                versão do projeto, o formulário ainda não publica anúncios
                automaticamente.
              </p>

              <button
                type="submit"
                class="w-full rounded-lg bg-sky-700 text-white font-semibold px-6 py-3 hover:bg-sky-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-sky-600"
              >
                Publicar anúncio
              </button>
            </div>
          </form>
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
  </body>
</html>
