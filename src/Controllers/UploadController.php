<?php
require_once '../src/Services/PDFReader.php';
require_once '../src/Services/EditalProcessor.php';
require_once '../src/Utils/FileUpload.php';

class UploadController {
    private $pdfReader;
    private $editalProcessor;
    private $fileUpload;
    
    public function __construct() {
        $this->pdfReader = new PDFReader();
        $this->editalProcessor = new EditalProcessor();
        $this->fileUpload = new FileUpload();
    }
    
    public function showUploadForm() {
        include '../views/upload.php';
    }
    
    public function processUpload() {
        try {
            if (!isset($_FILES['pdf_file'])) {
                throw new Exception("Nenhum arquivo foi enviado");
            }
            
            // Upload do arquivo
            $uploadResult = $this->fileUpload->uploadPDF($_FILES['pdf_file']);
            
            if (!$uploadResult['success']) {
                throw new Exception($uploadResult['message']);
            }
            
            // Extrair texto do PDF
            $text = $this->pdfReader->extractText($uploadResult['file_path']);
            
            // Processar o edital
            $editalData = $this->editalProcessor->processText($text);
            
            // Salvar no banco
            $editalId = $this->editalProcessor->saveToDatabase($editalData, $uploadResult['file_path']);
            
            // Resposta de sucesso
            $response = [
                'success' => true,
                'message' => 'Edital processado com sucesso!',
                'edital_id' => $editalId
            ];
            
            if (isset($_GET['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode($response);
            } else {
                $_SESSION['message'] = $response['message'];
                header("Location: ?page=editais");
            }
            
        } catch(Exception $e) {
            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
            
            if (isset($_GET['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode($response);
            } else {
                $_SESSION['error'] = $response['message'];
                header("Location: ?page=upload");
            }
        }
    }
}
?>