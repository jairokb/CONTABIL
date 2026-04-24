<?php
/**
 * Plugin Name: Calculadora Trabalhista 2026
 * Description: Calculadoras trabalhistas com INSS (teto R$ 8.475,55) e IRPF 2026 (isenção bruto ≤ R$ 5.000). Shortcodes: [calct_homepage] [calct_todas] e calculadoras individuais.
 * Version: 6.3.0
 * Author: Calculadora Trabalhista
 * License: GPL2
 */
if ( ! defined( 'ABSPATH' ) ) exit;
define( 'CALCT_V',   '6.3.0' );
define( 'CALCT_URL', plugin_dir_url( __FILE__ ) );

add_action( 'wp_enqueue_scripts', 'calct_enqueue' );
function calct_enqueue() {
    wp_enqueue_style(  'calct-style',  CALCT_URL . 'assets/calct-style.css', [], CALCT_V );
    wp_enqueue_script( 'calct-script', CALCT_URL . 'assets/calct.js', [], CALCT_V, true );
}

/* ══════════════════════════════════════════════════════════════════
   [calct_todas] — página "Calculadoras" com abas, troca sem reload
   ══════════════════════════════════════════════════════════════════ */
add_shortcode( 'calct_todas', 'calct_sc_todas' );
function calct_sc_todas() { ob_start(); ?>
<div class="calct-todas-wrap">

  <div class="calct-todas-header">
    <h2 class="calct-todas-titulo">Calculadoras trabalhistas 2026</h2>
    <p class="calct-todas-sub">Tabelas INSS e IRPF oficiais — Portaria MPS/MF 2026 e Receita Federal</p>
  </div>

  <!-- Abas -->
  <div class="calct-abas" role="tablist">
    <button id="aba-rescisao"    class="calct-aba ativa"  onclick="calctAba('rescisao')"    role="tab">Rescisão</button>
    <button id="aba-salario"     class="calct-aba"        onclick="calctAba('salario')"     role="tab">Salário líquido</button>
    <button id="aba-ferias"      class="calct-aba"        onclick="calctAba('ferias')"      role="tab">Férias</button>
    <button id="aba-decimo"      class="calct-aba"        onclick="calctAba('decimo')"      role="tab">13.º salário</button>
    <button id="aba-fgts"        class="calct-aba"        onclick="calctAba('fgts')"        role="tab">FGTS</button>
    <button id="aba-horasextras" class="calct-aba"        onclick="calctAba('horasextras')" role="tab">Horas extras</button>
  </div>

  <!-- PAINEL: RESCISÃO -->
  <div id="painel-rescisao" class="calct-painel calct-wrap">
    <div class="calct-header">
      <h2 class="calct-title">Calculadora de Rescisão Trabalhista 2026</h2>
      <p class="calct-desc">Tabelas INSS (teto R$ 8.475,55) e IRPF 2026 com isenção para bruto até R$ 5.000. Calcula todas as verbas rescisórias automaticamente.</p>
    </div>
    <div class="calct-form">
      <div class="calct-row">
        <div class="calct-field"><label>Salário bruto mensal (R$)</label><input type="number" id="r-salario" placeholder="Ex: 4500" min="0" step="0.01"></div>
        <div class="calct-field"><label>Tipo de demissão</label>
          <select id="r-tipo">
            <option value="sem_justa">Sem justa causa — empresa demite</option>
            <option value="pedido">Pedido de demissão</option>
            <option value="indireta">Rescisão indireta</option>
            <option value="acordo">Acordo mútuo</option>
          </select>
        </div>
      </div>
      <div class="calct-row">
        <div class="calct-field"><label>Meses trabalhados no ano atual</label><input type="number" id="r-meses-ano" placeholder="1 a 12" min="1" max="12"></div>
        <div class="calct-field"><label>Dias trabalhados no mês atual</label><input type="number" id="r-dias" placeholder="1 a 31" min="1" max="31"></div>
      </div>
      <div class="calct-row">
        <div class="calct-field"><label>Férias vencidas (períodos não gozados)</label>
          <select id="r-ferias-vencidas"><option value="0">0 — nenhuma vencida</option><option value="1">1 período</option><option value="2">2 períodos</option></select>
        </div>
        <div class="calct-field"><label>Saldo total do FGTS (R$)</label><input type="number" id="r-fgts-saldo" placeholder="Ex: 8500" min="0" step="0.01"></div>
      </div>
      <button class="calct-btn-calc" onclick="calctRescisao()">Calcular Rescisão</button>
    </div>
    <div class="calct-result" id="res-rescisao" style="display:none;"></div>
  </div>

  <!-- PAINEL: SALÁRIO LÍQUIDO -->
  <div id="painel-salario" class="calct-painel calct-wrap" style="display:none;">
    <div class="calct-header">
      <h2 class="calct-title">Calculadora de Salário Líquido 2026</h2>
      <p class="calct-desc">INSS progressivo (teto R$ 8.475,55) + IRPF 2026: isenção total para bruto até R$ 5.000. Redutor parcial até R$ 7.350.</p>
    </div>
    <div class="calct-isencao-badge">Nova regra 2026: salário bruto até R$ 5.000 — IR zerado automaticamente.</div>
    <div class="calct-form">
      <div class="calct-row">
        <div class="calct-field"><label>Salário bruto mensal (R$)</label><input type="number" id="s-salario" placeholder="Ex: 5000" min="0" step="0.01"></div>
        <div class="calct-field"><label>Número de dependentes</label><input type="number" id="s-dependentes" placeholder="Ex: 1" min="0" value="0"></div>
      </div>
      <div class="calct-row">
        <div class="calct-field"><label>Outras deduções — pensão alimentícia etc. (R$)</label><input type="number" id="s-outras" placeholder="Ex: 0" min="0" value="0"></div>
      </div>
      <button class="calct-btn-calc" onclick="calctSalario()">Calcular Salário Líquido</button>
    </div>
    <div class="calct-result" id="res-salario" style="display:none;"></div>
  </div>

  <!-- PAINEL: FÉRIAS -->
  <div id="painel-ferias" class="calct-painel calct-wrap" style="display:none;">
    <div class="calct-header">
      <h2 class="calct-title">Calculadora de Férias 2026</h2>
      <p class="calct-desc">Férias proporcionais ou integrais com 1/3 constitucional e abono pecuniário. INSS e IRPF 2026 aplicados.</p>
    </div>
    <div class="calct-form">
      <div class="calct-row">
        <div class="calct-field"><label>Salário bruto (R$)</label><input type="number" id="f-salario" placeholder="Ex: 3500" min="0" step="0.01"></div>
        <div class="calct-field"><label>Meses trabalhados (avos)</label><input type="number" id="f-meses" placeholder="1 a 12" min="1" max="12"></div>
      </div>
      <div class="calct-row">
        <div class="calct-field"><label>Tipo</label>
          <select id="f-tipo"><option value="prop">Proporcional — rescisão</option><option value="integral">Integral — período completo</option></select>
        </div>
        <div class="calct-field"><label>Abono pecuniário (dias)</label>
          <select id="f-abono"><option value="0">Sem abono</option><option value="10">10 dias — vender 1/3</option><option value="20">20 dias — vender 2/3</option></select>
        </div>
      </div>
      <button class="calct-btn-calc" onclick="calctFerias()">Calcular Férias</button>
    </div>
    <div class="calct-result" id="res-ferias" style="display:none;"></div>
  </div>

  <!-- PAINEL: 13.º -->
  <div id="painel-decimo" class="calct-painel calct-wrap" style="display:none;">
    <div class="calct-header">
      <h2 class="calct-title">Calculadora de 13.º Salário 2026</h2>
      <p class="calct-desc">Calcula o décimo terceiro proporcional com descontos de INSS e IRPF 2026.</p>
    </div>
    <div class="calct-form">
      <div class="calct-row">
        <div class="calct-field"><label>Salário bruto (R$)</label><input type="number" id="d-salario" placeholder="Ex: 3200" min="0" step="0.01"></div>
        <div class="calct-field"><label>Meses trabalhados em 2026</label><input type="number" id="d-meses" placeholder="1 a 12" min="1" max="12"></div>
      </div>
      <button class="calct-btn-calc" onclick="calctDecimo()">Calcular 13.º Salário</button>
    </div>
    <div class="calct-result" id="res-decimo" style="display:none;"></div>
  </div>

  <!-- PAINEL: FGTS -->
  <div id="painel-fgts" class="calct-painel calct-wrap" style="display:none;">
    <div class="calct-header">
      <h2 class="calct-title">Calculadora de FGTS 2026</h2>
      <p class="calct-desc">Saldo acumulado (8% do salário) e multa rescisória de 40% ou 20% conforme o tipo de desligamento.</p>
    </div>
    <div class="calct-form">
      <div class="calct-row">
        <div class="calct-field"><label>Salário bruto (R$)</label><input type="number" id="fg-salario" placeholder="Ex: 3000" min="0" step="0.01"></div>
        <div class="calct-field"><label>Meses trabalhados</label><input type="number" id="fg-meses" placeholder="Ex: 24" min="1"></div>
      </div>
      <div class="calct-row">
        <div class="calct-field"><label>Tipo de saída</label>
          <select id="fg-tipo">
            <option value="sem_justa">Sem justa causa — saca + multa 40%</option>
            <option value="pedido">Pedido de demissão — não saca</option>
            <option value="indireta">Rescisão indireta — saca + multa 40%</option>
            <option value="acordo">Acordo mútuo — saca 80% + multa 20%</option>
          </select>
        </div>
      </div>
      <button class="calct-btn-calc" onclick="calctFGTS()">Calcular FGTS</button>
    </div>
    <div class="calct-result" id="res-fgts" style="display:none;"></div>
  </div>

  <!-- PAINEL: HORAS EXTRAS -->
  <div id="painel-horasextras" class="calct-painel calct-wrap" style="display:none;">
    <div class="calct-header">
      <h2 class="calct-title">Calculadora de Horas Extras 2026</h2>
      <p class="calct-desc">Adicional de 50% para dias úteis diurnos e 100% para noturno, domingos e feriados.</p>
    </div>
    <div class="calct-form">
      <div class="calct-row">
        <div class="calct-field"><label>Salário bruto mensal (R$)</label><input type="number" id="he-salario" placeholder="Ex: 2500" min="0" step="0.01"></div>
        <div class="calct-field"><label>Jornada mensal contratada</label>
          <select id="he-jornada"><option value="220">220h — 44h/semana</option><option value="200">200h — 40h/semana</option><option value="180">180h — 36h/semana</option></select>
        </div>
      </div>
      <div class="calct-row">
        <div class="calct-field"><label>Horas extras com 50%</label><input type="number" id="he-h50" placeholder="Ex: 10" min="0" value="0"></div>
        <div class="calct-field"><label>Horas extras com 100%</label><input type="number" id="he-h100" placeholder="Ex: 5" min="0" value="0"></div>
      </div>
      <button class="calct-btn-calc" onclick="calctHorasExtras()">Calcular Horas Extras</button>
    </div>
    <div class="calct-result" id="res-horasextras" style="display:none;"></div>
  </div>

</div><!-- .calct-todas-wrap -->
<?php return ob_get_clean(); }

