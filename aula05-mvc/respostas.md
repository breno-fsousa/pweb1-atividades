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

