// Menu responsivo
      const menuBotao = document.getElementById("menu-botao");
      const menuPrincipal = document.getElementById("menu-principal");
      const menuIcone = document.getElementById("menu-icone");

      menuBotao.addEventListener("click", () => {
        const aberto = menuBotao.getAttribute("aria-expanded") === "true";

        menuBotao.setAttribute("aria-expanded", String(!aberto));
        menuPrincipal.classList.toggle("hidden", aberto);
        menuIcone.textContent = aberto ? "☰" : "✕";
      });