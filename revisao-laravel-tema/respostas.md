## Tarefa 01

a) (por que não copiar vendor e .env; o que fazem composer install e key:generate)

O que fazem o composer install e o key:generate?
O vendor tem as bibliotecas baixadas pelo Composer. É enorme e pode ser recriado a partir do composer.json e do composer.lock, então não vai para o Git. O .env guarda a configuração local e dados sensíveis, como a chave da aplicação, e também não deve ser copiado nem publicado. O composer install lê o composer.lock, baixa as versões exatas das dependências para o vendor e gera o autoload. O key:generate cria a APP_KEY no .env, que o Laravel usa para criptografar, por exemplo, cookies e sessão. Sem ela, o Laravel dá erro ao iniciar.

b) Total de rotas: ... 14 rotas
   Closure: ...
- /
- /manutencao
- /simular/{quantidade}
- /sobre
- /status
   Controller: ...
   - /servicos (GET)
- /servicos (POST)
- /servicos/json
- /servicos/novo
- /servicos/{indice}
- Todas atendidas pelo ServicoController.

c) (o que precisei terminar do sábado, ou "nada")
Nada