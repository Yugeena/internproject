<?php
include 'db.php'; 

$name = $email = $message = "";
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

  
    if (empty($name) || empty($email) || empty($message)) {
        $error = "All fields are required.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } 
    else {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $success = "Thank you, $name! Your message has been submitted.";
            $name = $email = $message = "";
        } else {
            $error = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact | Our Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Yuree Tech Solutions</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section>
    <h2>Contact Us</h2>

    <?php if($success): ?>
        <p style="color:green;"><?php echo $success; ?></p>
    <?php endif; ?>

    <?php if($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $name; ?>">

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $email; ?>">

        <label>Message:</label>
        <textarea name="message"><?php echo $message; ?></textarea>

        <button type="submit">Send Message</button>
    </form>
</section>

<footer>
    <p>© 2026 Yuree Tech Solutions</p>
</footer>

</body>
</html>
