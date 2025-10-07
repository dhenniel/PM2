<?php
// PLT_Controller.php - Project Logistics Tracker Controller

require_once '../config/database_connection.php';
require_once '../models/PLT_Model.php';

class PLT_Controller {
    private $model;

    public function __construct($db_connection) {
        $this->model = new PLT_Model($db_connection);
    }

    /**
     * Handles the main PLT dashboard (list of active projects/shipments).
     */
    public function index() {
        // 1. Fetch all active shipments using the Model
        $shipments = $this->model->getAllActiveShipments();
        
        // 2. Prepare the result for the View
        return [
            'view' => 'PLT_tracker_view', // Corresponds to /views/PLT/PLT_tracker_view.php
            'title' => 'PLT Active Shipments',
            'data' => ['shipments' => $shipments]
        ];
    }

    /**
     * Handles the display and submission logic for creating a new shipment.
     */
    public function createShipment() {
        // If the request is a POST (form submission)
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            
            // 1. Sanitize and Validate Input:
            $project_name = filter_input(INPUT_POST, 'project_name', FILTER_SANITIZE_STRING);
            $origin = filter_input(INPUT_POST, 'origin', FILTER_SANITIZE_STRING);
            $destination = filter_input(INPUT_POST, 'destination', FILTER_SANITIZE_STRING);

            if (empty($project_name) || empty($origin) || empty($destination)) {
                $_SESSION['error'] = "All fields are required to create a shipment.";
                header("Location: index.php?controller=PLT&action=createShipment");
                exit();
            }

            // 2. Call the Model to insert the new shipment
            if ($this->model->createShipment($project_name, $origin, $destination)) {
                $_SESSION['success'] = "New shipment tracking successfully started.";
                header("Location: index.php?controller=PLT&action=index");
                exit();
            } else {
                $_SESSION['error'] = "Failed to start shipment tracking. Database error.";
            }
        } 
        
        // For GET request, display the creation form view (you must create this view)
        return [
            'view' => 'PLT_create_form', 
            'title' => 'Create New Shipment',
            'data' => []
        ];
    }

    /**
     * Handles the update of a shipment's status (e.g., In Transit, Delivered).
     */
    public function updateStatus() {
        // Assume this action is triggered by a POST from a form/modal
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $shipment_id = filter_input(INPUT_POST, 'shipment_id', FILTER_VALIDATE_INT);
            $status = filter_input(INPUT_POST, 'new_status', FILTER_SANITIZE_STRING);
            $location = filter_input(INPUT_POST, 'location', FILTER_SANITIZE_STRING);
            
            if ($shipment_id === false || empty($status)) {
                $_SESSION['error'] = "Invalid shipment ID or status for update.";
                header("Location: index.php?controller=PLT&action=index");
                exit();
            }

            // Call the Model to add the tracking update (which also updates the main shipment status)
            if ($this->model->addTrackingUpdate($shipment_id, $status, $location)) {
                $_SESSION['success'] = "Shipment status updated to: " . htmlspecialchars($status);
            } else {
                $_SESSION['error'] = "Failed to record tracking update.";
            }
        }
        
        // Redirect back to the shipment list or the detailed view
        header("Location: index.php?controller=PLT&action=index");
        exit();
    }

    /**
     * Handles fetching detailed tracking information for a single ID.
     */
    public function getTrackingDetails() {
        $shipment_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if ($shipment_id) {
            // Fetch tracking history
            $history = $this->model->getShipmentHistory($shipment_id);
            
            // You may also want to fetch the main shipment details here
            // $shipment = $this->model->getShipmentDetails($shipment_id); 
            
            return [
                'view' => 'PLT_details_view', // You must create this view
                'title' => "Tracking Details for Shipment #$shipment_id",
                'data' => [
                    'history' => $history,
                    // 'shipment' => $shipment 
                ]
            ];
        }

        $_SESSION['error'] = "Invalid shipment ID requested.";
        header("Location: index.php?controller=PLT&action=index");
        exit();
    }
}
?>