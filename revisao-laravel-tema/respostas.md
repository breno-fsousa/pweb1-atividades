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

## Tarefa 10

a) O que aconteceu com a rota nova antes e depois do route:clear? Por que não usar o
cache durante o desenvolvimento?

Com o cache ligado, a rota nova não existia para o Laravel (404), porque ele lê o arquivo de rotas já compilado. Depois do route:clear, ele volta a ler o web.php e a rota funciona. Em desenvolvimento você muda as rotas toda hora, e o cache faria cada mudança parecer não funcionar, até alguém lembrar de limpar. O cache só vale em produção, onde as rotas não mudam e a velocidade conta.

b) O erro do nome repetido. Sem o cache, o Laravel não avisou: para onde o link do menu
apontava, e por quê? Por que é bom o cache recusar?

Sem o cache, o Laravel não reclama: guarda os nomes em uma lista, e o último que usa o nome vence, então o route('servicos.index') aponta para uma só das duas rotas (escreva a que você viu e por quê, conferindo a ordem do arquivo). O resultado depende da ordem das rotas, o que é fácil de esquecer e faz um link ir para o lugar errado sem aviso. É bom o cache recusar porque o erro aparece na hora e diz qual nome está repetido, em vez de um bug silencioso em produção.

c) Comparando rotas-antes.txt e rotas-depois.txt: quantas rotas havia e quantas
há? Quantas closures sobraram? O que mudou nos endereços, e o que não mudou nos
nomes?

O que mudou nos endereços: o cadastro foi de /servicos/novo para /servicos/create, e surgiram /eco, /admin..., /mecanicos..., /catalogo e o 301. O que não mudou nos nomes: servicos.index, servicos.json, servicos.create, servicos.store e servicos.show continuaram iguais, por isso o menu e os links funcionaram sem alteração.

d) As 12 respostas.


1-O que é uma rota, e por que usar rotas em vez de acessar os arquivos direto? Uma rota liga um verbo e um endereço ao código que responde. Todo acesso entra por um único arquivo (public/index.php), então o código fica fora da pasta pública, os endereços ficam limpos e dá para aplicar proteções (sessão, CSRF) em um lugar só.

2-O que vai no routes/web.php? Por que não há routes/api.php? No web.php vão as rotas de páginas, que passam pelo grupo de middleware web (sessão, cookies, CSRF). O projeto novo não traz o api.php, porque as versões recentes do Laravel só o criam sob pedido. Para criá-lo, use php artisan install:api (confira na documentação da sua versão).

3-{nome} e {nome?}: {nome} é obrigatório; sem ele a rota não casa (404). {nome?} é opcional, e exige um valor padrão no parâmetro da função ou do método.

4-Route::view e Route::redirect; 302 e 301: Route::view entrega uma view sem lógica; Route::redirect manda o navegador para outro endereço. O 302 é temporário, e o 301 é permanente (o endereço mudou de vez).

5-any, match e o 419: any aceita todos os verbos, e match aceita só os que você listar. O POST do curl recebe 419 porque não traz o token CSRF, que o middleware web exige em requisições de escrita.

6-Por que dar nome às rotas? O que o route() faz? O nome desacopla o link do endereço: se a URL mudar, nada quebra. O route() monta o endereço a partir do nome (e dos parâmetros).

7-Por que um controller? Como a rota indica o método? Para separar a rota (o mapa) da lógica (MVC), o que deixa o código organizado e reaproveitável. A rota indica com [ServicoController::class, 'index'], ou, num grupo Route::controller, só com 'index'.

8-Como o parâmetro da URL chega ao controller e à view? O Laravel liga cada {parte} da URL ao parâmetro do método com o mesmo nome. O controller usa o valor e o envia à view em um array ou com compact(), e a view mostra a variável.

9-@extends, @section, @yield e @include: @extends diz qual layout a página usa; @section define o conteúdo de um bloco; @yield marca no layout onde o bloco entra; @include insere outra view (como o menu).

10-O que um grupo economiza? A repetição do controller, do prefixo do endereço e do prefixo do nome (e de middlewares). Route::controller define o controller do grupo, prefix o começo do endereço e name o começo do nome.

11-Route::resource, --resource, only e except: o resource cria as 7 rotas padrão (index, create, store, show, edit, update, destroy); o make:controller --resource cria o controller com os 7 métodos vazios; only escolhe as que ficam, e except as que saem.

12-route:cache e route:clear: o route:cache junta as rotas num arquivo para o Laravel carregá-las mais rápido; o route:clear apaga esse arquivo. Em desenvolvimento não se usa o cache, porque as mudanças nas rotas não valeriam até limpá-lo.


