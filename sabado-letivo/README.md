# Sábado letivo (28/11/2026): do PHP ao Laravel com apoio de LLM

**Aluno(a):** Breno França de Sousa
**Tema:** 12 - Oficina Mecânica (MotorPrime)
**Problema que o sistema resolve:** Controlar as ordens de serviço de uma oficina mecânica, calculando o valor de revisão, troca de óleo e funilaria.
**Versão do Laravel:** 13.45.0 _(confira com `php artisan --version` e ajuste se for diferente)_

## Como rodar

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Classes do domínio (R02)

Pasta: `app/Domain/Oficina`

| Classe | Mãe ou filha | O que o método polimórfico faz nela |
|---|---|---|
| `Servico` | mãe (abstrata) | declara `calcularValor(float $horas)` como abstrato e oferece `calcularMaoDeObra()` (horas × valor da hora) |
| `Revisao` | filha | mão de obra + taxa fixa de checklist (R$ 150) |
| `TrocaOleo` | filha | mão de obra + filtro (R$ 35) + litros × R$ 45 |
| `Funilaria` | filha | mão de obra + painéis × R$ 350 |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET | / | inicio | closure + view inicio |
| GET | /sobre | - | closure (texto) |
| GET | /status | - | closure (array vira JSON) |
| GET | /simular/{quantidade} | - | closure (usa `Revisao`) |
| GET | /manutencao | - | closure (status 503) |
| GET | /inicio | - | redirecionamento 302 para `/` |
| GET | /servicos | servicos.index | `ServicoController@index` |
| GET | /servicos/json | servicos.json | `ServicoController@json` |
| GET | /servicos/novo | servicos.create | `ServicoController@create` |
| POST | /servicos | servicos.store | `ServicoController@store` |
| GET | /servicos/{indice} | servicos.show | `ServicoController@show` |
| qualquer | (fallback) | - | closure + view nao-encontrada (status 404) |
