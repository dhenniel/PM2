<?php
// Dashboard_Controller.php - Handles the main application dashboard

require_once '../config/database_connection.php';
require_once '../models/Dashboard_Model.php'; 

class Dashboard_Controller {
    private $model;

    public function __construct($db_connection) {
        $this->model = new Dashboard_Model($db_connection);
    }

    // Handles the display of the main dashboard
    public function index() {
        // 1. Check User Role (Optional): Ensure user has access to dashboard
        // if (!isset($_SESSION['role']) || $_SESSION['role'] === 'guest') {
        //    header("Location: index.php?controller=Auth&action=login");
        //    exit();
        // }
        
        // 2. Call the Model to fetch aggregated dashboard counts
        $dashboard_counts = $this->model->getDashboardCounts();
        
        // 3. Prepare data for the view
        $view = 'main_dashboard'; // Corresponds to /views/main_dashboard.php
        $page_title = "Logistics Overview";
        
        // Data to be passed to the view (will be extracted in index.php router)
        return [
            'view' => $view,
            'title' => $page_title,
            'data' => [
                'total_requisitions' => $dashboard_counts['total_requisitions'],
                'active_projects' => $dashboard_counts['active_projects'],
                'total_assets' => $dashboard_counts['total_assets'],
                'total_documents' => $dashboard_counts['total_documents'],
                'total_items' => $dashboard_counts['total_items']
            ]
        ];
    }
    
    // You can add other specific dashboard actions here
}
?>