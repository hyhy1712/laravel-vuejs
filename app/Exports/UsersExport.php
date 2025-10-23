<?php

namespace App\Exports;

use App\Repositories\System\UserRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, ShouldQueue
{
    use Exportable;

    public function __construct(public $params)
    {

    }

    public function query()
    {
        return app(UserRepository::class)->list($this->params, getBuilder: true);
    }

    public function headings(): array
    {
        return ['Name', 'Username', 'CreateAt'];
    }

    public function map($user): array
    {
        return [
            $user->name,
            $user->username,
            $user->created_at
        ];
    }
}
