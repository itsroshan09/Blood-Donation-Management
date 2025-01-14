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
            font-family:Verdana, Geneva, Tahoma, sans-serif ;
        }

        #header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
           
        }

        #sidebar {
            position: fixed;
            top: 73px;
            left: 0;
            width: 210px;
            height: calc(100% - 50px);
            background-color: #333;
            padding-top: 20px;
            z-index: 100;
            overflow-y: auto; /* Add scrollbar if content exceeds height */
        }

        #content {
            margin-left: 210px;
            padding: 20px;
            padding-top: 70px;
        }

        .panel {
            width: 80%; /* Adjusted width */
            margin: auto; /* Center horizontally */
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

        table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 16pt;
    align-items: center;
}

th,
td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center; /* Align table data to center */
    align-items: center;
}

th {
    background-color: skyblue;
    padding: 12px;
}

tr:hover {
    background-color: rgba(135, 206, 235, 0.3);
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
                <h2>All Stocks</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Blood Group</th>
                        <th>Quantity</th>
                        <th>Expiry Date</th>
                        <th>Donation Date</th>
                        <th>Donation Location</th>
                        <th>Storage Location</th>
                    </tr>
                    <?php
                    // Fetch data from the database
                    $sql = "SELECT * FROM BloodStocks";
                    $result = mysqli_query($conn, $sql);

                    // Check if data exists
                    if (mysqli_num_rows($result) > 0) {
                        // Display stocks in table rows
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['blood_group'] . "</td>";
                            echo "<td>" . $row['quantity'] . "</td>";
                            echo "<td>" . $row['expiry_date'] . "</td>";
                            echo "<td>" . $row['donation_date'] . "</td>";
                            echo "<td>" . $row['donation_location'] . "</td>";
                            echo "<td>" . $row['storage_location'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        // No data found message
                        echo "<tr><td colspan='7'>No records found</td></tr>";
                    }
                    ?>
                </table>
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