/* ══════════════════════════════════════════════════════════════════
   [calct_homepage] — página inicial completa
   ══════════════════════════════════════════════════════════════════ */
add_shortcode( 'calct_homepage', 'calct_sc_homepage' );
function calct_sc_homepage() {
    $url_rescisao     = home_url( '/calculadoras' );
    $url_calculadoras = home_url( '/calculadoras' );
    $url_blog         = home_url( '/blog' );
    ob_start(); ?>
<div class="calct-hp">
  <div class="calct-hero">
    <h1 class="calct-hero-title">Calculadora Trabalhista Online 2026</h1>
    <p class="calct-hero-sub">Calcule rescisão, salário líquido, férias, FGTS e mais — com tabelas INSS e IRPF 2026 oficiais</p>
    <div class="calct-hero-btns">
      <a href="<?php echo esc_url($url_rescisao); ?>" class="calct-btn-white">Calcular Rescisão</a>
      <a href="<?php echo esc_url($url_calculadoras); ?>" class="calct-btn-outline">Ver Todas as Calculadoras</a>
    </div>
    <div class="calct-hero-badges">
      <span>✓ Isenção IR bruto até R$ 5.000</span>
      <span>✓ INSS teto R$ 8.475,55</span>
      <span>✓ 100% gratuito</span>
      <span>✓ Tabelas oficiais gov.br</span>
    </div>
  </div>
  <div class="calct-hp-section">
    <h2 class="calct-hp-title">Calculadoras disponíveis</h2>
    <p class="calct-hp-sub">Ferramentas precisas para trabalhadores CLT, RH e advogados trabalhistas</p>
    <div class="calct-cards-grid">
      <?php
      $cards = [
        ['icon'=>'doc',    'title'=>'Rescisão completa',  'desc'=>'Saldo, aviso prévio, férias, 13.º e multa FGTS com INSS/IR', 'aba'=>'rescisao'],
        ['icon'=>'circle', 'title'=>'Salário líquido',    'desc'=>'INSS progressivo + IRPF 2026 com isenção para bruto até R$ 5.000', 'aba'=>'salario'],
        ['icon'=>'cal',    'title'=>'Férias',              'desc'=>'Proporcional ou integral com 1/3 e abono pecuniário', 'aba'=>'ferias'],
        ['icon'=>'dollar', 'title'=>'13.º salário',       'desc'=>'Proporcional aos meses trabalhados com descontos', 'aba'=>'decimo'],
        ['icon'=>'bag',    'title'=>'FGTS',                'desc'=>'Saldo acumulado + multa 40% ou 20% conforme saída', 'aba'=>'fgts'],
        ['icon'=>'clock',  'title'=>'Horas extras',       'desc'=>'Adicional 50% diurno · 100% noturno / domingo / feriado', 'aba'=>'horasextras'],
      ];
      $icons = [
        'doc'    => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
        'circle' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
        'cal'    => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'dollar' => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
        'bag'    => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>',
        'clock'  => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
      ];
      foreach ( $cards as $c ) : ?>
      <a href="<?php echo esc_url(add_query_arg('aba', $c['aba'], $url_calculadoras)); ?>" class="calct-feat-card">
        <div class="calct-feat-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <?php echo $icons[$c['icon']]; ?>
          </svg>
        </div>
        <h3><?php echo esc_html($c['title']); ?></h3>
        <p><?php echo esc_html($c['desc']); ?></p>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="calct-hp-section">
    <h2 class="calct-hp-title">Últimos artigos</h2>
    <p class="calct-hp-sub">Guias completos sobre direitos trabalhistas em 2026</p>
    <div class="calct-articles-grid">
      <?php
      $posts = get_posts(['numberposts'=>6,'post_status'=>'publish','orderby'=>'date','order'=>'DESC']);
      if ( $posts ) :
        foreach ( $posts as $post ) :
          $cats = get_the_category($post->ID);
          $cat  = $cats ? esc_html($cats[0]->name) : 'Blog';
          $exc  = $post->post_excerpt ?: wp_trim_words(strip_tags($post->post_content),18,'...');
      ?>
      <a href="<?php echo get_permalink($post->ID); ?>" class="calct-article-card">
        <span class="calct-article-tag"><?php echo $cat; ?></span>
        <h3><?php echo esc_html($post->post_title); ?></h3>
        <p><?php echo esc_html($exc); ?></p>
      </a>
      <?php endforeach; else:
        $fallback = [
          ['tag'=>'Rescisão',    'title'=>'Como calcular rescisão trabalhista passo a passo', 'exc'=>'Entenda todas as verbas da rescisão CLT 2026 e garanta seus direitos.'],
          ['tag'=>'Férias',      'title'=>'Calculadora de férias: entenda seus direitos',      'exc'=>'Saiba como calcular férias com 1/3 constitucional e abono pecuniário.'],
          ['tag'=>'FGTS',        'title'=>'Como calcular FGTS acumulado',                     'exc'=>'Entenda os depósitos de 8% e saiba quando pode sacar o fundo.'],
          ['tag'=>'Aviso prévio','title'=>'Aviso prévio: como funciona e como calcular',      'exc'=>'Entenda o aviso prévio proporcional ao tempo de serviço em 2026.'],
        ];
        foreach ($fallback as $f): ?>
      <a href="<?php echo esc_url($url_blog); ?>" class="calct-article-card">
        <span class="calct-article-tag"><?php echo esc_html($f['tag']); ?></span>
        <h3><?php echo esc_html($f['title']); ?></h3>
        <p><?php echo esc_html($f['exc']); ?></p>
      </a>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>
<?php return ob_get_clean(); }

/* ══════════════════════════════════════════════════════════════════
   SHORTCODES INDIVIDUAIS (para páginas separadas)
   ══════════════════════════════════════════════════════════════════ */
