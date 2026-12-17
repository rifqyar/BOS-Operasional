<?php

use Illuminate\Support\Facades\DB;

function checkHoldP2(string $keyword, string $connectionName = 'prod'): bool
{
    $pattern = '%' . $keyword . '%';

    $onHold = DB::connection($connectionName)
        ->table('t_spk as d')
        ->join('t_spk_cont as c', 'c.ID', '=', 'd.ID')
        ->leftJoin('reff_kode_dok_bc as a', 'a.ID', '=', 'd.JNS_DOK')
        ->select('d.ID')
        ->whereExists(function ($query) {
            $query->selectRaw('1')
                ->from('t_atensi_p2')
                ->whereColumn('t_atensi_p2.NO_CONT', 'c.NO_CONT')
                ->whereColumn('t_atensi_p2.NO_SPK', 'd.NO_SPK');
        })
        ->where(function ($query) use ($pattern) {
            $query->where('c.NO_CONT', 'like', $pattern)
                ->orWhere('d.NO_SPK', 'like', $pattern)
                ->orWhere('d.NO_DOK', 'like', $pattern);
        })
        ->where('c.FL_HOLD', 'Y')
        ->where('c.STATUS_CONT', '!=', 900)
        ->first();

    return !empty($onHold);
}
