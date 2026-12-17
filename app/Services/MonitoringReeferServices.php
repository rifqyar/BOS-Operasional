<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Throwable;

class MonitoringReeferServices
{
    private string $connection = 'prod';

    protected function db()
    {
        return DB::connection($this->connection);
    }

    /**
     * Mencari daftar reefer yang pernah di-Plugin, seperti
     * searchmonitorreefer() pada legacy.
     */
    public function searchReefer(string $keyword): array
    {
        $pattern = '%' . strtoupper(trim($keyword)) . '%';

        $latestIds = $this->db()
            ->table('t_op_reefer')
            ->selectRaw('MAX(ID) as max_id')
            ->whereNotNull('WAKTU')
            ->whereNull('WAKTU_END')
            ->whereRaw('UPPER(NO_CONT) LIKE ?', [$pattern])
            ->groupBy('NO_CONT');

        $rows = $this->db()
            ->table('t_op_reefer as R')
            ->joinSub($latestIds, 'L', 'R.ID', '=', 'L.max_id')
            ->select([
                'R.ID',
                'R.NO_CONT',
                'R.WAKTU',
                'R.NO_SPK',
                'R.TEMPERATURE_MONITOR',
            ])
            ->orderByDesc('R.ID')
            ->get()
            ->all();

        return $this->normalizeRows($rows);
    }

    /**
     * Mengambil data container yang masih plugin.
     * Mengikuti serchmonitor() pada legacy.
     */
    public function getMonitoring(string $keyword)
    {
        $row = $this->db()
            ->table('t_op_reefer')
            ->where('NO_CONT', strtoupper(trim($keyword)))
            ->whereNotNull('WAKTU')
            ->whereNull('WAKTU_END')
            ->orderByDesc('ID')
            ->first();

        return $this->normalizeRow($row);
    }

    /**
     * Mengambil temperatur monitoring sebelumnya.
     */
    public function getLastTemperature(string $keyword, ?int $activePlugId = null): ?object
    {
        if ($activePlugId === null) {
            return null;
        }

        $row = $this->db()
            ->table('t_op_reefer')
            ->select('TEMPERATURE_MONITOR', 'ID')
            ->whereNotNull('TEMPERATURE_MONITOR')
            ->where('NO_CONT', strtoupper(trim($keyword)))
            ->whereNull('WAKTU_END')
            ->where('FL_MONITOR', 'Y')
            ->where('ID', '>=', $activePlugId)
            ->orderByDesc('ID')
            ->first();

        return $this->normalizeRow($row);
    }

    /**
    * Validasi dan simpan record monitoring pada Oracle prod_new.
     */
    public function storeMonitoring(array $data, string $username): array
    {
        $noCont = strtoupper(trim($data['no_cont']));
        $wPlugin = $data['w_plugin'] ?? null;

        /*
         * Validasi bisnis dilakukan di prod_new.
         * Jika w_plugin kosong, mengikuti behavior legacy:
         * container dianggap sudah unplugin.
         */
        if ($wPlugin === null || trim((string) $wPlugin) === '') {
            throw new \InvalidArgumentException(
                "NO CONT : {$noCont} SUDAH UNPLUGIN."
            );
        }

        /*
         * Validasi container/SPK di prod_new.
         * Query join mengikuti implementasi legacy M_operation.
         */
        $spkCont = $this->normalizeRow(
            $this->db()
                ->table('t_spk_cont as A')
                ->join('t_spk as B', 'A.ID', '=', 'B.ID')
                ->select([
                    'A.NO_CONT',
                    'A.ID as ID_SPK_CONT',
                    'A.STATUS_CONT',
                    'B.NO_SPK',
                ])
                ->where('A.NO_CONT', $noCont)
                ->orderByDesc('A.ID')
                ->first()
        );

        if (!$spkCont || strtoupper(trim((string) $spkCont->NO_CONT)) !== $noCont) {
            throw new \InvalidArgumentException(
                "NO CONT : {$noCont} NOT FOUND."
            );
        }

        if (empty($spkCont->NO_SPK)) {
            throw new \InvalidArgumentException(
                "Data SPK untuk NO CONT : {$noCont} tidak ditemukan."
            );
        }

        /*
         * Pastikan container masih dalam status plugin.
         */
        $activeReefer = $this->db()
            ->table('t_op_reefer')
            ->select(['ID', 'NO_CONT', 'WAKTU', 'WAKTU_END'])
            ->where('NO_CONT', $noCont)
            ->whereNotNull('WAKTU')
            ->whereNull('WAKTU_END')
            ->orderByDesc('ID')
            ->first();

        if (!$activeReefer) {
            throw new \InvalidArgumentException(
                "NO CONT : {$noCont} sudah unplugin atau tidak aktif monitoring."
            );
        }

        $connection = $this->db();

        try {
            $connection->beginTransaction();

            $insertData = [
                'NO_SPK'              => $spkCont->NO_SPK,
                'NO_CONT'             => $noCont,
                'WAKTU_MONITOR'       => now()->format('Y-m-d H:i:s'),
                'TEMPERATURE_MONITOR' => $data['temperature'],
                'FL_MONITOR'          => 'Y',
                'NOTE'                => $data['note'] ?? null,
                'IMAGE_PATH'          => $data['image_path'],
                'OPERATOR_MONITOR'    => $username,
                'WK_REKAM'            => now()->format('Y-m-d H:i:s'),
            ];

            $connection->table('t_op_reefer')->insert($insertData);

            $connection->commit();

            return [
                'no_cont'             => $noCont,
                'no_spk'              => $spkCont->NO_SPK,
                'temperature_monitor' => $data['temperature'],
                'image_path'          => $data['image_path'],
                'operator_monitor'    => $username,
                'waktu_monitor'       => now()->format('Y-m-d H:i:s'),
            ];
        } catch (Throwable $e) {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack();
            }

            throw $e;
        }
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
