<?php
// DTRS_Model.php - Document Tracking & Logistics Records

class DTRS_Model {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // --- NEW METHOD FOR DASHBOARD STATS ---

    /**
     * Retrieves the total count of all registered documents.
     * Corresponds to the 'Documents' box count on the main dashboard.
     * @return int Total number of records in the document database.
     */
    public function getTotalDocuments() {
        // Count all records in the documents table
        $sql = "SELECT COUNT(id) as total_documents FROM dtrs_records";
        $result = $this->db->query($sql);

        if ($result && $row = $result->fetch_assoc()) {
            return (int)($row['total_documents'] ?? 0);
        }
        return 0;
    }

    // --- EXISTING METHODS IMPLEMENTED ---

    /**
     * Retrieves all document records and metadata, usually for a general list.
     * @return array List of all documents.
     */
    public function getAllDocuments() {
        $sql = "SELECT id, title, type, upload_date, filename FROM dtrs_records ORDER BY upload_date DESC LIMIT 50"; // Limit to 50 for performance
        $result = $this->db->query($sql);
        
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    /**
     * Records the metadata of a newly uploaded document.
     * @return bool True on success, false on failure.
     */
    public function recordNewDocument($title, $type, $storage_path, $user_id) {
        // Assume 'filename' column is now 'title' and we also track the actual file name/path
        $stmt = $this->db->prepare("INSERT INTO dtrs_records (title, type, storage_path, user_id, upload_date) VALUES (?, ?, ?, ?, NOW())");
        // s: string, s: string, s: string, i: integer
        $stmt->bind_param("sssi", $title, $type, $storage_path, $user_id); 

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }

    /**
     * Searches for documents based on keywords.
     * @return array List of matching document records.
     */
    public function searchDocuments($keyword) {
        // Wildcard search for broad matching
        $search_term = "%{$keyword}%";
        $stmt = $this->db->prepare("SELECT id, title, type, upload_date FROM dtrs_records WHERE title LIKE ? OR type LIKE ? OR keywords LIKE ? ORDER BY upload_date DESC");
        $stmt->bind_param("sss", $search_term, $search_term, $search_term);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    /**
     * Retrieves the file path and necessary data to download a document.
     * @return array|null Document data or null if not found.
     */
    public function getDocumentPath($document_id) {
        $stmt = $this->db->prepare("SELECT title, storage_path, filename FROM dtrs_records WHERE id = ?");
        $stmt->bind_param("i", $document_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            return $result->fetch_assoc();
        }
        return null;
    }
}
?>