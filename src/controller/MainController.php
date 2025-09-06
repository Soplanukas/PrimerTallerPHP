<?php
namespace App\Controller;

use App\Model\Calculator;
use App\Model\Employee;
use Dompdf\Dompdf;
use Intervention\Image\ImageManagerStatic as Image;

class MainController
{
    protected Calculator $calc;

    public function __construct()
    {
        $this->calc = new Calculator();

        Image::configure(['driver' => 'gd']);
    }

    public function home(){
        require_once __DIR__ . '/../../views/home.php';
    }

    public function showEmployeeForm(){
        require_once __DIR__ . '/../../views/employee_form.php';
    }

    public function handEmployeeSubmit(){
        // Esta parte es para crear un objeto employee con daticos del formulario

        $name = $_POST['name'] ?? 'sin nombre';
        $salary = (float) ($_POST['salary'] ?? 0);
        $dept = $_POST['department'] ?? 'general';

        $employee = new Employee($name, $salary, $dept);

        // Calcular el interes compuesto

        $principal = (float) ($_POST['principal'] ?? 1000);
        $rate = (float) ($_POST['rate'] ?? 0.05);
        $periods = (int) ($_POST['periods'] ?? 1);
        $compound = $this->calc->compoundInterest($principal, $rate, $periods);

        // Procesar la imagen

        $imageInfo = null;

        if(!empty($_FILES['photo']['tmp_name'])){
            $uploaded = $_FILES['photo'];
            $targetDir = __DIR__ . '/../../public/uploads/';
            if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            $filename = time() . '-' . basename($uploaded['name']);
            $dest = $targetDir . $filename;
            // modificar tamaño y guardar

            $img = Image::make($uploaded['tmp_name']) -> resize(300, 300, function($constraint){
                $constraint->aspectRatio();
            });

            $img->save($dest);
            $imageInfo = [
                'filename' => $filename,
                'path' => '/uploads/' . $filename,
                'width' => $img->width(),
                'height' => $img->height(),
                'mime' => $img->mime()
            ];
        }

        //Generar pdfisito

        if(!empty($_POST['generate_pdf'])){
            $html = '<h1>Resumen del empleado</h1>';
            $html .= "<p>Nombre: {$employee->name} </p>";
            $html .= "<p>Salario bruto: $" . number_format($employee->grossSalary, 2) . "</p>";
            $html .= "<p>Salario neto: $" . number_format($employee->netSalary(), 2) . "</p>";
            $html .= "<p>Interés compuesto (ej.): $" . number_format($compound, 2) . "</p>";
            if($imageInfo){
                $imgPath = __DIR__ . '/../../public' . $imageInfo['path'];
                $imgData = base64_encode(file_get_contents($imgPath));
                $mime = mime_content_type($imgPath);

                $html .= "<p><strong>Foto del empleado:</strong></p>";
                $html .= "<img src='data:$mime;base64,$imgData' width='150' />";
            }

            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            //Pal navegador

            ob_end_clean(); // borra cualquier buffer previo

            $dompdf->stream("resumen_empleado.pdf", ["Attachment" => false]);
            exit;
        }

        require_once __DIR__ . '/../../views/result.php';
    }
}



?>