add_shortcode('calct_rescisao',    'calct_sc_rescisao');
add_shortcode('calct_salario',     'calct_sc_salario');
add_shortcode('calct_ferias',      'calct_sc_ferias');
add_shortcode('calct_decimo',      'calct_sc_decimo');
add_shortcode('calct_fgts',        'calct_sc_fgts');
add_shortcode('calct_horas_extras','calct_sc_horas');
add_shortcode('calct_tabelas',     'calct_sc_tabelas');

function calct_sc_rescisao()    { ob_start(); echo do_shortcode('[calct_todas]'); $o=ob_get_clean(); /* redirect to panel */ return '<div class="calct-sc-single">' . calct_painel_rescisao() . '</div>'; }
function calct_painel_rescisao() { ob_start(); ?>
<div class="calct-wrap">
  <div class="calct-header"><h2 class="calct-title">Calculadora de Rescisão Trabalhista 2026</h2><p class="calct-desc">Tabelas INSS (teto R$ 8.475,55) e IRPF 2026 com isenção para bruto até R$ 5.000.</p></div>
  <div class="calct-form">
    <div class="calct-row">
      <div class="calct-field"><label>Salário bruto mensal (R$)</label><input type="number" id="r-salario" placeholder="Ex: 4500" min="0" step="0.01"></div>
      <div class="calct-field"><label>Tipo de demissão</label><select id="r-tipo"><option value="sem_justa">Sem justa causa</option><option value="pedido">Pedido de demissão</option><option value="indireta">Rescisão indireta</option><option value="acordo">Acordo mútuo</option></select></div>
    </div>
    <div class="calct-row">
      <div class="calct-field"><label>Meses trabalhados no ano atual</label><input type="number" id="r-meses-ano" placeholder="1 a 12" min="1" max="12"></div>
      <div class="calct-field"><label>Dias trabalhados no mês atual</label><input type="number" id="r-dias" placeholder="1 a 31" min="1" max="31"></div>
    </div>
    <div class="calct-row">
      <div class="calct-field"><label>Férias vencidas</label><select id="r-ferias-vencidas"><option value="0">0 — nenhuma</option><option value="1">1 período</option><option value="2">2 períodos</option></select></div>
      <div class="calct-field"><label>Saldo total do FGTS (R$)</label><input type="number" id="r-fgts-saldo" placeholder="Ex: 8500" min="0" step="0.01"></div>
    </div>
    <button class="calct-btn-calc" onclick="calctRescisao()">Calcular Rescisão</button>
  </div>
  <div class="calct-result" id="res-rescisao" style="display:none;"></div>
</div>
<?php return ob_get_clean(); }

function calct_sc_salario() { ob_start(); ?>
<div class="calct-wrap">
  <div class="calct-header"><h2 class="calct-title">Calculadora de Salário Líquido 2026</h2><p class="calct-desc">INSS progressivo (teto R$ 8.475,55) + IRPF 2026: isenção para bruto até R$ 5.000.</p></div>
  <div class="calct-isencao-badge">Nova regra 2026: salário bruto até R$ 5.000 — IR zerado automaticamente.</div>
  <div class="calct-form">
    <div class="calct-row">
      <div class="calct-field"><label>Salário bruto mensal (R$)</label><input type="number" id="s-salario" placeholder="Ex: 5000" min="0" step="0.01"></div>
      <div class="calct-field"><label>Número de dependentes</label><input type="number" id="s-dependentes" placeholder="Ex: 1" min="0" value="0"></div>
    </div>
    <div class="calct-row"><div class="calct-field"><label>Outras deduções (R$)</label><input type="number" id="s-outras" placeholder="Ex: 0" min="0" value="0"></div></div>
    <button class="calct-btn-calc" onclick="calctSalario()">Calcular Salário Líquido</button>
  </div>
  <div class="calct-result" id="res-salario" style="display:none;"></div>
</div>
<?php return ob_get_clean(); }

function calct_sc_ferias() { ob_start(); ?>
<div class="calct-wrap">
  <div class="calct-header"><h2 class="calct-title">Calculadora de Férias 2026</h2><p class="calct-desc">Férias com 1/3 constitucional e abono pecuniário. INSS e IRPF 2026 aplicados.</p></div>
  <div class="calct-form">
    <div class="calct-row">
      <div class="calct-field"><label>Salário bruto (R$)</label><input type="number" id="f-salario" placeholder="Ex: 3500" min="0" step="0.01"></div>
      <div class="calct-field"><label>Meses trabalhados (avos)</label><input type="number" id="f-meses" placeholder="1 a 12" min="1" max="12"></div>
    </div>
    <div class="calct-row">
      <div class="calct-field"><label>Tipo</label><select id="f-tipo"><option value="prop">Proporcional</option><option value="integral">Integral</option></select></div>
      <div class="calct-field"><label>Abono pecuniário</label><select id="f-abono"><option value="0">Sem abono</option><option value="10">10 dias</option><option value="20">20 dias</option></select></div>
    </div>
    <button class="calct-btn-calc" onclick="calctFerias()">Calcular Férias</button>
  </div>
  <div class="calct-result" id="res-ferias" style="display:none;"></div>
</div>
<?php return ob_get_clean(); }

function calct_sc_decimo() { ob_start(); ?>
<div class="calct-wrap">
  <div class="calct-header"><h2 class="calct-title">Calculadora de 13.º Salário 2026</h2><p class="calct-desc">13.º proporcional com descontos de INSS e IRPF 2026.</p></div>
  <div class="calct-form">
    <div class="calct-row">
      <div class="calct-field"><label>Salário bruto (R$)</label><input type="number" id="d-salario" placeholder="Ex: 3200" min="0" step="0.01"></div>
      <div class="calct-field"><label>Meses trabalhados em 2026</label><input type="number" id="d-meses" placeholder="1 a 12" min="1" max="12"></div>
    </div>
    <button class="calct-btn-calc" onclick="calctDecimo()">Calcular 13.º Salário</button>
  </div>
  <div class="calct-result" id="res-decimo" style="display:none;"></div>
</div>
<?php return ob_get_clean(); }

function calct_sc_fgts() { ob_start(); ?>
<div class="calct-wrap">
  <div class="calct-header"><h2 class="calct-title">Calculadora de FGTS 2026</h2><p class="calct-desc">Saldo acumulado (8%) e multa rescisória de 40% ou 20% conforme o desligamento.</p></div>
  <div class="calct-form">
    <div class="calct-row">
      <div class="calct-field"><label>Salário bruto (R$)</label><input type="number" id="fg-salario" placeholder="Ex: 3000" min="0" step="0.01"></div>
      <div class="calct-field"><label>Meses trabalhados</label><input type="number" id="fg-meses" placeholder="Ex: 24" min="1"></div>
    </div>
    <div class="calct-row"><div class="calct-field"><label>Tipo de saída</label><select id="fg-tipo"><option value="sem_justa">Sem justa causa — saca + 40%</option><option value="pedido">Pedido de demissão — não saca</option><option value="indireta">Rescisão indireta — saca + 40%</option><option value="acordo">Acordo mútuo — saca 80% + 20%</option></select></div></div>
    <button class="calct-btn-calc" onclick="calctFGTS()">Calcular FGTS</button>
  </div>
  <div class="calct-result" id="res-fgts" style="display:none;"></div>
</div>
<?php return ob_get_clean(); }

function calct_sc_horas() { ob_start(); ?>
<div class="calct-wrap">
  <div class="calct-header"><h2 class="calct-title">Calculadora de Horas Extras 2026</h2><p class="calct-desc">Adicional 50% (dias úteis diurnos) e 100% (noturno, domingos e feriados).</p></div>
  <div class="calct-form">
    <div class="calct-row">
      <div class="calct-field"><label>Salário bruto mensal (R$)</label><input type="number" id="he-salario" placeholder="Ex: 2500" min="0" step="0.01"></div>
      <div class="calct-field"><label>Jornada mensal</label><select id="he-jornada"><option value="220">220h — 44h/semana</option><option value="200">200h — 40h/semana</option><option value="180">180h — 36h/semana</option></select></div>
    </div>
    <div class="calct-row">
      <div class="calct-field"><label>Horas extras 50%</label><input type="number" id="he-h50" placeholder="Ex: 10" min="0" value="0"></div>
      <div class="calct-field"><label>Horas extras 100%</label><input type="number" id="he-h100" placeholder="Ex: 5" min="0" value="0"></div>
    </div>
    <button class="calct-btn-calc" onclick="calctHorasExtras()">Calcular Horas Extras</button>
  </div>
  <div class="calct-result" id="res-horasextras" style="display:none;"></div>
</div>
<?php return ob_get_clean(); }

