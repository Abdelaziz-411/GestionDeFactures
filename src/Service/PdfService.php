<?php
namespace App\Service;

use Dompdf\Dompdf;

class PdfService
{
    public function render(string $html): string
    {
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->render();
        return $dompdf->output();
    }
}
