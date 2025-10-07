<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $page_title ?? 'PSM Supplier List'; ?></title>
    <link rel="stylesheet" href="../../public/css/logistics_styles.css">
</head>
<body>
    <h1> Procurement & Sourcing Management</h1>
    
    <p>
        <a href="<?php echo BASE_URL; ?>index.php?controller=PSM&action=createPO">Create New Purchase Order</a> 
        | 
        <a href="<?php echo BASE_URL; ?>index.php?controller=PSM&action=index">View POs</a>
    </p>
    
    <h2>Registered Suppliers</h2>
    <table border="1" style="width: 100%;">
        <thead>
            <tr>
                <th>Supplier Name</th>
                <th>Contact</th>
                <th>Rating</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($suppliers) && is_array($suppliers)) {
                foreach ($suppliers as $supplier) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($supplier['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($supplier['contact']) . "</td>";
                    echo "<td>" . htmlspecialchars($supplier['rating']) . "</td>";
                    // CRITICAL FIX: Update the action link
                    echo "<td><a href='" . BASE_URL . "index.php?controller=PSM&action=viewSupplier&id=" . htmlspecialchars($supplier['id']) . "'>Details</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No suppliers found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>