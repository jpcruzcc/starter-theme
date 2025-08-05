# Starter Theme V1

Tema WordPress minimalista, com estrutura organizada e recursos essenciais já configurados. Ideal para desenvolvedores que querem começar rápido, sem precisar montar tudo do zero.

##  Funcionalidades prontas

- Estrutura de pastas organizada (`assets/scss`, `assets/js`, `dist`, etc.)
- Compilação SCSS via extensão [Live Sass Compiler](https://marketplace.visualstudio.com/items?itemName=ritwickdey.live-sass)
- Menu responsivo com suporte a submenus e dropdowns
- Swiper.js instalado e pronto para uso em sliders e carrosséis
- Option Page do ACF já configurada (via `acf_add_options_page()`)
- Enfileiramento correto de scripts e estilos no `functions.php`
- Base limpa e leve, sem plugins obrigatórios ou dependências externas

##  Como usar

1. Clone ou copie o tema para a pasta `wp-content/themes/`
2. Ative o tema no painel do WordPress
3. Edite os arquivos SCSS e JS em `assets/`
4. O Live Sass compila automaticamente para `dist/css/`

##  Tecnologias utilizadas

- WordPress (PHP)
- SCSS (via Live Sass Compiler)
- JavaScript Vanilla
- Swiper.js
- ACF (Advanced Custom Fields)

##  Estrutura resumida

starter-theme/
├── assets/
│ ├── js/
│ └── scss/
├── dist/
│ ├── css/
│ └── js/
├── inc/
├── templates/
├── functions.php
├── style.css
├── README.md


##  Requisitos

- WordPress instalado
- Plugin ACF instalado e ativo
- Extensão Live Sass configurada no VS Code (ou compilador SCSS à sua escolha)

##  Configuração do Live Sass no VS Code

Para manter a estrutura organizada e compilar seu SCSS diretamente para a pasta `dist/css`, siga os passos abaixo:

1. No VS Code, abra a paleta de comandos (`Ctrl+Shift+P` ou `Cmd+Shift+P` no Mac)
2. Busque por **Preferences: Open Settings (JSON)**
3. Adicione o seguinte trecho ao seu `settings.json`:

```json
"liveSassCompile.settings.formats": [
  {
    "format": "expanded",
    "extensionName": ".css",
    "savePath": "/dist/css"
  }
],
"liveSassCompile.settings.includeItems": [
  "**/assets/scss/main.scss"
],
"liveSassCompile.settings.excludeList": [
  "**/node_modules/**"
]


##  Licença

MIT — sinta-se à vontade para usar, adaptar e compartilhar.

