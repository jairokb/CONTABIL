# Calculadora Trabalhista 2026 v6 — Guia de Instalação

## PASSO 1 — Instalar o Plugin

1. **Plugins > Adicionar Novo > Fazer Upload do Plugin**
2. Selecione `calculadora-trabalhista-2026.zip`
3. **Instalar Agora** → **Ativar**

---

## PASSO 2 — Criar as 4 páginas principais

Crie cada página com o shortcode correspondente:

| Página        | Slug           | Shortcode          |
|---------------|----------------|--------------------|
| Início        | *(inicial)*    | `[calct_homepage]` |
| Calculadoras  | `calculadoras` | `[calct_todas]`    |
| Blog          | `blog`         | `[calct_blog]`     |
| Tabelas 2026  | `tabelas-2026` | `[calct_tabelas]`  |

---

## PASSO 3 — Configurar as páginas no WordPress (IMPORTANTE)

Vá em **Configurações > Leitura** e configure:

```
Sua página inicial exibe: Uma página estática
  Página inicial: Início
  Página de posts: Blog   ← DEIXE EM BRANCO ou "—Selecionar—"
```

> **ATENÇÃO:** NÃO defina a página "Blog" como "Página de posts".
> Deixe "Página de posts" em branco. O shortcode `[calct_blog]`
> já cuida de buscar e exibir os posts no formato correto.

---

## PASSO 4 — Configurar o Menu

**Aparência > Menus** — crie um menu com apenas 4 itens de nível 1
(sem nenhum item aninhado/filho):

```
Início         → link para /
Calculadoras   → link para /calculadoras
Blog           → link para /blog
Tabelas 2026   → link para /tabelas-2026
```

Certifique que **nenhum item está recuado abaixo de outro**.

---

## PASSO 5 — Importar os 16 Artigos

**Ferramentas > Importar > WordPress** → selecione `artigos-16-posts.xml`

Após importar, o `[calct_blog]` exibe os posts reais automaticamente.

---

## PASSO 6 — Definir a página inicial como Full Width

No tema Astra: edite a página "Início" → no painel lateral em
"Astra Settings" → Layout: **Full Width / Stretched** e Disable Title: **Sim**

---

## Shortcodes disponíveis

| Shortcode              | O que faz                                         |
|------------------------|---------------------------------------------------|
| `[calct_homepage]`     | Hero azul + grid de calculadoras + últimos artigos|
| `[calct_todas]`        | Todas as calculadoras com abas (sem reload)       |
| `[calct_blog]`         | Grid 3 colunas com artigos e tags coloridas       |
| `[calct_tabelas]`      | Tabelas INSS e IRPF 2026 oficiais                 |
| `[calct_rescisao]`     | Calculadora de rescisão                           |
| `[calct_salario]`      | Calculadora de salário líquido                    |
| `[calct_ferias]`       | Calculadora de férias                             |
| `[calct_decimo]`       | Calculadora de 13.º salário                       |
| `[calct_fgts]`         | Calculadora de FGTS                               |
| `[calct_horas_extras]` | Calculadora de horas extras                       |

*Conteúdo informativo. Não substitui assessoria jurídica ou contábil.*
