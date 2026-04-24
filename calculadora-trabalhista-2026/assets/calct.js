/* =====================================================================
   Calculadora Trabalhista 2026 — Tabelas Oficiais
   INSS: Portaria MPS/MF n.º 13/2026 — Teto R$ 8.475,55
   IRPF: Receita Federal — Isenção para bruto até R$ 5.000
   ===================================================================== */

/* ── INSS progressivo 2026 ─────────────────────────────────────── */
function calctINSS(sal) {
  var s = Math.min(sal, 8475.55), i = 0;
  if (s > 4354.27) { i += (s - 4354.27) * 0.14; s = 4354.27; }
  if (s > 2902.84) { i += (s - 2902.84) * 0.12; s = 2902.84; }
  if (s > 1621.00) { i += (s - 1621.00) * 0.09; s = 1621.00; }
  if (s > 0)         i += s * 0.075;
  return i;
}

/* ── IRPF 2026 com redutor de isenção ─────────────────────────────
   Regra: isenção para salário BRUTO até R$ 5.000
   O redutor é comparado com o salário BRUTO, não com a base do IR
   Fonte: Receita Federal / Secom gov.br jan/2026
   ----------------------------------------------------------------- */
function calctIRPF(baseCalculo, salarioBruto) {
  /* 1. Imposto pela tabela normal */
  var ir = 0;
  if      (baseCalculo <= 2428.80) ir = 0;
  else if (baseCalculo <= 2826.65) ir = baseCalculo * 0.075 - 182.16;
  else if (baseCalculo <= 3751.05) ir = baseCalculo * 0.15  - 394.16;
  else if (baseCalculo <= 4664.68) ir = baseCalculo * 0.225 - 675.49;
  else                              ir = baseCalculo * 0.275 - 908.73;
  ir = Math.max(0, ir);

  /* 2. Redutor baseado no salário BRUTO mensal */
  var redutor = 0;
  if      (salarioBruto <= 5000.00) redutor = ir;          /* zera totalmente */
  else if (salarioBruto <= 7350.00) redutor = Math.max(0, 978.62 - 0.133145 * salarioBruto);

  return Math.max(0, ir - redutor);
}

