<?php $title = 'CLAS — Clube de Leitura do Artigo Semanal'; ?>
<?php ob_start(); ?>

<div class="page-turn-stage" id="pageTurnStage">
  <div class="page-turn-hero-wrap" id="heroPeelWrap">
    <button type="button" class="hero-corner-trigger" id="heroCornerTrigger" aria-label="Puxar página para ver Sobre o CLAS"></button>

    <section class="hero hero-bg hero-dynamic hero-sticky" id="heroPeelSection">
      <div class="hero-backdrop" id="heroBackdrop" aria-hidden="true">
        <div class="hero-backdrop-layer" id="heroBgA"></div>
        <div class="hero-backdrop-layer" id="heroBgB"></div>
        <div class="hero-backdrop-overlay"></div>
      </div>

      <div class="hero-peel-flap-wrap" id="heroPeelFlapWrap" aria-hidden="true">
        <div class="hero-peel-flap"></div>
      </div>

  <div class="container hero-inner">
    <img src="/assets/img/logo_clas.png" class="img-hero" alt="CLAS — Clube de Leitura do Artigo Semanal">
    <!--<h1>O clube que<br>transforma</h1 >-->
    <p class="lead">Uma comunidade de leitura em Angola dedicada à exploração <br> literária e ao diálogo semanal.</p>

    <div class="hero-actions">
      <a href="/contacto" class="btn btn-primary-hero">Quero fazer parte</a>
      <a href="/#sobre" class="btn btn-secundary-hero">Conhecer o clube</a>
    </div>

    <ul class="hero-highlights" aria-label="Destaques da comunidade">
      <li><strong>100+</strong> leitores ativos</li>
      <li class="hero-highlights-sep" aria-hidden="true">·</li>
      <li><strong>500+</strong> artigos debatidos</li>
      <li class="hero-highlights-sep" aria-hidden="true">·</li>
      <li>Encontros <strong>semanais</strong></li>
    </ul>
  </div>

  <div class="hero-fan-wrap" aria-label="Colecção de livros em destaque">
    <div class="fan-stage">
      <button type="button" class="fan-card fan-card--1" data-book="Por Baixo da Capa" aria-label="Por Baixo da Capa"><img src="/assets/img/capas/book-1.png" alt="Por Baixo da Capa" /></button>
      <button type="button" class="fan-card fan-card--2" data-book="Dragão de Cristal" aria-label="Dragão de Cristal"><img src="/assets/img/capas/book-2.png" alt="Dragão de Cristal" /></button>
      <button type="button" class="fan-card fan-card--3" data-book="Está Chovendo Estrelas" aria-label="Está Chovendo Estrelas"><img src="/assets/img/capas/book-3.png" alt="Está Chovendo Estrelas" /></button>
      <button type="button" class="fan-card fan-card--4 is-active" data-book="As Aventuras de Ngunga" aria-label="As Aventuras de Ngunga"><img src="/assets/img/capas/book-4.png" alt="As Aventuras de Ngunga" /></button>
      <button type="button" class="fan-card fan-card--5" data-book="Terra Sonâmbula" aria-label="Terra Sonâmbula"><img src="/assets/img/capas/book-5.png" alt="Terra Sonâmbula" /></button>
      <button type="button" class="fan-card fan-card--6" data-book="O Segredo nas Sombras" aria-label="O Segredo nas Sombras"><img src="/assets/img/capas/book-6.png" alt="O Segredo nas Sombras" /></button>
      <button type="button" class="fan-card fan-card--7" data-book="É Assim que Acaba" aria-label="É Assim que Acaba"><img src="/assets/img/capas/book-7.png" alt="É Assim que Acaba" /></button>
    </div>

    <div class="hero-book-caption" aria-live="polite">
      <span class="hero-book-tag">Na estante</span>
      <span id="heroBookTitle">As Aventuras de Ngunga</span>
    </div>
  </div>
</section>

