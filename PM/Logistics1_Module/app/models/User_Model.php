<?php
// User_Model.php - Manages User Database Interactions (Authentication/Authorization)

class User_Model {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    /**
     * Checks username and hashed password against the database.
     * @return array|false The user record if credentials are valid, false otherwise.
     */
    public function verifyUser($username, $password) {
        // Prepare a statement to prevent SQL injection
        $stmt = $this->db->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify the submitted password against the stored hash
            if (password_verify($password, $user['password_hash'])) {
                // Remove the hash before returning the user data
                unset($user['password_hash']); 
                return $user;
            }
        }
        
        return false;
    }

    /**
     * Retrieves a user's role by their ID. (Used for detailed authorization checks)
     */
    public function getUserRole($user_id) {
        $stmt = $this->db->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            return $result->fetch_assoc()['role'];
        }
        return 'guest';
    }
}
?>