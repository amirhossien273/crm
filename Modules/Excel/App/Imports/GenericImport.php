<?php


namespace Modules\Excel\App\Imports;

use Modules\Excel\App\Contracts\Excelable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class GenericImport implements ToCollection
{
    public function __construct(
        protected Excelable $handler
    )
    {
    }

    public function collection(Collection $rows)
    {
        // حذف هدر
        $rows->shift();

        $this->handler->import($rows);
    }
}
