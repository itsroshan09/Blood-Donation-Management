<?php
// Check if stock ID is set and not empty
if(isset($_POST['stock_id']) && !empty($_POST['stock_id'])) {
    // Get the selected stock ID
    $stock_id = $_POST['stock_id'];

    // Connect to the database
   include '../conn.php';

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query to delete the selected stock
    $sql = "DELETE FROM BloodStocks WHERE id = $stock_id";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        header("Location: stockspanel.php");
    } else {
        echo "Error deleting stock: " . $conn->error;
    }

    // Close the database connection
    $conn->close();
} else {
    // If stock ID is not set or empty, display an error message
    echo "Error: Stock ID not provided.";
}
?>
