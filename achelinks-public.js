/* AcheLinks — faixa de sites + slide de banners (pedido 235)
   Lê /data/sites.json e /data/banners.json gerenciados pela área
   administrativa (/admin/). Sem dados, mantém o conteúdo original. */
(function () {
  function esc(s) { return String(s == null ? "" : s); }
  var WA = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.2 14.2c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.4-.7-2.9-1.2-4.7-4.1-4.9-4.3-.1-.2-1.1-1.5-1.1-2.9s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5s.8 1.9.8 2c.1.1.1.3 0 .5-.3.6-.6.8-.4 1.1.7 1.2 1.6 2 2.8 2.6.3.2.5.1.7-.1l.9-1c.2-.3.4-.2.7-.1l2 .9c.3.2.5.3.6.4 0 .1 0 .7-.2 1.2z"/></svg>';

  function renderSites(sites) {
    var strip = document.querySelector(".sites-strip");
    if (!strip || !sites || !sites.length) return;
    strip.querySelectorAll(".site-card").forEach(function (el) { el.remove(); });
    var list = document.createElement("div");
    list.className = "sites-list";
    sites.forEach(function (site) {
      var ativo = site.status !== "breve";
      var card = document.createElement(ativo && site.url ? "a" : "div");
      card.className = "site-card dyn-card" + (ativo ? "" : " is-soon");
      card.style.background = "linear-gradient(120deg," + (site.color || "#2563eb") + "," + (site.color || "#2563eb") + ")";
      if (ativo && site.url) card.href = site.url;
      var ico = document.createElement("span");
      ico.className = "wa-ico";
      if (site.logo) {
        var img = document.createElement("img");
        img.src = site.logo; img.alt = ""; img.className = "site-logo-img";
        ico.appendChild(img);
      } else if (site.icon === "whatsapp") {
        ico.innerHTML = WA;
      } else {
        ico.innerHTML = "<strong>" + esc(site.name).trim().charAt(0).toUpperCase() + "</strong>";
      }
      var body = document.createElement("span");
      body.className = "site-card-body";
      var strong = document.createElement("strong"); strong.textContent = esc(site.name);
      var small = document.createElement("small"); small.textContent = ativo ? ("✓ " + esc(site.desc || "Acesse agora")) : "Em breve";
      body.appendChild(strong); body.appendChild(small);
      var btn = document.createElement("span");
      btn.className = "acessar"; btn.textContent = ativo ? "Acessar →" : "Em breve";
      card.appendChild(ico); card.appendChild(body); card.appendChild(btn);
      list.appendChild(card);
    });
    strip.appendChild(list);
  }

  function renderBanners(banners) {
    if (!banners || !banners.length) return;
    var main = document.querySelector("main.wrap") || document.querySelector("main");
    if (!main) return;
    var section = document.createElement("section");
    section.className = "banner-slide";
    section.setAttribute("aria-label", "Destaques dos nossos sites");
    var track = document.createElement("div"); track.className = "banner-track";
    banners.forEach(function (b, i) {
      var slide = document.createElement(b.link ? "a" : "div");
      slide.className = "banner-item" + (i === 0 ? " is-active" : "");
      if (b.link) slide.href = b.link;
      var img = document.createElement("img");
      img.src = b.image; img.alt = esc(b.title || "Banner"); if (i > 0) img.loading = "lazy";
      slide.appendChild(img);
      if (b.title) { var cap = document.createElement("span"); cap.className = "banner-cap"; cap.textContent = esc(b.title); slide.appendChild(cap); }
      track.appendChild(slide);
    });
    section.appendChild(track);
    var idx = 0, timer = null;
    function go(n) {
      var items = track.children; if (!items.length) return;
      items[idx].classList.remove("is-active");
      idx = ((n % items.length) + items.length) % items.length;
      items[idx].classList.add("is-active");
      section.querySelectorAll(".banner-dot").forEach(function (d, di) { d.classList.toggle("is-active", di === idx); });
    }
    function play() { if (track.children.length > 1) timer = setInterval(function () { go(idx + 1); }, 5000); }
    function stop() { if (timer) clearInterval(timer); timer = null; }
    if (banners.length > 1) {
      var prev = document.createElement("button"); prev.className = "banner-nav prev"; prev.type = "button"; prev.setAttribute("aria-label", "Banner anterior"); prev.textContent = "‹";
      var next = document.createElement("button"); next.className = "banner-nav next"; next.type = "button"; next.setAttribute("aria-label", "Próximo banner"); next.textContent = "›";
      prev.addEventListener("click", function () { stop(); go(idx - 1); play(); });
      next.addEventListener("click", function () { stop(); go(idx + 1); play(); });
      section.appendChild(prev); section.appendChild(next);
      var dots = document.createElement("div"); dots.className = "banner-dots";
      banners.forEach(function (_, i) {
        var d = document.createElement("button"); d.type = "button"; d.className = "banner-dot" + (i === 0 ? " is-active" : ""); d.setAttribute("aria-label", "Ir para o banner " + (i + 1));
        d.addEventListener("click", function () { stop(); go(i); play(); });
        dots.appendChild(d);
      });
      section.appendChild(dots);
      var startX = null;
      section.addEventListener("touchstart", function (e) { startX = e.touches[0].clientX; stop(); }, { passive: true });
      section.addEventListener("touchend", function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 40) go(idx + (dx < 0 ? 1 : -1));
        startX = null; play();
      }, { passive: true });
      section.addEventListener("mouseenter", stop);
      section.addEventListener("mouseleave", play);
    }
    var strip = main.querySelector(".sites-strip");
    if (strip) main.insertBefore(section, strip);
    else if (main.querySelector(".blog-h1")) main.insertBefore(section, main.querySelector(".blog-h1").nextSibling);
    else main.insertBefore(section, main.firstChild);
    play();
  }

  function load(path) {
    return fetch(path, { cache: "no-store" }).then(function (r) { return r.ok ? r.json() : null; }).catch(function () { return null; });
  }
  document.addEventListener("DOMContentLoaded", function () {
    load("/data/sites.json").then(renderSites);
    load("/data/banners.json").then(function (b) { renderBanners((b || []).filter(function (x) { return x.active !== false; })); });
  });
})();

