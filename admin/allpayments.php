<?php 
include 'session.php'; 
include 'conn.php';

// Check if form is submitted for deleting a record
if(isset($_GET['delete_id'])){
    $id_to_delete = $_GET['delete_id'];
    
    // SQL query to delete record
    $sql_delete = "DELETE FROM payments WHERE id = ?";
    
    // Prepare the statement
    $stmt_delete = $conn->prepare($sql_delete);
    
    // Bind parameter
    $stmt_delete->bind_param("i", $id_to_delete);
    
    // Execute the statement
    if ($stmt_delete->execute()) {
        // Record deleted successfully
        echo "<script>alert('Record deleted successfully!');</script>";
    } else {
        // Error occurred
        echo "<script>alert('Error: Unable to delete record.');</script>";
    }

    // Close statement
    $stmt_delete->close();
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Payments</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body {
            color: black;
            margin: 0;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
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
            overflow-y: auto;
        }

        #content {
            margin-left: 210px;
            padding: 20px;
            padding-top: 70px;
        }

        .panel {
            width: 80%;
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
            text-align: center;
        }

        th {
            background-color: skyblue;
            padding: 12px;
        }

        tr:hover {
            background-color: rgba(135, 206, 235, 0.3);
        }

        .delete-btn {
            background-color: #ff3333;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .delete-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>

<body>
    <div id="header">
        <?php $active = "payments";
        include 'header.php'; ?>
    </div>
    <div id="sidebar">
        <?php include 'sidebar.php'; ?>
    </div>
    <div id="content">
        <div class="panel">
            <h2>All Payments</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get">
                <label for="search">Search:</label>
                <input type="text" id="search" name="search" placeholder="Enter keyword">
                <input type="submit" value="Search">
            </form>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact No</th>
                    <th>Address</th>
                    <th>Blood Group</th>
                    <th>Quantity</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
                <?php
                // Get search keyword if submitted
                $search_keyword = isset($_GET['search']) ? $_GET['search'] : '';

                // SQL query to fetch all records
                $sql = "SELECT * FROM payments WHERE Name LIKE ? OR Contact_no LIKE ? OR Address LIKE ? OR Blood_group LIKE ?";
                $stmt = $conn->prepare($sql);

                // Bind parameters
                $search_param = "%$search_keyword%";
                $stmt->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);

                // Execute the statement
                $stmt->execute();

                // Get result set
                $result = $stmt->get_result();

                // Check if any records found
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["Name"] . "</td>";
                        echo "<td>" . $row["Contact_no"] . "</td>";
                        echo "<td>" . $row["Address"] . "</td>";
                        echo "<td>" . $row["Blood_group"] . "</td>";
                        echo "<td>" . $row["Quantity"] . "</td>";
                        echo "<td>" . $row["Amount"] . "</td>";
                        echo "<td><button class='delete-btn' onclick=\"window.location.href='?delete_id=" . $row["id"] . "'\">Delete</button></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr style='color:red;'><td colspan='8' style='color:black;'>No records found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

</body>
</html>
