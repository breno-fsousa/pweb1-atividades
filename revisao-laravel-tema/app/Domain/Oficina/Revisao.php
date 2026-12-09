<?php
declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

class Revisao extends Servico
{
    private const TAXA_CHECKLIST = 150.0;

    private int $km;

    public function __construct(string $descricao, float $valorHora, int $km)
    {
        parent::__construct($descricao, $valorHora);

        if ($km < 0) {
            throw new InvalidArgumentException('A quilometragem não pode ser negativa.');
        }

        $this->km = $km;
    }

    public function getKm(): int { return $this->km; }

    public function tipo(): string { return 'revisão'; }

    public function calcularValor(float $horas): float
    {
        return $this->calcularMaoDeObra($horas) + self::TAXA_CHECKLIST;
    }

    public function paraArray(): array
    {
        return array_merge(parent::paraArray(), ['km' => $this->km]);
    }
}