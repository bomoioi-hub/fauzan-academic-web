<?php

namespace App\Services;

use FPDF;

/**
 * Membuat PDF demonstrasi buatan sendiri (bukan karya berhak cipta)
 * agar seeder dapat mengisi perpustakaan tanpa menyertakan berkas buku di repositori.
 */
class DemoPdfGenerator
{
    public function make(string $title, string $author, array $chapters, int $pagesPerChapter = 3): string
    {
        $pdf = new FPDF('P', 'mm', 'A5');
        $pdf->SetMargins(18, 20, 18);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetTitle($this->t($title));
        $pdf->SetAuthor($this->t($author));

        $pdf->AddPage();
        $pdf->SetFillColor(20, 33, 61);
        $pdf->Rect(0, 0, 148, 210, 'F');
        $pdf->SetTextColor(201, 162, 39);
        $pdf->SetFont('Times', 'B', 22);
        $pdf->SetY(70);
        $pdf->MultiCell(0, 10, $this->t($title), 0, 'C');
        $pdf->Ln(8);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->MultiCell(0, 6, $this->t($author), 0, 'C');
        $pdf->SetY(185);
        $pdf->SetFont('Helvetica', 'I', 8);
        $pdf->MultiCell(0, 5, $this->t('Dokumen demonstrasi - Fauzan Academic Web'), 0, 'C');

        $pdf->SetTextColor(30, 30, 30);
        $pdf->AddPage();
        $pdf->SetFont('Times', 'B', 16);
        $pdf->Cell(0, 10, 'Daftar Isi', 0, 1);
        $pdf->SetFont('Helvetica', '', 10);
        foreach ($chapters as $i => $ch) {
            $pdf->Cell(0, 7, $this->t(($i + 1) . '. ' . $ch), 0, 1);
        }

        $lorem = 'Bagian ini merupakan teks demonstrasi untuk menguji pembaca PDF, pencarian teks, navigasi halaman, '
            . 'zoom, dan fitur lanjut membaca. Kata kunci untuk uji pencarian: kecerdasan buatan, model bahasa, '
            . 'regulasi daerah, dan etika algoritma. Ganti berkas ini dengan naskah buku Anda melalui dashboard Super Admin.';
        foreach ($chapters as $i => $ch) {
            for ($p = 1; $p <= $pagesPerChapter; $p++) {
                $pdf->AddPage();
                if ($p === 1) {
                    $pdf->SetFont('Times', 'B', 18);
                    $pdf->MultiCell(0, 9, $this->t('Bab ' . ($i + 1) . ': ' . $ch));
                    $pdf->Ln(4);
                }
                $pdf->SetFont('Times', '', 11);
                for ($k = 0; $k < 4; $k++) {
                    $pdf->MultiCell(0, 6, $this->t($lorem), 0, 'J');
                    $pdf->Ln(3);
                }
                $pdf->SetY(-15);
                $pdf->SetFont('Helvetica', '', 8);
                $pdf->Cell(0, 5, (string) $pdf->PageNo(), 0, 0, 'C');
            }
        }
        return $pdf->Output('S');
    }

    private function t(string $s): string
    {
        return iconv('UTF-8', 'windows-1252//TRANSLIT', $s) ?: $s;
    }
}
