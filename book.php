<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST["name"]);
    $email   = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    // You can log the data or send an email
    $file = fopen("bookings.txt", "a");
    fwrite($file, "Name: $name\nEmail: $email\nMessage: $message\n---\n");
    fclose($file);

    echo "<h2>Thanks, $name! We'll contact you soon.</h2>";
    echo "<a href='index.php'>Go Back</a>";
} else {
    header("Location: index.php");
}
?>
