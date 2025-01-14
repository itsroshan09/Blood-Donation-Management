<?php
include 'conn.php';

// Check if 'id' parameter exists in the URL
if (isset($_GET['id'])) {
    // Sanitize the input to prevent SQL injection
    $que_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Construct the SQL query
    $sql = "DELETE FROM contact_query WHERE query_id = '{$que_id}'";

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        // Query executed successfully
        header("Location: query.php");
    } else {
        // Query execution failed
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    // 'id' parameter not found in the URL
    echo "No 'id' parameter found in the URL.";
}

// Close the database connection
mysqli_close($conn);
?>
