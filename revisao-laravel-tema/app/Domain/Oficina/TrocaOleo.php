<?php
declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

class TrocaOleo extends Servico
{
    private const PRECO_FILTRO = 35.0;
    private const PRECO_LITRO = 45.0;

    private float $litros;

    public function __construct(string $descricao, float $valorHora, float $litros)
    {
        parent::__construct($descricao, $valorHora);

        if ($litros < 1 || $litros > 10) {
            throw new InvalidArgumentException('A quantidade de óleo deve estar entre 1 e 10 litros.');
        }

        $this->litros = $litros;
    }

    public function getLitros(): float { return $this->litros; }

    public function tipo(): string { return 'troca de óleo'; }

    public function calcularValor(float $horas): float
    {
        return $this->calcularMaoDeObra($horas) + self::PRECO_FILTRO + $this->litros * self::PRECO_LITRO;
    }

    public function paraArray(): array
    {
        return array_merge(parent::paraArray(), ['litros' => $this->litros]);
    }
}