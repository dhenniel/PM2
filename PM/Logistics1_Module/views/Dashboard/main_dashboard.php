<?php
// Note: This view file typically assumes that session_start() and authentication 
// checks have already been handled by the main index.php router and Auth_Controller.

// Check if a user is logged in (optional defensive check here)
// The BASE_URL constant is available here because it was defined in index.php
$display_username = $_SESSION['username'] ?? 'Guest'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Logistics Dashboard'; ?></title>
    <link rel="stylesheet" href="../../public/css/logistics_styles.css"> 
</head>
<body>
    <header>
        <h1>LOGISTICS 1</h1>
        <p>User: **<?php echo htmlspecialchars($display_username); ?>**</p> 
    </header>

    <nav class="top-nav">
        <a href="<?php echo BASE_URL; ?>index.php?controller=Dashboard&action=index" class="active">Dashboard</a>
        <a href="<?php echo BASE_URL; ?>index.php?controller=PSM&action=index">Procurement</a>
        <a href="<?php echo BASE_URL; ?>index.php?controller=PLT&action=index">Logistics</a> 
        <a href="<?php echo BASE_URL; ?>index.php?controller=ALMS&action=index">Assets</a>
        <a href="<?php echo BASE_URL; ?>index.php?controller=SWS&action=index">Warehousing</a>
        <a href="<?php echo BASE_URL; ?>index.php?controller=DTRS&action=index">Documents</a>
    </nav>

    <main>
        <h2>Dashboard Overview</h2>
        
        <div class="dashboard-overview">
            <a href="<?php echo BASE_URL; ?>index.php?controller=PSM&action=index" class="module-box procurement">
                <h3>Procurement</h3>
                <div class="count"><?php echo $total_requisitions ?? '0'; ?></div>
                <div class="description">Total Requisitions</div>
            </a>
            
            <a href="<?php echo BASE_URL; ?>index.php?controller=PLT&action=index" class="module-box logistics">
                <h3>Logistics</h3>
                <div class="count"><?php echo $active_projects ?? '0'; ?></div>
                <div class="description">Active Projects</div>
            </a>

            <a href="<?php echo BASE_URL; ?>index.php?controller=ALMS&action=index" class="module-box assets">
                <h3>Assets</h3>
                <div class="count"><?php echo $total_assets ?? '0'; ?></div>
                <div class="description">Total Assets</div>
            </a>
            
            <a href="<?php echo BASE_URL; ?>index.php?controller=DTRS&action=index" class="module-box documents">
                <h3>Documents</h3>
                <div class="count"><?php echo $total_documents ?? '0'; ?></div>
                <div class="description">Total Documents</div>
            </a>
            
            <a href="<?php echo BASE_URL; ?>index.php?controller=SWS&action=index" class="module-box warehousing">
                <h3>Warehousing</h3>
                <div class="count"><?php echo $total_items ?? '0'; ?></div>
                <div class="description">Total Items</div>
            </a>
        </div>
    </main>

    <div style="text-align: center; margin-top: 30px;">
        <a href="<?php echo BASE_URL; ?>index.php?controller=Auth&action=logout">Logout</a>
    </div>
</body>
</html>