function calct_sc_tabelas() { ob_start(); ?>
<div class="calct-wrap calct-tabelas">
  <h3 class="calct-table-title">Tabela INSS 2026 — Portaria MPS/MF n.º 13/2026</h3>
  <div class="calct-table-wrap"><table class="calct-table">
    <thead><tr><th>Faixa salarial</th><th>Alíquota</th><th>Máx. na faixa</th></tr></thead>
    <tbody>
      <tr><td>Até R$ 1.621,00</td><td>7,5%</td><td>R$ 121,58</td></tr>
      <tr><td>De R$ 1.621,01 a R$ 2.902,84</td><td>9%</td><td>R$ 115,37</td></tr>
      <tr><td>De R$ 2.902,85 a R$ 4.354,27</td><td>12%</td><td>R$ 174,17</td></tr>
      <tr><td>De R$ 4.354,28 a R$ 8.475,55</td><td>14%</td><td>R$ 577,01</td></tr>
      <tr class="calct-table-total"><td>Teto: R$ 8.475,55</td><td>14%</td><td>Máx. R$ 988,13</td></tr>
    </tbody>
  </table></div>
  <h3 class="calct-table-title" style="margin-top:1.75rem">Tabela IRPF Mensal 2026 — Receita Federal</h3>
  <div class="calct-table-wrap"><table class="calct-table">
    <thead><tr><th>Base de cálculo (salário − INSS)</th><th>Alíquota</th><th>Parcela dedutível</th></tr></thead>
    <tbody>
      <tr><td>Até R$ 2.428,80</td><td>Isento</td><td>—</td></tr>
      <tr><td>De R$ 2.428,81 a R$ 2.826,65</td><td>7,5%</td><td>R$ 182,16</td></tr>
      <tr><td>De R$ 2.826,66 a R$ 3.751,05</td><td>15%</td><td>R$ 394,16</td></tr>
      <tr><td>De R$ 3.751,06 a R$ 4.664,68</td><td>22,5%</td><td>R$ 675,49</td></tr>
      <tr class="calct-table-total"><td>Acima de R$ 4.664,68</td><td>27,5%</td><td>R$ 908,73</td></tr>
    </tbody>
  </table></div>
  <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:1rem 1.25rem;margin-top:1rem">
    <p style="font-size:13px;font-weight:600;color:#15803d;margin-bottom:.5rem">Redutor de isenção — nova regra 2026</p>
    <table class="calct-table"><thead><tr><th>Salário bruto mensal</th><th>Redutor</th><th>Efeito</th></tr></thead>
    <tbody>
      <tr><td>Até R$ 5.000,00</td><td>Zera o IR</td><td><strong>Isenção total</strong></td></tr>
      <tr><td>De R$ 5.000,01 a R$ 7.350,00</td><td>R$ 978,62 − (0,133145 × bruto)</td><td>Redução parcial</td></tr>
      <tr><td>Acima de R$ 7.350,00</td><td>Sem redutor</td><td>Tabela normal</td></tr>
    </tbody></table>
  </div>
  <p class="calct-table-note" style="margin-top:.875rem">Dedução por dependente: R$ 189,59/mês · Salário mínimo 2026: R$ 1.621,00</p>
</div>
<?php return ob_get_clean(); }

/* ══════════════════════════════════════════════════════════════════
   [calct_blog] — página Blog com grid de 16 artigos igual à demo
   
   MODO DE FUNCIONAMENTO:
   - Se houver posts publicados no WordPress, exibe eles.
   - Se não houver posts ainda, exibe os 16 artigos de fallback
     com links para a página /blog (até o XML ser importado).
   ══════════════════════════════════════════════════════════════════ */
add_shortcode( 'calct_blog', 'calct_sc_blog' );
function calct_sc_blog( $atts ) {
    $atts = shortcode_atts( [
        'quantidade' => 16,
        'colunas'    => 3,
    ], $atts );

    /* Mapa de categorias para classes CSS de cor */
    $tag_classes = [
        'rescisão'           => 'tag-rescisao',
        'rescisao'           => 'tag-rescisao',
        'férias'             => 'tag-ferias',
        'ferias'             => 'tag-ferias',
        'fgts'               => 'tag-fgts',
        'salário'            => 'tag-salario',
        'salario'            => 'tag-salario',
        'inss'               => 'tag-inss',
        'benefícios'         => 'tag-beneficios',
        'beneficios'         => 'tag-beneficios',
        'adicionais'         => 'tag-adicionais',
        'jornada'            => 'tag-jornada',
        'aviso prévio'       => 'tag-aviso',
        'aviso previo'       => 'tag-aviso',
        'horas extras'       => 'tag-horas',
        '13.º salário'       => 'tag-decimo',
        'decimo'             => 'tag-decimo',
        '13º salário'        => 'tag-decimo',
    ];

    /* Artigos de fallback (usados se não houver posts no WP ainda) */
    $fallback = [
        [ 'tag' => 'Férias',        'title' => 'Como calcular férias passo a passo em 2026',         'exc' => 'Entenda como funciona o cálculo de férias, o terço constitucional e quando você tem direito a férias proporcionais.' ],
        [ 'tag' => 'Rescisão',      'title' => 'Demissão sem justa causa: guia completo de direitos', 'exc' => 'Saiba tudo sobre rescisão sem justa causa: verbas rescisórias, prazo de pagamento e o que o empregador deve pagar.' ],
        [ 'tag' => 'FGTS',          'title' => 'FGTS 2026: Tudo sobre saques e depósitos mensais',     'exc' => 'Tudo sobre o Fundo de Garantia: como é calculado, situações de saque, a multa rescisória e consulta de saldo.' ],
        [ 'tag' => '13.º salário',  'title' => '13º Salário: Datas e Regras para 2026',              'exc' => 'Quando cai o 13° salário em 2026, como é calculado e quais são os descontos obrigatórios.' ],
        [ 'tag' => 'INSS',          'title' => 'Tabela INSS 2026: Novas alíquotas e teto atualizado', 'exc' => 'A tabela progressiva do INSS 2026 explicada de forma simples, com exemplos para cada faixa de salário.' ],
        [ 'tag' => 'IRRF',          'title' => 'IRRF 2026: Isenção de R$ 5.000 e como funciona',      'exc' => 'Entenda a nova isenção de R$ 5.000 e como verificar se o desconto de IR no seu salário está correto.' ],
        [ 'tag' => 'Aviso prévio',  'title' => 'Aviso prévio: como funciona e como calcular',        'exc' => 'Entenda o aviso prévio proporcional ao tempo de serviço em 2026.' ],
        [ 'tag' => 'Horas extras',  'title' => 'Horas extras: cálculo simples e rápido',             'exc' => 'Aprenda a calcular horas extras com adicional de 50% e 100%.' ],
        [ 'tag' => 'Rescisão',      'title' => 'Rescisão indireta: o que é e como calcular',         'exc' => 'Saiba quando o trabalhador pode pedir rescisão indireta e quais verbas recebe.' ],
        [ 'tag' => 'Benefícios',    'title' => 'Seguro-desemprego: quem tem direito e valores',      'exc' => 'Entenda os critérios e número de parcelas do seguro-desemprego.' ],
        [ 'tag' => 'Salário',       'title' => 'Salário líquido: como calcular corretamente em 2026','exc' => 'Entenda o INSS progressivo e a nova regra de isenção do IR 2026.' ],
        [ 'tag' => 'Adicionais',    'title' => 'Adicional noturno: cálculo explicado',               'exc' => 'Como calcular o adicional de 20% para trabalho entre 22h e 5h.' ],
        [ 'tag' => 'Adicionais',    'title' => 'Insalubridade: cálculo e direitos do trabalhador',   'exc' => 'Entenda os graus de insalubridade e como calcular o adicional.' ],
        [ 'tag' => 'Contrato',      'title' => 'Trabalho Intermitente: como funciona',               'exc' => 'Veja como funciona o contrato por convocação e quais são os direitos garantidos.' ],
        [ 'tag' => 'Home Office',   'title' => 'Home office e teletrabalho: direitos na CLT',        'exc' => 'O que a lei diz sobre o trabalho remoto e o reembolso de despesas.' ],
        [ 'tag' => 'Direitos',      'title' => '10 direitos trabalhistas que você precisa saber',    'exc' => 'Conheça direitos garantidos pela CLT que muita gente desconhece.' ],
    ];

    /* Buscar posts reais do WordPress */
    $posts = get_posts( [
        'numberposts' => intval( $atts['quantidade'] ),
        'post_status' => 'publish',
        'orderby'     => 'date',
        'order'       => 'DESC',
    ] );

    $url_blog = home_url( '/blog' );

    ob_start(); ?>
<div class="calct-blog-wrap">
  <div class="calct-blog-header">
    <h2 class="calct-blog-titulo">Blog — Direitos Trabalhistas 2026</h2>
    <p class="calct-blog-sub">Guias completos e atualizados</p>
  </div>
  <div class="calct-blog-grid">

    <?php if ( $posts ) :
        foreach ( $posts as $post ) :
            $cats     = get_the_category( $post->ID );
            $cat_name = $cats ? $cats[0]->name : 'Blog';
            $cat_slug = $cats ? strtolower( $cats[0]->slug ) : '';
            $tag_cls  = isset( $tag_classes[ strtolower($cat_name) ] )
                          ? $tag_classes[ strtolower($cat_name) ]
                          : ( isset( $tag_classes[$cat_slug] ) ? $tag_classes[$cat_slug] : '' );
            $excerpt  = $post->post_excerpt
                          ?: wp_trim_words( strip_tags( $post->post_content ), 20, '...' );
    ?>
    <a href="<?php echo get_permalink( $post->ID ); ?>" class="calct-blog-card">
      <span class="calct-blog-tag <?php echo esc_attr($tag_cls); ?>"><?php echo esc_html($cat_name); ?></span>
      <h3><?php echo esc_html( $post->post_title ); ?></h3>
      <p><?php echo esc_html( $excerpt ); ?></p>
    </a>
    <?php endforeach;

    else : /* fallback — posts ainda não importados */
        foreach ( $fallback as $f ) :
            $tag_key = strtolower( $f['tag'] );
            $tag_cls = isset( $tag_classes[$tag_key] ) ? $tag_classes[$tag_key] : '';
    ?>
    <a href="<?php echo esc_url($url_blog); ?>" class="calct-blog-card">
      <span class="calct-blog-tag <?php echo esc_attr($tag_cls); ?>"><?php echo esc_html($f['tag']); ?></span>
      <h3><?php echo esc_html($f['title']); ?></h3>
      <p><?php echo esc_html($f['exc']); ?></p>
    </a>
    <?php endforeach;
    endif; ?>

  </div><!-- .calct-blog-grid -->
</div><!-- .calct-blog-wrap -->
<?php
    return ob_get_clean();
}

