<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $page_title ?? 'DTRS Document Search'; ?></title>
    <link rel="stylesheet" href="../../public/css/logistics_styles.css">
</head>
<body>
    <h1> Document Tracking & Logistics Records</h1>

    <form action="index.php" method="GET" style="margin-bottom: 20px;">
        <input type="hidden" name="controller" value="DTRS">
        <input type="hidden" name="action" value="searchDocuments">
        <label for="keyword">Search Documents:</label>
        <input type="text" id="keyword" name="keyword" placeholder="Search by name, type, or project...">
        <button type="submit">Search</button>
        <p><a href="index.php?controller=DTRS&action=uploadDocument">Upload New Document</a></p>
    </form>
    
    <h2>Search Results / Recent Records</h2>
    <table border="1" style="width: 100%;">
        <thead>
            <tr>
                <th>Document Title</th>
                <th>Type</th>
                <th>Upload Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($documents) && is_array($documents)) {
                foreach ($documents as $doc) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($doc['title']) . "</td>";
                    echo "<td>" . htmlspecialchars($doc['type']) . "</td>";
                    echo "<td>" . htmlspecialchars($doc['upload_date']) . "</td>";
                    echo "<td><a href='index.php?controller=DTRS&action=downloadDocument&id=" . $doc['id'] . "'>Download/View</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No documents matched your search.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>