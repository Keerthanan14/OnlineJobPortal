<?php
	include"config/database.php"; 
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal - Contact Us</title>
    <link rel="stylesheet" href="css/contact.css"> 
    <link rel="stylesheet" href="css/genral.css">
</head>

<body>

     <!-- Header -->
     <?php include_once"navbar.php";?>

    <!-- Contact Section -->
    <section class="contact sec-space obj-width">
        <h2>Contact Us</h2>
        <div class="contact-info">
            <div>
                <h3>Email Us</h3>
                <p><a href="mailto:support@jobportal.com" style="text-decoration:none;color:#333;">support@jobportal.com</a></p>
            </div>
            <div>
                <h3>Call Us</h3>
                <p><a href="tel:0754758057" style="text-decoration:none;color:#333;">+94 0754758057</a></p>
            </div>
            <div>
                <h3>Office Address</h3>
                <p>3rd Flr 24 Front Street, Jaffna, Sri Lanka</p>

            </div>
        </div>

        <h3>Send Us a Message</h3>
        <form class="contact-form" action="feedback.php" method="post">
            <input type="text" placeholder="Your First Name" name="firstName" required>
            <input type="text" placeholder="Your Last Name" name="lastName" required>
            <input type="email" placeholder="Your Email" name="email" required>
            <textarea rows="5" placeholder="Your Message"  name="message"required></textarea>
            <button type="submit" name="submit">Send Message</button>
        </form>

        <!-- Google Maps Embed -->
        <h3>Find Us Here</h3>
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d461978.81436409126!2d80.06046860765194!3d9.672185247472608!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2slk!4v1728213682958!5m2!1sen!2slk" width="900" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <!-- <iframe class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.096930983704!2d-122.4194154846817!3d37.77492927975944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809c0c1cb9cb%3A0x50ff2957c5f3e79f!2sJob%20Stock!5e0!3m2!1sen!2sus!4v1634076802489!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe> -->
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials sec-space obj-width">
        <h2>What Our Users Say</h2>
        <div class="testimonial-card">
            <p>"Job Portal helped me find my dream job! The process was smooth and straightforward. Highly recommend!"</p>
            <h4>- Kajan</h4>
        </div>
        <div class="testimonial-card">
            <p>"As a freelancer, I love the variety of projects available on Job Portal. It's a great platform!"</p>
            <h4>- Jeyanash</h4>
        </div>
        <div class="testimonial-card">
            <p>"The support team is always there to help! They made my experience fantastic."</p>
            <h4>- Sivamsan</h4>
        </div>
        <div class="testimonial-card">
            <p>"I've been using Job Portal for years and have always found quality clients. It's the best!"</p>
            <h4>- Arun</h4>
        </div>
    </section>


<!-- Footer  Section-->
<?php include_once"footer.php";?>
   
</body>
</html>
