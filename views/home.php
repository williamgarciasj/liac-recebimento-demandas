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
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="hero">
    <div class="container">
      <span class="tag">LIAC · Laboratório de Inovação e Aplicações Computacionais</span>
      <h1>Transforme uma necessidade em uma oportunidade de colaboração.</h1>
      <p>Este canal recebe problemas, necessidades e ideias da sociedade para análise e possível encaminhamento pelo LIAC.</p>
      <a class="button" href="#enviar-demanda">Enviar uma demanda</a>
    </div>
  </header>
  <main class="container">
    <section aria-labelledby="sobre-title">
      <h2 id="sobre-title">Um canal aberto à sociedade</h2>
      <div class="grid">
        <article class="card"><h3>Finalidade</h3><p>Aproximar o LIAC de desafios reais que possam inspirar projetos, estudos e parcerias.</p></article>
        <article class="card"><h3>Quem pode participar</h3><p>Cidadãos, comunidades, empresas, escolas, organizações, associações e órgãos públicos.</p></article>
        <article class="card"><h3>Como funciona</h3><p>Você envia sua demanda. O LIAC recebe e realiza uma triagem posterior; o envio não garante atendimento imediato.</p></article>
      </div>
    </section>
    <section aria-labelledby="processo-title">
      <h2 id="processo-title">Etapas do processo</h2>
      <ol class="steps"><li>Descreva sua necessidade com clareza.</li><li>Preencha e envie o formulário.</li><li>Receba a confirmação de recebimento.</li><li>O LIAC fará a triagem e poderá entrar em contato.</li></ol>
    </section>
    <section id="enviar-demanda" aria-labelledby="form-title">
      <h2 id="form-title">Envie sua demanda</h2>
      <p>Os campos marcados com <span class="required">*</span> são obrigatórios.</p>
      <?php if ($successMessage): ?><div class="notice success" role="status" tabindex="-1"><?= e($successMessage) ?></div><?php endif; ?>
      <?php if (isset($errors['geral'])): ?><div class="notice error" role="alert"><?= e($errors['geral']) ?></div><?php endif; ?>
      <form class="form-box" method="post" action="index.php#enviar-demanda" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <div class="form-grid">
          <?php $camposCurtos = [['nome','Nome do demandante','text',true],['email','E-mail','email',true],['telefone','Telefone','tel',false],['instituicao','Instituição ou comunidade representada','text',false],['titulo','Título da demanda','text',true]]; foreach ($camposCurtos as [$id,$label,$type,$required]): ?>
          <div class="field<?= $id === 'titulo' ? ' full' : '' ?>"><label for="<?= $id ?>"><?= $label ?><?= $required ? ' <span class="required">*</span>' : '' ?></label><input class="<?= classes($id) ?>" id="<?= $id ?>" name="<?= $id ?>" type="<?= $type ?>" value="<?= valor($id) ?>" <?= $required ? 'required' : '' ?> <?= in_array($id, ['nome','titulo'], true) ? 'maxlength="150"' : '' ?> aria-describedby="<?= erro($id) ? $id . '-error' : '' ?>"><?php if (erro($id)): ?><p class="field-error" id="<?= $id ?>-error"><?= e(erro($id)) ?></p><?php endif; ?></div>
          <?php endforeach; ?>
          <?php $camposLongos = [['descricao','Descrição do problema ou necessidade',true,'Explique o contexto e o impacto da situação.'],['publico_afetado','Público afetado',true,'Quem é afetado por esta situação?'],['tratamento_atual','Como a situação é tratada atualmente?',true,'Conte quais soluções ou medidas já são usadas.'],['resultado_esperado','Resultado esperado',true,'Que melhoria ou resultado você espera?'],['informacoes_complementares','Informações complementares',false,'Inclua detalhes que possam ajudar na análise.']]; foreach ($camposLongos as [$id,$label,$required,$hint]): ?>
          <div class="field full"><label for="<?= $id ?>"><?= $label ?><?= $required ? ' <span class="required">*</span>' : '' ?></label><textarea class="<?= classes($id) ?>" id="<?= $id ?>" name="<?= $id ?>" <?= $required ? 'required' : '' ?> aria-describedby="<?= $id ?>-hint <?= erro($id) ? $id . '-error' : '' ?>"><?= valor($id) ?></textarea><p class="hint" id="<?= $id ?>-hint"><?= $hint ?></p><?php if (erro($id)): ?><p class="field-error" id="<?= $id ?>-error"><?= e(erro($id)) ?></p><?php endif; ?></div>
          <?php endforeach; ?>
        </div>
        <button class="button" type="submit">Enviar demanda</button>
      </form>
    </section>
  </main>
  <footer><div class="container">Canal de Demandas do LIAC</div></footer>
  <script src="js/script.js"></script>
</body>
</html>
