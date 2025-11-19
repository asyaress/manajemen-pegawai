<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmployeeExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Employee::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Foto',
            'Jenis Kelamin',
            'Nomor Telepon',
            'Dibuat',
        ];
    }

    public function map($employee): array
    {
        return [
            // Here you can map the employee attributes accordingly
            $employee->id, // Assuming 'No' is the 'id' field, you might need to customize this
            $employee->nama,
            $employee->foto,
            $employee->jeniskelamin,
            $employee->notelepon,
            $employee->created_at,
        ];
    }
}
