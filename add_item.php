<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New IT Item</title>
    <link rel="stylesheet" href="style.css">
<style>
     
        .form-section {
            border: 1px solid #ccc;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .form-section label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-section input[type="text"],
        .form-section select,
        .form-section textarea {
            width: calc(100% - 22px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-item-list {
            border: 1px solid #eee;
            padding: 10px;
            margin-top: 15px;
            max-height: 300px;
            overflow-y: auto;
        }
        .form-item-list div {
            padding: 5px 0;
            border-bottom: 1px dashed #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .form-item-list div:last-child {
            border-bottom: none;
        }
 
        .btn{
            margin-top:15px;
            color: white;
            background-color: green;
            width: 100px;
            height: 50px;
            border: none;
            padding: 5px 8px;
            border-radius: 3px;
            cursor: pointer;
        }

</style>


</head>
<body style="background: rgba(151, 144, 243, 0.7);">
    <div class="container">
        <h1>Add New IT Item</h1>
        <nav>
            <ul>
                <li><a href="Dash.php">Dashboard</a></li>
                <li><a href="add_item.php">Add New Item</a></li>
                <li><a href="deploy_item.php">Deploy Item</a></li>
                <li><a href="deployed_items.php">IT Items Log</a></li>
            </ul>
        </nav>

        <div class="form-section">

        <form id="addItemForm">
            <label for="deviceType">Device Type:</label>
            <select id="deviceType" name="deviceType" required>
                <option value="">-- Select Type --</option>
                <option value="Laptop">Laptop</option>
                <option value="Monitor">Monitor</option>
                <option value="Printer">Printer</option>
                <option value="UPS">UPS</option>
                <option value="Keyboard">Keyboard</option>
                <option value="Mouse">Mouse</option>
                <option value="Scanner">Scanner</option>
                <option value="Projector">Projector</option>
            </select>

            <div id="specificFields" class="form-group">
                </div>

            <label for="makeModel" class="word">Make/Model:</label>
            <input type="text" id="makeModel" name="makeModel" required>

            <label for="serialNumber">Serial Number:</label>
            <input type="text" id="serialNumber" name="serialNumber" required>

            <div class="quantity-control">
                <label for="quantity">Quantity:</label>
                <button type="button" id="minusBtn">-</button>
                <input type="number" id="quantity" name="quantity" value="1" min="1" readonly>
                <button type="button" id="plusBtn">+</button>
            </div>

            <button type="submit" class="btn">Add Item(s)</button>
        </form>
</div>
        <div id="message" class="message"></div>
    </div>
    <script src="js/add_item.js"></script>
</body>
</html>