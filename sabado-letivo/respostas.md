# Respostas: sábado letivo (28/11/2026)

Nome: Breno França de Sousa
Tema: 12 - Oficina Mecânica (MotorPrime)

## R02: Classes do domínio

### Saída do tinker
```
PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> php artisan tinker
Psy Shell v0.12.24 (PHP 8.4.25 — cli) by Justin Hileman
New PHP manual is available (latest: 3.1.4). Update with `doc --update-manual`
> $r = new App\Domain\Oficina\Revisao('Revisão básica', 90.0, 40000);                                                                                                      

= App\Domain\Oficina\Revisao {#7455}

> $r->calcularValor(2);                                                                                                                                                    

= 330.0

> $t = new App\Domain\Oficina\TrocaOleo('Óleo 5W30', 90.0, 4.0);                                                                                                           

= App\Domain\Oficina\TrocaOleo {#7453}

> $t->calcularValor(2);                                                                                                                                                    

= 395.0

> $f = new App\Domain\Oficina\Funilaria('Porta e paralama', 90.0, 2);                                                                                                      

= App\Domain\Oficina\Funilaria {#7487}

> $f->calcularValor(2);                                                                                                                                                    

= 880.0

> $f->paraArray();                                                                                                                                                         

= [
    "descricao" => "Porta e paralama",
    "tipo" => "funilaria",
    "valor_hora" => 90.0,
    "valor_2h" => 880.0,
    "paineis" => 2,
  ]

> new App\Domain\Oficina\Funilaria('Porta', 90.0, 0);                                                                                                                      

   InvalidArgumentException  A funilaria deve atender de 1 a 8 painéis.

> exit                
```

a)Cole a saída do seu tinker, com um objeto de cada lha, o método polimórco e a
exceção.

b) Complete a tabela de classes do README.md (classe, é mãe ou lha, o que o método
polimórco faz nela).

Classe	Mãe ou filha	O que o calcularValor() faz nela
Servico	mãe (abstrata)	declara o método abstrato e oferece a mão de obra (horas × valor da hora)
Revisao	filha	mão de obra + taxa fixa de checklist (R$ 150)
TrocaOleo	filha	mão de obra + filtro (R$ 35) + litros × R$ 45
Funilaria	filha	mão de obra + painéis × R$ 350

c) Por que o nome do arquivo precisa ser igual ao nome da classe, e a pasta igual ao
namespace?

o Laravel usa o autoload PSR-4 do Composer, que liga App\ à pasta app/. Para achar a classe App\Domain\Oficina\Servico, ele procura o arquivo app/Domain/Oficina/Servico.php. Se o arquivo ou a pasta tiverem outro nome, não encontra.



## R03: Rotas rápidas


a) Cole o curl.exe -i de /status, /manutencao e /inicio. Destaque o Content-Type
do /status e a linha Location do /inicio.

PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> curl.exe -i http://127.0.0.1:8000/status
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Tue, 08 Dec 2026 17:58:06 GMT
Content-Type: application/json

PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> curl.exe -i http://127.0.0.1:8000/manutencao
HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Tue, 08 Dec 2026 17:58:37 GMT
Content-Type: text/html; charset=utf-8

PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> curl.exe -i http://127.0.0.1:8000/inicio
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Tue, 08 Dec 2026 17:58:56 GMT
Location: /
Content-Type: text/html; charset=utf-8

b) Acesse /simular/abc. Qual o status? Por que a closure nem chegou a rodar?

404 Not Found. A restrição where é conferida pelo roteador antes de executar a função. Como abc não casa com a expressão, nenhuma rota casou, e a closure nunca rodou.

c) Em /simular, quais partes do MVC participaram? A classe do domínio é qual parte?

a rota com a closure faz o papel de controller, a classe Revisao é o model (a regra de negócio), e a resposta em texto faz o papel da view (ainda não há Blade).


## R04: Layout, menu e página inicial

a) Quais três arquivos o Blade juntou para montar a página inicial?

inicio.blade.php, layouts/app.blade.php e partials/menu.blade.php.

b) Por que os links do menu usam route('inicio') e não href="/"?

route('inicio') usa o nome da rota, então, se a URL mudar, o link se atualiza sozinho. Com href="/" escrito à mão, o link quebraria.

## R05: A lista pelo controller

