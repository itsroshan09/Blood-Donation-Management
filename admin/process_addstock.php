<?php
// Include database connection
include 'conn.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $blood_group = $_POST["blood_group"];
    $quantity = $_POST["quantity"];
    $expiry_date = $_POST["expiry_date"];
    $donation_date = $_POST["donation_date"];
    $donation_location = $_POST["donation_location"];
    $storage_location = $_POST["storage_location"];

    // Prepare and execute SQL query
    $sql = "INSERT INTO BloodStocks (blood_group, quantity, expiry_date, donation_date, donation_location, storage_location) VALUES ('$blood_group', '$quantity', '$expiry_date', '$donation_date', '$donation_location', '$storage_location')";
    
    if ($conn->query($sql) === TRUE) {
        // Redirect to addstock.php with success message
        echo "<script>alert('Stock Added'); window.location.href='stockspanel.php';</script>";
        exit();
    } else {
        // Redirect to addstock.php with error message
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // Redirect to addstock.php if form is not submitted
    header("Location: addstock.php");
    exit();
}
?>
