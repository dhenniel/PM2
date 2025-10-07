<?php
// PSM_Controller.php - Procurement & Sourcing Management Controller

require_once '../config/database_connection.php';
require_once '../models/PSM_Model.php';

class PSM_Controller {
    private $model;

    public function __construct($db_connection) {
        $this->model = new PSM_Model($db_connection);
    }

    /**
     * Handles the default PSM dashboard (list of all Purchase Orders).
     */
    public function index() {
        // 1. Fetch all POs using the implemented Model method
        $orders = $this->model->getAllPurchaseOrders();
        
        // 2. Prepare the result for the View
        return [
            'view' => 'PSM_purchase_orders', // Assuming this view lists all POs
            'title' => 'PSM Purchase Orders List',
            'data' => ['orders' => $orders]
        ];
    }

    /**
     * Handles the display and submission logic for creating a new Purchase Order.
     */
    public function createPO() {
        // If the request is a POST (form submission)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // 1. Sanitize and Validate Input:
            $supplier_id = filter_input(INPUT_POST, 'supplier_id', FILTER_VALIDATE_INT);
            $description = filter_input(INPUT_POST, 'item_description', FILTER_SANITIZE_STRING);
            $amount = filter_input(INPUT_POST, 'total_amount', FILTER_VALIDATE_FLOAT);
            $date_required = filter_input(INPUT_POST, 'date_required', FILTER_SANITIZE_STRING);

            if ($supplier_id === false || $amount <= 0 || empty($description)) {
                $_SESSION['error'] = "Invalid input. Please ensure supplier, description, and amount are correct.";
                header("Location: index.php?controller=PSM&action=createPO");
                exit();
            }

            // 2. Call the Model to insert the new PO
            if ($this->model->createPO($supplier_id, $description, $amount, $date_required)) {
                $_SESSION['success'] = "Purchase Order submitted successfully for approval.";
                header("Location: index.php?controller=PSM&action=index");
                exit();
            } else {
                $_SESSION['error'] = "Failed to create Purchase Order. Database error.";
            }
        } 
        
        // For GET request, display the PO creation form
        $suppliers = $this->model->getSuppliers(); // Fetch suppliers for the dropdown list
        return [
            'view' => 'PSM_new_purchase', 
            'title' => 'Create New Purchase Order',
            'data' => ['suppliers' => $suppliers]
        ];
    }

    /**
     * Handles the logic for approving or rejecting a PO.
     * NOTE: Requires authorization checks (e.g., must be a 'Manager').
     */
    public function approvePO() {
        $po_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $action = filter_input(INPUT_GET, 'action_type', FILTER_SANITIZE_STRING); // 'approve' or 'reject'
        $new_status = '';
        
        // 1. Authorization Check (Essential for approvals!)
        // Assuming user role is stored in the session
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
            $_SESSION['error'] = "Authorization failed. You do not have permission to approve POs.";
            header("Location: index.php?controller=PSM&action=index");
            exit();
        }

        // 2. Determine New Status
        if ($action === 'approve') {
            $new_status = 'Approved';
        } elseif ($action === 'reject') {
            $new_status = 'Rejected';
        } else {
            $_SESSION['error'] = "Invalid approval action.";
            header("Location: index.php?controller=PSM&action=index");
            exit();
        }

        // 3. Call Model to Update Status
        if ($po_id && $this->model->updatePOStatus($po_id, $new_status)) {
            $_SESSION['success'] = "Purchase Order $po_id has been successfully $new_status.";
        } else {
            $_SESSION['error'] = "Failed to update PO status for ID $po_id.";
        }
        
        header("Location: index.php?controller=PSM&action=index");
        exit();
    }

    /**
     * Handles management of the supplier registry (list, add, edit).
     */
    public function manageSuppliers() {
        // Handles POST submissions for adding/editing suppliers (logic omitted for brevity)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // ... (Supplier insert/update logic would go here)
        }
        
        // Fetches all suppliers for the view
        $suppliers = $this->model->getSuppliers();
        
        return [
            'view' => 'PSM_supplier_list', 
            'title' => 'Supplier Management',
            'data' => ['suppliers' => $suppliers]
        ];
    }
}
?>