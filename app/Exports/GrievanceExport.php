<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class GrievanceExport implements FromCollection, WithHeadings
{
    protected $grievance;

    public function __construct($grievance)
    {
        $this->grievance = $grievance;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect($this->grievance)->map(function ($item) {
            $attachments = [];

            if (!empty($item->attachments)) {
                $files = explode(',', $item->attachments);
                $attachments = array_map(function ($file) {
                    return asset('storage/assets/grievance/' . trim($file));
                }, $files);
            }
            return [
                'investment_project' => $item->investment_project ?? "-",
                'involved_companies' => $item->involved_companies ?? "-",
                'location' => $item->location ?? "-",
                'affected_people' => $item->affected_people ?? "-",
                'situation_detail' => $item->situation_detail ?? "-",
                'actions' => $item->actions ?? "-",
                'resolve_problem' => $item->resolve_problem ?? "-",
                'attachments' => $attachments ?? "-",
                'Name' => $item->your_details->first()->name ?? "-",
                'Email' => $item->your_details->first()->email ?? "-",
                'phone_number' => $item->your_details->first()->phone_number ?? "-",
                'Company' => $item->your_details->first()->company ?? "-",
                'Address' => $item->your_details->first()->address ?? "-",
                'Country' => $item->your_details->first()->country ?? "-",
                'created_at' => \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') ?? "-",
            ];
            
        });
    }

    public function headings(): array
    {
        return [    
            'Investment Project',
            'Involved Companies',
            'Location',
            'Affected People',
            'Situation Detail',
            'Actions',
            'Resolve Problems',
            'Attachments',
            'Name',
            'Email',
            'Phone Number',
            'Company',
            'Address',
            'Country',
            'Date',
        ];
    }
}
