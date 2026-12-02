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


