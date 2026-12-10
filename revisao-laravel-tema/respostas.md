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

## Tarefa 02

a) As quatro saídas:

### --method=POST
```
PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> php artisan route:list --except-vendor --method=POST

  POST       servicos .......................................................................................................... servicos.store › ServicoController@store

                                                                                                                                                       Showing [1] routes
```

### --name=servicos
```
PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> php artisan route:list --except-vendor --name=servicos

  GET|HEAD   servicos .......................................................................................................... servicos.index › ServicoController@index
  POST       servicos .......................................................................................................... servicos.store › ServicoController@store
  GET|HEAD   servicos/json ....................................................................................................... servicos.json › ServicoController@json
  GET|HEAD   servicos/novo ................................................................................................... servicos.create › ServicoController@create
  GET|HEAD   servicos/{indice} ................................................................................................... servicos.show › ServicoController@show

                                                                                                                                                       Showing [5] routes
```

### --path=servicos
```
PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> php artisan route:list --except-vendor --path=servicos

  GET|HEAD   servicos .......................................................................................................... servicos.index › ServicoController@index
  POST       servicos .......................................................................................................... servicos.store › ServicoController@store
  GET|HEAD   servicos/json ....................................................................................................... servicos.json › ServicoController@json
  GET|HEAD   servicos/novo ................................................................................................... servicos.create › ServicoController@create
  GET|HEAD   servicos/{indice} ................................................................................................... servicos.show › ServicoController@show

                                                                                                                                                       Showing [5] routes
```

### -v
```
PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> php artisan route:list --except-vendor -v

  GET|HEAD   / ................................................................................................................................ inicio › routes/web.php:7
             ⇂ web
  GET|HEAD   manutencao ............................................................................................................................... routes/web.php:34
             ⇂ web
  GET|HEAD   servicos .......................................................................................................... servicos.index › ServicoController@index
             ⇂ web
  POST       servicos .......................................................................................................... servicos.store › ServicoController@store
             ⇂ web
  GET|HEAD   servicos/json ....................................................................................................... servicos.json › ServicoController@json
             ⇂ web
  GET|HEAD   servicos/novo ................................................................................................... servicos.create › ServicoController@create
             ⇂ web
  GET|HEAD   servicos/{indice} ................................................................................................... servicos.show › ServicoController@show
             ⇂ web
  GET|HEAD   simular/{quantidade} ..................................................................................................................... routes/web.php:27
             ⇂ web
  GET|HEAD   sobre .................................................................................................................................... routes/web.php:14
             ⇂ web
  GET|HEAD   status ................................................................................................................................... routes/web.php:18
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} .................................................................................................................... routes/web.php:55
             ⇂ web

                                                                                                                                                      Showing [11] routes
```

b) Diferença entre --name e --path (com exemplo da minha saída):
(responda aqui, colando a saída de --name=inicio e --path=inicio)

O --name filtra pelo nome da rota (o que você escreveu em ->name(...)). O --path filtra pelo endereço (a URI). No filtro servicos os dois deram o mesmo resultado, porque o nome e o endereço têm a mesma palavra.

c) Middleware no -v e três coisas que dependem dele:
(responda aqui)

Aparece o middleware web, o grupo que o Laravel aplica a todas as rotas do routes/web.php. Dentro dele estão a sessão, a proteção CSRF e a criptografia dos cookies. Três coisas do sábado que dependem deles:

A sessão do cadastro (R08): o session()->push('servicos', ...) guardava os serviços entre as requisições. Depende do middleware de sessão.
O @csrf e o erro 419: o formulário e o curl -X POST passam pela proteção CSRF, que é um middleware do grupo.
As mensagens de validação (@error, old() e back()->withErrors(...)): os erros e os dados digitados viajam pela sessão e são compartilhados com a view por um middleware do grupo. Os cookies laravel-session e XSRF-TOKEN no curl.exe -i também dele.

## Tarefa 03

a) curl.exe -I /catalogo e /inicio:
HTTP/1.1 301 Moved Permanently
HTTP/1.1 404 Not Found

