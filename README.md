# Lista de exercícios: rotas e controladores

O projeto usa `app/` para as classes da aplicação e `public/` como pasta pública do servidor. Assim, os arquivos de `app/` não ficam disponíveis diretamente pela URL.

## Como executar

No terminal, dentro desta pasta, inicie o servidor PHP:

```sh
php -S localhost:8000 -t public public/router.php
```

Abra estas páginas no navegador:

- `http://localhost:8000/tecnico/index`
- `http://localhost:8000/tecnico/perfil/7`
- `http://localhost:8000/chamado/criar`

O formato com parâmetro também funciona: `http://localhost:8000/?url=tecnico/perfil/7`.

Rotas ou métodos que não existem retornam o status HTTP 404.
