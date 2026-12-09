# Odonto Maré — tema WordPress

Tema de blocos (Full Site Editing) para clínicas odontológicas. Projeto conceito feito para portfólio.

**[Ver demo ao vivo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/antonio-vinicius-lima-lira/tema-wordpress-odonto-mare/main/blueprint.json)** — abre um WordPress completo no navegador, já com o tema ativado. Não precisa instalar nada.

![Página inicial do tema](screenshot.png)

## O que tem

- Página inicial pronta: início com chamada para o WhatsApp, serviços, como funciona a primeira consulta, equipe, horários e convênios, perguntas frequentes e agendamento.
- Paleta de cores verde-mar, menta e coral, definida no `theme.json` e editável pelo painel.
- Todo o conteúdo é feito com blocos nativos: o cliente muda textos, imagens e botões pelo editor, sem mexer em código.
- Cabeçalho fixo com menu e botão de agendamento, layout responsivo para celular.
- Seções salvas como padrões de bloco (pasta `patterns/`), que podem ser reaproveitadas em outras páginas.
- Sem plugins obrigatórios.

## Como instalar

1. Baixe o arquivo [`odonto-mare.zip`](odonto-mare.zip).
2. No painel do WordPress, vá em **Aparência → Temas → Adicionar novo → Enviar tema**.
3. Escolha o arquivo, instale e clique em **Ativar**.
4. Para editar, use **Aparência → Editor**.

Requer WordPress 6.6 ou mais recente e PHP 7.4 ou mais recente.

## Estrutura

```
odonto-mare/
├── style.css          cabeçalho do tema
├── theme.json         cores, fontes, espaçamentos
├── functions.php      carrega o CSS extra
├── assets/            logo, ícones e CSS complementar
├── parts/             cabeçalho e rodapé
├── patterns/          seções da página inicial
└── templates/         modelos de página
```

## Autor

Antônio Vinicius Lima Lira — [antonio-vinicius-lima-lira.github.io](https://antonio-vinicius-lima-lira.github.io/)

Licença GPL v2 ou posterior. Nomes, endereços e textos são fictícios.
