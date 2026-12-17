<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PickupServices
{
    public function getTrucks()
    {
        return DB::connection('prod')
            ->table('reff_truck')
            ->select([
                'NO_TRUCK as no_truck',
                'NO_PLAT as no_plat',
                'NM_PEMILIK as nm_pemilik',
            ])
            ->get()
            ->all();
    }

    public function getDetailCont(string $noContainer, ?string $noTruck = null, ?string $noSpk = null)
    {
        $spkCondition = $noSpk ? "AND A.NO_SPK = ?" : "";
        $bindings = [$noTruck, $noTruck, $noContainer];

        if ($noSpk) {
            $bindings[] = $noSpk;
        }

        $data = DB::connection('prod')->selectOne(
            "SELECT
                A.ID,
                A.NO_DOK,
                A.JNS_DOK,
                A.NO_SPK,
                A.TGL_DOK,
                A.NO_CONT,
                ? as ID_FLAT,
                B.TAR,
                B.TIPE_CONT,
                B.KD_CONT_JENIS,
                B.VESSEL,
                B.VOY_IN,
                B.ISO_CODE,
                C.NO_PLAT,
                C.BERAT_TRUCK,
                B.BRUTO,
                B.FL_DG,
                B.FL_OOG,
                A.STATUS_CONT
            from ( select a.ID, a.NO_DOK, a.JNS_DOK, a.TGL_DOK, a.NO_SPK, b.NO_CONT, b.ID_FLAT, b.ISO_CODE, b.STATUS_CONT from t_spk a join t_spk_cont b on a.ID = b.ID ) A
            join (
                select
                    c.NO_DOK,
                    c.TGL_DOK,
                    d.NO_CONT,
                    d.TAR,
                    d.TIPE_CONT,
                    d.KD_CONT_JENIS,
                    d.VESSEL,
                    d.VOY_IN,
                    d.ISO_CODE,
                    d.BRUTO,
                    d.FL_DG,
                    d.FL_OOG
                from
                    t_request c
                join t_request_cont d on
                    c.ID = d.ID) B on
                A.no_dok = B.no_dok
                and A.NO_CONT = B.NO_CONT
            left join reff_truck C on
                ? = C.NO_TRUCK
            where
                A.NO_CONT = ?
                $spkCondition
            order by
                A.TGL_DOK desc",
            $bindings
        );

        if ($data === null) {
            return null;
        }

        $normalizedData = new \stdClass();
        foreach ((array) $data as $column => $value) {
            $normalizedData->{strtoupper($column)} = $value;
        }

        return $normalizedData;
    }
}
