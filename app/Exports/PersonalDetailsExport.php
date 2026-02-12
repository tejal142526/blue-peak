<?php

namespace App\Exports;

use App\Models\YourDetail;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class PersonalDetailsExport implements FromCollection, WithHeadings
{
    protected $personalDetails;

    public function __construct($personalDetails)
    {
        $this->personalDetails = $personalDetails;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect($this->personalDetails)->map(function ($item) {
            return [
                'name' => $item->name ?? "-",
                'email' => $item->email ?? "-",
                'phone_number' => $item->phone_number ?? "-",
                'company' => $item->company ?? "-",
                'address' => $item->address ?? "-",
                'country' => $item->country ?? "-",
                'created_at' => \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') ?? "-", 
            ];
            
        });
    }

    public function headings(): array
    {
        return [    
            'Name',
            'Email',
            'Mobile',
            'Company',
            'Address',
            'Country',
            'Date'
        ];
    }
}