<script>
  (function () {
    const cards = document.querySelectorAll('.hero .fan-card');
    const titleEl = document.getElementById('heroBookTitle');
    const backdrop = document.getElementById('heroBackdrop');
    const bgA = document.getElementById('heroBgA');
    const bgB = document.getElementById('heroBgB');
    if (!cards.length || !titleEl) return;

    let useA = true;
    let currentSrc = '';

    function showBackdrop(src) {
      if (!backdrop || !bgA || !bgB || !src) return;
      backdrop.classList.add('has-active');

      if (src === currentSrc) return;
      currentSrc = src;

      const incoming = useA ? bgB : bgA;
      const outgoing = useA ? bgA : bgB;

      incoming.style.backgroundImage = `url("${src}")`;
      incoming.classList.add('is-visible');
      outgoing.classList.remove('is-visible');
      useA = !useA;
    }

    function clearBackdrop() {
      currentSrc = '';
      if (backdrop) backdrop.classList.remove('has-active');
      if (bgA) bgA.classList.remove('is-visible');
      if (bgB) bgB.classList.remove('is-visible');
    }

    function selectBook(card) {
      cards.forEach(c => c.classList.remove('is-active'));
      card.classList.add('is-active');
      titleEl.textContent = card.dataset.book || '';

      const img = card.querySelector('img');
      if (img) {
        showBackdrop(img.getAttribute('src'));
      }
    }

    cards.forEach(card => {
      card.addEventListener('mouseenter', () => selectBook(card));
      card.addEventListener('focus', () => selectBook(card));
      card.addEventListener('click', () => selectBook(card));
      card.addEventListener('mouseleave', (e) => {
        if (!e.relatedTarget || !e.relatedTarget.closest('.fan-card')) {
          clearBackdrop();
        }
      });
    });
  })();
</script>
  </div>

<div class="home-curtain" id="homeCurtain">
<section class="section section-bg" id="sobre">
  <div class="container">
    <div class="section-header">
      <div class="eyebrow">Quem somos</div>
      <h2>Sobre o Clube de Leitura do Artigo Semanal</h2>
      <p >Nascido da paixão pelo conhecimento e da necessidade de fomentar o pensamento crítico, o CLAS dedica-se a promover hábitos de leitura sólidos entre os jovens angolanos. Acreditamos que a discussão semanal de artigos seleccionados é o catalisador para uma sociedade mais informada, consciente e participativa.</p>
    </div>

    <div class="stats-showcase">
      <div class="stats-showcase-text">
        <div class="eyebrow">O impacto em números</div>
        <h3>Ler, debater,<br>crescer, partilhar.</h3>
        <p>Cada sessão semanal transforma a leitura individual num diálogo vivo que fortalece o pensamento crítico da nossa comunidade.</p>
        <div class="stats-showcase-actions">
          <a href="/contacto" class="btn btn-primary btn-sm">Participar agora</a>
          <a href="/membros" class="stats-showcase-link">
            Ver membros
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
      </div>

      <div class="stats stats-accordion" role="region" aria-label="Números do CLAS">
        <button type="button" class="stat-box stat-panel is-active" style="--stat-bg: url('/assets/img/capas/book-4.png');">
          <div class="stat-panel-content">
            <div class="stat-num">100+</div>
            <div class="stat-label">Membros activos</div>
            <div class="stat-desc">Leitores ligados semanalmente em Luanda e além.</div>
          </div>
        </button>

        <button type="button" class="stat-box stat-panel" style="--stat-bg: url('/assets/img/capas/book-5.png');">
          <div class="stat-panel-content">
            <div class="stat-num">85%</div>
            <div class="stat-label">Taxa de presença</div>
            <div class="stat-desc">Participação constante nos debates e sessões semanais.</div>
          </div>
        </button>

        <button type="button" class="stat-box stat-panel" style="--stat-bg: url('/assets/img/capas/book-2.png');">
          <div class="stat-panel-content">
            <div class="stat-num">12</div>
            <div class="stat-label">Meses de história</div>
            <div class="stat-desc">Um ano contínuo de leitura partilhada e pensamento crítico.</div>
          </div>
        </button>

        <button type="button" class="stat-box stat-panel" style="--stat-bg: url('/assets/img/capas/book-1.png');">
          <div class="stat-panel-content">
            <div class="stat-num">500+</div>
            <div class="stat-label">Artigos lidos</div>
            <div class="stat-desc">Obras e artigos analisados e debatidos pela comunidade.</div>
          </div>
        </button>
      </div>
    </div>

    <script>
      (function () {
        const panels = document.querySelectorAll('.stats-accordion .stat-panel');
        if (!panels.length) return;

        function activatePanel(target) {
          panels.forEach(p => p.classList.remove('is-active'));
          target.classList.add('is-active');
        }

        panels.forEach(panel => {
          panel.addEventListener('mouseenter', () => activatePanel(panel));
          panel.addEventListener('focus', () => activatePanel(panel));
          panel.addEventListener('click', () => activatePanel(panel));
        });
      })();
    </script>

    <div class="mv-grid">
      <div class="mv-card">
        <span class="mv-chapter">Capítulo I · Propósito</span>
        <h3>Missão</h3>
        <p>Nossa missão é democratizar o acesso a conteúdos académicos e de actualidade, criando um espaço seguro e estimulante onde jovens podem partilhar perspectivas, desafiar ideias e crescer intelectualmente através da análise rigorosa de artigos semanais.</p>
      </div>
      <div class="mv-card tilt">
        <span class="mv-chapter">Capítulo II · Horizonte</span>
        <h3>Visão</h3>
        <p>Ser a principal referência em Angola para comunidades de leitura e debate intelectual juvenil, expandindo o nosso alcance para todas as províncias e influenciando positivamente a trajectória académica e profissional dos nossos membros.</p>
      </div>
    </div>
  </div>
