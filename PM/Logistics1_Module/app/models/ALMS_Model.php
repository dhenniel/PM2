<?php
// ALMS_Model.php - Asset Lifecycle & Maintenance System

class ALMS_Model {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // --- NEW METHOD FOR DASHBOARD STATS ---

    /**
     * Retrieves the total count of all registered assets.
     * Corresponds to the 'Assets' box count on the main dashboard.
     * @return int Total number of assets currently registered.
     */
    public function getTotalAssets() {
        // Count all assets in the assets table
        $sql = "SELECT COUNT(id) as total_assets FROM alms_assets WHERE status = 'Active'";
        $result = $this->db->query($sql);

        if ($result && $row = $result->fetch_assoc()) {
            return (int)($row['total_assets'] ?? 0);
        }
        return 0;
    }

    // --- EXISTING METHODS IMPLEMENTED ---

    /**
     * Retrieves all registered assets (e.g., vehicles, equipment).
     * @return array List of all active assets.
     */
    public function getAllAssets() {
        $sql = "SELECT * FROM alms_assets WHERE status = 'Active' ORDER BY asset_tag ASC";
        $result = $this->db->query($sql);

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    /**
     * Registers a new asset in the system.
     * @return bool True on success, false on failure.
     */
    public function registerAsset($asset_tag, $name, $serial_number, $purchase_date) {
        // Default status is 'Active'
        $stmt = $this->db->prepare("INSERT INTO alms_assets (asset_tag, name, serial_number, purchase_date, status) VALUES (?, ?, ?, ?, 'Active')");
        // s: string, s: string, s: string, s: string
        $stmt->bind_param("ssss", $asset_tag, $name, $serial_number, $purchase_date); 

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }

    /**
     * Retrieves a list of maintenance tasks, optionally filtered by asset ID.
     * @return array List of maintenance logs.
     */
    public function getMaintenanceSchedule($asset_id = null) {
        $sql = "SELECT * FROM alms_maintenance ";
        
        if ($asset_id !== null) {
            // Use prepared statement for specific asset
            $stmt = $this->db->prepare($sql . " WHERE asset_id = ? ORDER BY due_date ASC");
            $stmt->bind_param("i", $asset_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
        } else {
            // Get all tasks (all maintenance logs)
            $result = $this->db->query($sql . " ORDER BY due_date ASC");
        }

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    /**
     * Marks a maintenance task as complete and records details.
     * @return bool True on success, false on failure.
     */
    public function completeMaintenance($task_id, $cost, $details) {
        $stmt = $this->db->prepare("UPDATE alms_maintenance SET status = 'Complete', cost = ?, details = ?, completion_date = NOW() WHERE id = ?");
        // d: double/decimal, s: string, i: integer
        $stmt->bind_param("dsi", $cost, $details, $task_id);

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }
}
?>