/* ── Utilitários ───────────────────────────────────────────────── */
function calctFmt(v) {
  return 'R$\u00a0' + Math.max(0, v).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
function calctGV(id) { var e = document.getElementById(id); return e ? parseFloat(e.value) || 0 : 0; }
function calctGI(id) { var e = document.getElementById(id); return e ? parseInt(e.value)   || 0 : 0; }
function calctGS(id) { var e = document.getElementById(id); return e ? e.value : ''; }

function calctShow(id, html) {
  var e = document.getElementById(id);
  if (!e) return;
  e.innerHTML = html;
  e.style.display = 'block';
  setTimeout(function () { e.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }, 80);
}

function calctCards(arr) {
  var h = '<div class="calct-result-grid">';
  arr.forEach(function (c) {
    h += '<div class="calct-result-card ' + (c.c || '') + '"><div class="r-label">' + c.l + '</div><div class="r-value">' + c.v + '</div></div>';
  });
  return h + '</div>';
}
function calctBD(label, valor, cls) {
  return '<div class="calct-bd-row"><span>' + label + '</span><span class="' + (cls || '') + '">' + valor + '</span></div>';
}

/* ── AÇÕES DAS ABAS ────────────────────────────────────────────── */
function calctAba(id) {
  /* esconde todos os painéis */
  var paineis = document.querySelectorAll('.calct-painel');
  paineis.forEach(function (p) { p.style.display = 'none'; });
  /* desativa todas as abas */
  var abas = document.querySelectorAll('.calct-aba');
  abas.forEach(function (a) { a.classList.remove('ativa'); });
  /* mostra o painel escolhido */
  var painel = document.getElementById('painel-' + id);
  if (painel) painel.style.display = 'block';
  /* ativa a aba */
  var aba = document.getElementById('aba-' + id);
  if (aba) aba.classList.add('ativa');
}

/* ── RESCISÃO ──────────────────────────────────────────────────── */
function calctRescisao() {
  var sal   = calctGV('r-salario');
  var tipo  = calctGS('r-tipo');
  var meses = calctGI('r-meses-ano');
  var dias  = calctGI('r-dias');
  var fv    = calctGI('r-ferias-vencidas');
  var fgts  = calctGV('r-fgts-saldo');

  if (!sal)   { alert('Informe o salário bruto.'); return; }
  if (!meses) { alert('Informe os meses trabalhados.'); return; }
  if (!dias)  { alert('Informe os dias trabalhados.'); return; }

  var saldo = (sal / 30) * dias;
  var d13   = (sal / 12) * meses;
  var fp    = ((sal / 12) * meses) * (4 / 3);
  var fvv   = fv * sal * (4 / 3);
  var aviso = 0, multa = 0, saca = false;

  if (tipo === 'sem_justa' || tipo === 'indireta') { aviso = sal; multa = fgts * 0.40; saca = true; }
  else if (tipo === 'acordo')                       { multa = fgts * 0.20; saca = true; }

  var bruto  = saldo + d13 + fp + fvv + aviso + multa;
  var inss   = calctINSS(saldo + d13 + fp + fvv + aviso);
  var baseIR = Math.max(0, saldo + aviso - inss);
  var ir     = calctIRPF(baseIR, sal);
  var liq    = bruto - inss - ir;
  var mpct   = tipo === 'acordo' ? '20%' : '40%';

  var rows = calctBD('Saldo de salário (' + dias + ' dias)', calctFmt(saldo), 'pos')
    + calctBD('13.º proporcional (' + meses + '/12)', calctFmt(d13), 'pos')
    + calctBD('Férias proporcionais + 1/3 (' + meses + '/12)', calctFmt(fp), 'pos')
    + (fv > 0 ? calctBD('Férias vencidas (' + fv + ' período)', calctFmt(fvv), 'pos') : '')
    + (aviso > 0 ? calctBD('Aviso prévio (30 dias)', calctFmt(aviso), 'pos') : '')
    + (multa > 0 ? calctBD('Multa FGTS (' + mpct + ')', calctFmt(multa), 'pos') : '')
    + calctBD('INSS (teto R$ 8.475,55)', '– ' + calctFmt(inss), 'neg')
    + calctBD('IRPF 2026', '– ' + calctFmt(ir), 'neg')
    + calctBD('<strong>Líquido a receber</strong>', '<strong>' + calctFmt(liq) + '</strong>', '');

  var html = calctCards([
    { l: 'Total bruto',   v: calctFmt(bruto), c: 'highlight' },
    { l: 'INSS',          v: '– ' + calctFmt(inss), c: 'red' },
    { l: 'IRPF',          v: '– ' + calctFmt(ir),   c: 'red' },
    { l: 'Total líquido', v: calctFmt(liq), c: 'green' }
  ]) + '<div class="calct-breakdown"><h4>Composição da rescisão</h4>' + rows + '</div>';

  if (saca && fgts > 0)
    html += '<div class="calct-notice">Nesta modalidade você também pode sacar o FGTS: <strong>' + calctFmt(fgts) + '</strong></div>';

  calctShow('res-rescisao', html);
}

/* ── SALÁRIO LÍQUIDO ───────────────────────────────────────────── */
function calctSalario() {
  var sal = calctGV('s-salario');
  var dep = calctGI('s-dependentes');
  var out = calctGV('s-outras');

  if (!sal) { alert('Informe o salário bruto.'); return; }

  var inss    = calctINSS(sal);
  var dedDep  = dep * 189.59;
  var baseIR  = Math.max(0, sal - inss - dedDep - out);
  var ir      = calctIRPF(baseIR, sal);   /* <-- compara com bruto */
  var liq     = sal - inss - ir;
  var aliq    = (ir / sal * 100).toFixed(1);
  var isento  = ir < 0.01;

  var rows = calctBD('Salário bruto', calctFmt(sal), '')
    + calctBD('INSS progressivo (teto R$ 8.475,55)', '– ' + calctFmt(inss), 'neg')
    + (dep > 0 ? calctBD('Dedução dependentes (' + dep + ' × R$ 189,59)', '– ' + calctFmt(dedDep), 'neg') : '')
    + (out > 0 ? calctBD('Outras deduções', '– ' + calctFmt(out), 'neg') : '')
    + calctBD('Base de cálculo IRPF', calctFmt(baseIR), '')
    + calctBD('IRPF' + (isento ? ' — isento (bruto ≤ R$ 5.000)' : ' — alíq. efetiva ' + aliq + '%'),
              '– ' + calctFmt(ir), isento ? 'pos' : 'neg')
    + calctBD('<strong>Salário líquido</strong>', '<strong>' + calctFmt(liq) + '</strong>', '');

  var html = calctCards([
    { l: 'Salário bruto',   v: calctFmt(sal) },
    { l: 'INSS',            v: '– ' + calctFmt(inss), c: 'red' },
    { l: 'IRPF',            v: '– ' + calctFmt(ir),   c: isento ? 'green' : 'red' },
    { l: 'Salário líquido', v: calctFmt(liq), c: 'green' }
  ]) + '<div class="calct-breakdown"><h4>Detalhamento</h4>' + rows + '</div>';

  if (isento)
    html += '<div class="calct-notice"><strong>Isento de IR!</strong> Salário bruto de até R$ 5.000 — redutor 2026 aplicado, IR zerado.</div>';

  calctShow('res-salario', html);
}

/* ── FÉRIAS ────────────────────────────────────────────────────── */
function calctFerias() {
  var sal   = calctGV('f-salario');
  var mes   = calctGI('f-meses') || 12;
  var tipo  = calctGS('f-tipo');
  var abono = calctGI('f-abono');

  if (!sal) { alert('Informe o salário bruto.'); return; }

  var base   = tipo === 'integral' ? sal : (sal / 12) * mes;
  var terco  = base / 3;
  var abonoV = abono > 0 ? (base / 30) * abono : 0;
  var bruto  = base + terco + abonoV;
  var inss   = calctINSS(base);
  var ir     = calctIRPF(Math.max(0, base + terco - inss), sal);
  var liq    = bruto - inss - ir;

  var rows = calctBD('Férias (' + (tipo === 'integral' ? '30 dias' : mes + '/12 avos') + ')', calctFmt(base), 'pos')
    + calctBD('1/3 constitucional', calctFmt(terco), 'pos')
    + (abono > 0 ? calctBD('Abono pecuniário (' + abono + ' dias — isento IR)', calctFmt(abonoV), 'pos') : '')
    + calctBD('INSS', '– ' + calctFmt(inss), 'neg')
    + calctBD('IRPF 2026', '– ' + calctFmt(ir), 'neg')
    + calctBD('<strong>Líquido</strong>', '<strong>' + calctFmt(liq) + '</strong>', '');

  calctShow('res-ferias',
    calctCards([
      { l: 'Férias brutas',      v: calctFmt(base) },
      { l: '1/3 constitucional', v: calctFmt(terco) },
      { l: 'INSS + IRPF',        v: '– ' + calctFmt(inss + ir), c: 'red' },
      { l: 'Férias líquidas',    v: calctFmt(liq), c: 'green' }
    ]) + '<div class="calct-breakdown"><h4>Composição</h4>' + rows + '</div>'
  );
}

/* ── 13.º SALÁRIO ──────────────────────────────────────────────── */
function calctDecimo() {
  var sal = calctGV('d-salario');
  var mes = calctGI('d-meses') || 12;

  if (!sal) { alert('Informe o salário bruto.'); return; }

  var bruto = (sal / 12) * mes;
  var prim  = bruto / 2;
  var inss  = calctINSS(bruto);
  var ir    = calctIRPF(Math.max(0, bruto - inss), sal);
  var liq   = bruto - inss - ir;

  var rows = calctBD('Salário bruto mensal', calctFmt(sal), '')
    + calctBD('Meses trabalhados', mes + '/12', '')
    + calctBD('13.º proporcional bruto', calctFmt(bruto), 'pos')
    + calctBD('1.ª parcela (sem IR — novembro)', calctFmt(prim), '')
    + calctBD('INSS sobre 13.º', '– ' + calctFmt(inss), 'neg')
    + calctBD('IRPF sobre 13.º', '– ' + calctFmt(ir), 'neg')
    + calctBD('<strong>Total líquido</strong>', '<strong>' + calctFmt(liq) + '</strong>', '');

  calctShow('res-decimo',
    calctCards([
      { l: '13.º bruto (' + mes + '/12)',   v: calctFmt(bruto) },
      { l: '1.ª parcela (novembro)',         v: calctFmt(prim) },
      { l: 'INSS + IRPF',                   v: '– ' + calctFmt(inss + ir), c: 'red' },
      { l: '2.ª parcela líquida (dezembro)', v: calctFmt(liq / 2), c: 'green' }
    ]) + '<div class="calct-breakdown"><h4>Memória de cálculo</h4>' + rows + '</div>'
  );
}

/* ── FGTS ──────────────────────────────────────────────────────── */
function calctFGTS() {
  var sal  = calctGV('fg-salario');
  var mes  = calctGI('fg-meses');
  var tipo = calctGS('fg-tipo');

  if (!sal || !mes) { alert('Informe salário e meses.'); return; }

  var saldo = sal * 0.08 * mes;
  var multa = 0, saca = false;
  if (tipo === 'sem_justa' || tipo === 'indireta') { multa = saldo * 0.40; saca = true; }
  else if (tipo === 'acordo')                       { multa = saldo * 0.20; saca = true; }
  var mpct = tipo === 'acordo' ? '20%' : '40%';

  var rows = calctBD('Salário bruto', calctFmt(sal), '')
    + calctBD('Depósito mensal (8%)', calctFmt(sal * 0.08), '')
    + calctBD('Meses trabalhados', mes, '')
    + calctBD('Saldo acumulado', calctFmt(saldo), 'pos')
    + (multa > 0 ? calctBD('Multa rescisória (' + mpct + ')', '+ ' + calctFmt(multa), 'pos') : '')
    + calctBD('<strong>' + (saca ? 'Total a sacar' : 'Saldo (não saca agora)') + '</strong>',
              '<strong>' + calctFmt(saldo + multa) + '</strong>', '');

  calctShow('res-fgts',
    calctCards([
      { l: 'Saldo FGTS',          v: calctFmt(saldo) },
      { l: 'Multa rescisória',     v: calctFmt(multa) },
      { l: 'Total FGTS + multa',   v: calctFmt(saldo + multa), c: 'green' }
    ]) + '<div class="calct-breakdown"><h4>Detalhes</h4>' + rows + '</div>'
  );
}

/* ── HORAS EXTRAS ──────────────────────────────────────────────── */
function calctHorasExtras() {
  var sal  = calctGV('he-salario');
  var jor  = calctGI('he-jornada') || 220;
  var h50  = calctGV('he-h50');
  var h100 = calctGV('he-h100');

  if (!sal) { alert('Informe o salário bruto.'); return; }

  var vh    = sal / jor;
  var v50   = vh * 1.5  * h50;
  var v100  = vh * 2.0  * h100;
  var total = v50 + v100;

  var rows = calctBD('Salário ÷ ' + jor + 'h = valor/hora', calctFmt(vh), '')
    + (h50  > 0 ? calctBD(h50  + 'h × ' + calctFmt(vh) + ' × 1,5', calctFmt(v50),  'pos') : '')
    + (h100 > 0 ? calctBD(h100 + 'h × ' + calctFmt(vh) + ' × 2,0', calctFmt(v100), 'pos') : '')
    + calctBD('<strong>Total a receber</strong>', '<strong>' + calctFmt(total) + '</strong>', '');

  calctShow('res-horasextras',
    calctCards([
      { l: 'Valor hora normal',    v: calctFmt(vh) },
      { l: h50  + 'h extras (50%)', v: calctFmt(v50) },
      { l: h100 + 'h extras (100%)',v: calctFmt(v100) },
      { l: 'Total horas extras',   v: calctFmt(total), c: 'green' }
    ]) + '<div class="calct-breakdown"><h4>Memória de cálculo</h4>' + rows + '</div>'
  );
}

/* ── AUTO SWITCH ABAS POR URL ─────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function() {
  var params = new URLSearchParams(window.location.search);
  var aba = params.get('aba');
  if (aba) {
    /* Pequeno atraso para garantir que o DOM está pronto se houver temas lentos */
    setTimeout(function() {
      calctAba(aba);
    }, 100);
  }
});
