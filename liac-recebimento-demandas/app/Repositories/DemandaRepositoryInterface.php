<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Demanda;

interface DemandaRepositoryInterface
{
    public function salvar(Demanda $demanda): void;
}
