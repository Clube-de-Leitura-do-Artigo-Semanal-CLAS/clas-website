<?php $title = 'Galeria — CLAS'; ?>
<?php ob_start(); ?>

<?php
$galeriaImagens = [
  [
    'src'       => 'https://images.unsplash.com/photo-1547413749-3e0c1ba70695?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Leitura em Comunidade',
    'categoria' => 'sessoes',
    'label'     => 'Sessão',
    'data'      => 'Janeiro, 2026',
    'ratio'     => 'tall',
    'descricao' => 'Incentivo à leitura diária e construção de hábitos sólidos entre jovens leitores.',
  ],
  [
    'src'       => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Acervo e Leitura Partilhada',
    'categoria' => 'sessoes',
    'label'     => 'Sessão',
    'data'      => 'Julho, 2026',
    'ratio'     => 'wide',
    'descricao' => 'Sessão dedicada à pesquisa bibliográfica e selecção dos artigos debatidos semanalmente pela comunidade.',
  ],
  [
    'src'       => 'https://images.unsplash.com/photo-1504051771394-dd2e66b2e08f?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Estudos & Apontamentos',
    'categoria' => 'sessoes',
    'label'     => 'Leitura',
    'data'      => 'Maio, 2026',
    'ratio'     => 'landscape',
    'descricao' => 'Preparação dos guiões e fichas de leitura para as sessões presenciais.',
  ],
  [
    'src'       => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Estante de Obras Recomendadas',
    'categoria' => 'sessoes',
    'label'     => 'Leitura',
    'data'      => 'Junho, 2026',
    'ratio'     => 'wide',
    'descricao' => 'Livros e ensaios que orientam os ciclos temáticos do Clube de Leitura do Artigo Semanal.',
  ],
  [
    'src'       => '/assets/img/gala-clas.jpg',
    'titulo'    => 'Gala de Fim de Ano do CLAS',
    'categoria' => 'eventos',
    'label'     => 'Gala',
    'data'      => '27 Dezembro, 2026',
    'ratio'     => 'landscape',
    'descricao' => 'Uma celebração das nossas conquistas com todos os membros do clube no Restaurante Nucanto.',
  ],
  [
    'src'       => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Espaço de Estudo e Investigação',
    'categoria' => 'sessoes',
    'label'     => 'Biblioteca',
    'data'      => 'Maio, 2026',
    'ratio'     => 'portrait',
    'descricao' => 'Ambiente de leitura e investigação para os encontros universitários do CLAS.',
  ],
  [
    'src'       => 'https://images.unsplash.com/photo-1542304291-b9d13957968d?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Análise Crítica de Artigos',
    'categoria' => 'sessoes',
    'label'     => 'Debate',
    'data'      => 'Abril, 2026',
    'ratio'     => 'landscape',
    'descricao' => 'Anotações e sínteses produzidas pelos membros durante os encontros semanais.',
  ],
  [
    'src'       => '/assets/img/concurso-mwangole.jpg',
    'titulo'    => '2ª Edição do Concurso Literário MwangoLê',
    'categoria' => 'concursos',
    'label'     => 'Concurso',
    'data'      => '19 Dezembro, 2026',
    'ratio'     => 'tall',
    'descricao' => 'Cartaz oficial do desafio literário "Fazer Angola Ler Mais", realizado no IMETRO com prémios até 100.000 Kz.',
  ],
  [
    'src'       => 'https://images.unsplash.com/photo-1478104718532-efe04cc3ff7f?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Ciclo de Leitura Contemporânea',
    'categoria' => 'concursos',
    'label'     => 'Desafio',
    'data'      => 'Março, 2026',
    'ratio'     => 'wide',
    'descricao' => 'Obras selecionadas para preparação dos leitores nas rondas de perguntas e interpretação.',
  ],
  [
    'src'       => 'https://images.unsplash.com/photo-1496469888073-80de7e952517?w=900&auto=format&fit=crop&q=80',
    'titulo'    => 'Tarde Literária & Café',
    'categoria' => 'eventos',
    'label'     => 'Encontro',
    'data'      => 'Fevereiro, 2026',
    'ratio'     => 'landscape',
    'descricao' => 'Momento informal de convívio entre membros, troca de livros e sugestões de leitura.',
  ],
];
?>

