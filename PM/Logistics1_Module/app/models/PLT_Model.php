<?php
// PLT_Model.php - Project Logistics Tracker

class PLT_Model {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    // --- NEW METHOD FOR DASHBOARD STATS ---

    /**
     * Retrieves the count of all active logistics projects/shipments 
     * for the main dashboard overview.
     * Corresponds to the 'Logistics' box count.
     * @return int Total number of shipments not yet marked 'Delivered'.
     */
    public function countActiveShipments() {
        // Count shipments where the status indicates it is still in transit or pending.
        $sql = "SELECT COUNT(id) as active_projects FROM plt_shipments WHERE status NOT IN ('Delivered', 'Cancelled')";
        $result = $this->db->query($sql);

        if ($result && $row = $result->fetch_assoc()) {
            return (int)($row['active_projects'] ?? 0);
        }
        return 0;
    }

    // --- EXISTING METHODS IMPLEMENTED ---

    /**
     * Retrieves all active logistics projects/shipments.
     * @return array List of active shipments.
     */
    public function getAllActiveShipments() {
        $sql = "SELECT * FROM plt_shipments WHERE status NOT IN ('Delivered', 'Cancelled') ORDER BY start_date DESC";
        $result = $this->db->query($sql);
        
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

    /**
     * Inserts a new shipment tracking entry.
     * @return bool True on success, false on failure.
     */
    public function createShipment($project_name, $origin, $destination) {
        // Default status is 'Pending' or 'Scheduled'
        $default_status = 'Scheduled';
        $stmt = $this->db->prepare("INSERT INTO plt_shipments (project_name, origin, destination, status, start_date) VALUES (?, ?, ?, ?, NOW())");
        // s: string, s: string, s: string, s: string
        $stmt->bind_param("ssss", $project_name, $origin, $destination, $default_status); 

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }

    /**
     * Adds a new tracking event (timestamp, location, status) to a shipment.
     * @return bool True on success, false on failure.
     */
    public function addTrackingUpdate($shipment_id, $status, $location) {
        // Insert the tracking event into the updates table
        $stmt = $this->db->prepare("INSERT INTO plt_tracking_updates (shipment_id, status, location, update_time) VALUES (?, ?, ?, NOW())");
        // i: integer, s: string, s: string
        $stmt->bind_param("iss", $shipment_id, $status, $location);
        
        $success = $stmt->execute();
        $stmt->close();
        
        // CRITICAL: Update the main shipment status as well (as the status changes)
        if ($success) {
            $update_stmt = $this->db->prepare("UPDATE plt_shipments SET status = ?, last_updated = NOW() WHERE id = ?");
            $update_stmt->bind_param("si", $status, $shipment_id);
            $update_stmt->execute();
            $update_stmt->close();
        }
        
        return $success;
    }

    /**
     * Retrieves all tracking updates for a specific shipment ID.
     * @return array List of tracking updates.
     */
    public function getShipmentHistory($shipment_id) {
        $stmt = $this->db->prepare("SELECT * FROM plt_tracking_updates WHERE shipment_id = ? ORDER BY update_time DESC");
        $stmt->bind_param("i", $shipment_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }
}
?>