<?php
// Auth_Controller.php

require_once '../config/database_connection.php';
require_once '../models/User_Model.php'; // Or whatever your user model is named

class Auth_Controller {
    private $model;

    public function __construct($db_connection) {
        $this->model = new User_Model($db_connection);
    }

    public function login() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // 1. Validate credentials via the User Model
            // FIX: Changed from verifyUserCredentials to the implemented method verifyUser
            $user = $this->model->verifyUser($username, $password); 

            if ($user) {
                // 2. SUCCESS: Start session and set session variables
                // Note: session_start() should ideally be done once at the beginning of the request cycle (e.g., in index.php)
                // but is placed here for robustness in a single file controller scenario.
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'] ?? 'default'; 
                
                // 3. CRITICAL CHANGE: Redirect to the new Dashboard controller
                header("Location: index.php?controller=Dashboard&action=index");
                exit();
            } else {
                // FAILURE: Set an error message and redirect back to login
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['login_error'] = "Invalid username or password.";
                header("Location: ../public/login.php");
                exit();
            }
        }
        
        // Handle GET request (if user navigates directly to the login action)
        // Usually, this just displays the login form.
        include '../public/login.php'; 
    }

    public function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        
        // Redirect to the login page
        header("Location: ../public/login.php");
        exit();
    }
}
?>