<?php
// Dashboard_Model.php - Gathers aggregated data for the main dashboard

// Include all other module models to access their data retrieval methods
require_once 'SWS_Model.php';
require_once 'PSM_Model.php';
require_once 'PLT_Model.php';
require_once 'ALMS_Model.php';
require_once 'DTRS_Model.php';

class Dashboard_Model {
    private $db;
    private $swsModel;
    private $psmModel;
    private $pltModel;
    private $almsModel;
    private $dtrsModel;

    public function __construct($db_connection) {
        $this->db = $db_connection;
        // Instantiate all individual module models
        $this->swsModel = new SWS_Model($db_connection);
        $this->psmModel = new PSM_Model($db_connection);
        $this->pltModel = new PLT_Model($db_connection);
        $this->almsModel = new ALMS_Model($db_connection);
        $this->dtrsModel = new DTRS_Model($db_connection);
    }

    // Fetches all summary counts for the dashboard overview boxes
    public function getDashboardCounts() {
        $counts = [];

        // Example: Get total items from SWS
        // You'll need to implement count methods in each individual model (e.g., SWS_Model::getTotalItems())
        $counts['total_items'] = $this->swsModel->getTotalItems(); 
        $counts['total_requisitions'] = $this->psmModel->getTotalRequisitions();
        $counts['active_projects'] = $this->pltModel->countActiveShipments();
        $counts['total_assets'] = $this->almsModel->getTotalAssets();
        $counts['total_documents'] = $this->dtrsModel->getTotalDocuments();

        return $counts;
    }
    
    // You might add other aggregation methods here if needed
}
?>