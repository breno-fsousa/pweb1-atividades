# Respostas: sábado letivo (28/11/2026)

Nome: Breno França de Sousa
Tema: 12 - Oficina Mecânica (MotorPrime)

> Os textos marcados como **rascunho** são pontos de partida. Reescreva com as suas palavras e confira com o que apareceu no seu terminal. Os blocos `(cole aqui)` precisam da saída real do seu computador.

## R02: Classes do domínio

### Saída do tinker
```
(cole aqui a saída do terminal)
```

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: sim
c) **Rascunho:** O Laravel usa o autoload PSR-4 do Composer, que liga o prefixo `App\` à pasta `app/`. Para carregar `App\Domain\Oficina\Servico`, ele procura o arquivo `app/Domain/Oficina/Servico.php`. Por isso a pasta precisa ser igual ao namespace e o arquivo igual ao nome da classe, inclusive nas maiúsculas. Se não forem, dá o erro `Class "..." not found`.

## R03: Rotas rápidas

### Saídas
```
(cole aqui o curl.exe -i de /status, /manutencao e /inicio)
```

a) Content-Type do /status: _(copie do seu curl; o esperado é `application/json`)_ — Location do /inicio: _(copie do seu curl; o esperado é o endereço da raiz, com status 302)_
b) **Rascunho:** O status é 404. A restrição `->where('quantidade', ...)` é conferida pelo roteador antes de executar a função. Como `abc` não casa com a expressão, nenhuma rota atendeu e a closure nem chegou a rodar.
c) **Rascunho:** A closure faz o papel de controller (recebe a requisição, usa o domínio e devolve a resposta). A classe do domínio (`Revisao`) é o model, onde está a regra de negócio e o cálculo. A resposta em texto faz o papel da view, porque ainda não há Blade nessa rota.

## R04: Layout, menu e página inicial

a) **Rascunho:** Três arquivos: `resources/views/inicio.blade.php`, `resources/views/layouts/app.blade.php` (pelo `@extends`) e `resources/views/partials/menu.blade.php` (pelo `@include`).
b) **Rascunho:** `route('inicio')` usa o nome da rota, então, se a URL mudar, o link se atualiza sozinho. Com `href="/"` escrito à mão, o link quebraria.

## R05: A lista pelo controller

a) **Rascunho:** A linha `$servico->calcularValor(2)` é a mesma para todos os itens, mas cada objeto executa o `calcularValor` da sua própria classe: a revisão soma a taxa de checklist, a troca de óleo soma filtro e litros e a funilaria soma os painéis. Isso é polimorfismo: o mesmo método, vários comportamentos, e quem decide qual roda é o objeto.
b) **Rascunho:** `GET /servicos` → `routes/web.php` → `ServicoController@index` → `itens()` cria os objetos de `App\Domain\Oficina` (aqui entra a classe do domínio) → view `servicos.index` → HTML 200.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
(cole aqui o curl.exe -i de /servicos/99 e /qualquer-coisa: primeira linha e Content-Type)
```