Location: /servicos
```
O 302 (Found) é um redirecionamento temporário: o endereço antigo continua valendo, e o navegador não deve substituí-lo. O 301 (Moved Permanently) é permanente: avisa que o recurso mudou de endereço definitivamente, para os navegadores e para os buscadores atualizarem favoritos e índices. O /catalogo é um endereço antigo que foi substituído de vez por /servicos, então o 301 é o certo. O /inicio do sábado era só um atalho para a raiz, e o 302 serve.

b) curl.exe -i /manutencao:

```
PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> curl.exe -i http://127.0.0.1:8000/manutencao
HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Thu, 10 Dec 2026 01:27:33 GMT
Content-Type: text/html; charset=utf-8
```
O status continua 503 e o Content-Type continua text/html. O que mudou é o conteúdo: antes era uma frase solta, devolvida por uma closure, e agora é uma página completa com layout e menu, sem closure. O status passou a ser o 4º argumento do Route::view. No route:list, a coluna de ação deixa de mostrar Closure e passa a mostrar a classe interna do Laravel que entrega views (provavelmente Illuminate\Routing\ViewController.


c) O Route::view serve para páginas que só mostram uma view, com dados fixos e sem lógica, como Sobre e Manutenção. É preciso um controller quando a página precisa de lógica: montar objetos, ler a sessão, validar um formulário, consultar dados ou escolher entre respostas diferentes (como o ServicoController).

##Tarefa 04

a)

Comando	            Status esperado
-X DELETE /contato	405 Method Not Allowed
-X POST /contato	419 (sem o token CSRF)
/eco?x=1	200, com JSON parecido com {"verbo":"GET","dados":{"x":"1"}}
-X PUT /eco	419


b) (por que o PUT não chegou à closure)
```
Porque ele passou pelo roteamento, mas foi barrado antes de chegar à closure. A rota /eco casa com o PUT, e o Laravel então executa os middlewares do grupo web, entre eles a proteção CSRF, que recusa qualquer requisição de escrita (POST, PUT, PATCH e DELETE) sem um token válido. O curl não envia o token, então a resposta é 419, e a closure nunca roda. Já o GET passou porque a proteção só vale para verbos que alteram dados.
```
c) (por que o DELETE e o POST deram códigos diferentes)

No /contato, a rota só aceita GET e POST. O DELETE não casa com nenhuma rota que aceite esse verbo, e o Laravel responde 405 (Method Not Allowed) já no roteamento, sem executar nenhum middleware. O POST casa com a rota, então o Laravel executa os middlewares e a proteção CSRF o recusa com 419, porque o curl não manda o token. Os dois são erros diferentes: o 405 é "esse verbo não existe nesse endereço" e o 419 é "o verbo existe, mas a requisição não tem o token".

## Tarefa 05

a) Resultados:
```
PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> curl.exe -i http://127.0.0.1:8000/servicos/0/simular
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 10 Dec 2026 18:24:36 GMT

PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> curl.exe -i http://127.0.0.1:8000/servicos/0/simular/2.5
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 10 Dec 2026 18:24:43 GMT

PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> curl.exe -i "http://127.0.0.1:8000/servicos/0/simular/2.5?formato=json"
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Thu, 10 Dec 2026 18:24:50 GMT
Content-Type: application/json
{"servico":"Revis\u00e3o b\u00e1sica","horas":2.5,"total":375}

PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> curl.exe -i http://127.0.0.1:8000/servicos/99/simular/2
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Thu, 10 Dec 2026 18:24:57 GMT
Content-Type: text/html; charset=utf-8
```

b) (como cada pedaço da URL chegou a cada parâmetro, e de onde vem o Request)

Em /servicos/0/simular/2.5, o Laravel casa a URL com o modelo /servicos/{indice}/simular/{horas?} e liga cada pedaço ao parâmetro do método pelo nome: o 0 vai para $indice (convertido para int) e o 2.5 vai para $horas (convertido para float). Se o {horas?} não vier na URL, vale o valor padrão = 1. O ?formato=json não faz parte do caminho, é a query string, e é lida com $request->query('formato'). O Request não está na URL: o Laravel o entrega sozinho. O contêiner de serviços vê o tipo Request no método e injeta o objeto da requisição atual (injeção de dependência). Por isso a posição dele não importa: os parâmetros da rota são ligados pelo nome.

c) Erro sem o `= 1`:

A rota tem {horas?}, que é opcional, então a URL /servicos/0/simular casa com ela, mas o método exige um valor para $horas. O Laravel não tem de onde tirar esse valor, e a chamada falha. O = 1 resolve, porque dá ao método um valor para usar quando a URL não traz as horas. A regra é a mesma da /saudacao/{nome?} da Aula 05.

##Tarefa 06

a) A saída de php artisan route:list --path=admin.

PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> php artisan route:list --except-vendor --path=admin


  GET|HEAD   admin ................................................................................................................ admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda .................................................................................................................................... admin.ajuda
  POST       admin/limpar ......................................................................................................... admin.limpar › AdminController@limpar

                                                                                                                                                       Showing [3] routes

b) Cadastre dois itens, abra o painel, limpe e abra a lista de novo. O que aconteceu em
cada passo?

No passo 1 a lista passa a ter cinco serviços (três fixos mais os dois). No passo 2 o painel mostra o total de cadastrados e quantos de cada tipo. No passo 3, a sessão é apagada e o painel mostra zero com a mensagem de sucesso. No passo 4, a lista volta a ter só os três fixos, porque o limpar() apaga só os dados da sessão, e não os serviços criados no código.

c) Tire o ponto de name('admin.') e rode o route:list de novo. O que mudou? O que
quebrou no menu? Devolva o ponto.

Sem o ponto, o prefixo de nome é só admin, grudado no nome de cada rota, e os nomes viram adminpainel, adminlimpar e adminajuda. No route:list isso aparece na coluna de nome. O menu usa route('admin.painel'), que deixou de existir, e o Laravel lança Route [admin.painel] not defined em todas as páginas, porque o menu faz parte do layout. Isso mostra que o ponto faz parte do prefixo: o nome final é o prefixo mais o nome da rota, juntos.

## Tarefa 08

a) php artisan route:list --name=produtos. Sem o ->parameters, qual seria o nome
do parâmetro? Teste e diga.

O Route::resource deduz o nome do parâmetro singularizando o nome do recurso, usando regras do inglês. De servicos ele tira o s e gera {servico}. O método do controller espera $indice, e o Laravel liga os parâmetros da rota aos do método pelo nome; sem a correspondência, ele não sabe o que passar para $indice e dá erro. O ->parameters(['servicos' => 'indice']) corrige isso.

b) O link Cadastrar do menu continuou funcionando, mesmo com o endereço novo. Por
quê? E o curl.exe -I de /produtos/novo?

Porque o link do menu usa route('servicos.create'), ou seja, o nome da rota. O nome continuou o mesmo, e o Laravel gerou o endereço novo (/servicos/create) sozinho. Se o link tivesse /servicos/novo escrito à mão, ele dependeria do redirecionamento. O curl.exe -I de /servicos/novo devolve 301 com Location para /servicos/create, para quem ainda usa o endereço antigo (favoritos, links salvos).

c) O que apareceu em /produtos/abc antes e depois do Route::pattern? Por que o
problema apareceu agora, e não no sábado?

Antes, a URL casava com o show, o Laravel passava "abc" para o int $indice e o PHP lançava um TypeError (erro 500). Depois, o Route::pattern('indice', '[0-9]+') faz o parâmetro aceitar só dígitos, então /servicos/abc não casa com nenhuma rota e cai no fallback (404). O problema apareceu agora porque, no sábado e na Tarefa 06, o show tinha o ->whereNumber('indice'), e o resource não traz restrição nenhuma. Ao trocar a rota escrita à mão pelo resource, a restrição se perdeu. O Route::pattern devolve a restrição para todas as rotas com {indice}, de uma vez só.

d) Antes do Route::pattern, por que o redirecionamento de /produtos/novo precisava
car acima do resource? E depois do Route::pattern, ainda precisa? Teste mudando
a linha de lugar.

Antes do Route::pattern, /servicos/novo casava com /servicos/{indice} do resource, com indice = "novo". Como o Laravel usa a primeira rota que casa, o redirecionamento precisava vir antes. Depois do Route::pattern, novo não tem dígitos, então não casa com o show, e a posição do redirecionamento deixa de importar (desde que fique acima do fallback).

## Tarefa 09

a) php artisan route:list --name=NOME-DA-ENTIDADE.

PS C:\Users\breno\Documents\pweb1-atividades\revisao-laravel-tema> php artisan route:list --except-vendor --name=mecanicos


  GET|HEAD       mecanicos ................................................................................................... mecanicos.index › MecanicoController@index
  GET|HEAD       mecanicos/{indice} ............................................................................................ mecanicos.show › MecanicoController@show

                                                                                                                                                       Showing [2] routes

b) Aqui você usou except; na Tarefa 08, only. Reescreva cada um com o outro método.
Quando cada um ca mais curto?

Aqui, com only: ->only(['index', 'show']).
Na Tarefa 08, com except: ->except(['edit', 'update', 'destroy']).

O only fica mais curto quando você quer poucas rotas das 7 (aqui, 2). O except fica mais curto quando você quer quase todas e só descarta algumas (na Tarefa 08, o resource ficava com 4 e descartava 3). O only também é mais claro quando a lista é curta, porque diz exatamente o que existe.

c) Acesse /barracas/create: qual rota atendeu? (Veja o route:list.) Na Aula 05 (A10),
o resource tinha as 7 rotas. Por que não deixar as 7 aqui, com os métodos vazios?

404 pelo fallback, porque nenhuma rota create existe. Quanto às 7 rotas com métodos vazios: um método vazio devolve null, e o Laravel responde com uma página em branco com status 200, como se a ação tivesse funcionado. O sistema passaria a ter endereços que parecem existir, mas não fazem nada. O route:list mostraria funcionalidades que não existem, e fica mais difícil de manter. Declarar só as rotas que existem (index e show) deixa o mapa honesto, e o resto cai corretamente no 404.
