<?php
// PSM_Model.php - Procurement & Sourcing Management

class PSM_Model {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }
    
    // --- NEW METHOD FOR DASHBOARD STATS ---

    /**
     * Retrieves the count of all active or pending requisitions/POs 
     * for the main dashboard overview.
     * Corresponds to the 'Procurement' box count.
     * @return int Total number of active purchase orders.
     */
    public function getTotalRequisitions() {
        // Assuming 'psm_purchase_orders' stores the requisitions/POs
        // We typically count open (not yet fully received or cancelled) POs.
        $sql = "SELECT COUNT(id) as total_requisitions FROM psm_purchase_orders WHERE status IN ('Pending', 'Approved', 'Ordered')";
        $result = $this->db->query($sql);

        if ($result && $row = $result->fetch_assoc()) {
            return (int)($row['total_requisitions'] ?? 0);
        }
        return 0;
    }

    // --- EXISTING METHODS IMPLEMENTED ---

    /**
     * Retrieves a list of all current and historical Purchase Orders (POs).
     * @return array List of POs.
     */
    public function getAllPurchaseOrders() {
        // Fetches PO details, joining with suppliers table to get the name
        $sql = "SELECT po.*, s.supplier_name FROM psm_purchase_orders po JOIN psm_suppliers s ON po.supplier_id = s.id ORDER BY po.date_created DESC";
        $result = $this->db->query($sql);

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    /**
     * Inserts a new PO record into the database.
     * @return bool True on success, false on failure.
     */
    public function createPO($supplier_id, $description, $amount, $date_required) {
        // Default status is 'Pending'
        $stmt = $this->db->prepare("INSERT INTO psm_purchase_orders (supplier_id, description, total_amount, date_required, status) VALUES (?, ?, ?, ?, 'Pending')");
        // i: integer, s: string, d: double, s: string (for date_required)
        $stmt->bind_param("isds", $supplier_id, $description, $amount, $date_required); 

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }

    /**
     * Updates the status of a PO (e.g., Pending, Approved, Received).
     * @return bool True on success, false on failure.
     */
    public function updatePOStatus($po_id, $new_status) {
        $stmt = $this->db->prepare("UPDATE psm_purchase_orders SET status = ?, date_updated = NOW() WHERE id = ?");
        // s: string (status), i: integer (id)
        $stmt->bind_param("si", $new_status, $po_id);

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }

    /**
     * Retrieves a list of registered suppliers.
     * @return array List of suppliers.
     */
    public function getSuppliers() {
        $sql = "SELECT id, supplier_name, contact_person, email FROM psm_suppliers ORDER BY supplier_name ASC";
        $result = $this->db->query($sql);

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }
}
?>