# Academia VORTEX

## Qual pasta usar

Use `academia/` como o projeto principal. Ela contem a versao completa em Laravel e deve ser acessada em `http://localhost:8000` quando o ambiente estiver em execucao.

Ela inclui:

- site institucional responsivo;
- agendamento de aula experimental com validacao;
- calculadora de IMC em `/imc`;
- APIs de modalidades, planos e horarios.

Os arquivos `index.html`, `style.css` e `script.js` na raiz sao a referencia estatica visual. Eles podem ser abertos sem servidor, mas nao possuem o backend de agendamento, as APIs nem a calculadora de IMC.

A pasta `src/` contem exercicios PHP antigos e nao faz parte do site VORTEX.

## Testes locais

Na pasta `academia/`:

```powershell
php artisan test
php artisan serve
```

Para a versao com Docker, inicie o Docker Desktop e execute `docker compose up -d` na raiz do projeto.
