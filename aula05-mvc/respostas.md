# Respostas: Aula 05 (MotorPrime)

# Atividade 01.


Saídas:
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/sobre
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 22:40:51 GMT


PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/contato
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 22:41:22 GMT


PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> php artisan route:list


  GET|HEAD  / .......................................................................................................................................... routes/web.php:5
  GET|HEAD  contato ................................................................................................................................... routes/web.php:13
  GET|HEAD  sobre ...................................................................................................................................... routes/web.php:9
  GET|HEAD  storage/{path} ......................................... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} .................................. storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  up ...................................................................................................................... Illuminate\Foundation › HealthCheck


                                                                                                                                                       Showing [6] routes


 '''
  Perguntas:                                                                                                                                                
Qual é o Content-Type da rota /sobre ? E da /contato ? Por que são iguais, se uma
devolve texto e a outra uma view?

As duas rotas possuem o mesmo Content-Type:

text/html; charset=utf-8

Isso significa que ambas retornam conteúdo HTML codificado em UTF-8.
Mesmo que a rota /sobre retorne um texto diretamente e a rota /contato retorne uma view (arquivo Blade), o Laravel envia as duas respostas no formato HTML. Por isso, o Content-Type é igual.


Na saída do route:list , o que significa cada coluna?


As colunas significam:
Coluna  | Significado
Method  | Método HTTP aceito pela rota, como GET, POST, PUT ou DELETE.
URI     | Caminho utilizado para acessar a rota.
Name    | Nome atribuído à rota, utilizado para identificá-la no código.
Action  | Arquivo, classe ou método responsável por executar a rota.

## Atividade 02

### curl.exe -i /servicos/7
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 22:59:13 GMT
```

### curl.exe -i /servicos/abc
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/servicos/abc
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 22:59:34 GMT
Content-Type: text/html; charset=utf-8
```

### curl.exe -i /saudacao
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/saudacao
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 22:59:46 GMT
```

### curl.exe -i /saudacao/Ana
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/saudacao/Ana
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 22:59:58 GMT
```

### Respostas
1. Por que /servicos/abc dá 404: ...

O trecho é o ->whereNumber('id'). Ele acrescenta uma restrição à rota: o {id} só casa com dígitos. Com abc, a URL não casa com nenhuma rota, e o Laravel responde 404, "não existe rota para esse caminho". Sem o whereNumber, a URL casaria, o Laravel tentaria passar "abc" para o int $id e daria um erro de tipo (500) em vez de 404. O 404 é mais correto, pois a URL não é válida.

2. O que o ? muda e o que acontece sem o valor padrão: ...

Sem o ?, o parâmetro é obrigatório e /saudacao daria 404. Com o ?, ele passa a ser opcional e a URL /saudacao também casa com a rota. Mas, quando o parâmetro não vem na URL, o Laravel não tem valor para colocar no $nome. Por isso a função precisa de um valor padrão. Sem ele, a função exige um argumento que ninguém forneceu, e a página quebra com erro 500.

## Atividade 03

### curl.exe -i /inicio
```
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 23:14:38 GMT
Location: /
Content-Type: text/html; charset=utf-8
```

### curl.exe -i /qualquer-coisa
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/qualquer-coisa
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 23:15:06 GMT
Content-Type: text/html; charset=utf-8
```

### Mudei /sobre para /quem-somos e cliquei no link
(Fui redirecionado para uma página nova: http://127.0.0.1:8000/quem-somos)

### Respostas
1. Status e cabeçalho do /inicio, e onde vimos na Aula 01: ...

O status é 302 Found e o cabeçalho é Location, que traz a URL de destino. O navegador lê esses dois, faz uma nova requisição para o endereço do Location e mostra o resultado, sem o usuário perceber. Na Aula 01 (HTTP) é o mesmo mecanismo de redirecionamento: a família 3xx de status junto com o cabeçalho Location.

2. Por que o link continuou funcionando: ...

Porque o link usa route('sobre'), que procura a rota pelo nome, e não pelo caminho. O nome não mudou, então o Laravel gerou o link novo (/quem-somos) sozinho. Se o link tivesse a URL escrita à mão (href="/sobre"), ele quebraria. Por isso o guia pede route() em todos os links.

## Atividade 04

### GET /mensagem no navegador
```
Essa página não existe no sistema da MotorPrime.
```
### curl.exe -i -X POST /mensagem
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i -X POST http://127.0.0.1:8000/mensagem
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 23:28:16 GMT
Content-Type: text/html; charset=utf-8
```

### Tabela
| Situação | Status esperado |
|---|---|
| GET em `/sobre` ou `/quem-somos` | `200` |
| GET em `/inicio` | `302` |
| GET em `/servicos/abc` | `404` |
| GET em `/mensagem` | `405` (ou `404`, se a fallback estiver ativa) |
| POST em `/mensagem` pelo curl | `419` |

### Respostas
1. A proteção do 419 e o cookie relacionado: ...

É a proteção CSRF (Cross-Site Request Forgery). Ela impede que um site malicioso faça o navegador do usuário enviar uma requisição de escrita (POST, PUT, DELETE) para o seu sistema usando a sessão dele. Para isso, o Laravel exige que toda requisição desse tipo traga um token que só a sua própria página conhece. O curl não tem o token, então o Laravel recusa com 419 ("Page Expired").

2. Como o formulário passa pela proteção: ...

Com a diretiva @csrf dentro do <form>. Ela coloca no HTML um campo escondido chamado _token, com o token da sessão do usuário. Quando o formulário é enviado, o token viaja junto, o Laravel compara com o da sessão e, se baterem, aceita. Você vai fazer isso na Atividade 09.

## Atividade 05

**O que fiz:** (uma ou duas frases)

### Prints
![Início](prints/a05-inicio.png)
![Sobre](prints/a05-sobre.png)
![Contato](prints/a05-contato.png)

### Código-fonte (Ctrl+U) de uma das páginas
(cole um trecho e comente: tem @extends ou @yield?)

### Erro ao esquecer o @endsection
```
(cole o erro)
```

### Respostas
1. O HTML tem @extends ou @yield? Quem transformou o Blade: ...

Não tem. O navegador só recebe HTML puro, sem nenhuma diretiva. Quem faz a transformação é o próprio Laravel, no servidor: o motor do Blade lê o arquivo .blade.php, converte as diretivas em código PHP comum, executa esse PHP e só então envia o HTML resultante na resposta. Por isso o @yield('conteudo') aparece, no código-fonte do navegador, já substituído pelo conteúdo da seção.

2. Por que o CSS fica em public/css: ...

A pasta public/ é a pasta pública do site, a única que o servidor entrega diretamente ao navegador (é o mesmo papel do -t public do servidor embutido do PHP na Aula 02). O arquivo CSS é pedido pelo navegador por uma URL (/css/estilo.css), então precisa estar ali. A pasta resources/views guarda os modelos do lado do servidor: o navegador não consegue acessá-la por URL, e é bom que seja assim, porque ali há código que só o servidor deve ler.

3. O que acontece sem o @endsection: ...

A seção foi aberta com @section e nunca foi fechada, então o Blade não sabe onde o conteúdo termina.

## Atividade 06


### Respostas
1. Diferença entre {{ }} e {!! !!} e a função da Aula 02: ...

O {{ }} escapa o conteúdo antes de colocá-lo na página: caracteres como < e > viram &lt; e &gt;, então o navegador mostra como texto e não executa. O {!! !!} coloca o conteúdo cru, e qualquer HTML ou JavaScript dentro dele é interpretado e executado. Por baixo, o {{ }} usa o htmlspecialchars, a mesma função da Aula 02 (e que você usou na função e() do trabalho de OO). O {!! !!} só se justifica com conteúdo que você mesmo escreveu e controla, nunca com dado digitado por usuário.

2. Por que @forelse em vez de @foreach com @if: ...

O @forelse junta as duas coisas em uma só estrutura: percorre a lista e, se ela estiver vazia, executa o bloco @empty. Com @foreach, você precisaria de um @if (count($servicos) > 0) por fora para tratar a lista vazia. O código fica mais curto e é mais difícil esquecer o caso vazio.

## Atividade 07


### php artisan route:list
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> php artisan route:list

  GET|HEAD  / .......................................................................................................................... inicio › PaginaController@inicio
  GET|HEAD  contato .................................................................................................................. contato › PaginaController@contato
  ANY       inicio .............................................................................................................. Illuminate\Routing › RedirectController
  POST      mensagem .................................................................................................................................. routes/web.php:23
  GET|HEAD  saudacao/{nome?} .......................................................................................................................... routes/web.php:17
  GET|HEAD  servicos ................................................................................................................. servicos.index › routes/web.php:27
  GET|HEAD  servicos/{id} ............................................................................................................................. routes/web.php:13
  GET|HEAD  sobre ........................................................................................................................ sobre › PaginaController@sobre
  GET|HEAD  storage/{path} ......................................... storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:111
  PUT       storage/{path} .................................. storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:119
  GET|HEAD  up ...................................................................................................................... Illuminate\Foundation › HealthCheck
  GET|HEAD  {fallbackPlaceholder} ..................................................................................................................... routes/web.php:38
```

### Erro com o método 'sobr'
```
Call to undefined method App\Http\Controllers\PaginaController::sobr()
```

### Respostas
1. O que mudou na coluna de ação: ...

Antes, as três rotas apareciam com Closure (a função anônima escrita dentro do web.php). Agora aparecem como App\Http\Controllers\PaginaController@inicio (e @sobre, @contato), ou seja, o nome da classe e o método que será chamado. A lógica saiu do arquivo de rotas, que ficou só com o mapa "URL para método".

2. Namespace do PaginaController e por que bate com a pasta (PSR-4): ...

É App\Http\Controllers, e o arquivo está em app/Http/Controllers/. Isso é o PSR-4, a regra de autoload: o composer.json do Laravel diz que o prefixo App\ corresponde à pasta app/, e o resto do namespace corresponde às subpastas. Assim, quando o código pede App\Http\Controllers\PaginaController, o autoload sabe que deve procurar o arquivo app/Http/Controllers/PaginaController.php, sem nenhum require_once.

3. O que acontece ao errar o nome do método: ...

Ele tenta chamar um método que não existe e lança uma exceção, gerando um erro sem conseguir exibir a página.

## Atividade 08


### curl.exe -i /servicos
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/servicos
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Fri, 04 Dec 2026 00:27:13 GMT
```

### curl.exe -i /servicos/1
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/servicos/1
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Fri, 04 Dec 2026 00:27:49 GMT
```

### curl.exe -i /servicos/99
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> curl.exe -i http://127.0.0.1:8000/servicos/99
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.25
Cache-Control: no-cache, private
date: Fri, 04 Dec 2026 00:28:17 GMT
Content-Type: text/html; charset=utf-8
```


### Respostas
1. Conceito do mesmo método com resultados diferentes: ...

É o polimorfismo (Aula 03). O calcularValor() e o descricaoDetalhada() são chamados do mesmo jeito em todos os itens, mas cada classe filha responde à sua maneira, e quem decide qual versão roda é o próprio objeto. A view não sabe se o item é revisão ou funilaria.

2. O que o abort(404) faz e o status do /servicos/99: ...

Ele interrompe a execução do método e lança uma exceção HTTP de "não encontrado". O Laravel captura essa exceção e a converte em uma resposta com status 404 Not Found, mostrando a página de erro padrão.

3. Caminho da URL até a view: ...

O caminho, para GET /servicos/1: o navegador envia a requisição ao servidor (php artisan serve), que a entrega ao public/index.php (a porta de entrada do Laravel). O Laravel carrega o framework, consulta as rotas do web.php, encontra a que casa com /servicos/{id} e chama ServicoController@show com 1. O controller monta a lista de objetos, escolhe o item e devolve view('servicos.show', ...). O Blade monta o HTML (layout mais a view, chamando os getters do objeto) e o Laravel envia a resposta ao navegador.


## Atividade 09


### a) Campos vazios
![Vazio](prints/a09-vazio.png)

### b) Horas "abc"
![Abc](prints/a09-abc.png)

### c) Envio correto
![Sucesso](prints/a09-sucesso.png)


### Respostas
1. Por que os campos continuam preenchidos e quem faz isso: ...

Quando o $request->validate() encontra um erro, o próprio Laravel interrompe o método, redireciona o usuário de volta para o formulário e guarda na sessão, por uma requisição, os erros e os valores digitados. O old('descricao') na view lê esses valores guardados, e por isso o campo aparece preenchido. O @error mostra a mensagem do campo.

2. Por que o store redireciona: ...

Para evitar o reenvio do formulário. Se o store mostrasse uma página direto, a URL ficaria na resposta de um POST, e o F5 faria o navegador repetir o POST, cadastrando o mesmo serviço de novo (o navegador chega a perguntar se deseja reenviar o formulário). Com o redirect, o navegador termina numa página carregada por GET, e o F5 só recarrega a lista. É o padrão Post/Redirect/Get, e você viu o mesmo no index.php do trabalho de OO, que respondia 303 depois do POST.

3. Os itens continuam depois de fechar o navegador? (o que testei e por quê): ...

fechei o navegador e abri de novo, e depois abri uma janela anônima ou outro navegador.Os itens ficam na sessão do usuário, que é ligada ao cookie de sessão do navegador, tem tempo de vida limitado e não é compartilhada com outros navegadores ou usuários. A sessão não é um armazenamento permanente do sistema.

## Atividade 10


### php artisan route:list --name=ordens
```
PS C:\Users\breno\Documents\pweb1-atividades\aula05-mvc> php artisan route:list --name=ordens

  GET|HEAD        ordens .................................................................................................... ordens.index › OrdemServicoController@index
  POST            ordens .................................................................................................... ordens.store › OrdemServicoController@store
  GET|HEAD        ordens/create ........................................................................................... ordens.create › OrdemServicoController@create
  GET|HEAD        ordens/{orden} .............................................................................................. ordens.show › OrdemServicoController@show
  PUT|PATCH       ordens/{orden} .......................................................................................... ordens.update › OrdemServicoController@update
  DELETE          ordens/{orden} ........................................................................................ ordens.destroy › OrdemServicoController@destroy
  GET|HEAD        ordens/{orden}/edit ......................................................................................... ordens.edit › OrdemServicoController@edit
```

Método do controller	Verbo HTTP	URI	Nome da rota	Para que serve
index	GET|HEAD	ordens	ordens.index	lista todas as ordens de serviço
create	GET|HEAD	ordens/create	ordens.create	mostra o formulário para abrir uma nova ordem
store	POST	ordens	ordens.store	recebe os dados do formulário, valida e grava a ordem
show	GET|HEAD	ordens/{ordem}	ordens.show	mostra os detalhes de uma ordem
edit	GET|HEAD	ordens/{ordem}/edit	ordens.edit	mostra o formulário para editar uma ordem
update	PUT|PATCH	ordens/{ordem}	ordens.update	recebe os dados editados e atualiza a ordem
destroy	DELETE	ordens/{ordem}	ordens.destroy	exclui uma ordem


### Respostas
1. Como o Laravel sabe que é DELETE: ...

Pelo @method('DELETE'), que coloca no formulário um campo escondido _method com o valor DELETE. O formulário é enviado como POST e o Laravel lê esse campo, tratando a requisição como DELETE na hora de escolher a rota. Esse truque se chama method spoofing.

2. Status do curl -X DELETE e por quê: ...

419, porque o curl não enviou o token CSRF, e a proteção (que vimos na Atividade 04) recusa qualquer requisição de escrita sem ele. Isso mostra também que o -X DELETE é um DELETE de verdade, sem o truque do _method, mas continua exigindo o token.

3. Linhas de rota (09 x 10), vantagem e cuidado: ...

Na Atividade 09, eu precisei escrever uma linha para cada ação, como `create`, `store`, `index` e `show`. Já nesta atividade, utilizei apenas uma linha com `Route::resource`, que registrou automaticamente as sete rotas. Achei essa forma mais prática, pois segue o padrão do Laravel, deixando as URLs, os verbos e os nomes organizados, além de reduzir a quantidade de código e a possibilidade de erros. Porém, percebi que ela também registra rotas que ainda não implementei, como `edit` e `update`. Caso eu não precise de todas, posso utilizar `->only([...])` para selecionar apenas as necessárias. Também conferi as rotas utilizando o comando `route:list`.