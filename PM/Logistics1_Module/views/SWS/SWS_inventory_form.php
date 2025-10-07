<form action="index.php?controller=SWS&action=addItem" method="POST">
    <h2>Add New Stock Item</h2>
    <label for="item_name">Item Name:</label>
    <input type="text" id="item_name" name="item_name" required><br><br>
    
    <label for="quantity">Initial Quantity:</label>
    <input type="number" id="quantity" name="quantity" required><br><br>
    
    <label for="location">Storage Location:</label>
    <input type="text" id="location" name="location"><br><br>
    
    <button type="submit">Add Item</button>
    <p><a href="index.php?controller=SWS&action=index">Back to Dashboard</a></p>
</form>