</section>


<?php
$equipaGestao = [
  [
    'nome'     => 'António Manuel',
    'iniciais' => 'AM',
    'funcao'   => 'Fundador',
    'area'     => 'Direcção & Visão Estratégica',
    'bio'      => 'Fundador do CLAS, orienta o crescimento da comunidade e a promoção da leitura em Angola.',
    'frase'    => 'A leitura partilhada abre caminhos para o crescimento pessoal e profissional.',
    'foto'     => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&h=750&fit=crop&crop=faces&q=80',
  ],
  [
    'nome'     => 'Eldia Diogo',
    'iniciais' => 'ED',
    'funcao'   => 'Gestora de Comunicação',
    'area'     => 'Comunicação & Divulgação',
    'bio'      => 'Coordena a comunicação do clube, os cronogramas visuais e o diálogo com os media.',
    'frase'    => 'Tornamos o ritmo de leitura leve, dinâmico e envolvente.',
    'foto'     => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&h=750&fit=crop&crop=faces&q=80',
  ],
  [
    'nome'     => 'Salvador Pedro',
    'iniciais' => 'SP',
    'funcao'   => 'Gestor de Parcerias Estratégicas',
    'area'     => 'Parcerias & Relações Institucionais',
    'bio'      => 'Constrói pontes com livrarias, clubes de leitura, escritores e instituições parceiras.',
    'frase'    => 'Quando unimos esforços, a cultura literária chega mais longe.',
    'foto'     => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=600&h=750&fit=crop&crop=faces&q=80',
  ],
  [
    'nome'     => 'Emília Calunga',
    'iniciais' => 'EC',
    'funcao'   => 'Gestora de Comunidade',
    'area'     => 'Comunidade & Acolhimento',
    'bio'      => 'Acompanha novos membros, modera os grupos e dinamiza as actividades presenciais.',
    'frase'    => 'Cada novo leitor traz uma perspectiva única ao nosso grupo.',
    'foto'     => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=600&h=750&fit=crop&crop=faces&q=80',
  ],
  [
    'nome'     => 'Nvuala Carvalho',
    'iniciais' => 'NC',
    'funcao'   => 'Analista de Comunidade',
    'area'     => 'Liga CLAS & Acompanhamento',
    'bio'      => 'Analisa a participação semanal, os quizzes da Liga CLAS e a evolução dos leitores.',
    'frase'    => 'Acompanhar o progresso colectivo mantém o clube motivado.',
    'foto'     => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=600&h=750&fit=crop&crop=faces&q=80',
  ],
];
?>