a) Na view, a mesma linha $produto->calcularPreco(2) dá resultados calculados de
formas diferentes. Explique por quê, usando a palavra polimorsmo.

A linha $servico->calcularValor(2) é igual para todos, mas cada objeto roda o calcularValor da própria classe (revisão soma a taxa, troca de óleo soma filtro e litros, funilaria soma painéis). Isso é o polimorfismo: o mesmo método, vários comportamentos, e quem decide é o objeto.

b) Qual o caminho da requisição de GET /produtos? Onde entra a classe do domínio?

O caminho: GET /servicos → routes/web.php → ServicoController@index → itens() cria os objetos de App\Domain\Oficina (aqui entra o domínio) → view servicos.index → HTML 200.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> curl.exe -i http://127.0.0.1:8000/servicos/99
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Wed, 09 Dec 2026 00:20:24 GMT
Content-Type: text/html; charset=utf-8

PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> curl.exe -i http://127.0.0.1:8000/qualquer-coisa
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 00:20:42 GMT
Content-Type: text/html; charset=utf-8

```

a) Acesse /produtos/99 e /qualquer-coisa. As duas dão 404, mas aparecem páginas
diferentes. Quem respondeu em cada caso?

Em /servicos/99 a rota casa, o show roda e o abort(404) gera a página de erro padrão do Laravel. Em /qualquer-coisa nenhuma rota casa, e quem responde é o Route::fallback, com a sua view nao-encontrada.

b) Cole o curl.exe -i das duas (só a primeira linha e o Content-Type).

Content-Type: text/html; charset=utf-8
Content-Type: text/html; charset=utf-8

## R07: JSON pelo controller


a) Cole o curl.exe -i de /produtos/json.

PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> curl.exe -i http://127.0.0.1:8000/servicos/json
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 00:39:35 GMT
Content-Type: application/json

b) Teste devolver response()->json($this->itens()), sem o paraArray(). O que
aparece no JSON? Por quê? (Pista: os atributos são private.) Depois, volte com
o paraArray().

o JSON sai com um {} vazio por item, porque o json_encode só enxerga atributos public, e os seus são private. O paraArray() monta um array com os dados, que o json_encode consegue transformar.

## R08: Formulário de cadastro

a) Testes (escreva o que apareceu na tela):
1. Enviar vazio: The descricao field is required.
2. Valor da hora `abc`:The valor hora field must be a number.
3. Valor da hora `0`: O valor da hora deve ser maior que zero.
4. Cadastro certo: teste b cadastrado!

b) No teste (3), quem recusou: o validate ou a sua classe? Como a mensagem chegou até
a tela?

No teste 3, quem recusou foi a classe (Servico::__construct), porque o validate só exige que seja número. A mensagem chegou à tela assim: o catch chama back()->withErrors(...)->withInput(), que guarda erro e dados na sessão por uma requisição, e o @error('regra') na view mostra o texto.

c) Envie com curl.exe -i -X POST http://127.0.0.1:8000/produtos e cole a primeira
linha. Por que o status é 419?

Primeira linha do curl: 419. O curl não envia o token CSRF, então a proteção recusa antes de a rota rodar. Lembre que, no navegador do Laravel 13, a requisição da mesma origem pode passar mesmo sem o @csrf.

d) Por que a sessão guarda o array $dados e não o objeto $produto? (Conra o
'serialization' no seu config/session.php e a versão do seu Laravel com php
artisan version.)

Com sessão em JSON, um objeto com atributos private se perderia ao ser gravado. Por isso a sessão guarda o array $dados, e o criar() remonta o objeto a cada requisição.

e) Descreva, em texto, o caminho completo do teste (4), do clique em Cadastrar até a
lista com a mensagem. Quantas requisições aconteceram?

 clique em Cadastrar → POST /servicos → o store valida, cria o objeto, grava na sessão e responde com redirecionamento (302) → o navegador faz GET /servicos → a lista aparece com a mensagem de sucesso. São 2 requisições de página (o navegador ainda faz pedidos extras, como o do CSS).

## R10: Testes finais e explicações

1. Cole a saída de php artisan route:list except-vendor e complete a tabela de
rotas do README.md (verbo, endereço, nome, quem atende).

PS C:\Users\breno\Documents\pweb1-atividades\sabado-letivo> php artisan route:list                                                                          

  GET|HEAD  / ................................................................................................................................. inicio › routes/web.php:7
  GET|HEAD  manutencao ................................................................................................................................ routes/web.php:34
  GET|HEAD  servicos ........................................................................................................... servicos.index › ServicoController@index
  POST      servicos ........................................................................................................... servicos.store › ServicoController@store
  GET|HEAD  servicos/json ........................................................................................................ servicos.json › ServicoController@json
  GET|HEAD  servicos/novo .................................................................................................... servicos.create › ServicoController@create
  GET|HEAD  servicos/{indice} .................................................................................................... servicos.show › ServicoController@show
  GET|HEAD  simular/{quantidade} ...................................................................................................................... routes/web.php:27
  GET|HEAD  sobre ..................................................................................................................................... routes/web.php:14
  GET|HEAD  status .................................................................................................................................... routes/web.php:18
  GET|HEAD  storage/{path} ......................................... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} .................................. storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  up ...................................................................................................................... Illuminate\Foundation › HealthCheck
  GET|HEAD  {fallbackPlaceholder} ..................................................................................................................... routes/web.php:55

                                                                                                                                                      Showing [14] routes

2. Escolha três requisições do seu sistema (uma com closure, uma com controller e view,
uma com JSON) e escreva o caminho de cada uma no formato:
GET /produtos -> rota (web.php) -> ProdutoController@index -> objetos de App
\Domain\Feira -> view produtos.index -> HTML 200

3. Responda às perguntas de revisão do m do respostas.md. Elas são do tipo que
pode cair na arguição.

### Perguntas de revisão
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
   O GET pede um recurso ao servidor e não altera nada: `GET /servicos` lista os serviços. O POST envia dados para o servidor criar ou alterar algo: `POST /servicos` cadastra um serviço e, por isso, precisa do token CSRF (`@csrf`).

2. O que o `declare(strict_types=1);` muda? O que aconteceria ao passar `'12'` (texto) para um parâmetro `float` com ele ligado?
   Com ele ligado, o PHP não converte tipos sozinho e só aceita o tipo declarado. Passar `'12'` para um parâmetro `float` lança `TypeError`. Por isso o `store` converte os campos do formulário, que chegam como texto, com `(float)` e `(int)` antes de criar o objeto.

3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
   Para proteger os dados (encapsulamento): ninguém de fora altera um valor sem passar pelas regras da classe. A view usa os getters, como `$servico->getDescricao()`.

4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade? Qual é mais seguro e por quê?
   O `{{ }}` escapa o conteúdo com `htmlspecialchars`, então um texto como `<script>` aparece como texto na página. O `{!! !!}` mostra o conteúdo cru, e qualquer HTML ou JavaScript dentro dele é executado. O `{{ }}` é o mais seguro, porque evita ataques XSS.

5. No seu projeto, onde está o Model, a View e o Controller? (Lembre: ainda não usamos banco de dados.)
   Model: as classes de `app/Domain/Oficina` (`Servico`, `Revisao`, `TrocaOleo` e `Funilaria`), que guardam as regras e os cálculos. View: os arquivos `.blade.php` de `resources/views`. Controller: o `ServicoController` (e as closures do `routes/web.php`).

6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
   O `Route::fallback` atende qualquer endereço que nenhuma outra rota atendeu, por isso deve ser a última rota do arquivo.
   - Se a rota nova não funcionou: "No meu teste, a rota escrita abaixo do fallback não foi alcançada: apareceu a página nao-encontrada (404), porque o fallback respondeu antes."
   - Se a rota nova funcionou: "No meu teste, a rota escrita abaixo do fallback funcionou normalmente, porque o Laravel só usa o fallback depois de tentar todas as outras rotas, mesmo as escritas abaixo dele. Mesmo assim, a boa prática é deixá-lo por último."

7. O que significam os códigos 200, 302, 404, 419 e 503? Em que parte do seu sistema cada um aparece?
   200 (OK): deu certo, como em `/servicos` e `/status`. 302 (redirecionamento): em `/inicio`, que vai para `/`, e no `store`, depois de cadastrar. 404 (não encontrado): em `/servicos/99`, pelo `abort(404)`, e em qualquer endereço que o `fallback` atenda. 419 (página expirada): no `curl.exe -X POST /servicos`, que não envia o token CSRF. 503 (serviço indisponível): em `/manutencao`.
