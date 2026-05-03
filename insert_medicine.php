<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = mysqli_real_escape_string($conn, $_POST['med_name']);
    $dosage = mysqli_real_escape_string($conn, $_POST['dosage']); 
    $cat    = mysqli_real_escape_string($conn, $_POST['category']);
    $exp    = mysqli_real_escape_string($conn, $_POST['expiry']);
    $qty    = mysqli_real_escape_string($conn, $_POST['quantity']);

    $sql = "INSERT INTO medicines (medicine_name, dosage, category, expiry_date, quantity, status) 
            VALUES ('$name', '$dosage', '$cat', '$exp', '$qty', 'available')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Donation submitted! Awaiting verification.'); window.location.href='add_medicine.html';</script>";
    } else {
        die("System Error: " . mysqli_error($conn));
    }
}
