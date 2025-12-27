<?php


namespace Modules\Excel\App\Services;

use Maatwebsite\Excel\Facades\Excel;
use Modules\Excel\App\Contracts\Excelable;
use Modules\Excel\App\Exports\GenericExport;
use Modules\Excel\App\Imports\GenericImport;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExcelService
{
    public function export(Excelable $handler, string $fileName)
    {
        return Excel::download(
            new GenericExport($handler),
            $fileName
        );
    }

    public function import(Excelable $handler, string $filePath): void
    {
        Excel::import(
            new GenericImport($handler),
            $filePath
        );
    }


    public function exportChunked(Excelable $handler, string $fileName, int $chunkSize = 200)
    {
        $rows = [];

        $handler->processInChunks($chunkSize, function($transaction) use (&$rows, $handler) {
            $rows[] = $handler->map($transaction);
        });

        $export = new class($rows, $handler->headers()) implements FromArray, WithHeadings {
            private array $rows;
            private array $headings;

            public function __construct(array $rows, array $headings)
            {
                $this->rows = $rows;
                $this->headings = $headings;
            }

            public function array(): array
            {
                return $this->rows;
            }

            public function headings(): array
            {
                return $this->headings;
            }
        };

        return Excel::download($export, $fileName);
    }

}
