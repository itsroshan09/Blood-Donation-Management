<?php include 'session.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        body {
            color: black;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        #header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
           
        }

        #sidebar {
            position: fixed;
            top: 73px; /* Adjusted to account for header height */
            left: 0;
            width: 210px;
            height: calc(100% - 50px); /* Adjusted to account for header height */
            background-color: #333;
            padding-top: 20px;
            z-index: 100;
        }

        #content {
            margin-left: 210px;
            padding: 20px;
            padding-top: 70px; /* Adjusted to account for header height and give some space */
        }

        .panel {
            width: 50%;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
            color: #333;
            background-color: #f0f0f0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .panel h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="date"],
        select,
        input[type="number"],
        input[type="submit"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .alert {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div id="header">
        <?php $active = "stocks";
        include 'header.php'; ?>
    </div>
    <div id="sidebar">
        <?php include 'sidebar.php'; ?>
    </div>
    <div id="content">
        <?php
        include 'conn.php';
        if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {
        ?>
            <div class="panel">
    
                <form action="process_addstock.php" method="post">
                    <label for="blood_group">Blood Group:</label>
                    <select id="blood_group" name="blood_group" required>
                        <option value="">Select</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select><br><br>
                    <label for="quantity">Quantity:</label>
                    <input type="text" id="quantity" name="quantity" required><br><br>
                    <label for="expiry_date">Expiry Date:</label>
                    <input type="date" id="expiry_date" name="expiry_date" min="<?php echo date('Y-m-d'); ?>" ><br><br>

                    <label for="donation_date">Donation Date:</label>
                    <input type="date" id="donation_date" name="donation_date"  min="<?php echo date('Y-m-d'); ?>" required><br><br>
                    <label for="donation_location">Donation Location:</label>
                    <input type="text" id="donation_location" name="donation_location" required><br><br>
                    <label for="storage_location">Storage Location:</label>
                    <input type="text" id="storage_location" name="storage_location" required><br><br>
                    <input type="submit" value="Add Stock">
                </form>
            </div>
        <?php
        } else {
            echo '<div class="alert alert-danger"><b> Please Login First To Access Admin Portal.</b></div>';
            ?>
            <form method="post" name="" action="login.php" class="form-horizontal">
                <div class="form-group">
                    <div class="col-sm-8 col-sm-offset-4" style="float:left">
                        <button class="btn btn-primary" name="submit" type="submit">Go to Login Page</button>
                    </div>
                </div>
            </form>
        <?php }
        ?>
    </div>
</body>

</html>
