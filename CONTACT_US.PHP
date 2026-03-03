<!DOCTYPE html>
<html>
<head>
<title>Contact Us</title>
<link rel="stylesheet" href="STYLES.CSS">
<link rel="icon" href="favicon.png" type="image/png">
</head>
<body>

<header>
    <img src="favicon.png" alt="Logo">
    <h1>CONTACT US</h1>
</header>

<nav>
<ul>
<li><a href="index.HTML">Home</a></li>
<li><a href="SERVICES.HTML">Services</a></li>
<li>
<a href="#">Company ▾</a>
<ul>
<li><a href="ABOUT_US.HTML">About Us</a></li>
<li><a href="CONTACT_US.PHP">Contact</a></li>
</ul>
</li>
</ul>
</nav>

<main>
<h2>Get in Touch</h2>

<p>Email: jovesoftcompanylimited@gmail.com</p>
<p>Phone: 0788219852</p>

<form action="sendmail.php" method="post">
<input type="text" name="name" placeholder="Your Name" required>
<input type="email" name="email" placeholder="Your Email" required>
<textarea name="message" placeholder="Your Message" required></textarea>
<button type="submit" name="submit">Send Message</button>
</form>

<h3>Our Location</h3>

<!-- GOOGLE MAP -->
<iframe 
src="https://www.google.com/maps?q=Kampala,Uganda&output=embed"
width="100%" 
height="300" 
style="border:0;" 
allowfullscreen="" 
loading="lazy">
</iframe>

</main>

<footer>
Designed by Akoragye Johnson
</footer>

</body>
</html>