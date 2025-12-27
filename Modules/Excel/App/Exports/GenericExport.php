<?php


namespace Modules\Excel\App\Exports;

use Modules\Excel\App\Contracts\Excelable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GenericExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected Excelable $handler
    )
    {
    }

    public function collection()
    {
        return $this->handler
            ->query()
            ->get()
            ->map(fn($row) => $this->handler->map($row));
    }

    public function headings(): array
    {
        return $this->handler->headers();
    }
}
