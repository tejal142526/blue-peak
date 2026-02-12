<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class internalGrievanceExport implements FromCollection, WithHeadings
{
    protected $internalGrievance;

    public function __construct($internalGrievance)
    {
        $this->internalGrievance = $internalGrievance;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect($this->internalGrievance)->map(function ($item) {
            return [
                'situation_detail' => $item->situation_detail ?? "-",
                'created_at' => \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') ?? "-",
            ];
        });
    }

    public function headings(): array
    {
        return [    
            'Grievance',
            'Date',
        ];
    }
}
