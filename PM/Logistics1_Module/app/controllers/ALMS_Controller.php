<?php
// ALMS_Controller.php - Asset Lifecycle & Maintenance System Controller

require_once '../config/database_connection.php';
require_once '../models/ALMS_Model.php';

class ALMS_Controller {
    private $model;

    public function __construct($db_connection) {
        $this->model = new ALMS_Model($db_connection);
    }

    /**
     * Handles the main ALMS dashboard (list of all active assets).
     */
    public function index() {
        // 1. Fetches list of all active registered assets from Model
        $assets = $this->model->getAllAssets();
        
        // 2. Prepare the result for the View
        return [
            'view' => 'ALMS_asset_register', // Corresponds to /views/ALMS/ALMS_asset_register.php
            'title' => 'ALMS Asset Register',
            'data' => ['assets' => $assets]
        ];
    }

    /**
     * Handles registration of a new asset (e.g., truck, equipment).
     */
    public function registerAsset() {
        // If the request is a POST (form submission)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // 1. Sanitize and Validate Input:
            $asset_tag = filter_input(INPUT_POST, 'asset_tag', FILTER_SANITIZE_STRING);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $serial_number = filter_input(INPUT_POST, 'serial_number', FILTER_SANITIZE_STRING);
            $purchase_date = filter_input(INPUT_POST, 'purchase_date', FILTER_SANITIZE_STRING);

            if (empty($asset_tag) || empty($name)) {
                $_SESSION['error'] = "Asset Tag and Name are required fields.";
                header("Location: index.php?controller=ALMS&action=registerAsset");
                exit();
            }

            // 2. Call the Model to insert the new asset
            if ($this->model->registerAsset($asset_tag, $name, $serial_number, $purchase_date)) {
                $_SESSION['success'] = "Asset '{$name}' registered successfully.";
                header("Location: index.php?controller=ALMS&action=index");
                exit();
            } else {
                $_SESSION['error'] = "Failed to register asset. Serial number or tag may already exist.";
            }
        } 
        
        // For GET request, display the registration form view
        return [
            'view' => 'ALMS_register_form', 
            'title' => 'Register New Asset',
            'data' => []
        ];
    }

    /**
     * Handles scheduling a maintenance task or marking a task as complete.
     */
    public function scheduleMaintenance() {
        // Handles POST submission (for scheduling OR completing)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $action = filter_input(INPUT_POST, 'action_type', FILTER_SANITIZE_STRING); // 'schedule' or 'complete'
            
            if ($action === 'schedule') {
                // Logic to schedule a NEW task (Requires a method in ALMS_Model::scheduleTask)
                $asset_id = filter_input(INPUT_POST, 'asset_id', FILTER_VALIDATE_INT);
                $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
                $due_date = filter_input(INPUT_POST, 'due_date', FILTER_SANITIZE_STRING);
                
                // Assuming you add a scheduleTask method to the model
                // if ($this->model->scheduleTask($asset_id, $description, $due_date)) {
                //     $_SESSION['success'] = "Maintenance task scheduled.";
                // } else {
                //     $_SESSION['error'] = "Failed to schedule maintenance.";
                // }
                
            } elseif ($action === 'complete') {
                // Logic to mark an EXISTING task as complete
                $task_id = filter_input(INPUT_POST, 'task_id', FILTER_VALIDATE_INT);
                $cost = filter_input(INPUT_POST, 'cost', FILTER_VALIDATE_FLOAT);
                $details = filter_input(INPUT_POST, 'details', FILTER_SANITIZE_STRING);
                
                if ($task_id && $this->model->completeMaintenance($task_id, $cost, $details)) {
                    $_SESSION['success'] = "Maintenance task marked complete.";
                } else {
                    $_SESSION['error'] = "Failed to complete maintenance task.";
                }
            }
        }
        
        // Redirect back to the index or a specific maintenance view
        header("Location: index.php?controller=ALMS&action=viewMaintenance");
        exit();
    }

    /**
     * Handles viewing the maintenance history for a specific asset.
     */
    public function viewAssetHistory() {
        $asset_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if ($asset_id) {
            // 1. Fetches all maintenance logs for the asset
            $history = $this->model->getMaintenanceSchedule($asset_id);
            
            // 2. Prepare the result for the View
            return [
                'view' => 'ALMS_asset_history', // You must create this view
                'title' => "Maintenance History for Asset #$asset_id",
                'data' => ['history' => $history]
            ];
        }

        // If no ID is provided, show the full maintenance schedule
        $schedule = $this->model->getMaintenanceSchedule(); 
        return [
            'view' => 'ALMS_maintenance_schedule', 
            'title' => "Full Maintenance Schedule",
            'data' => ['schedule' => $schedule]
        ];
    }
}
?>