<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class ContactUsExport implements FromCollection, WithHeadings
{
    protected $contactUs;

    public function __construct($contactUs)
    {
        $this->contactUs = $contactUs;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect($this->contactUs)->map(function ($item) {
            return [
                'name' => $item->name ?? "-",
                'email' => $item->email ?? "-",
                'phone_number' => $item->phone_number ?? "-",
                'query' => $item->query ?? "-",
                'message' => $item->message ?? "-",
                'created_at' => \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') ?? "-",
            ];
        });
    }

    public function headings(): array
    {
        return [    
            'Name',
            'Email',
            'Phone Number',
            'Query',
            'Message',
            'Date',
        ];
    }
}
