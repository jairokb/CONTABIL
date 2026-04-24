# Documentação de Modificações - Calculadora Trabalhista 2026

Este documento serve como registro (changelog) das alterações customizadas feitas no código original, facilitando a manutenção e orientando outras IAs ou desenvolvedores em melhorias futuras.

## Versão 6.0.1 (Data: 11/04/2026)
**Problema:** O menu de abas das calculadoras apresentava fundo rosa/vermelho no hover devido a estilos do tema WordPress.
**Solução:** 
1. **assets/calct-style.css**: Ampliada especificidade para `button.calct-aba:hover`. 
2. **PHP**: Forçada transparência com `background: transparent !important`.
3. **Cache:** CALCT_V alterada para 6.0.1.

## Versão 6.0.2 (Data: 11/04/2026)
**Problema:** Sublinhado azul das abas não aparecia em certos temas.
**Solução:** Implementação de `border-bottom: 2px solid #1d4ed8 !important` explícito. CALCT_V para 6.0.2.

## Versão 6.0.3 (Data: 11/04/2026)
**Problema:** O sublinhado era cortado pelo `overflow-x: auto` do container.
**Solução:** Trocado `border-bottom` por `box-shadow: inset 0 -2px 0 0 #1d4ed8 !important`. A sombra interna evita o corte visual. CALCT_V para 6.0.3.

## Versão 6.0.4 (Data: 11/04/2026)
**Problema:** Duplicação de títulos em posts individuais (Astra Theme).
**Solução:** Injeção de CSS para ocultar `.single-post .entry-header`. Reescrito filtro de conteúdo para cabeçalho dinâmico. CALCT_V para 6.0.4.

## Versão 6.1.0 (Data: 11/04/2026)
**Objetivo:** Sincronização 2026 e Atualização de Conteúdo.
**Modificações:**
1. **Motores de Cálculo:** Salário Mínimo (R$ 1.621,00), Teto INSS (R$ 8.475,55), Regra de Isenção IR (Até R$ 5.000).
2. **Blog:** Adicionados 30 artigos técnicos revisados.
3. **Versão:** 6.1.0.

## Versão 6.2.1 (Data: 12/04/2026)
**Objetivo:** Navegação Inteligente (Deep Linking).
**Modificações:**
1. **PHP**: Adicionados parâmetros `?aba=` nos links da homepage.
2. **JS**: Criada lógica em `calct.js` para abrir a calculadora correta baseada na URL.
3. **Texto:** Headline ajustada para "Guias completos e atualizados". CALCT_V para 6.2.1.

## Versão 6.2.2 (Data: 12/04/2026)
**Objetivo:** Estética "Grayish" e Limpeza Global.
**Modificações:**
1. **Global CSS:** Ocultação de `.entry-title` em todas as páginas para evitar duplicação.
2. **Fundo:** Definido `background-color: #f8fafc` para o site, destacando artigos brancos.
3. **Tipografia:** Peso 800 e espaçamento negativo em títulos H1. CALCT_V para 6.2.2.

## Versão 6.2.3 (Data: 12/04/2026)
**Objetivo:** Alinhamento de Interface e Páginas Institucionais.
**Modificações:**
1. **Header:** Flexbox centralizador aplicado no menu e branding.
2. **Legal:** Criados shortcodes `[calct_privacidade]` e `[calct_termos]` com layout de documento (`.calct-doc`).
3. **Email:** Configurado contato@calculadoratrabalhista.com (ajustado na v6.2.4).

## Versão 6.2.4 (Data: 12/04/2026)
**Objetivo:** Header Sticky e Correção Final de Dados.
**Modificações:**
1. **Sticky:** Cabeçalho fixo no topo via CSS.
2. **Email:** Unificado para **contato@calculadoratrabalhistaonline.com**.
3. **Versão:** 6.2.4.

## Versão 6.3.0 (Data: 12/04/2026)
**Objetivo:** SEO Avançado para Google e AdSense.
**Modificações:**
1. **SEO Tags:** Função `calct_seo_tags` injeta Meta Keywords, Meta Description e OG Tags no header.
2. **JSON-LD Schema:** Dados estruturados (SoftwareApplication) inseridos para melhor identificação do Google.
3. **Keywords:** Integradas tags como "simulador cálculo trabalhista", "fazer cálculo trabalhista online", etc.
4. **Maintenance:** Incremento global para Versão 6.3.0.
