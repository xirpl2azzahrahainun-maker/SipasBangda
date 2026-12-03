<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:14px">
    <div>
        <h1 style="margin:0 0 4px;font-size:22px">Registrasi Surat Eksternal</h1>
        <p style="margin:0;color:#64748b;font-size:13px">
            Pencatatan naskah surat dinas eksternal yang diterima di Unit Layanan Administrasi (ULA) Ditjen Bina Pembangunan Daerah.
        </p>
    </div>
    <div>
        <a href="<?= site_url('surat_masuk') ?>" class="btn" style="background:#fff;border:1px solid #cbd5e1;color:#334155">
            📋 Lihat Daftar Surat Eksternal
        </a>
    </div>
</div>

<section class="panel pad">
    <div style="background:#f0f7ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px 16px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
        <div>
            <b style="color:#1e40af;font-size:13px">Nomor Agenda Surat Eksternal:</b>
            <span style="font-family:monospace;font-size:13px;background:#fff;padding:4px 10px;border-radius:5px;border:1px solid #93c5fd;color:#1d4ed8;font-weight:700;margin-left:8px">
                Otomatis oleh Sistem (Format: 0001/L/<?= date('Y') ?>)
            </span>
        </div>
        <span style="font-size:12px;color:#64748b">
            ℹ️ Nomor agenda dibuat otomatis dan tidak dapat diubah manual oleh pengguna biasa.
        </span>
    </div>

    <form method="post" action="<?= site_url('surat_masuk/store') ?>" enctype="multipart/form-data" id="regForm">
        <input type="hidden" name="csrf_token" value="<?= html_escape(function_exists('csrf_token') ? csrf_token() : '') ?>">

        <div class="form-grid">
            <label>Surat Dari (Instansi / Pengirim) *
                <input name="surat_dari" required maxlength="200" placeholder="Contoh: Sekretariat Jenderal Kemendagri / Bappeda Prov. Jawa Barat" autofocus>
            </label>

            <label>Nomor Surat (Nomor pada Surat Asli) *
                <input name="nomor_surat" required maxlength="180" placeholder="Contoh: 100.2.1/1234/SJ">
            </label>

            <label>Tanggal Surat *
                <input type="date" name="tanggal_surat" required value="<?= date('Y-m-d') ?>">
            </label>

            <label>Tanggal Diterima di ULA *
                <input type="date" name="tanggal_terima" required value="<?= date('Y-m-d') ?>">
            </label>

            <label>Sifat Surat
                <select name="sifat_surat">
                    <option value="BIASA">Biasa</option>
                    <option value="PENTING">Penting</option>
                    <option value="RAHASIA">Rahasia</option>
                    <option value="SANGAT_RAHASIA">Sangat Rahasia</option>
                </select>
            </label>

            <label>Media Penerimaan
                <select name="media_penerimaan">
                    <option value="FISIK">Fisik (Kurir / Meja Layanan)</option>
                    <option value="ELEKTRONIK">Elektronik (Email / TTE / Srikandi)</option>
                    <option value="LAINNYA">Lainnya</option>
                </select>
            </label>

            <label>Pimpinan Pemberi Arahan
                <select name="pimpinan_pemberi_arahan" id="pimpinanPemberi">
                    <option value="" selected>— Belum ditentukan —</option>
                    <option value="DIRJEN">Direktur Jenderal (Dirjen)</option>
                    <option value="SESDITJEN">Sekretaris Ditjen (Sesditjen)</option>
                    <option value="KASUBBAG_TUPIM">Kasubbag Tata Usaha Pimpinan</option>
                </select>
            </label>

            <div id="agendaPimpinanInfo" class="field-hint" style="display:none;align-self:end;background:#f1f5f9;border:1px solid #cbd5e1;border-radius:6px;padding:8px 12px">
                <span id="agendaPimpinanText"></span>
            </div>

            <label class="wide">Perihal Surat *
                <textarea name="perihal" rows="2" required placeholder="Tuliskan perihal atau hal yang tercantum pada surat dinas"></textarea>
            </label>

            <label class="wide" style="background:#fefce8;border:1px solid #fde047;padding:14px;border-radius:8px">
                <b style="color:#854d0e;display:block;margin-bottom:4px">🏛️ Arahan Menteri (Jika Ada Catatan Khusus)</b>
                <textarea name="arahan_menteri" rows="2" placeholder="Catatan arahan atau disposisi dari Menteri"></textarea>
            </label>

            <label class="wide" style="background:#f0fdf4;border:1px solid #bbf7d0;padding:14px;border-radius:8px">
                <b style="color:#166534;display:block;margin-bottom:4px">🏛️ Arahan Sekjen / Wamen (Jika Ada Catatan Khusus)</b>
                <textarea name="arahan_sekjen_wamen" rows="2" placeholder="Catatan arahan atau disposisi dari Sekjen / Wakil Menteri"></textarea>
            </label>

            <label class="wide" style="background:#f8fafc;border:1px dashed #cbd5e1;padding:16px;border-radius:8px">
                <b style="color:#1e293b;display:block;margin-bottom:4px">📎 Upload File Hasil Pemindaian Surat (PDF)</b>
                <input type="file" name="dokumen_surat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <div class="field-hint">PDF diutamakan (hasil scan surat lengkap). Maksimal 25 MB.</div>
            </label>
        </div>
        <div style="margin-top:22px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding-top:16px;border-top:1px solid #e2e8f0">
            <button type="submit" name="submit_action" value="save" class="btn primary" style="padding:10px 22px">
                ✓ Simpan
            </button>
            <button type="submit" name="submit_action" value="save_and_new" class="btn" style="background:#0284c7;color:#fff;padding:10px 20px">
                + Simpan dan Tambah Baru
            </button>
            <button type="reset" class="btn" style="background:#f1f5f9;border:1px solid #cbd5e1;color:#475569;padding:10px 18px" onclick="if(!confirm('Reset seluruh isian form?')) return false;">
                ↺ Reset
            </button>
        </div>
    </form>
</section>

<script>
(function () {
    const sel = document.getElementById('pimpinanPemberi');
    const box = document.getElementById('agendaPimpinanInfo');
    const txt = document.getElementById('agendaPimpinanText');
    if (!sel || !box || !txt) return;
    function toggle() {
        const on = sel.value === 'SESDITJEN';
        box.style.display = on ? '' : 'none';
        if (on) txt.textContent = 'Nomor Agenda Sesditjen (format 0001/SET/L/<?= date('Y') ?>) dibuat otomatis saat surat disimpan, urutannya terpisah dari Nomor Agenda surat.';
    }
    sel.addEventListener('change', toggle);
    toggle();
})();
</script>