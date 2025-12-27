<?php

namespace Modules\Excel\App\Contracts;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface Excelable
{
    public function query(): Builder;

    public function headers(): array;

    public function map($row): array;

    public function import(Collection $rows): void;
}