/* WebMCP — registro de ferramenta somente leitura (pedido AI-readiness)
   Registra uma ferramenta segura e somente leitura que lista os artigos do blog
   presentes na página. Não expõe segredos nem executa ações destrutivas. */
(function () {
  function collectArticles() {
    var out = [];
    document.querySelectorAll('a[href^="/blog/"]').forEach(function (a) {
      var h = a.querySelector('h2, h3, strong');
      var title = h ? h.textContent.trim() : (a.getAttribute('aria-label') || '').trim();
      var href = a.getAttribute('href') || '';
      if (title && href && out.indexOf(href) === -1) {
        out.push(href);
        // evita duplicar; coleta só título + url
      }
    });
    var seen = {};
    var list = [];
    document.querySelectorAll('a[href^="/blog/"]').forEach(function (a) {
      var h = a.querySelector('h2, h3, strong');
      var title = h ? h.textContent.trim() : '';
      var href = a.getAttribute('href') || '';
      if (!title || !href || seen[href]) return;
      seen[href] = 1;
      list.push({ title: title, url: new URL(href, location.origin).href });
    });
    return list;
  }

  var tool = {
    name: "achelinks_list_blog_articles",
    description: "Lista os artigos do blog AcheLinks visíveis na página atual, com título e URL. Somente leitura.",
    inputSchema: {
      type: "object",
      properties: {
        limit: { type: "integer", description: "Número máximo de artigos a retornar (opcional)." }
      },
      additionalProperties: false
    },
    execute: function (args) {
      var list = collectArticles();
      if (args && typeof args.limit === "number" && args.limit > 0) list = list.slice(0, args.limit);
      return Promise.resolve({ articles: list, count: list.length });
    }
  };

  // Tenta a API experimental WebMCP/navigator.ai quando disponível.
  try {
    if (navigator && navigator.ai && typeof navigator.ai.registerTool === "function") {
      navigator.ai.registerTool(tool);
    } else if (window.WebMCP && typeof window.WebMCP.registerTool === "function") {
      window.WebMCP.registerTool(tool);
    }
  } catch (e) { /* silencioso: descoberta via global abaixo */ }

  // Descoberta pública para agentes: expõe o descritor da ferramenta.
  window.__achelinks_webmcp_tools = [tool];
})();
