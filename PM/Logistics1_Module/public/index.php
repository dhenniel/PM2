<?php
/**
 * index.php
 * The main router and single entry point for the Logistics 1 Module.
 */

// 1. --- Initialization and Configuration ---

// Start session to store temporary user data (like success/error messages, and login status)
session_start();

// *** FIX FOR 404 NAVIGATION ERROR ***
// Define the BASE_URL constant for all view files to build absolute links.
// Adjust the path below to match your server's folder structure (e.g., '/my-app/public/').
// Based on previous errors, this path seems likely for a subdirectory installation:
define('BASE_URL', '/pm/logistics1_module/public/'); 
// Use this constant in all your <a> tags in your view files!

// Load the database configuration and establish the connection ($conn object)
// Make sure this file correctly defines $conn
require_once '../app/config/database_connection.php'; 

// Error and data containers
$controller_name = '';
$method_name = 'index'; // Default method is 'index'
$view_file = '';
$data = [];

// 2. --- Request Routing (Determining Controller and Method) ---

// Get controller and action from URL parameters.
// URL example: index.php?controller=SWS&action=addItem
$controller_name = filter_input(INPUT_GET, 'controller', FILTER_SANITIZE_STRING) ?? 'Dashboard'; 
$method_name = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) ?? 'index';

// --- Router Security Gate (CRITICAL MVC Modification) ---

// Check if the user is NOT logged in or the session ID is missing
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    
    // Allow access ONLY to the Auth Controller
    if ($controller_name !== 'Auth') {
        // If they try to access any other controller (like Dashboard, PSM, etc.),
        // force them to the Auth controller's login action.
        $controller_name = 'Auth';
        $method_name = 'login';
        // The flow continues to execute Auth_Controller::login()
    }
} else {
    // If the user IS logged in but is trying to access the login page directly, redirect them to the dashboard.
    if ($controller_name === 'Auth' && $method_name === 'login') {
        header("Location: " . BASE_URL . "index.php?controller=Dashboard&action=index");
        exit();
    }
}

// Map URL parameter to actual class name
$controller_class = $controller_name . '_Controller'; 
$controller_file = '../app/controllers/' . $controller_class . '.php';

// Check if the requested controller file exists
if (!file_exists($controller_file)) {
    // If a required controller doesn't exist, stop execution
    die("Error: Controller file not found for: " . htmlspecialchars($controller_class));
}

// Load the Controller Class definition
require_once $controller_file;


// 3. --- Controller Execution ---

// Instantiate the Controller, passing the database connection object ($conn)
$controller = new $controller_class($conn);

// Check if the requested method exists in the controller
if (!method_exists($controller, $method_name)) {
    die("Error: Action method not found: " . htmlspecialchars($method_name));
}

// Call the specified method on the controller (e.g., $controller->index())
// This method is expected to return an array containing 'view', 'data', and 'title'.
$result = $controller->$method_name();

// Extract data returned from the controller
// If the controller returns a simple string for the view (not an array), handle it
$view_file = (is_array($result) && isset($result['view'])) ? $result['view'] : $controller_name . '/' . $method_name;
$data = (is_array($result) && isset($result['data'])) ? $result['data'] : [];
$page_title = (is_array($result) && isset($result['title'])) ? $result['title'] : 'Logistics Module';


// 4. --- View Rendering ---

// The full path to the view template
// Assumes views are structured: /views/CONTROLLER_NAME/VIEW_NAME.php
$view_path = '../app/views/' . $view_file . '.php'; 

if (file_exists($view_path)) {
    // Make the data array available as individual variables in the view (optional, but common)
    extract($data); 
    
    // Include the view file to render the HTML content
    include $view_path;
} else {
    // If view file is missing
    echo "<h1>404: View Not Found</h1>";
    echo "<p>Could not find the view file: " . htmlspecialchars($view_path) . "</p>";
}


// 5. --- Cleanup ---

// Close the database connection to free up resources
$conn->close();

?>