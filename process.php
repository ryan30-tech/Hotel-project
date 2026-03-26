<?php
// Connect to MySQL
$host = "localhost";
$user = "root";
$password = "";
$dbname = "hoteldb";

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect and sanitize form data
$booking_ref = 'REF' . strtoupper(substr(md5(uniqid()), 0, 8));
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password
$phone = $_POST['phone'];
$checkin = $_POST['checkin'];
$checkout = $_POST['checkout'];
$guests = $_POST['guests'];
$deluxe_suite = $_POST['deluxe_suite'];
$standard_room = $_POST['standard_room'];
$single_room = $_POST['single_room'];
$double_room = $_POST['double_room'];
$payment_method = $_POST['payment_method'];
$card_number = $_POST['card_number'] ?? null;
$cvv = $_POST['cvv'] ?? null;
$mpesa_number = $_POST['mpesa_number'] ?? null;
$amount = $_POST['amount'];

// Prepare SQL statement
$sql = "INSERT INTO bookings (
    booking_ref, name, email, password, phone, checkin, checkout, guests,
    deluxe_suite, standard_room, single_room, double_room,
    payment_method, card_number, cvv, mpesa_number, amount
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssiiiiisssss", $booking_ref, $name, $email, $password, $phone,
    $checkin, $checkout, $guests, $deluxe_suite, $standard_room, $single_room, $double_room,
    $payment_method, $card_number, $cvv, $mpesa_number, $amount);

// Execute and respond
if ($stmt->execute()) {
    echo "<h2>✅ Booking successful!</h2>";
} else {
    echo "<h2>❌ Error: " . $stmt->error . "</h2>";
}

$stmt->close();
$conn->close();
?>
