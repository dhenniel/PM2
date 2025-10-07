<?php
// SWS_Controller.php - Smart Warehousing System Controller

require_once '../config/database_connection.php';
require_once '../models/SWS_Model.php';

class SWS_Controller {
    private $model;

    public function __construct($db_connection) {
        // Initialize the Model, passing the active database connection
        $this->model = new SWS_Model($db_connection);
    }

    /**
     * Handles the display of the main SWS inventory dashboard (inventory list).
     */
    public function index() {
        // 1. Call the Model to fetch data (e.g., all inventory items)
        $inventory_data = $this->model->getAllInventoryItems();
        
        // 2. Prepare the result for the View
        $view = 'SWS_dashboard'; // Corresponds to /views/SWS/SWS_dashboard.php
        $page_title = "SWS Inventory Dashboard";
        
        // 3. Return the array to the main router (index.php)
        return [
            'view' => $view,
            'title' => $page_title,
            'data' => [
                'inventory' => $inventory_data // The data fetched from the database
            ]
        ];
    }

    /**
     * Handles the display and submission logic for adding a new item to inventory.
     */
    public function addItem() {
        // If the request is a POST (form submission)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // 1. Sanitize and Validate Input:
            $item_name = filter_input(INPUT_POST, 'item_name', FILTER_SANITIZE_STRING);
            $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
            $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_STRING);

            if (empty($item_name) || $quantity === false || $quantity <= 0) {
                // Use session to store error message
                $_SESSION['error'] = "Invalid item name or quantity. Please check your input.";
                header("Location: index.php?controller=SWS&action=addItem");
                exit();
            }
            
            // 2. Call the Model to process the data
            if ($this->model->insertNewItem($item_name, $quantity, $location)) {
                // Success: Redirect to the dashboard
                $_SESSION['success'] = "New item added successfully to inventory!";
                header("Location: index.php?controller=SWS&action=index");
                exit();
            } else {
                // Failure: Redirect back to the form
                $_SESSION['error'] = "Failed to add item. Database error.";
                header("Location: index.php?controller=SWS&action=addItem");
                exit();
            }
        } 
        
        // If the request is GET, display the input form
        return [
            'view' => 'SWS_inventory_form', // Corresponds to /views/SWS/SWS_inventory_form.php
            'title' => 'Add New Inventory Item',
            'data' => []
        ];
    }

    /**
     * Handles logic for updating stock levels or location.
     */
    public function updateStock() {
        // Handles POST submission to update data
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
            $new_quantity = filter_input(INPUT_POST, 'new_quantity', FILTER_VALIDATE_INT);
            
            if ($item_id === false || $new_quantity === false || $new_quantity < 0) {
                $_SESSION['error'] = "Invalid ID or quantity for update.";
                header("Location: index.php?controller=SWS&action=index");
                exit();
            }

            // Call the Model's updated method
            if ($this->model->updateStock($item_id, $new_quantity)) {
                $_SESSION['success'] = "Stock level updated successfully!";
            } else {
                $_SESSION['error'] = "Stock update failed. Item may not exist.";
            }
            
            header("Location: index.php?controller=SWS&action=index");
            exit();

        } else {
            // Handles GET request (e.g., to fetch current details for a form)
            $item_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            
            if ($item_id) {
                $item_details = $this->model->getItemDetails($item_id); // Assuming you add this simple getter to the Model
                
                return [
                    'view' => 'SWS_update_form', // You must create this view
                    'title' => 'Update Stock',
                    'data' => ['item' => $item_details]
                ];
            }
            
            header("Location: index.php?controller=SWS&action=index");
            exit();
        }
    }

    /**
     * Handles displaying detailed stock history (transactions).
     */
    public function viewHistory() {
        // Optional: Filter history by item ID if passed in GET request
        $item_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        // 1. Get transaction data from the Model
        $history_data = $this->model->getInventoryHistory($item_id);

        // 2. Return the data to a new view
        return [
            'view' => 'SWS_history_view', // You must create this view
            'title' => 'SWS Transaction History',
            'data' => [
                'history' => $history_data
            ]
        ];
    }
}
?>