a) **Rascunho:** Em `/servicos/99` a rota casa, o `show` roda e o `abort(404)` gera a página de erro padrão do Laravel. Em `/qualquer-coisa` nenhuma rota casa, e quem responde é o `Route::fallback`, com a view `nao-encontrada` que eu criei.
b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
(cole aqui o curl.exe -i de /servicos/json)
```

a) Saída colada acima.
b) **Rascunho:** Sem o `paraArray()`, cada item sai como `{}` (vazio). O `json_encode` só enxerga atributos `public`, e os atributos das minhas classes são `private`. O `paraArray()` monta um array com os dados, que o `json_encode` consegue transformar.

## R08: Formulário de cadastro

a) Testes (escreva o que apareceu na tela):
1. Enviar vazio: _(o que apareceu; esperado: mensagens de campo obrigatório)_
2. Valor da hora `abc`: _(o que apareceu; esperado: erro dizendo que precisa ser número)_
3. Valor da hora `0`: _(o que apareceu; esperado: mensagem da minha classe no topo do formulário)_
4. Cadastro certo: _(o que apareceu; esperado: volta à lista, com a mensagem de sucesso e o item novo)_

b) **Rascunho:** Quem recusou foi a minha classe (`Servico`), porque o `validate` só exige que o valor seja um número. A mensagem chegou à tela assim: o `catch` chama `back()->withErrors([...])->withInput()`, que guarda o erro e os dados digitados na sessão por uma requisição, e o `@error('regra')` na view mostra o texto.

c)
```
(cole aqui a primeira linha do curl.exe -i -X POST)
```
**Rascunho:** O status é 419 (Page Expired) porque o `curl` não envia o token CSRF. A proteção recusa a requisição de escrita antes de a rota rodar.

d) **Rascunho:** Com a sessão gravada em JSON (confira o `serialization` do `config/session.php` e a versão com `php artisan --version`), um objeto com atributos `private` se perderia. Por isso a sessão guarda o array `$dados`, e o `criar()` remonta o objeto a cada requisição.

e) **Rascunho (confira contando no seu navegador):** Clique em Cadastrar → `POST /servicos` → o `store` valida, cria o objeto, guarda os dados na sessão e responde com redirecionamento 302 → o navegador faz `GET /servicos` → a lista aparece com a mensagem de sucesso. São 2 requisições de página (o navegador ainda faz pedidos extras, como o do CSS).

## R10: Testes finais e explicações

### route:list
```
(cole aqui a saída de php artisan route:list --except-vendor)
```

### Caminho de três requisições
1. Closure: `GET /status` → rota (web.php) → closure → array → JSON 200
2. Controller e view: `GET /servicos` → rota (web.php) → `ServicoController@index` → objetos de `App\Domain\Oficina` → view `servicos.index` → HTML 200
3. JSON: `GET /servicos/json` → rota (web.php) → `ServicoController@json` → objetos de `App\Domain\Oficina` → `paraArray()` → JSON 200

### Perguntas de revisão (rascunhos: reescreva com as suas palavras)
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
   O GET pede um recurso e não altera nada (por exemplo, `GET /servicos` lista os serviços). O POST envia dados para o servidor criar ou alterar algo (por exemplo, `POST /servicos` cadastra um serviço, e por isso precisa do token CSRF).
2. O `declare(strict_types=1);` muda o quê? O que aconteceria ao passar `'12'` (texto) para um parâmetro `float` com ele ligado?
   Com ele ligado, o PHP não converte tipos sozinho. Passar `'12'` para um parâmetro `float` lança `TypeError`. Por isso o `store` converte os campos do formulário (`(float)`, `(int)`) antes de criar o objeto.
3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
   Para proteger os dados (encapsulamento): ninguém de fora altera o valor sem passar pelas regras da classe. A view usa os getters, como `$servico->getDescricao()`.
4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade? Qual é mais seguro e por quê?
   O `{{ }}` escapa o conteúdo com `htmlspecialchars`, então um texto como `<script>` aparece como texto. O `{!! !!}` mostra o conteúdo cru, e qualquer HTML ou JavaScript é executado. O `{{ }}` é o mais seguro, porque evita XSS.
5. No seu projeto, onde está o Model, a View e o Controller? (Lembre: ainda não usamos banco de dados.)
   Model: as classes de `app/Domain/Oficina` (regras e cálculos). View: os arquivos `.blade.php` em `resources/views`. Controller: `ServicoController` (e as closures do `routes/web.php`).
6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
   Pela orientação da atividade, o fallback deve ser a última rota, porque ele atende tudo o que as outras não atenderam; uma rota escrita depois dele pode não funcionar. **Teste no seu projeto** (acrescente uma rota abaixo do fallback e acesse) e escreva o que você observou. Nas versões novas do Laravel o fallback pode ser tratado por último internamente, então só afirme o que o seu teste mostrar.
7. O que significam os códigos 200, 302, 404, 419 e 503? Em que parte do seu sistema cada um aparece?
   200: deu certo (`/servicos`, `/status`). 302: redirecionamento (`/inicio` para `/`, e o `store` depois de cadastrar). 404: não encontrado (`/servicos/99` e o fallback). 419: página expirada, sem token CSRF (`curl -X POST /servicos`). 503: serviço indisponível (`/manutencao`).
