<form action="index.php?controller=PSM&action=createPO" method="POST">
    <h2>Create New Purchase Order</h2>
    <label for="supplier_id">Supplier:</label>
    <select id="supplier_id" name="supplier_id" required>
        <?php 
        if (!empty($supplierList)) {
            foreach ($supplierList as $s) {
                echo "<option value='{$s['id']}'>" . htmlspecialchars($s['name']) . "</option>";
            }
        }
        ?>
    </select><br><br>
    
    <label for="item_description">Description:</label>
    <textarea id="item_description" name="item_description" required></textarea><br><br>
    
    <label for="total_amount">Total Amount:</label>
    <input type="number" id="total_amount" name="total_amount" step="0.01" required><br><br>
    
    <button type="submit">Submit PO for Approval</button>
</form>