<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $page_title ?? 'PLT Shipment Tracker'; ?></title>
    <link rel="stylesheet" href="../../public/css/logistics_styles.css">
</head>
<body>
    <h1> Project Logistics Tracker</h1>
    <p><a href="index.php?controller=PLT&action=createShipment">Create New Tracking</a></p>

    <h2>Active Shipments</h2>
    <table border="1" style="width: 100%;">
        <thead>
            <tr>
                <th>Shipment ID</th>
                <th>Origin - Destination</th>
                <th>Current Status</th>
                <th>Last Update</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($shipments) && is_array($shipments)) {
                foreach ($shipments as $shipment) {
                    echo "<tr>";
                    echo "<td><a href='index.php?controller=PLT&action=getTrackingDetails&id=" . $shipment['id'] . "'>" . htmlspecialchars($shipment['id']) . "</a></td>";
                    echo "<td>" . htmlspecialchars($shipment['origin']) . " - " . htmlspecialchars($shipment['destination']) . "</td>";
                    echo "<td><strong>" . htmlspecialchars($shipment['status']) . "</strong></td>";
                    echo "<td>" . htmlspecialchars($shipment['last_update']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No active shipments found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>