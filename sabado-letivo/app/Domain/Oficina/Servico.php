<?php
declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

abstract class Servico
{
    private string $descricao;
    private float $valorHora;

    public function __construct(string $descricao, float $valorHora)
    {
        $descricao = trim($descricao);

        if (mb_strlen($descricao) < 3) {
            throw new InvalidArgumentException('A descrição deve ter pelo menos 3 caracteres.');
        }
        if ($valorHora <= 0) {
            throw new InvalidArgumentException('O valor da hora deve ser maior que zero.');
        }

        $this->descricao = $descricao;
        $this->valorHora = $valorHora;
    }

    public function getDescricao(): string { return $this->descricao; }
    public function getValorHora(): float { return $this->valorHora; }

    abstract public function tipo(): string;

    /** Método polimórfico: cada filha soma o seu adicional à mão de obra. */
    abstract public function calcularValor(float $horas): float;

    /** Parte comum a todas as filhas: horas x valor da hora. */
    protected function calcularMaoDeObra(float $horas): float
    {
        if ($horas <= 0) {
            throw new InvalidArgumentException('As horas devem ser maiores que zero.');
        }

        return $this->valorHora * $horas;
    }

    public function paraArray(): array
    {
        return [
            'descricao' => $this->descricao,
            'tipo' => $this->tipo(),
            'valor_hora' => $this->valorHora,
            'valor_2h' => $this->calcularValor(2),
        ];
    }
}