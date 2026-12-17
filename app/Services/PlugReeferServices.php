<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PlugReeferServices
{
    private string $connection = 'prod';

    protected function db()
    {
        return DB::connection($this->connection);
    }

    /**
     * Mencari container yang memenuhi syarat Plug Reefer.
     *
     * Mengacu pada legacy:
     * M_operation->searchreefer($keyword)
     */
    public function searchReefer(string $keyword): array
    {
        $pattern = '%' . strtoupper(trim($keyword)) . '%';

        $rows = $this->db()
            ->table('t_spk as A')
            ->join('t_spk_cont as B', 'A.ID', '=', 'B.ID')
            ->join('t_request as C', function ($join) {
                $join->on('A.NO_DOK', '=', 'C.NO_DOK')
                     ->on('A.TGL_DOK', '=', 'C.TGL_DOK');
            })
            ->join('t_request_cont as D', function ($join) {
                $join->on('C.ID', '=', 'D.ID')
                     ->on('B.NO_CONT', '=', 'D.NO_CONT');
            })
            ->select([
                'B.NO_CONT',
                'D.TEMP_CUST as SUHU_CUST',
                'D.TEMP_TERMINAL as SUHU_TERMINAL',
            ])
            ->whereNotNull('D.TEMP_CUST')
            ->whereRaw('UPPER(B.NO_CONT) LIKE ?', [$pattern])
            ->where('B.STATUS_CONT', '<>', '900')
            ->orderByDesc('A.ID')
            ->orderByDesc('C.ID')
            ->get()
            ->all();

        $normalized = $this->normalizeRows($rows);

        return collect($normalized)
            ->unique(fn ($row) => strtoupper(trim((string) ($row->NO_CONT ?? ''))))
            ->sortBy('NO_CONT')
            ->values()
            ->all();
    }

    /**
     * Memeriksa aktivitas Plug yang belum Unplug.
     *
     * Mengacu pada legacy:
     * M_operation->checked($check)
     */
    public function checked(string $noCont): array
    {
        $rows = $this->db()
            ->table('t_op_reefer')
            ->where('NO_CONT', $noCont)
            ->whereNotNull('WAKTU')
            ->where('FL_UNPLUG', 'N')
            ->orderByDesc('ID')
            ->limit(1)
            ->get()
            ->all();

        return $this->normalizeRows($rows);
    }

    /**
     * Mengambil temperatur monitor terakhir.
     *
     * Mengacu pada legacy:
     * M_operation->temp_akhir($check)
     */
    public function tempAkhir(string $noCont, ?int $activePlugId = null): array
    {
        if ($activePlugId === null) {
            return [];
        }

        $rows = $this->db()
            ->table('t_op_reefer')
            ->where('NO_CONT', $noCont)
            ->whereNotNull('TEMPERATURE_MONITOR')
            ->where('FL_MONITOR', 'Y')
            ->where('ID', '>=', $activePlugId)
            ->orderByDesc('ID')
            ->limit(1)
            ->get()
            ->all();

        return $this->normalizeRows($rows);
    }

    /**
     * Mengambil data SPK dan container terbaru.
     *
     * Mengacu pada query $SQL_SPK_CONT
     * di legacy set_plug().
     */
    public function getSpkContainer(string $noCont, ?string $noSpk = null): ?object
    {
        $row = $this->db()
            ->table('t_spk_cont as A')
            ->join('t_spk as B', 'A.ID', '=', 'B.ID')
            ->join('t_request as C', function ($join) {
                $join->on('B.NO_DOK', '=', 'C.NO_DOK')
                     ->on('B.TGL_DOK', '=', 'C.TGL_DOK');
            })
            ->join('t_request_cont as D', function ($join) {
                $join->on('C.ID', '=', 'D.ID')
                     ->on('A.NO_CONT', '=', 'D.NO_CONT');
            })
            ->select([
                'A.NO_CONT',
                'A.STATUS_CONT',
                'A.ID as ID_SPK_CONT',
                'B.NO_SPK',
                'B.NO_DOK',
                'B.TGL_DOK',
            ])
            ->where('A.NO_CONT', $noCont)
            ->where('A.STATUS_CONT', '<>', '900')
            ->whereNotNull('D.TEMP_CUST')
            ->when(
                $noSpk !== null && trim($noSpk) !== '',
                fn ($q) => $q->where('B.NO_SPK', trim($noSpk))
            )
            ->orderByDesc('A.ID')
            ->first();

        return $this->normalizeRow($row);
    }

    /**
     * Menentukan kondisi container.
     *
     * 1 = Belum Plug
     * 2 = Sedang Plug
     * 0 = Kondisi lainnya
     */
    public function determineCondition(string $noCont, ?array $checked = null): int
    {
        $checked ??= $this->checked($noCont);

        if (empty($checked)) {
            return 1;
        }

        $activePlug = $checked[0];

        if (
            !empty($activePlug->WAKTU)
            && ($activePlug->FL_PLUG ?? null) === 'Y'
            && ($activePlug->FL_UNPLUG ?? null) === 'N'
        ) {
            return 2;
        }

        return 0;
    }

    private function normalizeRows(array $rows): array
    {
        return array_map(
            fn ($row) => $this->normalizeRow($row),
            $rows
        );
    }

    private function normalizeRow(?object $row): ?object
    {
        if ($row === null) {
            return null;
        }

        $normalized = new \stdClass;
        foreach ((array) $row as $column => $value) {
            $normalized->{strtoupper($column)} = $value;
        }

        return $normalized;
    }
}
