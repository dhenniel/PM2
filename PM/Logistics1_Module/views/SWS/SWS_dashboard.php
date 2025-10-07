<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $page_title ?? 'SWS Inventory Dashboard'; ?></title>
    <link rel="stylesheet" href="../../public/css/logistics_styles.css">
</head>
<body>
    <h1> Smart Warehousing System</h1>
    <p><a href="index.php?controller=SWS&action=addItem">Add New Stock Item</a> | <a href="index.php?controller=SWS&action=viewHistory">View Transactions</a></p>

    <h2>Current Inventory Levels</h2>
    <table border="1" style="width: 100%;">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // The $inventory variable is passed from SWS_Controller::index()
            if (!empty($inventory) && is_array($inventory)) {
                foreach ($inventory as $item) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($item['item_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($item['quantity']) . "</td>";
                    echo "<td>" . htmlspecialchars($item['location']) . "</td>";
                    echo "<td><a href='index.php?controller=SWS&action=updateStock&id=" . $item['id'] . "'>Update Stock</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No inventory items found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>