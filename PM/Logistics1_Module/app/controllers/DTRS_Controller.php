<?php
// DTRS_Controller.php - Document Tracking & Logistics Records Controller

require_once '../config/database_connection.php';
require_once '../models/DTRS_Model.php';

// Define the root directory for document storage (relative to index.php)
const UPLOAD_DIR = '../storage/documents/';

class DTRS_Controller {
    private $model;

    public function __construct($db_connection) {
        $this->model = new DTRS_Model($db_connection);
    }

    /**
     * Handles the main DTRS interface (e.g., list of recent documents).
     */
    public function index() {
        // 1. Fetches a list of recent document records from Model
        $documents = $this->model->getAllDocuments();
        
        // 2. Prepare the result for the View
        return [
            'view' => 'DTRS_document_list', // Corresponds to /views/DTRS/DTRS_document_list.php
            'title' => 'DTRS Document Registry',
            'data' => ['documents' => $documents]
        ];
    }

    /**
     * Handles the process of uploading a new document.
     */
    public function uploadDocument() {
        // If the request is a POST (form submission)
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['document_file'])) {
            
            $file = $_FILES['document_file'];
            $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
            $type = filter_input(INPUT_POST, 'document_type', FILTER_SANITIZE_STRING);
            
            // Basic file validation
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['error'] = "File upload failed with error code: " . $file['error'];
            } elseif (empty($title) || empty($type)) {
                 $_SESSION['error'] = "Document title and type are required.";
            } else {
                
                // Securely name the file (use UUID or timestamp + original extension)
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $storage_filename = time() . '_' . uniqid() . '.' . $extension;
                $storage_path = UPLOAD_DIR . $storage_filename;
                
                // 1. Attempt to move the uploaded file to the permanent storage location
                if (move_uploaded_file($file['tmp_name'], $storage_path)) {
                    
                    // 2. Call Model to record metadata
                    // NOTE: Assumes user_id is available in the session
                    $user_id = $_SESSION['user_id'] ?? 0; 
                    
                    if ($this->model->recordNewDocument($title, $type, $storage_path, $user_id)) {
                        $_SESSION['success'] = "Document '{$title}' uploaded and recorded successfully.";
                        header("Location: index.php?controller=DTRS&action=index");
                        exit();
                    } else {
                        // Cleanup: delete the file if database record failed
                        unlink($storage_path); 
                        $_SESSION['error'] = "File uploaded, but failed to record in database.";
                    }
                } else {
                    $_SESSION['error'] = "Failed to move uploaded file to server storage.";
                }
            }
            
            // Redirect back to the upload form on error
            header("Location: index.php?controller=DTRS&action=uploadDocument");
            exit();
        }
        
        // For GET request, display the upload form view (you must create this view)
        return [
            'view' => 'DTRS_upload_form', 
            'title' => 'Upload New Document',
            'data' => []
        ];
    }

    /**
     * Handles searching the document database by keywords or type.
     */
    public function searchDocuments() {
        $keyword = filter_input(INPUT_GET, 'keyword', FILTER_SANITIZE_STRING);
        
        if (!empty($keyword)) {
            // 1. Passes search terms to Model and returns filtered results
            $documents = $this->model->searchDocuments($keyword);
            $title = "DTRS Search Results for '{$keyword}'";
        } else {
            // If search is empty, show the main list (like index())
            $documents = $this->model->getAllDocuments();
            $title = "DTRS Document Registry";
        }
        
        return [
            'view' => 'DTRS_document_list',
            'title' => $title,
            'data' => ['documents' => $documents]
        ];
    }

    /**
     * Handles the secure download or viewing of a document.
     */
    public function downloadDocument() {
        $document_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($document_id) {
            // 1. Fetch the file path from the Model
            $doc_data = $this->model->getDocumentPath($document_id);
            
            if ($doc_data && file_exists($doc_data['storage_path'])) {
                $file_path = $doc_data['storage_path'];
                $file_name = $doc_data['title'] . '.' . pathinfo($file_path, PATHINFO_EXTENSION); // Use title for display name

                // 2. Send the file content to the browser (secure download headers)
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($file_path));
                
                // Clear output buffer and read the file
                ob_clean();
                flush();
                readfile($file_path);
                exit;

            } else {
                $_SESSION['error'] = "File not found or record is missing.";
            }
        } else {
            $_SESSION['error'] = "Invalid document ID.";
        }
        
        header("Location: index.php?controller=DTRS&action=index");
        exit();
    }
}
?>