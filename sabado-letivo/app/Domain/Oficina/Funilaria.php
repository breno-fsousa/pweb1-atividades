<?php
declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

class Funilaria extends Servico
{
    private const MATERIAL_PAINEL = 350.0;

    private int $paineis;

    public function __construct(string $descricao, float $valorHora, int $paineis)
    {
        parent::__construct($descricao, $valorHora);

        if ($paineis < 1 || $paineis > 8) {
            throw new InvalidArgumentException('A funilaria deve atender de 1 a 8 painéis.');
        }

        $this->paineis = $paineis;
    }

    public function getPaineis(): int { return $this->paineis; }

    public function tipo(): string { return 'funilaria'; }

    public function calcularValor(float $horas): float
    {
        return $this->calcularMaoDeObra($horas) + $this->paineis * self::MATERIAL_PAINEL;
    }

    public function paraArray(): array
    {
        return array_merge(parent::paraArray(), ['paineis' => $this->paineis]);
    }
}