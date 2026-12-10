<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

/**
 * Membuat berkas PDF pratinjau berisi N halaman pertama untuk pengunjung yang belum login,
 * sehingga berkas lengkap tidak pernah dikirim ke pengunjung anonim.
 * FPDI versi gratis tidak bisa membaca sebagian PDF terkompresi (PDF 1.5+ dengan xref stream);
 * dalam kasus itu administrator dapat mengunggah PDF pratinjau secara manual.
 */
class BookPreviewService
{
    public function generate(Book $book): bool
    {
        if (! $book->hasFile() || $book->preview_pages < 1) {
            return false;
        }
        try {
            $source = Storage::disk('private')->path($book->file_path);
            $pdf = new Fpdi();
            $count = $pdf->setSourceFile($source);
            $limit = min($count, (int) $book->preview_pages);
            for ($i = 1; $i <= $limit; $i++) {
                $tpl = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($tpl);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tpl);
            }
            $path = 'previews/' . pathinfo($book->file_path, PATHINFO_FILENAME) . '-preview.pdf';
            Storage::disk('private')->put($path, $pdf->Output('S'));
            if ($book->preview_path && $book->preview_path !== $path) {
                Storage::disk('private')->delete($book->preview_path);
            }
            $book->forceFill(['preview_path' => $path, 'page_count' => $book->page_count ?: $count])->saveQuietly();
            return true;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }
}