/* ══════════════════════════════════════════════════════════════════
   CORREÇÕES DE CABEÇALHO
   Logo correto + menu sem dropdown + hover azul
   Aplicado automaticamente ao ativar o plugin
   ══════════════════════════════════════════════════════════════════ */

/* Remove submenu — exibe só nível 1 no menu principal */
add_filter( 'wp_nav_menu_args', 'calct_nav_depth' );
function calct_nav_depth( $args ) {
    $locations = [ 'primary', 'main', 'header-menu', 'main-menu', 'menu-1', 'primary-menu' ];
    if ( isset( $args['theme_location'] ) && in_array( $args['theme_location'], $locations ) ) {
        $args['depth'] = 1;
    }
    return $args;
}

/* Injeta CSS e fixes de logo no <head> */
add_action( 'wp_head', 'calct_head_css', 99 );
add_action( 'wp_head', 'calct_seo_tags', 1 );

/* ── SEO & META TAGS ─────────────────────────────────────────── */
function calct_seo_tags() {
    if ( is_admin() ) return;
    
    $desc = "Calculadora Trabalhista Online 2026. Simulador completo de rescisão CLT, salário líquido, férias, 13º e FGTS. Atualizado com as tabelas oficiais de INSS e IRPF 2026.";
    $keys = "simulador cálculo trabalhista, tabela de cálculo trabalhista, cálculo trabalhista completo, fazer cálculos trabalhista, fazer cálculo trabalhista online, calculadora trabalhista, calcular ação trabalhista, site para fazer cálculo trabalhista, direitos trabalhistas 2026, inss 2026, irpf 2026";
    $url  = home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
    ?>
    <!-- SEO by CalculadoraTrabalhista -->
    <meta name="description" content="<?php echo esc_attr($desc); ?>">
    <meta name="keywords" content="<?php echo esc_attr($keys); ?>">
    <link rel="canonical" href="<?php echo esc_url($url); ?>" />
    <meta property="og:type" content="website">
    <meta property="og:title" content="Calculadora Trabalhista Online 2026">
    <meta property="og:description" content="<?php echo esc_attr($desc); ?>">
    <meta property="og:url" content="<?php echo esc_url($url); ?>">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "name": "Calculadora Trabalhista 2026",
      "operatingSystem": "All",
      "applicationCategory": "FinanceApplication",
      "description": "<?php echo esc_js($desc); ?>",
      "offers": { "@type": "Offer", "price": "0", "priceCurrency": "BRL" }
    }
    </script>
    <?php
}

function calct_head_css() { ?>
<style id="calct-header-fix">
/* ── Remove "Todos os direitos reservados" e créditos do tema ── */
.site-footer, 
.ast-footer-copyright, 
.footer-bar, 
[class*="copyright"], 
.site-info {
    display: none !important;
}

/* ── Logo ─────────────────────────────────────────────────────── */
/* Esconde o texto/domínio original e exibe "CalculadoraTrabalhista" */
.site-title a,
.ast-site-name-link {
    font-size: 0 !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
}
.site-title a::before,
.ast-site-name-link::before {
    content: 'Calculadora';
    font-size: 17px !important;
    font-weight: 700 !important;
    color: #1d4ed8 !important;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    letter-spacing: -.3px;
    text-decoration: none !important;
}
.site-title a::after,
.ast-site-name-link::after {
    content: 'Trabalhista';
    font-size: 17px !important;
    font-weight: 400 !important;
    color: #64748b !important;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    text-decoration: none !important;
}
/* Esconde imagem de logo customizado se houver */
.custom-logo { display: none !important; }
/* Esconde tagline do site */
.site-description, .ast-site-tagline { display: none !important; }

/* ── Menu — remove dropdown completamente ────────────────────── */
.main-navigation .sub-menu,
.ast-main-header-menu .sub-menu,
.nav-menu .sub-menu,
.primary-menu .sub-menu,
.header-navigation .sub-menu,
nav ul ul,
.dropdown-menu,
ul.sub-menu {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    position: static !important;
}
/* Seta e toggle do dropdown */
.menu-item-has-children > a::after,
.menu-item-has-children > a > .ast-icon,
.ast-menu-toggle,
.dropdown-toggle,
.sub-menu-toggle,
button.ast-menu-toggle {
    display: none !important;
}
/* Remove padding extra do item pai */
.menu-item-has-children > a {
    padding-right: 0 !important;
}

/* ── Menu — links estilo correto ─────────────────────────────── */
.main-navigation a,
.ast-main-header-menu a,
.main-header-menu a,
.nav-menu > li > a,
.primary-menu > li > a,
#site-navigation a,
header nav > ul > li > a {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
    font-size: 13px !important;
    font-weight: 400 !important;
    color: #475569 !important;
    text-decoration: none !important;
    border-bottom: 2px solid transparent !important;
    padding-bottom: 3px !important;
    background: none !important;
    transition: color .15s ease, border-color .15s ease !important;
    display: inline-block !important;
}
/* Hover — grifo azul */
.main-navigation a:hover,
.ast-main-header-menu a:hover,
.main-header-menu a:hover,
.nav-menu > li > a:hover,
.primary-menu > li > a:hover,
#site-navigation a:hover,
header nav > ul > li > a:hover {
    color: #1d4ed8 !important;
    border-bottom-color: #1d4ed8 !important;
    background: none !important;
}
/* Item ativo */
.main-navigation .current-menu-item > a,
.ast-main-header-menu .current-menu-item > a,
.nav-menu .current-menu-item > a,
.main-header-menu .current-menu-item > a {
    color: #1d4ed8 !important;
    border-bottom-color: #1d4ed8 !important;
    font-weight: 600 !important;
}

/* ── Cabeçalho — aparência limpa ─────────────────────────────── */
.site-header,
#masthead,
header.site-header,
.ast-header-break-point,
.main-header-bar {
    background: #ffffff !important;
    border-bottom: 1px solid #e2e8f0 !important;
    box-shadow: 0 1px 3px rgba(0,0,0,.04) !important;
    position: sticky !important;
    top: 0 !important;
    z-index: 9999 !important;
}
header.site-header, .main-header-bar, .ast-main-header-wrap, .ast-main-header-bar {
    min-height: 56px !important;
    display: flex !important;
    align-items: center !important;
}
.site-header .ast-container, .main-header-bar .ast-container {
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    display: flex !important;
    align-items: center !important;
}
.main-navigation, .ast-main-header-menu, .nav-menu {
    display: flex !important;
    align-items: center !important;
}
.main-navigation a, .ast-main-header-menu a, .nav-menu > li > a {
    padding: 18px 12px !important;
    line-height: 1 !important;
    display: inline-flex !important;
    align-items: center !important;
}
.ast-site-identity, .site-branding {
    padding: 0 !important;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
}
.site-title a, .ast-site-title a {
    line-height: 1 !important;
    display: flex !important;
    align-items: center !important;
}

/* ── Esconde Títulos de Página do Tema ───────────────────────── */
.page .entry-title, 
.page-title, 
.ast-page-title, 
.entry-header,
.post-header,
.ast-archive-description,
.archive-title,
h1.entry-title,
h1.page-title {
    display: none !important;
}
.ast-separate-container .ast-article-single, 
.ast-separate-container .ast-article-post {
    padding-top: 0 !important;
}

/* ── Estilo Global Grayish ───────────────────────────────────── */
body {
    background-color: #f8fafc !important;
}
#content, .site-content {
    background-color: #f8fafc !important;
    padding-top: 2rem !important;
}