<section class="section section-bg">
  <div class="container">

    <div class="section-header">
      <div class="eyebrow">Memórias &amp; Registos</div>
      <h2>Galeria do CLAS</h2>
      <p>Momentos das nossas sessões semanais, debates literários, concursos e encontros da comunidade.</p>
    </div>

    <div class="gallery-album">
      <div class="gallery-album-folio">
        <span>Álbum Ilustrado · Edição CLAS</span>
        <span><?= count($galeriaImagens) ?> registos</span>
      </div>

      <div class="events-toolbar gallery-toolbar">
        <div class="event-tabs" role="tablist" aria-label="Filtrar galeria por categoria">
          <button class="event-tab active" type="button" data-filter="todos">Todas</button>
          <button class="event-tab" type="button" data-filter="sessoes">Sessões &amp; Leitura</button>
          <button class="event-tab" type="button" data-filter="eventos">Eventos &amp; Gala</button>
          <button class="event-tab" type="button" data-filter="concursos">Concursos</button>
        </div>

        <div class="gallery-count" id="galleryCount" aria-live="polite">
          <?= count($galeriaImagens) ?> fotografias
        </div>
      </div>

      <div class="gallery-masonry-wrap is-collapsed" id="galleryMasonryWrap">
        <div class="gallery-masonry" id="galleryGrid">
          <?php foreach ($galeriaImagens as $idx => $item): ?>
            <article class="gallery-tile gallery-tile--<?= htmlspecialchars($item['ratio'], ENT_QUOTES, 'UTF-8') ?>" data-category="<?= htmlspecialchars($item['categoria'], ENT_QUOTES, 'UTF-8') ?>">
              <button
                type="button"
                class="gallery-tile-btn"
                data-gallery-index="<?= $idx ?>"
                data-src="<?= htmlspecialchars($item['src'], ENT_QUOTES, 'UTF-8') ?>"
                data-title="<?= htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8') ?>"
                data-label="<?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>"
                data-date="<?= htmlspecialchars($item['data'], ENT_QUOTES, 'UTF-8') ?>"
                data-desc="<?= htmlspecialchars($item['descricao'], ENT_QUOTES, 'UTF-8') ?>"
                aria-label="Ampliar imagem: <?= htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8') ?>"
              >
                <img src="<?= htmlspecialchars($item['src'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
              </button>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="gallery-fade-cta" id="galleryFadeCta">
          <button type="button" class="gallery-story-btn" id="galleryExpandBtn">
            <span>Ver mais fotografias</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </button>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Lightbox da Galeria -->
<div class="clas-modal" id="galleryLightbox" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle" hidden>
  <div class="clas-modal-backdrop" id="lightboxBackdrop"></div>
  <div class="clas-modal-dialog gallery-lightbox-dialog" role="document">
    <button type="button" class="clas-modal-close" id="lightboxClose" aria-label="Fechar imagem">&times;</button>

    <div class="gallery-lightbox-media">
      <button type="button" class="gallery-lightbox-nav gallery-lightbox-nav--prev" id="lightboxPrev" aria-label="Imagem anterior">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
      <img id="lightboxImg" src="" alt="">
      <button type="button" class="gallery-lightbox-nav gallery-lightbox-nav--next" id="lightboxNext" aria-label="Próxima imagem">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
    </div>

    <div class="gallery-lightbox-info">
      <div class="gallery-lightbox-meta">
        <span class="gallery-lightbox-badge" id="lightboxBadge"></span>
        <span class="gallery-lightbox-date" id="lightboxDate"></span>
      </div>
      <h3 id="lightboxTitle"></h3>
      <p id="lightboxDesc"></p>
    </div>
  </div>
</div>

