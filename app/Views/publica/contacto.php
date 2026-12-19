<?php $title = 'Contacto — CLAS'; ?>
<?php ob_start(); ?>

<section class="section section-bg contact-section" id="contacto">
  <div class="container">
    <div class="contact-book">
      <div class="contact-book-ribbon" aria-hidden="true"></div>

      <div class="contact-grid">
        <div class="contact-book-page contact-book-page--left contact-intro">
          <div class="contact-page-folio">
            <span>Capítulo · Contacto</span>
            <span>Pág. 01</span>
          </div>

          <h1 class="contact-title">Uma conversa,<br>novas leituras.</h1>
          <p class="contact-lead">
            Tem dúvidas sobre as nossas sessões semanais, quer tornar-se membro ou propor uma parceria? Estamos disponíveis para ouvir a sua perspectiva.
          </p>

          <ul class="contact-points">
            <li class="contact-point">
              <span class="contact-point-dot" aria-hidden="true"></span>
              <div>
                <strong>WhatsApp da comunidade</strong>
                <p>+244 923 000 000 — Resposta rápida sobre encontros, horários e adesão ao clube.</p>
              </div>
            </li>
            <li class="contact-point">
              <span class="contact-point-dot" aria-hidden="true"></span>
              <div>
                <strong>E-mail directo</strong>
                <p>contacto@clas-artigo.ao — Para questões formais, submissões e propostas institucionais.</p>
              </div>
            </li>
            <li class="contact-point">
              <span class="contact-point-dot" aria-hidden="true"></span>
              <div>
                <strong>Instagram oficial</strong>
                <p>@clas.artigo.semanal — Acompanha os resumos semanais, eventos e novidades literárias.</p>
              </div>
            </li>
            <li class="contact-point">
              <span class="contact-point-dot" aria-hidden="true"></span>
              <div>
                <strong>Concursos e Parcerias</strong>
                <p>Quer apoiar o MwangoLê, participar na Gala do CLAS ou sugerir um livro? Escreva-nos ao lado.</p>
              </div>
            </li>
          </ul>
        </div>

        <form class="contact-form contact-book-page contact-book-page--right" id="contactForm" onsubmit="return handleContactSubmit(event)">
          <div class="contact-page-folio">
            <span>Deixe a sua mensagem</span>
            <span>Pág. 02</span>
          </div>

          <div class="form-row full">
            <div class="field">
              <label for="email">E-mail <span class="req">*</span></label>
              <input type="email" id="email" name="email" placeholder="email@exemplo.com" required>
            </div>
          </div>

          <div class="form-row">
            <div class="field">
              <label for="nome">Nome <span class="req">*</span></label>
              <input type="text" id="nome" name="nome" placeholder="Ana" required>
            </div>
            <div class="field">
              <label for="apelido">Apelido</label>
              <input type="text" id="apelido" name="apelido" placeholder="Silva">
            </div>
          </div>

          <div class="form-row">
            <div class="field">
              <label for="assunto">Assunto <span class="req">*</span></label>
              <select id="assunto" name="assunto" required>
                <option value="" selected disabled>Selecionar tema</option>
                <option value="inscricao">Inscrição no clube</option>
                <option value="sessoes">Sessões semanais</option>
                <option value="concurso">Concurso MwangoLê</option>
                <option value="gala">Gala de Fim de Ano</option>
                <option value="parcerias">Parcerias e outros</option>
              </select>
            </div>
            <div class="field">
              <label for="telefone">Telefone / WhatsApp</label>
              <input type="tel" id="telefone" name="telefone" placeholder="+244 923 000 000">
            </div>
          </div>

          <div class="form-row full">
            <div class="field">
              <label for="mensagem">Mensagem <span class="req">*</span></label>
              <textarea id="mensagem" name="mensagem" placeholder="Conte-nos a sua dúvida, sugestão ou como gostaria de participar..." required></textarea>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">Enviar mensagem</button>
          <p class="contact-feedback" id="contactFeedback" hidden>
            Mensagem preparada! Em breve ligaremos este formulário ao envio directo por e-mail.
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
function handleContactSubmit(e) {
  e.preventDefault();
  var feedback = document.getElementById('contactFeedback');
  if (feedback) {
    feedback.hidden = false;
  }
  return false;
}
</script>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/publica.php'; ?>