/* ── Artigos (Single Post) ───────────────────────────────────── */
.single-post .site-content {
    background: #ffffff !important;
    padding-top: 3rem !important;
}
.single-post article {
    max-width: 820px !important;
    margin: 0 auto !important;
    background: #ffffff !important;
    padding: 3rem 4rem 5rem !important;
    border-radius: 4px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 1px 3px rgba(0,0,0,.02) !important;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

/* Breadcrumb / Topo */
.calct-single-top {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 2rem;
    font-size: 13px;
}
.calct-back {
    color: #1d4ed8 !important;
    text-decoration: none !important;
    font-weight: 600;
}
.calct-back:hover { text-decoration: underline !important; }
.calct-single-tag {
    background: #eff6ff;
    color: #1d4ed8;
    padding: 2px 10px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 11px;
}

.single-post .entry-header {
    display: none !important; /* Esconde o título padrão do tema */
}
.calct-single-title {
    display: block !important;
    font-size: 2.2rem !important;
    font-weight: 800 !important;
    color: #1e293b !important;
    line-height: 1.2 !important;
    margin-top: 0 !important;
    margin-bottom: 0.75rem !important;
    padding: 0 !important;
    border: none !important;
    letter-spacing: -0.025em !important;
}
.calct-single-meta {
    font-size: 13px;
    color: #94a3b8;
}

.single-post .entry-content {
    font-size: 16px !important;
    line-height: 1.7 !important;
    color: #334155 !important;
}
.single-post .entry-content p { margin-bottom: 1.5rem !important; }
.single-post .entry-content h2 {
    font-size: 1.5rem !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    margin: 2.5rem 0 1rem !important;
}
.single-post .entry-content h3 {
    font-size: 1.3rem !important;
    font-weight: 700 !important;
    color: #1e293b !important;
    margin: 2rem 0 0.75rem !important;
}
.single-post .entry-content ul {
    margin-bottom: 1.5rem !important;
    padding-left: 1.25rem !important;
}
.single-post .entry-content li {
    margin-bottom: 0.75rem !important;
    position: relative;
}
.single-post .entry-content strong { color: #1e293b; }

/* CTA Box */
.calct-cta-box {
    background: #eff6ff;
    border: 1px solid #dbeafe;
    border-radius: 12px;
    padding: 2rem;
    margin-top: 4rem;
}
.calct-cta-box p {
    font-size: 15px !important;
    color: #1e40af !important;
    margin-bottom: 1.25rem !important;
    font-weight: 500;
}
.calct-cta-btn {
    background: #1d4ed8;
    color: #fff !important;
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none !important;
    display: inline-block;
    transition: background .15s;
}
.calct-cta-btn:hover { background: #1e40af; }

/* Esconde comentários e outros elementos */
.single-post #comments,
.single-post .post-navigation,
.single-post .ast-single-post-navigation,
.single-post .entry-footer {
    display: none !important;
}

/* Footer Escuro */
.calct-footer {
    background: #1e293b;
    color: #94a3b8;
    padding: 2.5rem 1rem;
    text-align: center;
    font-size: 12px;
    margin-top: 4rem;
}

@media (max-width: 600px) {
    .single-post article { padding: 2rem 1.5rem 4rem !important; }
    .calct-single-title { font-size: 1.8rem !important; }
}

/* ── Páginas Institucionais ──────────────────────────────────── */
.calct-doc {
    max-width: 800px;
    margin: 2rem auto;
    background: #fff;
    padding: 3rem;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    color: #334155;
    line-height: 1.6;
}
.calct-doc h1 { color: #1e293b; margin-bottom: 2rem; font-size: 2rem; font-weight: 800; }
.calct-doc h2 { color: #1e293b; margin: 2rem 0 1rem; font-size: 1.4rem; font-weight: 700; }
.calct-doc p { margin-bottom: 1rem; }
.calct-doc ul { margin-bottom: 1.5rem; padding-left: 1.5rem; }
.calct-doc li { margin-bottom: 0.5rem; }

.calct-sobre-links {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: 2rem;
}
.calct-sobre-links a {
    color: #1d4ed8;
    text-decoration: none;
    font-weight: 500;
}
.calct-sobre-links a:hover { text-decoration: underline; }
</style>
<?php
}

/* ── Adiciona o item "Sobre" ao menu principal ────────────────── */
add_filter( 'wp_nav_menu_items', 'calct_add_sobre_menu', 10, 2 );
function calct_add_sobre_menu( $items, $args ) {
    $locations = [ 'primary', 'main', 'header-menu', 'main-menu', 'menu-1', 'primary-menu' ];
    if ( isset( $args->theme_location ) && in_array( $args->theme_location, $locations ) ) {
        $items .= '<li class="menu-item menu-item-sobre"><a href="' . home_url('/sobre') . '">Sobre</a></li>';
    }
    return $items;
}

/* ── Shortcode para a página Sobre ─────────────────────────────── */
add_shortcode( 'calct_sobre', 'calct_sc_sobre' );
function calct_sc_sobre() {
    ob_start(); ?>
    <div class="calct-doc">
        <h1>Sobre a CalculadoraTrabalhista</h1>
        <p>A <strong>CalculadoraTrabalhista</strong> é um portal independente dedicado a fornecer ferramentas de simulação e orientação sobre direitos trabalhistas no Brasil.</p>
        <p>Nossa missão é democratizar o acesso à informação jurídica e contábil, permitindo que trabalhadores e empregadores compreendam melhor as verbas rescisórias, férias, décimo terceiro e outros benefícios sob as regras de 2026.</p>
        <div class="calct-sobre-links">
            <a href="<?php echo home_url('/politica-de-privacidade'); ?>">Política de Privacidade</a>
            <a href="<?php echo home_url('/termos-de-uso'); ?>">Termos de Uso</a>
        </div>
    </div>
    <?php return ob_get_clean();
}

/* ── Shortcode para Política de Privacidade ─────────────────────── */
add_shortcode( 'calct_privacidade', 'calct_sc_privacidade' );
function calct_sc_privacidade() {
    ob_start(); ?>
    <div class="calct-doc">
        <h1>Política de Privacidade</h1>
        <p>A sua privacidade é importante para nós. É política da <strong>Calculadora Trabalhista</strong> respeitar a sua privacidade em relação a qualquer informação sua que possamos coletar no site.</p>
        <h2>Coleta de Informações</h2>
        <p>As nossas ferramentas de cálculo são processadas em tempo real no seu navegador. Não armazenamos os dados salariais ou pessoais que você insere nas calculadoras em nossos servidores.</p>
        <h2>Uso de Cookies</h2>
        <p>Utilizamos cookies para entender como você usa o site e melhorar sua experiência. Isso inclui cookies de terceiros para análise de tráfego (como o Google Analytics).</p>
        <h2>Links Externos</h2>
        <p>O nosso site pode ter links para sites externos que não são operados por nós. Esteja ciente de que não temos controle sobre o conteúdo e práticas desses sites.</p>
        <h2>Contato</h2>
        <p>Para dúvidas sobre nossa política, entre em contato através do e-mail: <strong>contato@calculadoratrabalhistaonline.com</strong></p>
    </div>
    <?php return ob_get_clean();
}

/* ── Shortcode para Termos de Uso ───────────────────────────────── */
add_shortcode( 'calct_termos', 'calct_sc_termos' );
function calct_sc_termos() {
    ob_start(); ?>
    <div class="calct-doc">
        <h1>Termos de Uso</h1>
        <p>Ao acessar o site <strong>Calculadora Trabalhista</strong>, você concorda em cumprir estes termos de serviço, todas as leis e regulamentos aplicáveis.</p>
        <h2>Isenção de Responsabilidade</h2>
        <p>O conteúdo deste site é fornecido apenas para fins informativos. As simulações realizadas não substituem o cálculo oficial de um contador ou a assessoria de um advogado trabalhista.</p>
        <p>A <strong>Calculadora Trabalhista</strong> não garante a precisão absoluta de todos os cálculos, embora nos esforcemos para manter as tabelas de 2026 sempre atualizadas conforme o Diário Oficial.</p>
        <h2>Limitações</h2>
        <p>Em nenhum caso a Calculadora Trabalhista será responsável por danos decorrentes do uso ou da incapacidade de usar as ferramentas do site.</p>
        <h2>Lei Aplicável</h2>
        <p>Estes termos e condições são regidos e interpretados de acordo com as leis do Brasil.</p>
    </div>
    <?php return ob_get_clean();
}

/* ══════════════════════════════════════════════════════════════════
   CORREÇÃO DO BLOG
   O WordPress tem 3 modos de exibir o blog:
   1. /blog como "página de posts" (ignora conteúdo da página)
   2. /blog como página estática com shortcode
   3. Arquivo de posts padrão

   Esta solução intercepta todos os casos e injeta o grid correto.
   ══════════════════════════════════════════════════════════════════ */

/* ── Intercepta o conteúdo da página de blog ────────────────────
   Se o WordPress estiver usando uma página como "página de posts"
   (Configurações > Leitura), o conteúdo da página é ignorado.
   Este filtro força o shortcode [calct_blog] no lugar certo.     */
add_filter( 'the_content', 'calct_force_blog_content' );
function calct_force_blog_content( $content ) {
    if ( ! is_singular() ) return $content;
    global $post;
    if ( ! $post ) return $content;

    /* Caso 1: Artigo individual do blog */
    if ( is_single() ) {
        $cats = get_the_category($post->ID);
        $cat_name = $cats ? $cats[0]->name : 'Blog';
        $tag_key  = strtolower( $cat_name );
        $tag_classes = [
            'rescisão' => 'tag-rescisao', 'rescisao' => 'tag-rescisao',
            'férias' => 'tag-ferias',     'ferias' => 'tag-ferias',
            'fgts' => 'tag-fgts',
            'salário' => 'tag-salario',   'salario' => 'tag-salario',
            'inss' => 'tag-inss',
            'benefícios' => 'tag-beneficios', 'beneficios' => 'tag-beneficios',
            'adicionais' => 'tag-adicionais',
            'jornada' => 'tag-jornada',
            'aviso prévio' => 'tag-aviso', 'aviso previo' => 'tag-aviso',
            'horas extras' => 'tag-horas',
            '13.º salário' => 'tag-decimo', '13º salário' => 'tag-decimo',
        ];
        $tag_cls = isset($tag_classes[$tag_key]) ? $tag_classes[$tag_key] : '';

        $url_blog = home_url('/blog');
        $url_calcs = home_url('/calculadoras');

        $header_blog = '<div class="calct-blog-single-header" style="margin-bottom:2.5rem; padding-bottom:1.5rem; border-bottom:1px solid #f1f5f9;">
                          <h2 class="calct-blog-titulo" style="font-size:1.5rem!important; font-weight:700!important; color:#1e293b!important; margin: 0 0 0.25rem!important; border:none!important;">Blog — Direitos Trabalhistas 2026</h2>
                          <p style="font-size:13px!important; color:#94a3b8!important; margin:0!important;">Guias completos e atualizados</p>
                        </div>';

        $top = '<div class="calct-single-top" style="margin-bottom: 2rem; display: flex; align-items: center; gap: 8px;">
                    <a href="'.esc_url($url_blog).'" class="calct-back" style="font-size:13px; color:#1d4ed8; font-weight:600; text-decoration:none;">← Voltar ao blog</a>
                    <span style="font-size:13px; color:#94a3b8; font-weight:500;">' . $cat_name . '</span>
                </div>';
        
        $title = '<h1 class="calct-single-title" style="font-size:2.4rem!important; font-weight:800!important; color:#1e293b!important; line-height:1.2; margin-bottom:0.75rem!important; letter-spacing:-0.03em!important;">' . get_the_title($post->ID) . '</h1>';
        $meta = '<div class="calct-single-meta" style="font-size:14px; color:#94a3b8; margin-bottom:3rem;">Calculadora Trabalhista · Atualizado 2026</div>';

        $cta = '<div class="calct-cta-box" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:2.5rem; margin-top:4rem;">
                    <p style="font-size:16px!important; color:#1e293b!important; font-weight:600!important; margin-bottom:1.5rem!important;">Calcule agora com as tabelas INSS e IRPF 2026 atualizadas.</p>
                    <a href="'.esc_url($url_calcs).'" class="calct-cta-btn" style="background:#1d4ed8; color:#fff!important; padding:14px 28px; border-radius:8px; font-size:15px; font-weight:700; text-decoration:none; display:inline-block;">Acessar calculadoras →</a>
                </div>';

        return $header_blog . $top . $title . $meta . $content . $cta;
    }

    /* Caso 2: Páginas estáticas com shortcode */
    if ( has_shortcode( $post->post_content, 'calct_blog' ) ) {
        return do_shortcode( '[calct_blog]' );
    }
    return $content;
}

/* Injeta rodapé escuro em todas as páginas */
add_action( 'wp_footer', 'calct_dark_footer' );
function calct_dark_footer() {
    ?>
    <footer class="calct-footer">
        <div class="calct-footer-inner">
            Calculadora Trabalhista Online 2026 · Tabelas INSS (Portaria MPS/MF n.º 13/2026) e IRPF (Receita Federal) · Conteúdo informativo, não substitui assessoria jurídica ou contábil.
        </div>
    </footer>
    <?php
}

/* ── Sobrescreve o template quando a "página de posts" é detectada ─
   Quando Configurações > Leitura define uma "Página de posts",
   o WordPress renderiza o arquivo de posts em vez do conteúdo.
   Esta função detecta isso e injeta o grid correto.              */
add_action( 'template_redirect', 'calct_blog_template_fix' );
function calct_blog_template_fix() {
    /* Caso 1: é a página de posts definida em Configurações > Leitura */
    if ( is_home() && ! is_front_page() ) {
        $blog_page_id = get_option( 'page_for_posts' );
        if ( $blog_page_id ) {
            add_filter( 'the_content', function( $content ) {
                return calct_render_blog_grid();
            }, 99 );
            /* Força o WordPress a usar o template de página estática */
            add_filter( 'home_template', function() {
                return locate_template( 'page.php' ) ?: locate_template( 'singular.php' ) ?: locate_template( 'index.php' );
            });
        }
    }

    /* Caso 2: é o arquivo de posts / categoria padrão */
    if ( is_home() || is_archive() ) {
        /* Verifica se existe uma página com slug "blog" com o shortcode */
        $blog_page = get_page_by_path( 'blog' );
        if ( $blog_page && has_shortcode( $blog_page->post_content, 'calct_blog' ) ) {
            /* A página já tem o shortcode — não precisa interferir */
        }
    }
}

/* ── Filtro de template para a página de posts ─────────────────── */
add_filter( 'home_template_hierarchy', 'calct_home_template' );
function calct_home_template( $templates ) {
    /* Adiciona page.php como opção preferencial */
    array_unshift( $templates, 'page.php' );
    return $templates;
}

/* ── Injeta grid na página de posts (quando WP usa archive) ────── */
add_action( 'wp', 'calct_override_blog_archive' );
function calct_override_blog_archive() {
    if ( is_home() && ! is_front_page() ) {
        /* Remove o loop padrão do WordPress */
        remove_action( 'loop_start', 'wp_maybe_load_embeds' );

        /* Sobrescreve o título e conteúdo da página */
        add_filter( 'document_title_parts', function( $title ) {
            $title['title'] = 'Blog — Direitos Trabalhistas 2026';
            return $title;
        });
    }
}

/* ── Função que gera o HTML do grid de blog ─────────────────────
   Usada tanto pelo shortcode [calct_blog] quanto pela interceptação
   do template de arquivo.                                         */
function calct_render_blog_grid( $quantidade = 16 ) {
    $tag_classes = [
        'rescisão' => 'tag-rescisao', 'rescisao' => 'tag-rescisao',
        'férias' => 'tag-ferias',     'ferias' => 'tag-ferias',
        'fgts' => 'tag-fgts',
        'salário' => 'tag-salario',   'salario' => 'tag-salario',
        'inss' => 'tag-inss',
        'benefícios' => 'tag-beneficios', 'beneficios' => 'tag-beneficios',
        'adicionais' => 'tag-adicionais',
        'jornada' => 'tag-jornada',
        'aviso prévio' => 'tag-aviso', 'aviso previo' => 'tag-aviso',
        'horas extras' => 'tag-horas',
        '13.º salário' => 'tag-decimo', '13º salário' => 'tag-decimo',
    ];

    $fallback = [
        [ 'tag' => 'Rescisão',     'title' => 'Como calcular rescisão trabalhista passo a passo',    'exc' => 'Entenda todas as verbas da rescisão CLT 2026 e garanta seus direitos.' ],
        [ 'tag' => 'Férias',       'title' => 'Calculadora de férias: entenda seus direitos',         'exc' => 'Saiba como calcular férias com 1/3 constitucional e abono pecuniário.' ],
        [ 'tag' => 'FGTS',         'title' => 'Como calcular FGTS acumulado',                        'exc' => 'Entenda os depósitos mensais de 8% e saiba quando pode sacar o fundo.' ],
        [ 'tag' => 'Aviso prévio', 'title' => 'Aviso prévio: como funciona e como calcular',         'exc' => 'Entenda o aviso prévio proporcional ao tempo de serviço em 2026.' ],
        [ 'tag' => 'Horas extras', 'title' => 'Horas extras: cálculo simples e rápido',              'exc' => 'Aprenda a calcular horas extras com adicional de 50% e 100%.' ],
        [ 'tag' => '13.º salário', 'title' => 'Décimo terceiro salário: cálculo completo 2026',      'exc' => 'Saiba como calcular o 13.º proporcional e os prazos de pagamento.' ],
        [ 'tag' => 'Rescisão',     'title' => 'Rescisão indireta: o que é e como calcular',          'exc' => 'Saiba quando o trabalhador pode pedir rescisão indireta e quais verbas recebe.' ],
        [ 'tag' => 'Benefícios',   'title' => 'Seguro-desemprego: quem tem direito e valores',       'exc' => 'Entenda os critérios e número de parcelas do seguro-desemprego.' ],
        [ 'tag' => 'Salário',      'title' => 'Salário líquido: como calcular corretamente em 2026', 'exc' => 'Entenda o INSS progressivo e a nova regra de isenção do IR 2026.' ],
        [ 'tag' => 'INSS',         'title' => 'INSS 2026: como calcular sua contribuição',           'exc' => 'Tabela INSS 2026 com teto de R$ 8.475,55. Veja as faixas e alíquotas.' ],
        [ 'tag' => 'FGTS',         'title' => 'Multa do FGTS: como calcular os 40%',                'exc' => 'Saiba como calcular a multa rescisória e quando ela se aplica.' ],
        [ 'tag' => 'Jornada',      'title' => 'Banco de horas: como calcular o saldo',               'exc' => 'Entenda o banco de horas e como calcular o saldo na rescisão.' ],
        [ 'tag' => 'Adicionais',   'title' => 'Adicional noturno: cálculo explicado',                'exc' => 'Como calcular o adicional de 20% para trabalho entre 22h e 5h.' ],
        [ 'tag' => 'Adicionais',   'title' => 'Insalubridade: cálculo e direitos do trabalhador',    'exc' => 'Entenda os graus de insalubridade e como calcular o adicional.' ],
        [ 'tag' => 'Adicionais',   'title' => 'Periculosidade: como calcular o adicional de 30%',    'exc' => 'Saiba quem tem direito ao adicional de periculosidade e como calculá-lo.' ],
        [ 'tag' => 'Salário',      'title' => 'Diferença entre salário bruto e líquido',             'exc' => 'Entenda os descontos obrigatórios e calcule quanto cai na sua conta.' ],
    ];

    $posts = get_posts([
        'numberposts' => intval($quantidade),
        'post_status' => 'publish',
        'orderby'     => 'date',
        'order'       => 'DESC',
    ]);

    ob_start(); ?>
<div class="calct-blog-wrap">
  <div class="calct-blog-header">
    <h2 class="calct-blog-titulo">Blog — Direitos Trabalhistas 2026</h2>
    <p class="calct-blog-sub">Guias completos e atualizados</p>
  </div>
  <div class="calct-blog-grid">
    <?php
    if ( $posts ) :
        foreach ( $posts as $post ) :
            $cats     = get_the_category( $post->ID );
            $cat_name = $cats ? $cats[0]->name : 'Blog';
            $tag_key  = strtolower( $cat_name );
            $tag_cls  = $tag_classes[$tag_key] ?? '';
            $excerpt  = $post->post_excerpt ?: wp_trim_words( strip_tags( $post->post_content ), 20, '...' );
    ?>
    <a href="<?php echo get_permalink( $post->ID ); ?>" class="calct-blog-card">
      <span class="calct-blog-tag <?php echo esc_attr($tag_cls); ?>"><?php echo esc_html($cat_name); ?></span>
      <h3><?php echo esc_html( $post->post_title ); ?></h3>
      <p><?php echo esc_html( $excerpt ); ?></p>
    </a>
    <?php endforeach;
    else :
        foreach ( $fallback as $f ) :
            $tag_key = strtolower( $f['tag'] );
            $tag_cls = $tag_classes[$tag_key] ?? '';
    ?>
    <a href="<?php echo home_url('/blog'); ?>" class="calct-blog-card">
      <span class="calct-blog-tag <?php echo esc_attr($tag_cls); ?>"><?php echo esc_html($f['tag']); ?></span>
      <h3><?php echo esc_html($f['title']); ?></h3>
      <p><?php echo esc_html($f['exc']); ?></p>
    </a>
    <?php endforeach;
    endif; ?>
  </div>
</div>
<?php
    return ob_get_clean();
}

/* ── Garante que [calct_blog] usa a função centralizada ─────────── */
remove_shortcode( 'calct_blog' );
add_shortcode( 'calct_blog', function( $atts ) {
    return calct_render_blog_grid( isset($atts['quantidade']) ? $atts['quantidade'] : 16 );
});

/* ── Template de página de posts completo ───────────────────────
   Quando WP usa is_home() para mostrar o arquivo de posts,
   este código gera a página completa com o grid correto.         */
add_action( 'template_include', 'calct_blog_page_template', 99 );
function calct_blog_page_template( $template ) {
    if ( is_home() && ! is_front_page() ) {
        $blog_page_id = get_option( 'page_for_posts' );
        if ( ! $blog_page_id ) return $template;

        /* Força renderização completa com o grid */
        add_filter( 'the_content', function( $c ) {
            return calct_render_blog_grid();
        }, 999 );

        /* Usa o template de página estática se disponível */
        $page_tpl = locate_template( [ 'page-blog.php', 'page.php', 'singular.php', 'index.php' ] );
        if ( $page_tpl ) return $page_tpl;
    }
    return $template;
}

/* ── CSS extra para esconder elementos indesejados na página blog ─ */
add_action( 'wp_head', 'calct_blog_page_css', 100 );
function calct_blog_page_css() {
    if ( ! is_home() && ! is_page('blog') ) return;
    ?>
<style id="calct-blog-fix">
/* Esconde título "Arquivos" e elementos padrão do WP no blog */
.page-title,
.archive-title,
.blog .entry-title:not(.calct-blog-titulo),
h1.page-title,
.ast-archive-description,
.archive-description,
.taxonomy-description,
.blog-header,
h1.archive-title {
    display: none !important;
}
/* Garante que o grid não herda estilos de lista do tema */
.calct-blog-grid a {
    display: block !important;
}
/* Esconde paginação padrão do WP quando usando o grid */
.blog .navigation.pagination,
.blog .nav-links,
.blog .posts-navigation,
body.blog .calct-blog-wrap ~ * .navigation {
    display: none !important;
}
</style>
    <?php
}