<section class="section section-bg" id="equipa" style="padding-top:0;">
  <div class="container">
    <div class="team-heading">
      <div class="team-heading-title">
        <span class="team-chapter">Expediente · Curadoria</span>
        <h2>Equipa da gestão</h2>
      </div>
      <div class="rule"></div>
    </div>

    <div class="team-spotlight" id="teamSpotlight">
      <!-- Lado esquerdo: nome, função, descrição e controlos -->
      <div class="team-spotlight-info">
        <div class="team-spotlight-badge" id="teamActiveRole"><?= htmlspecialchars($equipaGestao[0]['funcao']) ?></div>
        <h3 class="team-spotlight-name" id="teamActiveName"><?= htmlspecialchars($equipaGestao[0]['nome']) ?></h3>
        <div class="team-spotlight-area" id="teamActiveArea"><?= htmlspecialchars($equipaGestao[0]['area']) ?></div>
        <p class="team-spotlight-bio" id="teamActiveBio"><?= htmlspecialchars($equipaGestao[0]['bio']) ?></p>

        <div class="team-spotlight-controls">
          <div class="team-spotlight-arrows">
            <button type="button" class="team-arrow-btn" id="teamPrevBtn" aria-label="Membro anterior">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <span class="team-spotlight-counter" id="teamCounter">01 / 0<?= count($equipaGestao) ?></span>
            <button type="button" class="team-arrow-btn" id="teamNextBtn" aria-label="Próximo membro">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
          </div>

          <a href="/membros" class="btn btn-primary btn-sm">Ver todos os membros</a>
        </div>
      </div>

      <!-- Lado direito: só os 3 cards de foto (dois de lado e um em destaque no meio) -->
      <div class="team-photo-stage" role="region" aria-label="Galeria da equipa de gestão">
        <?php foreach ($equipaGestao as $idx => $m): ?>
          <button
            type="button"
            class="team-photo-card <?= $idx === 0 ? 'is-active' : ($idx === 1 ? 'is-next' : ($idx === count($equipaGestao) - 1 ? 'is-prev' : 'is-hidden')) ?>"
            data-index="<?= $idx ?>"
            data-nome="<?= htmlspecialchars($m['nome'], ENT_QUOTES) ?>"
            data-funcao="<?= htmlspecialchars($m['funcao'], ENT_QUOTES) ?>"
            data-area="<?= htmlspecialchars($m['area'], ENT_QUOTES) ?>"
            data-bio="<?= htmlspecialchars($m['bio'], ENT_QUOTES) ?>"
            aria-label="Visualizar <?= htmlspecialchars($m['nome'], ENT_QUOTES) ?> — <?= htmlspecialchars($m['funcao'], ENT_QUOTES) ?>"
          >
            <img src="<?= htmlspecialchars($m['foto']) ?>" alt="<?= htmlspecialchars($m['nome']) ?> — <?= htmlspecialchars($m['funcao']) ?>" loading="lazy">
            <div class="team-photo-caption">
              <p class="team-photo-quote">"<?= htmlspecialchars($m['frase']) ?>"</p>
            </div>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <script>
      (function () {
        const root = document.getElementById('teamSpotlight');
        if (!root) return;

        const cards = Array.from(root.querySelectorAll('.team-photo-card'));
        const roleEl = document.getElementById('teamActiveRole');
        const nameEl = document.getElementById('teamActiveName');
        const areaEl = document.getElementById('teamActiveArea');
        const bioEl = document.getElementById('teamActiveBio');
        const counterEl = document.getElementById('teamCounter');
        const prevBtn = document.getElementById('teamPrevBtn');
        const nextBtn = document.getElementById('teamNextBtn');
        const total = cards.length;
        if (!total) return;

        let activeIndex = 0;

        function setMember(index) {
          activeIndex = ((index % total) + total) % total;
          const prevIndex = (activeIndex - 1 + total) % total;
          const nextIndex = (activeIndex + 1) % total;

          cards.forEach((card, i) => {
            card.classList.remove('is-active', 'is-prev', 'is-next', 'is-hidden');
            if (i === activeIndex) {
              card.classList.add('is-active');
            } else if (i === prevIndex) {
              card.classList.add('is-prev');
            } else if (i === nextIndex) {
              card.classList.add('is-next');
            } else {
              card.classList.add('is-hidden');
            }
          });

          const activeCard = cards[activeIndex];
          if (roleEl) roleEl.textContent = activeCard.dataset.funcao || '';
          if (nameEl) nameEl.textContent = activeCard.dataset.nome || '';
          if (areaEl) areaEl.textContent = activeCard.dataset.area || '';
          if (bioEl) bioEl.textContent = activeCard.dataset.bio || '';
          if (counterEl) {
            counterEl.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(total).padStart(2, '0')}`;
          }
        }

        cards.forEach((card) => {
          card.addEventListener('click', () => {
            setMember(Number(card.dataset.index));
          });
        });

        if (prevBtn) prevBtn.addEventListener('click', () => setMember(activeIndex - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => setMember(activeIndex + 1));
      })();
    </script>
  </div>
</section>
<!-- Diferenciais & Conquistas
<section class="section section-bg" id="diferenciais" style="padding-top: 16px;">
  <div class="container">
    <div class="section-header" style="padding-top: 12px;">
      <div class="eyebrow">Diferenciais &amp; Conquistas</div>
      <h2>Por que o CLAS é diferente</h2>
      <p>Organização, visibilidade e experiências reais dentro e fora das páginas.</p>
    </div>

    <div class="highlights-grid">
      <article class="highlight-book-card">
        <div class="highlight-book-top">
          <span class="highlight-num">01 · Internacional</span>
          <i class="bi bi-globe-americas" aria-hidden="true"></i>
        </div>
        <h3>African Book Festival 2025 (Berlim)</h3>
        <p>Entre mais de 100 clubes de leitura, o CLAS foi um dos 16 seleccionados para representar a literatura angolana em Berlim, Alemanha.</p>
      </article>

      <article class="highlight-book-card">
        <div class="highlight-book-top">
          <span class="highlight-num">02 · Método</span>
          <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
        </div>
        <h3>Listas &amp; Cronogramas Semanais</h3>
        <p>Listas temáticas (*Padrão*, *Especial*, *Desenvolvimento Pessoal*, *Romance*) com cronogramas estruturados e livros partilhados com os membros.</p>
      </article>

      <article class="highlight-book-card">
        <div class="highlight-book-top">
          <span class="highlight-num">03 · Visibilidade</span>
          <i class="bi bi-broadcast" aria-hidden="true"></i>
        </div>
        <h3>Presença na TPA, ZAP Viva &amp; RNA</h3>
        <p>Oportunidades reais para os membros participarem em debates televisivos e radiofónicos em directo, aplicando na prática o que aprendem.</p>
      </article>

      <article class="highlight-book-card">
        <div class="highlight-book-top">
          <span class="highlight-num">04 · Vivências</span>
          <i class="bi bi-people" aria-hidden="true"></i>
        </div>
        <h3>Visitas, Intercâmbios &amp; Cinema</h3>
        <p>Visitas guiadas à União dos Escritores Angolanos (UEA), intercâmbio na Academia BAI com o ISAF, encontros com autores e sessões no CineMax.</p>
      </article>
    </div>
  </div>
</section>
 -->






<section class="section section-bg" id="eventos">
  <div class="container">
    <div class="section-header" style="text-align:center;">
      <div class="eyebrow">Agenda</div>
      <h2 class="section-title">Próximos eventos</h2>
      <p class="section-subtitle">Debates, sessões e encontros do clube.</p>
    </div>

    <div class="event-grid">
      <article class="event-card">
        <div class="event-card-media">
          <img src="/assets/img/concurso-mwangole.jpg" alt="Cartaz do Concurso Literário MwangoLê — 2ª Edição" loading="lazy">
          <span class="event-badge">Concurso</span>
        </div>
        <div class="event-card-body">
          <h4>Concurso Literário MwangoLê — 2ª Edição</h4>
          <div class="event-card-date">19 Dezembro, 2026</div>
          <button type="button" class="btn btn-outline btn-sm" data-modal-open="concursoModal">Saber mais</button>
        </div>
      </article>

      <article class="event-card">
        <div class="event-card-media">
          <img src="/assets/img/gala-clas.jpg" alt="Cartaz da Gala de Fim de Ano do CLAS" loading="lazy">
          <span class="event-badge">Gala</span>
        </div>
        <div class="event-card-body">
          <h4>Gala de Fim de Ano do CLAS</h4>
          <div class="event-card-date">27 Dezembro, 2026</div>
          <button type="button" class="btn btn-outline btn-sm" data-modal-open="galaModal">Saber mais</button>
        </div>
      </article>

      <article class="event-card">
        <div class="event-card-media">
          <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=800&auto=format&fit=crop&q=80" alt="Sessão de Leitura Semanal" loading="lazy">
          <span class="event-badge">Sessão</span>
        </div>
        <div class="event-card-body">
          <h4>Sessão de Leitura Semanal</h4>
          <div class="event-card-date">10 Agosto, 2026</div>
          <a href="/eventos" class="btn btn-outline btn-sm">Saber mais</a>
        </div>
      </article>
    </div>

    <div style="text-align:center; margin-top: 32px;">
      <a href="/eventos" class="btn btn-primary">Ver mais eventos</a>
    </div>
  </div>
</section>
        <!--
<section class="section section-bg" id="feedbacks" style="padding-top: 10px;">
  <div class="container">
    <div class="section-header" style="padding-top: 10px;">
      <div class="eyebrow">Margens do Leitor</div>
      <h2>O que dizem os nossos membros</h2>
      <p>Histórias reais de quem ganhou o hábito da leitura e cresceu com a nossa comunidade.</p>
    </div>

    <div class="quotes-grid">
      <blockquote class="quote-book-card">
        <span class="quote-mark" aria-hidden="true">“</span>
        <p>O que mais gosto são as dinâmicas de leitura implementadas. Torna-se muito difícil não seguir um ritmo de leitura acentuado de tão divertido que a Gestão faz tudo parecer.</p>
        <footer class="quote-author">
          <span class="quote-avatar">ED</span>
          <div>
            <strong>Eldia Diogo</strong>
            <span>Comunicação · Membro CLAS</span>
          </div>
        </footer>
      </blockquote>

      <blockquote class="quote-book-card">
        <span class="quote-mark" aria-hidden="true">“</span>
        <p>Pela primeira vez li um livro em menos de 24h! Entrei no CLAS para ganhar o hábito de leitura e hoje foi a prova de que estou mesmo a obter.</p>
        <footer class="quote-author">
          <span class="quote-avatar">JE</span>
          <div>
            <strong>Jussara Eliandra</strong>
            <span>Leitora activa · CLAS</span>
          </div>
        </footer>
      </blockquote>

      <blockquote class="quote-book-card">
        <span class="quote-mark" aria-hidden="true">“</span>
        <p>O que eu mais gosto no CLAS são os jogos. Testar os conhecimentos adquiridos com as leituras de forma interactiva e uma competição saudável motiva-me a continuar com a rotina.</p>
        <footer class="quote-author">
          <span class="quote-avatar">CC</span>
          <div>
            <strong>Cristino Canga</strong>
            <span>Liga CLAS · Membro</span>
          </div>
        </footer>
      </blockquote>

      <blockquote class="quote-book-card">
        <span class="quote-mark" aria-hidden="true">“</span>
        <p>A minha experiência tem sido muito boa, todas as dificuldades que fui tendo foram resolvidas rapidamente. Já consigo ler um livro com mais de 100 páginas em menos de uma semana.</p>
        <footer class="quote-author">
          <span class="quote-avatar">AD</span>
          <div>
            <strong>André Denga</strong>
            <span>Comunidade CLAS</span>
          </div>
        </footer>
      </blockquote>
    </div>
  </div>
</section>
</div>
</div>
-->

<!-- Modal: 2ª Edição do Concurso Literário MwangoLê -->
<div class="clas-modal" id="concursoModal" role="dialog" aria-modal="true" aria-labelledby="concursoModalTitle" hidden>
  <div class="clas-modal-backdrop" data-modal-close></div>
  <div class="clas-modal-dialog" role="document">
    <button type="button" class="clas-modal-close" data-modal-close aria-label="Fechar janela">&times;</button>

    <div class="event-modal-body">
      <div class="eyebrow">Leia · Aprenda · Conquiste</div>
      <h3 id="concursoModalTitle">2ª Edição do Concurso Literário MwangoLê</h3>
      <p class="event-modal-tagline">Desafio de Leitura — Fazer Angola Ler Mais</p>

      <div class="event-modal-grid">
        <div class="event-modal-panel event-modal-panel--book">
          <div class="event-modal-label">Livro oficial</div>
          <h4>Atitude Poderosa</h4>
          <p class="event-modal-sub">O segredo por detrás dos que alcançam o impossível</p>
          <p class="event-modal-meta">Autor: <strong>Júlio Ginga Mateus</strong></p>
          <div class="event-modal-price">Livro à venda por: <strong>15.000 Kz</strong></div>
        </div>

        <div class="event-modal-panel event-modal-panel--prizes">
          <div class="event-modal-label">Prémios dos vencedores</div>
          <ul class="event-modal-prizes">
            <li><span>1º Lugar</span><strong>100.000 Kz</strong></li>
            <li><span>2º Lugar</span><strong>50.000 Kz</strong></li>
            <li><span>3º Lugar</span><strong>30.000 Kz</strong></li>
          </ul>
        </div>
      </div>

      <dl class="event-modal-details">
        <div class="event-modal-detail">
          <dt>Data</dt>
          <dd>19 de Dezembro de 2026</dd>
        </div>
        <div class="event-modal-detail">
          <dt>Horário</dt>
          <dd>Das 10 às 15 horas</dd>
        </div>
        <div class="event-modal-detail event-modal-detail--full">
          <dt>Local</dt>
          <dd>Instituto Superior Politécnico Metropolitano de Angola (IMETRO)</dd>
        </div>
      </dl>

      <div class="event-modal-grid">
        <div class="event-modal-panel">
          <div class="event-modal-label">Requisitos</div>
          <ol class="event-modal-list">
            <li>Comprar e ler o livro</li>
            <li>Ter um dispositivo com acesso à internet</li>
          </ol>
        </div>

        <div class="event-modal-panel">
          <div class="event-modal-label">Contactos</div>
          <ul class="event-modal-contacts">
            <li><a href="tel:+244921892929"><strong>921 892 929</strong></a> (principal)</li>
            <li><a href="tel:+244958121112"><strong>958 121 112</strong></a> (alternativo)</li>
          </ul>
        </div>
      </div>

      <div class="event-modal-orgs">
        <div>
          <span class="event-modal-label">Organização:</span>
          <span>CLAS (Clube de Leitura do Artigo Semanal) · Distribuidora Castelo das Edições (O universo ao seu alcance) · KwiZ</span>
        </div>
        <div>
          <span class="event-modal-label">Parceiros:</span>
          <span>CLIMETRO (Clube de Leitura do Instituto Metropolitano) · IMETRO (A Marca da Educação)</span>
        </div>
      </div>

      <div class="event-modal-actions">
        <a href="/contacto" class="btn btn-primary btn-sm">Garantir participação / Contactar</a>
        <button type="button" class="btn btn-outline btn-sm" data-modal-close>Fechar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal: Gala de Fim de Ano do CLAS -->
<div class="clas-modal" id="galaModal" role="dialog" aria-modal="true" aria-labelledby="galaModalTitle" hidden>
  <div class="clas-modal-backdrop" data-modal-close></div>
  <div class="clas-modal-dialog clas-modal-dialog--compact" role="document">
    <button type="button" class="clas-modal-close" data-modal-close aria-label="Fechar janela">&times;</button>

    <div class="event-modal-body">
      <div class="eyebrow">Evento Especial</div>
      <h3 id="galaModalTitle">Gala de Fim de Ano do CLAS</h3>
      <p class="event-modal-tagline">Uma celebração das nossas conquistas!</p>

      <dl class="event-modal-details">
        <div class="event-modal-detail">
          <dt>Data</dt>
          <dd>27 de Dezembro (Domingo)</dd>
        </div>
        <div class="event-modal-detail">
          <dt>Horário</dt>
          <dd>A partir das 17h00</dd>
        </div>
        <div class="event-modal-detail">
          <dt>Local</dt>
          <dd>Restaurante Nucanto</dd>
        </div>
        <div class="event-modal-detail">
          <dt>Acesso</dt>
          <dd>Mediante reservas</dd>
        </div>
      </dl>

      <div class="event-modal-notice">
        <strong>Todos os membros do CLAS estão convidados!</strong>
        <span>Garante a tua reserva com antecedência junto da organização do clube.</span>
      </div>

      <div class="event-modal-actions">
        <a href="/contacto" class="btn btn-primary btn-sm">Fazer reserva / Contactar</a>
        <button type="button" class="btn btn-outline btn-sm" data-modal-close>Fechar</button>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    let activeModal = null;
    let lastTrigger = null;

    function openModal(modal, trigger) {
      if (!modal) return;
      activeModal = modal;
      lastTrigger = trigger || null;
      modal.hidden = false;
      document.body.style.overflow = 'hidden';
      const closeBtn = modal.querySelector('.clas-modal-close');
      if (closeBtn) closeBtn.focus();
    }

    function closeModal() {
      if (!activeModal) return;
      activeModal.hidden = true;
      document.body.style.overflow = '';
      if (lastTrigger) lastTrigger.focus();
      activeModal = null;
      lastTrigger = null;
    }

    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = document.getElementById(btn.getAttribute('data-modal-open'));
        openModal(target, btn);
      });
    });

    document.querySelectorAll('.clas-modal [data-modal-close]').forEach((el) => {
      el.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && activeModal) {
        closeModal();
      }
    });
  })();
</script>

<script>
  (function () {
    const hero = document.getElementById('heroPeelSection');
    const wrap = document.getElementById('heroPeelWrap');
    const curtain = document.getElementById('homeCurtain');
    const flapWrap = document.getElementById('heroPeelFlapWrap');
    const cornerBtn = document.getElementById('heroCornerTrigger');
    if (!hero || !wrap || !curtain || !flapWrap) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }

    let hoverPeel = 0;
    let targetHoverPeel = 0;
    let rafId = null;

    function applyPeel() {
      rafId = null;

      // Interpolação suave só para o teaser do canto ao passar o rato
      hoverPeel += (targetHoverPeel - hoverPeel) * 0.18;
      if (Math.abs(targetHoverPeel - hoverPeel) < 0.5) {
        hoverPeel = targetHoverPeel;
      }

      const W = hero.offsetWidth || window.innerWidth;
      const H = hero.offsetHeight || window.innerHeight;
      const peelDistance = Math.max(180, window.innerHeight * 0.34);
      const scrollY = window.scrollY || window.pageYOffset || 0;
      const stageTop = wrap.getBoundingClientRect().top + scrollY;
      const progress = Math.min(1, Math.max(0, (scrollY - stageTop) / peelDistance));

      if (cornerBtn) {
        const showCorner = progress < 0.05;
        cornerBtn.style.opacity = showCorner ? '1' : '0';
        cornerBtn.style.pointerEvents = showCorner ? 'auto' : 'none';
      }

      const baseCurl = Math.min(135, Math.max(70, Math.round(W * 0.098)));
      const s = Math.min(W + H, baseCurl + progress * (W + H - baseCurl) + (1 - progress) * hoverPeel);

      if (s <= 0.5) {
        hero.style.clipPath = 'none';
        hero.style.visibility = 'visible';
        hero.style.pointerEvents = 'auto';
        flapWrap.style.opacity = '0';
      } else if (s >= W + H - 1) {
        hero.style.clipPath = 'polygon(0px 0px, 0px 0px, 0px 0px)';
        hero.style.visibility = 'hidden';
        hero.style.pointerEvents = 'none';
        flapWrap.style.opacity = '0';
      } else {
        hero.style.visibility = 'visible';
        hero.style.pointerEvents = 'auto';

        const x1 = s <= W ? W - s : 0;
        const y1 = s <= W ? 0 : s - W;
        const x2 = s <= H ? W : W - (s - H);
        const y2 = s <= H ? s : H;

        let pts;
        if (s <= W && s <= H) {
          pts = `0px 0px, ${x1}px ${y1}px, ${x2}px ${y2}px, ${W}px ${H}px, 0px ${H}px`;
        } else if (s > H && s <= W) {
          pts = `0px 0px, ${x1}px ${y1}px, ${x2}px ${y2}px, 0px ${H}px`;
        } else if (s > W && s <= H) {
          pts = `${x1}px ${y1}px, ${x2}px ${y2}px, ${W}px ${H}px, 0px ${H}px`;
        } else {
          pts = `${x1}px ${y1}px, ${x2}px ${y2}px, 0px ${H}px`;
        }

        hero.style.clipPath = `polygon(${pts})`;

        flapWrap.style.opacity = '1';
        flapWrap.style.width = `${s}px`;
        flapWrap.style.height = `${s}px`;
        flapWrap.style.left = `${W - s}px`;
        flapWrap.style.top = '0px';
      }

      if (Math.abs(targetHoverPeel - hoverPeel) > 0.5) {
        rafId = requestAnimationFrame(applyPeel);
      }
    }

    function schedule() {
      if (!rafId) {
        rafId = requestAnimationFrame(applyPeel);
      }
    }

    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule, { passive: true });

    if (cornerBtn) {
      cornerBtn.addEventListener('mouseenter', () => {
        targetHoverPeel = 145;
        schedule();
      });
      cornerBtn.addEventListener('mouseleave', () => {
        targetHoverPeel = 0;
        schedule();
      });
      cornerBtn.addEventListener('click', () => {
        const scrollY = window.scrollY || window.pageYOffset || 0;
        const stageTop = wrap.getBoundingClientRect().top + scrollY;
        const targetY = stageTop + Math.max(180, window.innerHeight * 0.34) + 4;
        window.scrollTo({ top: targetY, behavior: 'smooth' });
      });
    }

    applyPeel();
  })();
</script>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/publica.php'; ?>
