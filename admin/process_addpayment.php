<?php
// Include database connection
include 'conn.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $contact_no = $_POST['contact_no'];
    $address = $_POST['address'];
    $blood_group = $_POST['blood_group'];
    $quantity = $_POST['quantity'];
    $amount = $_POST['amount'];

    // SQL query to insert data into payments table
    $sql = "INSERT INTO payments (Name, Contact_no, Address, Blood_group, Quantity, Amount) VALUES (?, ?, ?, ?, ?, ?)";

    // Prepare the statement
    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bind_param("ssssii", $name, $contact_no, $address, $blood_group, $quantity, $amount);

    // Execute the statement
    if ($stmt->execute()) {
        // Data inserted successfully
        echo "<script> alert('Payment added successfully!');  window.location.href='paymentpanel.php';</script>";
    } else {
        // Error occurred
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