<script>
  (function () {
    const tabs = Array.from(document.querySelectorAll('.gallery-toolbar .event-tab'));
    const tiles = Array.from(document.querySelectorAll('#galleryGrid .gallery-tile'));
    const countEl = document.getElementById('galleryCount');
    const masonryWrap = document.getElementById('galleryMasonryWrap');
    const fadeCta = document.getElementById('galleryFadeCta');
    const expandBtn = document.getElementById('galleryExpandBtn');

    const modal = document.getElementById('galleryLightbox');
    const backdrop = document.getElementById('lightboxBackdrop');
    const closeBtn = document.getElementById('lightboxClose');
    const prevBtn = document.getElementById('lightboxPrev');
    const nextBtn = document.getElementById('lightboxNext');
    const imgEl = document.getElementById('lightboxImg');
    const badgeEl = document.getElementById('lightboxBadge');
    const dateEl = document.getElementById('lightboxDate');
    const titleEl = document.getElementById('lightboxTitle');
    const descEl = document.getElementById('lightboxDesc');

    let visibleTriggers = tiles.map(t => t.querySelector('.gallery-tile-btn'));
    let currentPos = 0;
    let lastTrigger = null;

    function updateFilter(filter) {
      let visibleCount = 0;
      visibleTriggers = [];

      tiles.forEach((tile) => {
        const match = filter === 'todos' || tile.dataset.category === filter;
        tile.hidden = !match;
        if (match) {
          visibleCount += 1;
          visibleTriggers.push(tile.querySelector('.gallery-tile-btn'));
        }
      });

      if (masonryWrap) {
        if (filter !== 'todos') {
          masonryWrap.classList.remove('is-collapsed');
          masonryWrap.classList.add('is-expanded');
          if (fadeCta) fadeCta.hidden = true;
        } else {
          if (fadeCta) fadeCta.hidden = false;
        }
      }

      if (countEl) {
        countEl.textContent = visibleCount === 1 ? '1 fotografia' : `${visibleCount} fotografias`;
      }
    }

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        updateFilter(tab.dataset.filter || 'todos');
      });
    });

    if (expandBtn && masonryWrap) {
      expandBtn.addEventListener('click', () => {
        const isCollapsed = masonryWrap.classList.contains('is-collapsed');
        masonryWrap.classList.toggle('is-collapsed', !isCollapsed);
        masonryWrap.classList.toggle('is-expanded', isCollapsed);
        expandBtn.querySelector('span').textContent = isCollapsed
          ? 'Mostrar menos'
          : 'Ver mais fotografias';
      });
    }

    function showSlide(pos) {
      if (!visibleTriggers.length) return;
      currentPos = ((pos % visibleTriggers.length) + visibleTriggers.length) % visibleTriggers.length;
      const trigger = visibleTriggers[currentPos];
      if (!trigger) return;

      imgEl.src = trigger.dataset.src || '';
      imgEl.alt = trigger.dataset.title || '';
      badgeEl.textContent = trigger.dataset.label || '';
      dateEl.textContent = trigger.dataset.date || '';
      titleEl.textContent = trigger.dataset.title || '';
      descEl.textContent = trigger.dataset.desc || '';
    }

    function openLightbox(trigger) {
      if (!modal) return;
      lastTrigger = trigger;
      const pos = visibleTriggers.indexOf(trigger);
      showSlide(pos >= 0 ? pos : 0);
      modal.hidden = false;
      document.body.style.overflow = 'hidden';
      if (closeBtn) closeBtn.focus();
    }

    function closeLightbox() {
      if (!modal || modal.hidden) return;
      modal.hidden = true;
      document.body.style.overflow = '';
      if (lastTrigger) lastTrigger.focus();
    }

    tiles.forEach((tile) => {
      const trigger = tile.querySelector('.gallery-tile-btn');
      if (trigger) {
        trigger.addEventListener('click', () => openLightbox(trigger));
      }
    });

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    if (backdrop) backdrop.addEventListener('click', closeLightbox);
    if (prevBtn) prevBtn.addEventListener('click', () => showSlide(currentPos - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showSlide(currentPos + 1));

    document.addEventListener('keydown', (e) => {
      if (!modal || modal.hidden) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') showSlide(currentPos - 1);
      if (e.key === 'ArrowRight') showSlide(currentPos + 1);
    });
  })();
</script>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/publica.php'; ?>
