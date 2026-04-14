<?php

namespace App\Service;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\Asset\Packages;

class PDFService
{
    private $dompdf;
    private $packages;
    
    public function __construct(Packages $packages)
    {
        $this->dompdf = new Dompdf();
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont','Arial');
        $pdfOptions->set('isHtml5ParserEnabled', true);
        $pdfOptions->set('isRemoteEnabled', true);
//        $pdfOptions->set('isJavascriptEnabled ', true);
//        $pdfOptions->set('isFontSubsettingEnabled ', true);
//        $pdfOptions->set('PdfLoadSettings',true);
        $this->dompdf->setOptions($pdfOptions);
        $this->packages = $packages;
    }
    public function generatePdf($html)
    {

        $this->dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
        $this->dompdf->setPaper('A4', 'portrait');

// Render the HTML as PDF
        $this->dompdf->render();

// add pagination
        $canvas = $this->dompdf->getCanvas(); // get the canvas
// add the page number and total number of pages
        $canvas->page_script('
    $text = "$PAGE_NUM / $PAGE_COUNT";
    $pdf->text(535, 791.89, $text, \'Helvetica\', 10, array(0,0,0));
');
// Output the generated PDF to Browser

        $this->dompdf->stream('INVOICE.pdf', array('Attachment' => 0));
        exit;

    }
    public function generateBynaryPdf($html)
    {
        $this->dompdf->loadHtml($html);

        $this->dompdf->setPaper('A4', 'landscape');

        $this->dompdf->render();

        $this->dompdf->output();

    }
    public function getlogo()
    {
        $relativePath = $this->packages->getUrl('images/logo.png');
        $absolutePath = $_SERVER['DOCUMENT_ROOT'] . $relativePath;

        $type = pathinfo($absolutePath, PATHINFO_EXTENSION);
        $data = file_get_contents($absolutePath);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        return $base64;

        // $base_url_image = $base_url . "images/logo.png";
        // return $base_url_image;
    }
}