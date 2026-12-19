<?php $title = 'Página não encontrada — CLAS'; ?>
<?php ob_start(); ?>

<section class="section section-bg">
  <div class="container">
    <div class="section-header">
      <div class="eyebrow">Erro 404</div>
      <h2>Página não encontrada</h2>
      <p>O endereço que tentaste abrir não existe ou foi movido. Podes voltar à página inicial ou explorar os nossos eventos.</p>
      <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-top: 28px;">
        <a href="/" class="btn btn-primary btn-sm">Voltar ao início</a>
        <a href="/eventos" class="btn btn-outline btn-sm">Ver eventos</a>
      </div>
    </div>
  </div>
</section>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/publica.php'; ?>
