<?php $title = 'Eventos — CLAS'; ?>
<?php ob_start(); ?>

<section class="section section-bg">
  <div class="container">

    <div class="section-header">
      <div class="eyebrow">Agenda</div>
      <h2>Próximos eventos</h2>
      <p>Junte-se a nós nas nossas sessões semanais e eventos especiais. Descubra novas perspectivas através da leitura partilhada.</p>
    </div>

    <div class="events-toolbar">
      <div class="event-tabs">
        <button class="event-tab active" type="button" data-filter="todos">Todos</button>
        <button class="event-tab" type="button" data-filter="proximo">Próximos</button>
        <button class="event-tab" type="button" data-filter="realizado">Realizados</button>
      </div>

      <span class="category-select">
        Agenda &amp; Marcos do CLAS
      </span>
    </div>

    <!-- destaque -->
    <article class="event-featured">
      <div class="event-featured-media">
        <img src="https://images.unsplash.com/photo-1496469888073-80de7e952517?w=1000&auto=format&fit=crop&q=80" alt="Sessão de cinema — CineMax" loading="lazy">
      </div>
      <div class="event-featured-body">
        <div class="eyebrow">Envolvimento &amp; Cultura</div>
        <h3>Sessão de Cinema — CineMax</h3>

        <div class="event-meta">
          <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          Encontros temáticos de adaptação literária
        </div>
        <div class="event-meta">
          <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 16 14"/></svg>
          Sessão &amp; debate pós-filme
        </div>
        <div class="event-meta">
          <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          CineMax — Luanda, Angola
        </div>

        <p class="event-desc">Além das leituras semanais, o CLAS organiza saídas ao cinema para estreias de obras adaptadas dos livros (como *It Ends With Us*), criando experiências envolventes e partilhadas entre os membros.</p>

        <a href="/contacto" class="btn btn-primary">Participar no próximo</a>
      </div>
    </article>

    <!-- mais eventos -->
    <div class="more-events">
      <h2>Agenda e marcos da comunidade</h2>

      <div class="event-grid" id="eventosGrid">
        <article class="event-card" data-status="proximo">
          <div class="event-card-media">
            <img src="/assets/img/concurso-mwangole.jpg" alt="Concurso Literário MwangoLê — 2ª Edição" loading="lazy">
            <span class="event-badge">Concurso</span>
          </div>
          <div class="event-card-body">
            <h4>Concurso Literário MwangoLê — 2ª Edição</h4>
            <div class="event-card-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              19 Dezembro, 2026 · IMETRO
            </div>
            <a href="/#eventos" class="btn btn-outline btn-sm">Saber mais</a>
          </div>
        </article>

        <article class="event-card" data-status="proximo">
          <div class="event-card-media">
            <img src="/assets/img/gala-clas.jpg" alt="Gala de Fim de Ano do CLAS" loading="lazy">
            <span class="event-badge">Gala</span>
          </div>
          <div class="event-card-body">
            <h4>Gala de Fim de Ano do CLAS</h4>
            <div class="event-card-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              27 Dezembro, 2026 · Nucanto
            </div>
            <a href="/#eventos" class="btn btn-outline btn-sm">Saber mais</a>
          </div>
        </article>

        <article class="event-card" data-status="realizado">
          <div class="event-card-media">
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=800&auto=format&fit=crop&q=80" alt="African Book Festival 2025 em Berlim" loading="lazy">
            <span class="event-badge">Internacional</span>
          </div>
          <div class="event-card-body">
            <h4>African Book Festival 2025 — Berlim</h4>
            <div class="event-card-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              18–20 Julho, 2025 · Alemanha
            </div>
            <a href="/#diferenciais" class="btn btn-outline btn-sm">Ver destaque</a>
          </div>
        </article>

        <article class="event-card" data-status="realizado">
          <div class="event-card-media">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=800&auto=format&fit=crop&q=80" alt="Visitas Guiadas à União dos Escritores Angolanos" loading="lazy">
            <span class="event-badge">Visita</span>
          </div>
          <div class="event-card-body">
            <h4>Visitas Guiadas — UEA &amp; Bibliotecas</h4>
            <div class="event-card-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              União dos Escritores Angolanos
            </div>
            <a href="/galeria" class="btn btn-outline btn-sm">Ver na galeria</a>
          </div>
        </article>

        <article class="event-card" data-status="realizado">
          <div class="event-card-media">
            <img src="https://images.unsplash.com/photo-1542304291-b9d13957968d?w=800&auto=format&fit=crop&q=80" alt="Intercâmbio Literário Academia BAI e ISAF" loading="lazy">
            <span class="event-badge">Intercâmbio</span>
          </div>
          <div class="event-card-body">
            <h4>Intercâmbio Literário — Academia BAI &amp; ISAF</h4>
            <div class="event-card-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Luanda · Clubes Parceiros
            </div>
            <a href="/galeria" class="btn btn-outline btn-sm">Ver na galeria</a>
          </div>
        </article>

        <article class="event-card" data-status="realizado">
          <div class="event-card-media">
            <img src="https://images.unsplash.com/photo-1478104718532-efe04cc3ff7f?w=800&auto=format&fit=crop&q=80" alt="Debates nos Media: TPA, ZAP Viva e RNA" loading="lazy">
            <span class="event-badge">Media</span>
          </div>
          <div class="event-card-body">
            <h4>Debates nos Media — TPA, ZAP Viva &amp; RNA</h4>
            <div class="event-card-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Televisão &amp; Rádio Nacional
            </div>
            <a href="/#diferenciais" class="btn btn-outline btn-sm">Saber mais</a>
          </div>
        </article>
      </div>
    </div>

  </div>
</section>

<script>
  document.querySelectorAll('.event-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.event-tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const filter = tab.dataset.filter || 'todos';
      document.querySelectorAll('#eventosGrid .event-card').forEach(card => {
        card.hidden = filter !== 'todos' && card.dataset.status !== filter;
      });
    });
  });
</script>


<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/publica.php'; ?>
