<?php

namespace App\Lib;
use Dompdf\Dompdf;
class GeneratePdf
{
    private $orentation;
    private $size;
    public function __construct($size,$orentation)
    {
        $this->size=$size;
        $this->orentation=$orentation;
    }

    public function generatePDF($html,$filename){
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

    // (Optional) Setup the paper size and orientation
        $dompdf->setPaper($this->size, $this->orentation);

    // Render the HTML as PDF
        $dompdf->render();

    // Output the generated PDF to Browser
        $dompdf->stream($filename.'.pdf');
    }
}