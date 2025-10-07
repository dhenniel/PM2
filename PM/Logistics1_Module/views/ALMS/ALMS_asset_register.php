<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $page_title ?? 'ALMS Asset Register'; ?></title>
    <link rel="stylesheet" href="../../public/css/logistics_styles.css">
</head>
<body>
    <h1> Asset Lifecycle & Maintenance System</h1>
    <p><a href="index.php?controller=ALMS&action=registerAsset">Register New Asset</a> | <a href="index.php?controller=ALMS&action=viewSchedule">Maintenance Schedule</a></p>
    
    <h2>Registered Assets</h2>
    <table border="1" style="width: 100%;">
        <thead>
            <tr>
                <th>Asset Tag</th>
                <th>Type</th>
                <th>Last Maintenance</th>
                <th>Next Due Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($assets) && is_array($assets)) {
                foreach ($assets as $asset) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($asset['tag']) . "</td>";
                    echo "<td>" . htmlspecialchars($asset['type']) . "</td>";
                    echo "<td>" . htmlspecialchars($asset['last_service']) . "</td>";
                    echo "<td><strong>" . htmlspecialchars($asset['next_due']) . "</strong></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No assets registered.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>