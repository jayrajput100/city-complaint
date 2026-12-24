<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * CodeIgniter PDF Library
 *
 * @package            CodeIgniter
 * @subpackage        Libraries
 * @category        Libraries
 * @author            Muhanz
 * @license            MIT License
 * @link            https://github.com/hanzzame/ci3-pdf-generator-library
 *
 */

require_once dirname(__FILE__) . '/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf_ssl
{
    public function create($html, $filename)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ]);
        $dompdf->setHttpContext($context);
        $dompdf->loadHtml($html);

        $dompdf->render();

        $output = $dompdf->output();
        // file_put_contents('filename.pdf', $output);
        // $dompdf->stream($filename . '.pdf');

        $upload_path = PDF_UPLOAD_PATH . $filename . '.pdf';
        file_put_contents($upload_path, $output);
    }
}
