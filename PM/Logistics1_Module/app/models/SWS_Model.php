<?php
// SWS_Model.php - Smart Warehousing System

class SWS_Model {
    private $db;

    public function __construct($db_connection) {
        // Store the MySQLi database connection object
        $this->db = $db_connection;
    }
    
    // --- NEW METHOD FOR DASHBOARD STATS ---

    /**
     * Retrieves the total count of all inventory items (sum of quantities) 
     * for the main dashboard overview.
     * Corresponds to the 'Warehousing' box count.
     * @return int Total sum of all stock quantities.
     */
    public function getTotalItems() {
        // Assuming your inventory table is named 'sws_inventory'
        $sql = "SELECT SUM(quantity) as total_items FROM sws_inventory";
        $result = $this->db->query($sql);

        if ($result && $row = $result->fetch_assoc()) {
            return (int)($row['total_items'] ?? 0);
        }
        return 0;
    }
    
    // --- CRITICAL FIX: ADDING THE MISSING METHOD ---

    /**
     * Retrieves details for a single inventory item by ID.
     * This method is called by SWS_Controller::updateStock to pre-fill the form.
     * @param int $item_id The ID of the item to retrieve.
     * @return array|null The item details or null if not found.
     */
    public function getItemDetails($item_id) {
        $stmt = $this->db->prepare("SELECT id, item_name, quantity, location FROM sws_inventory WHERE id = ?");
        $stmt->bind_param("i", $item_id); // i: integer
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result && $result->num_rows === 1) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    // --- EXISTING METHODS IMPLEMENTED ---

    /**
     * Retrieves all inventory items and their current stock levels.
     * @return array List of all inventory items.
     */
    public function getAllInventoryItems() {
        $sql = "SELECT id, item_name, quantity, location FROM sws_inventory ORDER BY item_name";
        $result = $this->db->query($sql);

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return []; 
    }

    /**
     * Inserts a new item into the inventory table.
     * @return bool True on success, false on failure.
     */
    public function insertNewItem($name, $quantity, $location) {
        // Use prepared statements for security (prevents SQL injection)
        $stmt = $this->db->prepare("INSERT INTO sws_inventory (item_name, quantity, location) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $name, $quantity, $location); // s: string, i: integer, s: string

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }

    /**
     * Updates the stock quantity for an existing item.
     * @return bool True on success, false on failure.
     */
    public function updateStock($item_id, $new_quantity) {
        // Update the inventory table
        $stmt = $this->db->prepare("UPDATE sws_inventory SET quantity = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_quantity, $item_id);

        $success = $stmt->execute();
        $stmt->close();
        
        return $success;
    }

    /**
     * Retrieves transaction history (in/out movements) for audit.
     * @return array List of transactions.
     */
    public function getInventoryHistory($item_id = null) {
        $sql = "SELECT * FROM sws_transactions ";
        
        if ($item_id !== null) {
            // Use prepared statement if item_id is specified
            $stmt = $this->db->prepare($sql . " WHERE item_id = ? ORDER BY transaction_date DESC");
            $stmt->bind_param("i", $item_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();
        } else {
            // Otherwise, get all history
            $result = $this->db->query($sql . " ORDER BY transaction_date DESC");
        }

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }
}
?>