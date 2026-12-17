<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class StringStuffingServices
{
    public function getContainer(string $keyword)
    {
        return DB::connection('prod')
            ->table('t_op_stripstuff')
            ->select([
                'NO_CONT',
                'NO_DOK',
                'NO_CONT_LAMA',
                'NO_DOK_LAMA',
                'WK_START_STRIPSTUF',
            ])
            ->where('NO_CONT', 'like', '%' . $keyword . '%')
            ->orderByDesc('ID')
            ->first();
    }
}