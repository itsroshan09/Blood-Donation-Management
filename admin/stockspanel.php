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
            z-index: 1000; /* Ensure the header is above other elements */
        }

        #sidebar {
            position: fixed;
            top: 73px; /* Adjusted to account for header height */
            left: 0;
            width: 210px;
            height: calc(100% - 50px); /* Adjusted to account for header height */
            background-color: #333;
            padding-top: 20px;
            z-index: 100; /* Ensure the sidebar is above other elements */
        }

        #content {
            margin-left: 150px;
            padding: 20px;
            padding-top: 70px; /* Adjusted to account for header height and give some space */
        }

        .panel {
            width: fit-content;
            margin: auto;
            padding: 20px;
            color: #333;
            border-radius: 10px;
            border: 2px solid red; /* Changed border width and color */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #f0f0f0;
        }

        .panel h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        button {
            background-color: lightblue;
            padding: 10px 20px;
            border: none;
            width: 200px;
            
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 10px; /* Added margin between buttons */
        }

        button:hover {
            background-color: skyblue;
        }

        .alert {
            margin-top: 20px;
        }
        form{
          margin: 10px;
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
                <h1>Stocks Panel</h1>
                <form action="add_stock.php" method="post">
                    <button type="submit">Add Stock</button>
                </form>
                <form action="delete_stock.php" method="post">
                    <button type="submit">Delete Stock</button>
                </form>
                <form action="allstocks.php" method="post">
                    <button type="submit">View All Stocks</button>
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
