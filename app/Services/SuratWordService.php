<?php

namespace App\Services;

use App\Helpers\TerbilangHelper;
use App\Models\SuratPeringatan;
use Carbon\Carbon;
use Exception;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\TemplateProcessor;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SuratWordService
{
    /**
     * Path direktori template Word (.docx)
     */
    public static function getTemplatePath(string $tipe): string
    {
        $fileName = match ($tipe) {
            'SP 1', 'sp1', 'SP1' => 'template_sp1.docx',
            'SP 2', 'sp2', 'SP2' => 'template_sp2.docx',
            'Surat Kurang Setor', 'kurang_setor', 'krs', 'KRS' => 'template_kurang_setor.docx',
            'Surat Panggilan', 'panggilan', 'spgln', 'SPGLN' => 'template_panggilan.docx',
            'Surat Pemberhentian', 'pemberhentian', 'spmb', 'SPMB' => 'template_pemberhentian.docx',
            default => 'template_sp1.docx',
        };

        $fullPath = resource_path('templates/'.$fileName);

        // Fallback aman ke template_sp1.docx jika file template belum ada
        if (! file_exists($fullPath)) {
            $fallback = resource_path('templates/template_sp1.docx');
            if (file_exists($fallback)) {
                return $fallback;
            }
        }

        return $fullPath;
    }

    /**
     * Mail Merge: Mengisi template docx dengan data SuratPeringatan
     *
     * @return string Path file output .docx hasil generate
     */
    public static function generateDocx(SuratPeringatan $sp): string
    {
        // Pastikan relasi jukir, lokasi, merchant telah di-load
        if (! $sp->relationLoaded('jukir')) {
            $sp->load(['jukir.lokasi.area', 'jukir.merchant']);
        }

        $templatePath = self::getTemplatePath($sp->tipe);

        if (! file_exists($templatePath)) {
            throw new Exception("File template tidak ditemukan pada: {$templatePath}");
        }

        Settings::setOutputEscapingEnabled(true);
        $template = new TemplateProcessor($templatePath);

        // Data dinamis untuk Mail Merge
        $tanggalSurat = $sp->tanggal_sp
            ? Carbon::parse($sp->tanggal_sp)->locale('id')->isoFormat('D MMMM Y')
            : Carbon::now()->locale('id')->isoFormat('D MMMM Y');

        $namaJukir = strtoupper($sp->jukir->nama_jukir ?? '-');
        $qrMerchant = $sp->jukir->merchant->merchant_name ?? '-';
        $titikParkir = $sp->jukir->lokasi->titik_parkir ?? '-';
        $alamatLokasi = $sp->jukir->lokasi->lokasi_parkir ?? ($sp->jukir->alamat ?? '-');
        $kecamatan = $sp->jukir->lokasi?->area?->Kecamatan ?? ($sp->jukir->kec_alamat ?? '-');
        $nominalKurangSetor = number_format($sp->kurang_setor ?? 0, 0, ',', '.');
        $terbilangKurangSetor = TerbilangHelper::terbilang($sp->kurang_setor ?? 0);
        $periode = $sp->periode ?? '-';

        // Data rujukan SP 1 (khusus SP 2 / surat lanjutan)
        $nomorSp1 = $sp->nomor_sp1 ?: '-';
        $tanggalSp1 = $sp->tanggal_sp1
            ? Carbon::parse($sp->tanggal_sp1)->locale('id')->isoFormat('D MMMM Y')
            : '-';

        // Data rujukan SP 2 (khusus Surat Pemberhentian)
        $nomorSp2 = $sp->nomor_sp2 ?: ($sp->no_sp2 ?: '-');
        $tanggalSp2 = $sp->tanggal_sp2
            ? Carbon::parse($sp->tanggal_sp2)->locale('id')->isoFormat('D MMMM Y')
            : '-';

        // Lakukan pengisian data ke tag-tag Mail Merge
        $template->setValue('nomor_surat', $sp->no_sp ?? '-');
        $template->setValue('tanggal_surat', $tanggalSurat);
        $template->setValue('tanggal_hijriah', '');
        $template->setValue('nama_jukir', $namaJukir);
        $template->setValue('qr_merchant', $qrMerchant);
        $template->setValue('titik_parkir', $titikParkir);
        $template->setValue('alamat_lokasi', $alamatLokasi);
        $template->setValue('kecamatan', $kecamatan);
        $template->setValue('kurang_setor', $nominalKurangSetor);
        $template->setValue('kurang_setor_terbilang', $terbilangKurangSetor);
        $template->setValue('periode_kurang_setor', $periode);
        $template->setValue('nomor_sp1', $nomorSp1);
        $template->setValue('tanggal_sp1', $tanggalSp1);
        $template->setValue('nomor_sp2', $nomorSp2);
        $template->setValue('tanggal_sp2', $tanggalSp2);

        // Siapkan direktori output sementara
        $outputDir = storage_path('app/generated_docs');
        if (! is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        $cleanNoSurat = str_replace(['/', '\\', ' '], '-', $sp->no_sp ?? 'SP');
        $cleanJukir = preg_replace('/[^A-Za-z0-9_\-]/', '_', $sp->jukir->nama_jukir ?? 'Jukir');
        $outputFileName = "{$sp->tipe}_{$cleanJukir}_{$cleanNoSurat}.docx";
        $outputPath = $outputDir.'/'.$outputFileName;

        $template->saveAs($outputPath);

        return $outputPath;
    }

    /**
     * Download file .docx hasil Mail Merge langsung ke browser
     */
    public static function downloadDocx(SuratPeringatan $sp): BinaryFileResponse
    {
        $outputPath = self::generateDocx($sp);
        $downloadName = basename($outputPath);

        return response()->download($outputPath, $downloadName)->deleteFileAfterSend(true);
    }
}
