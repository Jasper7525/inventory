<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Equipment Deployment Form</title>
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
            margin-top: 5px;
            max-height: 300px;
            overflow-y: auto;
        }
        .form-item-list div {
            padding: 2px 0;
            border-bottom: 1px dashed #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .form-item-list div:last-child {
            border-bottom: none;
        }
        .remove-item-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 8px;
            border-radius: 3px;
            cursor: pointer;
        }
     .section-header { font-weight: bold; margin-top: 15px; font-family:times; margin-bottom: 5px; background-color:rgb(234, 245, 255); padding: 5px; }
        .btn{
            margin-top:15px;
            color: white;
            background-color: green;
            width: 300px;
            height: 50px;
            border: none;
            padding: 5px 8px;
            border-radius: 15px;
            cursor: pointer;
        }
    </style>
</head>
<body style="background: rgba(151, 144, 243, 0.7);" >
    <div class="container"> 
        
        <h1> Deployment Form </h1>
        <nav>
            <ul>
                <li><a href="Dash.php">Dashboard</a></li>
                <li><a href="add_item.php">Add New Item</a></li>
                <li><a href="deploy_item.php">Deploy Item</a></li>
                <li><a href="deployed_items.php">IT Items Log</a></li>
            </ul>
        </nav>

        <form id="deploymentForm">
            <div class="form-section">
                <h2 class="section-header">Deployment Details</h2>
                <label for="location">Location:</label>
                <input type="text" id="location" name="location">

                <label for="department">Department:</label>
                <input type="text" id="department" name="department">

                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>
            </div>

            <div class="form-section">
                <h2 class="section-header">Items to Deploy</h2>
                <label for="itemSearch">Search Item (by Serial Number or Make/Model):</label>
                <input type="text" id="itemSearch" placeholder="Type to search available items...">
                <div id="searchResults" class="form-item-list">
                    </div>

                <h3 class="section-header">Selected Items for Deployment:</h3>
                <div id="selectedItems" class="form-item-list">
                    </div>
                <div id="selectedItems"> 
                <label for="other" style="font-weight:bold; font-style:italic">Other Specify:</label>
                    <input type="text" id="other" name="other">


                </div>

            </div>

            <div class="form-section">
                <h2 class="section-header">Problem Found Before Deployment:</h2>
                <textarea id="problem" name="problem" rows="3">NONE</textarea>
            </div>

            <div class="form-section">
                <h2 class="section-header">Items Deployed (Details):</h2>
                <div id="deployedItemsSummary">
                    </div>
            </div>

            <div class="form-section">
                <h2 class="section-header">Signatures</h2>
                <div style="display: flex; justify-content: space-between;">
                    <div style="width: 48%;">
                        <label for="userName">USER (Name):</label>
                        <input type="text" id="userName" name="userName" required>
                        </div>
                    <div style="width: 48%;">
                        <label for="itPersonnelName">IT personnel (Name):</label>
                        <input type="text" id="itPersonnelName" name="itPersonnelName" required>
                        </div>
                </div>
            </div>

            <label for="remarks" class="section-header">REMARKS:</label><br>
            <textarea id="remarks" name="remarks" rows="3" cols="80"></textarea><br><br>

            <button type="submit" class="btn" >Generate Deployment Form & Deploy Items</button>
        </form>

        <div id="message" class="message"></div>
    </div>
    <script src="js/deploy_item.js"></script>
</body>
</html>