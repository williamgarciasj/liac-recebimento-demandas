<?php
/** @var array<string, string> $errors */
/** @var array<string, string> $old */
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function valor(string $field): string { global $old; return e($old[$field] ?? ''); }
function erro(string $field): string { global $errors; return $errors[$field] ?? ''; }
function classes(string $field): string { return erro($field) !== '' ? 'invalid' : ''; }
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Canal para encaminhar demandas da sociedade ao LIAC.">
  <title><?= e($config['app_name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
  <header class="site-header"><div class="container header-content">
    <a class="brand" href="#inicio" aria-label="Projeto LIAC - início"><span class="brand-mark"><img src="assets/logo-liac.png" alt="Logo do Projeto LIAC"></span><span><strong>Projeto LIAC</strong><small>Extensão · UNEMAT</small></span></a>
    <nav aria-label="Navegação principal"><a href="#sobre">Sobre</a><a class="nav-button" href="#enviar-demanda">Enviar demanda</a></nav>
  </div></header>
  <main id="conteudo">
    <section class="hero" id="inicio" aria-labelledby="hero-title"><div class="container hero-layout"><div class="hero-copy">
      <div class="hero-badges"><span class="badge badge-status"><i></i> Em execução · 2026–2027</span><span class="badge">Canal de demandas</span><span class="badge badge-gold">LIAC · UNEMAT</span></div>
      <h1 id="hero-title">Tecnologia a serviço das pessoas: a <span>colaboração digital</span> como caminho para soluções.</h1>
      <p class="hero-description">O Canal de Demandas do LIAC aproxima universidade e sociedade para identificar necessidades, fortalecer comunidades e construir soluções computacionais colaborativas.</p>
      <div class="hero-actions"><a class="button button-primary" href="#enviar-demanda">→ &nbsp; Enviar uma demanda</a><a class="button button-ghost" href="#processo">Ver como funciona</a></div>
    </div><div class="hero-network" aria-hidden="true"><svg viewBox="0 0 600 510" fill="none"><g stroke="#cfaa54" stroke-width="2" opacity=".68"><path d="M300 34 105 205 490 205 300 34ZM105 205l-38 220h465l-42-220M67 425l145 70 88-118 90 118 142-70M105 205l195 172 190-172M300 34v343M67 425h465"/></g><g fill="#f7f8fa"><circle cx="300" cy="34" r="11"/><circle cx="105" cy="205" r="9"/><circle cx="490" cy="205" r="9"/><circle cx="67" cy="425" r="9"/><circle cx="532" cy="425" r="9"/><circle cx="212" cy="495" r="9"/><circle cx="390" cy="495" r="9"/><circle cx="300" cy="377" r="11"/></g><circle cx="300" cy="377" r="5" fill="#d7a126"/></svg></div></div></section>
    <section class="section" id="sobre" aria-labelledby="sobre-title"><div class="container">
      <p class="eyebrow eyebrow-dark">Colaboração e inovação</p><div class="section-heading"><h2 id="sobre-title">Um espaço para aproximar pessoas e soluções.</h2><p>O canal organiza o primeiro contato entre a sociedade e o LIAC, tornando necessidades reais mais visíveis para projetos, estudos e parcerias futuras.</p></div>
      <div class="feature-grid"><article class="feature-card"><span>01</span><h3>Qual é a finalidade?</h3><p>Receber demandas que possam gerar oportunidades de inovação, pesquisa e aplicação computacional.</p></article><article class="feature-card"><span>02</span><h3>Quem pode participar?</h3><p>Cidadãos, comunidades, escolas, empresas, associações, organizações e órgãos públicos.</p></article><article class="feature-card"><span>03</span><h3>O que acontece depois?</h3><p>A equipe do LIAC realiza uma triagem posterior e pode entrar em contato pelos dados informados.</p></article></div>
    </div></section>
    <section class="process-section" id="processo" aria-labelledby="processo-title"><div class="container process-layout"><div><p class="eyebrow eyebrow-dark">Caminho da demanda</p><h2 id="processo-title">Simples para enviar, claro para acompanhar.</h2><p>Conte o que está acontecendo e qual mudança você espera. O formulário guia o envio com as informações necessárias para uma análise inicial.</p></div><ol class="steps"><li><b>1</b><div><h3>Descreva a necessidade</h3><p>Explique o contexto, as pessoas afetadas e o resultado desejado.</p></div></li><li><b>2</b><div><h3>Envie o formulário</h3><p>Revise os dados e encaminhe sua demanda pelo canal.</p></div></li><li><b>3</b><div><h3>Receba a confirmação</h3><p>O sistema confirma que o envio foi recebido corretamente.</p></div></li><li><b>4</b><div><h3>Aguarde a triagem</h3><p>O LIAC analisa a demanda e poderá entrar em contato.</p></div></li></ol></div></section>
    <section class="form-section" id="enviar-demanda" aria-labelledby="form-title"><div class="container form-layout"><div class="form-intro"><p class="eyebrow eyebrow-dark">Envio de demanda</p><h2 id="form-title">Conte-nos sobre a sua necessidade.</h2><p>Use uma linguagem simples e inclua o máximo de contexto que puder. Isso ajuda a equipe a compreender melhor a situação.</p><p class="required-note"><span class="required">*</span> Campos obrigatórios</p></div><div>
      <?php if ($successMessage): ?><div class="notice success" role="status" tabindex="-1"><strong>Recebemos sua demanda.</strong><?= e($successMessage) ?></div><?php endif; ?>
      <?php if (isset($errors['geral'])): ?><div class="notice error" role="alert"><strong>Não foi possível enviar.</strong><?= e($errors['geral']) ?></div><?php elseif ($errors !== []): ?><div class="notice error" role="alert"><strong>Revise os campos destacados.</strong> Algumas informações obrigatórias precisam ser corrigidas antes do envio.</div><?php endif; ?>
      <form class="form-box" method="post" action="index.php#enviar-demanda" novalidate><input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <fieldset><legend>Dados de contato</legend><div class="form-grid">
          <?php $camposCurtos = [['nome','Nome do solicitante','text',true],['email','E-mail','email',true],['telefone','Telefone','tel',false],['instituicao','Instituição ou comunidade representada','text',false]]; foreach ($camposCurtos as [$id,$label,$type,$required]): ?><div class="field"><label for="<?= $id ?>"><?= $label ?><?= $required ? ' <span class="required" aria-label="obrigatório">*</span>' : '' ?></label><input class="input<?= classes($id) ?>" id="<?= $id ?>" name="<?= $id ?>" type="<?= $type ?>" value="<?= valor($id) ?>" <?= $required ? 'required' : '' ?> <?= $id === 'nome' ? 'maxlength="150"' : '' ?> aria-describedby="<?= erro($id) ? $id . '-error' : '' ?>"><?php if (erro($id)): ?><p class="field-error" id="<?= $id ?>-error"><?= e(erro($id)) ?></p><?php endif; ?></div><?php endforeach; ?>
          <div class="field"><label for="tipo_solicitante">Tipo de solicitante <span class="required" aria-label="obrigatório">*</span></label><select class="input<?= classes('tipo_solicitante') ?>" id="tipo_solicitante" name="tipo_solicitante" required aria-describedby="<?= erro('tipo_solicitante') ? 'tipo_solicitante-error' : '' ?>"><option value="">Selecione uma opção</option><?php foreach (['Cidadão(ã)','Comunidade','Escola','Empresa','Associação ou organização','Órgão público','Outro'] as $tipo): ?><option value="<?= e($tipo) ?>" <?= valor('tipo_solicitante') === e($tipo) ? 'selected' : '' ?>><?= e($tipo) ?></option><?php endforeach; ?></select><?php if (erro('tipo_solicitante')): ?><p class="field-error" id="tipo_solicitante-error"><?= e(erro('tipo_solicitante')) ?></p><?php endif; ?></div>
        </div></fieldset>
        <fieldset><legend>Sobre a demanda</legend><div class="form-grid"><div class="field full"><label for="titulo">Título da demanda <span class="required" aria-label="obrigatório">*</span></label><input class="input<?= classes('titulo') ?>" id="titulo" name="titulo" type="text" value="<?= valor('titulo') ?>" required maxlength="150" aria-describedby="<?= erro('titulo') ? 'titulo-error' : '' ?>"><?php if (erro('titulo')): ?><p class="field-error" id="titulo-error"><?= e(erro('titulo')) ?></p><?php endif; ?></div>
        <?php $camposLongos = [['descricao','Descrição do problema ou necessidade',true,'Explique o contexto e o impacto da situação.'],['publico_afetado','Público afetado',true,'Quem é afetado por esta situação?'],['tratamento_atual','Como a situação é tratada atualmente?',true,'Conte quais soluções ou medidas já são usadas.'],['resultado_esperado','Resultado esperado',true,'Que melhoria ou resultado você espera?'],['informacoes_complementares','Informações complementares',false,'Inclua detalhes que possam ajudar na análise.']]; foreach ($camposLongos as [$id,$label,$required,$hint]): ?><div class="field full"><label for="<?= $id ?>"><?= $label ?><?= $required ? ' <span class="required" aria-label="obrigatório">*</span>' : '' ?></label><textarea class="input<?= classes($id) ?>" id="<?= $id ?>" name="<?= $id ?>" <?= $required ? 'required' : '' ?> aria-describedby="<?= $id ?>-hint <?= erro($id) ? $id . '-error' : '' ?>" placeholder="<?= $hint ?>"><?= valor($id) ?></textarea><p class="hint" id="<?= $id ?>-hint"><?= $hint ?></p><?php if (erro($id)): ?><p class="field-error" id="<?= $id ?>-error"><?= e(erro($id)) ?></p><?php endif; ?></div><?php endforeach; ?></div></fieldset>
        <button class="button button-primary" type="submit">Enviar demanda <span aria-hidden="true">→</span></button>
      </form></div></div></section>
  </main>
  <footer class="site-footer"><div class="container footer-grid"><div><a class="footer-brand" href="#inicio"><img src="assets/logo-liac.png" alt="Logo do Projeto LIAC"> <span>Projeto LIAC</span></a><p>Canal de conexão entre a universidade, a sociedade e soluções computacionais colaborativas.</p></div><div><h2>Projeto</h2><a href="#sobre">Sobre o canal</a><a href="#processo">Como funciona</a><a href="#enviar-demanda">Enviar demanda</a></div><div><h2>Laboratório</h2><p>LIAC · Campus de Alto Araguaia — MT</p><p>PIXEL · Núcleo Pedagógico de Rondonópolis — MT</p></div><div><h2>Contato</h2><a href="#enviar-demanda">Apresentar uma demanda</a><a href="#enviar-demanda">Proposta de colaboração</a></div></div><div class="container footer-bottom"><span>© <?= date('Y') ?> Projeto LIAC · UNEMAT</span><span>Canal de Demandas da Sociedade</span></div></footer><script src="js/script.js"></script>
</body>
</html>
