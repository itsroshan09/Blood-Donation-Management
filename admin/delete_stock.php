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
    <h2>Delete Blood Stock</h2>
    <form action="process_deletestock.php" method="post">
        <label for="stock_id">Select ID of stock to delete:</label>
        <select id="stock_id" name="stock_id">
            <?php
            // Connect to the database
            include '../conn.php';

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Query to select all stock IDs
            $sql = "SELECT id FROM BloodStocks";
            $result = $conn->query($sql);

            // Display options for each stock ID
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["id"] . "'>" . $row["id"] . "</option>";
                }
            }

            // Close the database connection
            $conn->close();
            ?>
        </select><br>
        <input type="submit" value="Delete Stock">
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
</body>
</html>
