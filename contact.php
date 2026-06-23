<?php
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

echo "<h2>Message Received!</h2>";
echo "<p>Name: $name</p>";
echo "<p>Email: $email</p>";
echo "<p>Message: $message</p>";

?>