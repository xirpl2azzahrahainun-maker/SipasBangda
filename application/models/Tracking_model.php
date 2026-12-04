<<<<<<< HEAD
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder|CI_DB_postgre_driver $db
 */
class Tracking_model extends CI_Model
{
    private const TBL_SM       = '_surat_masuk';
    private const TBL_SK       = '_surat_keluar';
    private const TBL_UNITS    = '_units';
    private const TBL_DISP     = '_disposisi';
    private const TBL_DISP_TUJ = '_disposisi_tujuan';
    private const TBL_MON      = '_monitoring_updates';
    private const TBL_USERS    = '_users';
    private const TBL_SK_KET   = '_surat_keluar_keterangan_histories';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * @param string $q
     * @param int    $id
     * @param string $jenis
=======
<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Tracking_model extends CI_Model{

public function __construct(){
    parent::__construct();
    $this->load->database();
}

// ----------------- entry point------------------------

/*
@param string $q      kata kunci pencarian
     * @param int    $id     id surat yang dipilih (opsional)
     * @param string $jenis  'SURAT_MASUK' | 'SURAT_KELUAR' (opsional)
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
     * @return array
     */
    public function get_tracking($q, $id = 0, $jenis = '')
    {
        $out = [
            'search_matches' => [],
            'search_result'  => NULL,
            'jenis_surat'    => '',
            'timeline'       => [],
            'last_updated'   => NULL,
        ];

        $q = trim((string) $q);
        if ($q === '') {
            return $out;
        }

        $out['search_matches'] = $this->cari($q);
        if (empty($out['search_matches'])) {
            return $out;
        }

        $chosen = $this->pilih_hasil($out['search_matches'], $q, (int) $id, strtoupper(trim((string) $jenis)));
        if ($chosen !== NULL) {
            $out['search_result'] = $chosen;
            $out['jenis_surat']   = $chosen['jenis_key'];
<<<<<<< HEAD
            [$out['timeline'], $out['last_updated']] = $this->get_linimasa($chosen);
=======
            list($out['timeline'], $out['last_updated']) = $this->get_linimasa($chosen);
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        }

        return $out;
    }

<<<<<<< HEAD
    public function cari($q)
    {
        $like    = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
        $matches = [];
        $tblSm   = self::TBL_SM;
        $tblSk   = self::TBL_SK;
        $tblUnit = self::TBL_UNITS;

        $rows = $this->_run("
            SELECT id, nomor_agenda, nomor_surat, tanggal_surat, tanggal_terima, asal_nama, perihal, status, updated_at
            FROM {$tblSm}
=======
    // =========================================================================
    // PENCARIAN
    // =========================================================================

    /** Cari di surat masuk dan surat keluar; hasil digabung dalam satu array seragam. */
    public function cari($q)
    {
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
        $matches = [];

        // 1. Surat masuk
        $rows = $this->_run("
            SELECT id, nomor_agenda, nomor_surat, tanggal_surat, tanggal_terima, asal_nama, perihal, status, updated_at
            FROM surat_masuk
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            WHERE COALESCE(sifat_surat, '') NOT IN ('RAHASIA', 'SANGAT_RAHASIA')
              AND (
                   nomor_agenda ILIKE ? ESCAPE '!'
                OR nomor_surat  ILIKE ? ESCAPE '!'
                OR asal_nama    ILIKE ? ESCAPE '!'
                OR perihal      ILIKE ? ESCAPE '!'
              )
            ORDER BY COALESCE(LOWER(nomor_agenda) = LOWER(?) OR LOWER(nomor_surat) = LOWER(?), FALSE) DESC,
                     tanggal_terima DESC, id DESC
            LIMIT 30
        ", [$like, $like, $like, $like, $q, $q])->result_array();

        foreach ($rows as $row) {
            $matches[] = [
                'jenis_key'       => 'SURAT_MASUK',
                'id'              => (int) $row['id'],
                'jenis'           => 'Surat Eksternal',
                'agenda'          => $row['nomor_agenda'],
                'nomor_dokumen'   => $row['nomor_surat'] ?: '-',
                'tanggal_dokumen' => $row['tanggal_surat'],
                'tanggal_terima'  => $row['tanggal_terima'],
                'asal'            => $row['asal_nama'] ?: '-',
                'perihal'         => $row['perihal'],
                'status'          => $row['status'],
                'updated_at'      => $row['updated_at'],
                'created_at'      => $row['tanggal_terima'],
            ];
        }

<<<<<<< HEAD
=======
        // 2. Surat keluar (surat internal / nota dinas)
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        $rows = $this->_run("
            SELECT sk.id, sk.nomor_agenda, sk.nomor_nota_dinas, sk.nomor_surat, sk.tanggal_nota_dinas, sk.tujuan_nama,
                   sk.perihal, sk.status, sk.updated_at, sk.created_at,
                   up.unit_name AS nama_direktorat, up.unit_code AS kode_direktorat
<<<<<<< HEAD
            FROM {$tblSk} sk
            LEFT JOIN {$tblUnit} up ON up.id = sk.unit_pengolah_id
=======
            FROM surat_keluar sk
            LEFT JOIN units up ON up.id = sk.unit_pengolah_id
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            WHERE COALESCE(sk.sifat_surat, '') NOT IN ('RAHASIA', 'SANGAT_RAHASIA')
              AND (
                   sk.nomor_agenda     ILIKE ? ESCAPE '!'
                OR sk.nomor_nota_dinas ILIKE ? ESCAPE '!'
                OR sk.nomor_surat      ILIKE ? ESCAPE '!'
                OR sk.tujuan_nama      ILIKE ? ESCAPE '!'
                OR sk.perihal          ILIKE ? ESCAPE '!'
                OR up.unit_name        ILIKE ? ESCAPE '!'
                OR up.unit_code        ILIKE ? ESCAPE '!'
              )
            ORDER BY COALESCE(LOWER(sk.nomor_agenda) = LOWER(?)
                              OR LOWER(sk.nomor_nota_dinas) = LOWER(?)
                              OR LOWER(sk.nomor_surat) = LOWER(?), FALSE) DESC,
                     sk.created_at DESC, sk.id DESC
            LIMIT 30
        ", [$like, $like, $like, $like, $like, $like, $like, $q, $q, $q])->result_array();

        foreach ($rows as $row) {
<<<<<<< HEAD
            $asalLabel = trim((string) ($row['nama_direktorat'] ?? ''));
=======
            $asalLabel = trim((string) (isset($row['nama_direktorat']) ? $row['nama_direktorat'] : ''));
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            if (!empty($row['kode_direktorat'])) {
                $asalLabel .= ($asalLabel !== '' ? ' (' . $row['kode_direktorat'] . ')' : $row['kode_direktorat']);
            }
            if ($asalLabel === '') {
                $asalLabel = $row['tujuan_nama'] ?: '-';
            }

            $matches[] = [
                'jenis_key'       => 'SURAT_KELUAR',
                'id'              => (int) $row['id'],
                'jenis'           => 'Surat Internal / Nota Dinas',
                'agenda'          => $row['nomor_agenda'],
                'nomor_dokumen'   => $row['nomor_nota_dinas'] ?: ($row['nomor_surat'] ?: '-'),
                'tanggal_dokumen' => $row['tanggal_nota_dinas'],
                'tanggal_terima'  => $row['created_at'],
                'asal'            => $asalLabel,
                'perihal'         => $row['perihal'],
                'status'          => $row['status'],
                'updated_at'      => $row['updated_at'],
                'created_at'      => $row['created_at'],
            ];
        }

        return $matches;
    }

<<<<<<< HEAD
=======
    /**
     * Tentukan satu surat yang ditampilkan linimasanya (logika yang sama dengan native):
     *   1) pilihan eksplisit (id + jenis), 2) kecocokan eksak agenda / nomor dokumen,
     *   3) satu-satunya hasil. Selain itu NULL (pengguna diminta memilih dari daftar).
     */
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
    public function pilih_hasil(array $matches, $q, $selected_id = 0, $selected_jenis = '')
    {
        if ($selected_id > 0 && in_array($selected_jenis, ['SURAT_MASUK', 'SURAT_KELUAR'], TRUE)) {
            foreach ($matches as $m) {
                if ($m['jenis_key'] === $selected_jenis && $m['id'] === $selected_id) {
                    return $m;
                }
            }
        }

        foreach ($matches as $m) {
            if (strcasecmp((string) $m['agenda'], $q) === 0 || strcasecmp((string) $m['nomor_dokumen'], $q) === 0) {
                return $m;
            }
        }

        if (count($matches) === 1) {
            return $matches[0];
        }

        return NULL;
    }

<<<<<<< HEAD
=======
    // =========================================================================
    // LINIMASA
    // =========================================================================

>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
    /** @return array [timeline, last_updated] */
    public function get_linimasa(array $chosen)
    {
        return $chosen['jenis_key'] === 'SURAT_MASUK'
            ? $this->_linimasa_surat_masuk($chosen)
            : $this->_linimasa_surat_keluar($chosen);
    }

<<<<<<< HEAD
    protected function _linimasa_surat_masuk(array $chosen)
    {
        $tblSm    = self::TBL_SM;
        $tblDisp  = self::TBL_DISP;
        $tblDt    = self::TBL_DISP_TUJ;
        $tblUnit  = self::TBL_UNITS;
        $tblMon   = self::TBL_MON;
        $tblUsers = self::TBL_USERS;

        $smRow = $this->_run(
            "SELECT nomor_agenda, nomor_agenda_sesditjen, tanggal_terima, created_at FROM {$tblSm} WHERE id = ?",
            [(int) $chosen['id']]
        )->row_array();
        if (!$smRow) {
            $smRow = [];
        }

        $tl       = [];
        $waktuReg = (string) ($smRow['created_at'] ?? '') !== ''
            ? (string) $smRow['created_at']
            : (string) ($smRow['tanggal_terima'] ?? '');
        if ($waktuReg !== '') {
            $tl[] = [
                'waktu'        => $waktuReg,
                'ord'          => 0,
                'tipe'         => 'REGISTRASI',
                'judul'        => 'Surat diterima dan diregistrasi',
                'catatan'      => 'Surat tercatat di ULA dengan Nomor Agenda ' . ($smRow['nomor_agenda'] ?? '-') . '.',
                'unit_terkait' => NULL,
                'nama_petugas' => NULL,
                'status'       => NULL,
            ];
=======
    /**
     * Surat eksternal: registrasi -> disposisi pimpinan -> distribusi/konfirmasi unit -> pembaruan ULA.
     * Hanya proses yang ditampilkan; isi arahan/instruksi dan nama pejabat tidak dipublikasikan.
     */
    protected function _linimasa_surat_masuk(array $chosen)
    {
        $smRow = $this->_run(
            'SELECT nomor_agenda, nomor_agenda_sesditjen, tanggal_terima, created_at FROM surat_masuk WHERE id = ?',
            [(int) $chosen['id']]
        )->row_array();
        if (!$smRow) $smRow = [];

        $tl = [];
        $waktuReg = (string) (isset($smRow['created_at']) ? $smRow['created_at'] : '') !== ''
            ? (string) $smRow['created_at']
            : (string) (isset($smRow['tanggal_terima']) ? $smRow['tanggal_terima'] : '');
        if ($waktuReg !== '') {
            $tl[] = ['waktu' => $waktuReg, 'ord' => 0, 'tipe' => 'REGISTRASI', 'judul' => 'Surat diterima dan diregistrasi',
                     'catatan' => 'Surat tercatat di ULA dengan Nomor Agenda ' . (isset($smRow['nomor_agenda']) ? $smRow['nomor_agenda'] : '-') . '.',
                     'unit_terkait' => NULL, 'nama_petugas' => NULL, 'status' => NULL];
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        }

        $pimpinanLabel = [
            'DIRJEN'         => 'Direktur Jenderal',
            'SESDITJEN'      => 'Sekretaris Direktorat Jenderal',
            'KASUBBAG_TUPIM' => 'Kasubbag TU Pimpinan',
        ];
        $metodeLabel = [
<<<<<<< HEAD
            'SURAT_FISIK'    => 'surat fisik',
            'APLIKASI_RESMI' => 'aplikasi resmi',
            'EMAIL_DINAS'    => 'email dinas',
            'LAINNYA'        => 'cara lain',
        ];

        $dispRows = $this->_run(
            "SELECT id, tingkat_pemberi_arahan, tanggal_disposisi, nomor_agenda_sesditjen
             FROM {$tblDisp} WHERE surat_masuk_id = ? ORDER BY tanggal_disposisi ASC, id ASC",
=======
            'SURAT_FISIK' => 'surat fisik', 'APLIKASI_RESMI' => 'aplikasi resmi',
            'EMAIL_DINAS' => 'email dinas', 'LAINNYA' => 'cara lain',
        ];

        $dispRows = $this->_run(
            'SELECT id, tingkat_pemberi_arahan, tanggal_disposisi, nomor_agenda_sesditjen
             FROM disposisi WHERE surat_masuk_id = ? ORDER BY tanggal_disposisi ASC, id ASC',
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            [(int) $chosen['id']]
        )->result_array();

        $tujuanByDisp = [];
        if ($dispRows) {
<<<<<<< HEAD
            $ids          = array_values(array_map('intval', array_column($dispRows, 'id')));
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $rowsT = $this->_run("
                SELECT dt.disposisi_id, u.unit_name, dt.tanggal_distribusi, dt.metode_distribusi, dt.tanggal_konfirmasi_terima
                FROM {$tblDt} dt
                JOIN {$tblUnit} u ON u.id = dt.unit_id
                WHERE dt.disposisi_id IN ({$placeholders})
                ORDER BY dt.id ASC
            ", $ids)->result_array();
=======
            $ids = array_map('intval', array_column($dispRows, 'id'));
            $rowsT = $this->_run("
                SELECT dt.disposisi_id, u.unit_name, dt.tanggal_distribusi, dt.metode_distribusi, dt.tanggal_konfirmasi_terima
                FROM disposisi_tujuan dt
                JOIN units u ON u.id = dt.unit_id
                WHERE dt.disposisi_id IN ?
                ORDER BY dt.id ASC
            ", [$ids])->result_array();
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            foreach ($rowsT as $rt) {
                $tujuanByDisp[(int) $rt['disposisi_id']][] = $rt;
            }
        }

        foreach ($dispRows as $dr) {
<<<<<<< HEAD
            $tingkat  = (string) $dr['tingkat_pemberi_arahan'];
            $label    = $pimpinanLabel[$tingkat] ?? 'Pimpinan';
            $tujuan   = $tujuanByDisp[(int) $dr['id']] ?? [];
=======
            $tingkat = (string) $dr['tingkat_pemberi_arahan'];
            $label   = isset($pimpinanLabel[$tingkat]) ? $pimpinanLabel[$tingkat] : 'Pimpinan';
            $tujuan  = isset($tujuanByDisp[(int) $dr['id']]) ? $tujuanByDisp[(int) $dr['id']] : [];
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            $namaUnit = array_column($tujuan, 'unit_name');

            $cat = $namaUnit ? 'Diteruskan kepada: ' . implode(', ', $namaUnit) . '.' : 'Disposisi dicatat oleh ULA.';
            if ($tingkat === 'SESDITJEN' && !empty($dr['nomor_agenda_sesditjen'])) {
                $cat .= ' No. Agenda Sesditjen: ' . $dr['nomor_agenda_sesditjen'] . '.';
            }
<<<<<<< HEAD
            $tl[] = [
                'waktu'        => (string) $dr['tanggal_disposisi'],
                'ord'          => 1,
                'tipe'         => 'DISPOSISI',
                'judul'        => 'Disposisi dari ' . $label,
                'catatan'      => $cat,
                'unit_terkait' => NULL,
                'nama_petugas' => NULL,
                'status'       => NULL,
            ];

            foreach ($tujuan as $tj) {
                if (!empty($tj['tanggal_distribusi'])) {
                    $via = $metodeLabel[(string) $tj['metode_distribusi']] ?? NULL;
                    $tl[] = [
                        'waktu'        => (string) $tj['tanggal_distribusi'],
                        'ord'          => 2,
                        'tipe'         => 'DISTRIBUSI',
                        'judul'        => 'Disposisi didistribusikan',
                        'catatan'      => 'Disposisi dari ' . $label . ' diserahkan ke unit tujuan' . ($via ? ' melalui ' . $via : '') . '.',
                        'unit_terkait' => $tj['unit_name'],
                        'nama_petugas' => NULL,
                        'status'       => NULL,
                    ];
                }
                if (!empty($tj['tanggal_konfirmasi_terima'])) {
                    $tl[] = [
                        'waktu'        => (string) $tj['tanggal_konfirmasi_terima'],
                        'ord'          => 3,
                        'tipe'         => 'TERIMA',
                        'judul'        => 'Unit mengonfirmasi menerima disposisi',
                        'catatan'      => 'Unit tujuan telah menerima disposisi dari ' . $label . '.',
                        'unit_terkait' => $tj['unit_name'],
                        'nama_petugas' => NULL,
                        'status'       => NULL,
                    ];
=======
            $tl[] = ['waktu' => (string) $dr['tanggal_disposisi'], 'ord' => 1, 'tipe' => 'DISPOSISI', 'judul' => 'Disposisi dari ' . $label,
                     'catatan' => $cat, 'unit_terkait' => NULL, 'nama_petugas' => NULL, 'status' => NULL];

            foreach ($tujuan as $tj) {
                if (!empty($tj['tanggal_distribusi'])) {
                    $via = isset($metodeLabel[(string) $tj['metode_distribusi']]) ? $metodeLabel[(string) $tj['metode_distribusi']] : NULL;
                    $tl[] = ['waktu' => (string) $tj['tanggal_distribusi'], 'ord' => 2, 'tipe' => 'DISTRIBUSI', 'judul' => 'Disposisi didistribusikan',
                             'catatan' => 'Disposisi dari ' . $label . ' diserahkan ke unit tujuan' . ($via ? ' melalui ' . $via : '') . '.',
                             'unit_terkait' => $tj['unit_name'], 'nama_petugas' => NULL, 'status' => NULL];
                }
                if (!empty($tj['tanggal_konfirmasi_terima'])) {
                    $tl[] = ['waktu' => (string) $tj['tanggal_konfirmasi_terima'], 'ord' => 3, 'tipe' => 'TERIMA', 'judul' => 'Unit mengonfirmasi menerima disposisi',
                             'catatan' => 'Unit tujuan telah menerima disposisi dari ' . $label . '.',
                             'unit_terkait' => $tj['unit_name'], 'nama_petugas' => NULL, 'status' => NULL];
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
                }
            }
        }

        $updates = $this->_run("
            SELECT
                mu.tanggal_informasi AS waktu,
                mu.status_baru AS status,
                mu.catatan,
                u.unit_name AS unit_terkait,
                usr.name AS nama_petugas
<<<<<<< HEAD
            FROM {$tblMon} mu
            JOIN {$tblDt} dt ON dt.id = mu.disposisi_tujuan_id
            JOIN {$tblUnit} u ON u.id = dt.unit_id
            JOIN {$tblDisp} d ON d.id = dt.disposisi_id
            LEFT JOIN {$tblUsers} usr ON usr.id = mu.dicatat_oleh
=======
            FROM monitoring_updates mu
            JOIN disposisi_tujuan dt ON dt.id = mu.disposisi_tujuan_id
            JOIN units u ON u.id = dt.unit_id
            JOIN disposisi d ON d.id = dt.disposisi_id
            LEFT JOIN users usr ON usr.id = mu.dicatat_oleh
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            WHERE d.surat_masuk_id = ?
            ORDER BY mu.tanggal_informasi ASC, mu.id ASC
        ", [(int) $chosen['id']])->result_array();

        foreach ($updates as $mu) {
<<<<<<< HEAD
            $tl[] = [
                'waktu'        => (string) $mu['waktu'],
                'ord'          => 4,
                'tipe'         => 'UPDATE',
                'judul'        => 'Pembaruan perkembangan',
                'catatan'      => (string) $mu['catatan'],
                'unit_terkait' => $mu['unit_terkait'],
                'nama_petugas' => $mu['nama_petugas'],
                'status'       => (string) $mu['status'],
            ];
        }

        usort($tl, static function (array $a, array $b) {
            $ta = $a['waktu'] !== '' ? (int) strtotime($a['waktu']) : 0;
            $tb = $b['waktu'] !== '' ? (int) strtotime($b['waktu']) : 0;
            return [$ta, $a['ord']] <=> [$tb, $b['ord']];
        });

        if (!empty($tl)) {
            $last        = end($tl);
            $lastUpdated = $last['waktu'];
        } else {
            $lastUpdated = !empty($chosen['updated_at']) ? $chosen['updated_at'] : $chosen['tanggal_terima'];
=======
            $tl[] = ['waktu' => (string) $mu['waktu'], 'ord' => 4, 'tipe' => 'UPDATE', 'judul' => 'Pembaruan perkembangan',
                     'catatan' => (string) $mu['catatan'], 'unit_terkait' => $mu['unit_terkait'],
                     'nama_petugas' => $mu['nama_petugas'], 'status' => (string) $mu['status']];
        }

        // Urut kronologis; pada waktu yang sama: registrasi, disposisi, distribusi, terima, pembaruan
        usort($tl, function (array $a, array $b) {
            return [strtotime($a['waktu']), $a['ord']] <=> [strtotime($b['waktu']), $b['ord']];
        });

        if (!empty($tl)) {
            $last = end($tl);
            $lastUpdated = $last['waktu'];
        } else {
            $lastUpdated = isset($chosen['updated_at']) && $chosen['updated_at'] ? $chosen['updated_at'] : $chosen['tanggal_terima'];
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        }

        return [$tl, $lastUpdated];
    }

<<<<<<< HEAD
    protected function _linimasa_surat_keluar(array $chosen)
    {
        $tblKet   = self::TBL_SK_KET;
        $tblSk    = self::TBL_SK;
        $tblUnit  = self::TBL_UNITS;
        $tblUsers = self::TBL_USERS;

=======
    /** Surat keluar: dari catatan kronologis ULA (surat_keluar_keterangan_histories). */
    protected function _linimasa_surat_keluar(array $chosen)
    {
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        $tl = $this->_run("
            SELECT
                kh.created_at AS waktu,
                'PERKEMBANGAN'::text AS status,
                kh.keterangan AS catatan,
                up.unit_name AS unit_terkait,
                usr.name AS nama_petugas
<<<<<<< HEAD
            FROM {$tblKet} kh
            JOIN {$tblSk} sk ON sk.id = kh.surat_keluar_id
            LEFT JOIN {$tblUnit} up ON up.id = sk.unit_pengolah_id
            LEFT JOIN {$tblUsers} usr ON usr.id = kh.created_by
=======
            FROM surat_keluar_keterangan_histories kh
            JOIN surat_keluar sk ON sk.id = kh.surat_keluar_id
            LEFT JOIN units up ON up.id = sk.unit_pengolah_id
            LEFT JOIN users usr ON usr.id = kh.created_by
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
            WHERE kh.surat_keluar_id = ?
            ORDER BY kh.created_at ASC, kh.id ASC
        ", [(int) $chosen['id']])->result_array();

        if (!empty($tl)) {
<<<<<<< HEAD
            $last        = end($tl);
            $lastUpdated = $last['waktu'];
        } else {
            $lastUpdated = !empty($chosen['updated_at']) ? $chosen['updated_at'] : $chosen['created_at'];
=======
            $last = end($tl);
            $lastUpdated = $last['waktu'];
        } else {
            $lastUpdated = isset($chosen['updated_at']) && $chosen['updated_at'] ? $chosen['updated_at'] : $chosen['created_at'];
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
        }

        return [$tl, $lastUpdated];
    }

<<<<<<< HEAD
=======
    // =========================================================================
    // INTERNAL
    // =========================================================================

>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
    protected function _run($sql, $binds = FALSE)
    {
        $q = $this->db->query($sql, $binds);
        if ($q === FALSE) {
            $err = $this->db->error();
<<<<<<< HEAD
            throw new RuntimeException('Query gagal: ' . ($err['message'] ?? 'tidak diketahui'));
        }
        return $q;
    }
}
=======
            throw new RuntimeException('Query gagal: ' . (isset($err['message']) ? $err['message'] : 'tidak diketahui'));
        }
        return $q;
    }
}


?>
>>>>>>> cf49a8bda26b0577c541eea689c70a2c840717db
