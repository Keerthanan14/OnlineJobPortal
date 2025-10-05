<?php
	include"config/database.php";
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Job Portal</title>
    <!-- <link rel='stylesheet' href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" >
    <link rel='stylesheet' href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' > -->

    <link rel="stylesheet" href="css/about.css">
    <link rel="stylesheet" href="css/genral.css">


</head>

<body>
    <!-- Header -->
    <?php include_once"navbar.php";?>

    <!-- About Section -->
    <section class="about sec-space obj-width">
        <h2>About Us</h2>
        <p>Job Portal is dedicated to connecting employers and freelancers to create a thriving remote work environment. Our mission is to foster a seamless, global marketplace where talent meets opportunity.</p>
    </section>

    <!-- Mission Section -->
    <section class="mission sec-space obj-width">
        <h2>Our Mission</h2>
        <p>Our mission is to bridge the gap between employers and skilled professionals around the world, making remote work accessible and convenient for all.</p>
    </section>

    <!-- Values Section -->
    <section class="values sec-space obj-width">
        <h2>Our Values</h2>
        <div class="value-box">
            <div>
                <h3>Integrity</h3>
                <p>We uphold the highest standards of integrity in all our actions.</p>
            </div>
            <div>
                <h3>Innovation</h3>
                <p>We continuously innovate to improve the experience for our users.</p>
            </div>
            <div>
                <h3>Teamwork</h3>
                <p>We work together to meet the needs of our clients and users.</p>
            </div>
            <div>
                <h3>Excellence</h3>
                <p>We strive to provide excellent services that exceed expectations.</p>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team sec-space obj-width">
        <h2>Meet Our Team</h2>
        <div class="team-box">
            <div class="team-member">
                <img src="img/about1.jpeg" alt="John Doe">
                <h3>Keerthanan</h3>
                <p><strong>CEO</strong></p>
                <p>Keerthanan leads our team with a vision to revolutionize remote work. With over a decade of experience in the tech industry, he is passionate about connecting talent with opportunities.</p>
            </div>
            <div class="team-member">
                <img src="img/about2.jpeg" alt="Jane Smith">
                <h3>Pakeerthan</h3>
                <p><strong>CTO</strong></p>
                <p>Pakeerthan is the technical mastermind behind Job portal, overseeing product development and ensuring our platform is user-friendly and efficient.</p>
            </div>
            <div class="team-member">
                <img src="img/about3.jpeg" alt="Emily Johnson">
                <h3>Ahshan</h3>
                <p><strong>COO</strong></p>
                <p>Ahshan ensures our operations run smoothly, focusing on client satisfaction and process optimization.</p>
            </div>
            <div class="team-member">
                <img src="img/about4.jpg" alt="Michael Brown">
                <h3>Emily</h3>
                <p><strong>CMO</strong></p>
                <p>Emily leads our marketing efforts, crafting strategies to reach a global audience and build our brand.</p>
            </div>
            
        </div>
    </section>

    <!-- Footer  Section-->
<?php include_once"footer.php";?>
  

    <script>
        // Function to handle scroll-triggered animations
        function handleScrollAnimation() {
            const sections = document.querySelectorAll('section');
            const valueBoxes = document.querySelectorAll('.value-box div');
            const teamMembers = document.querySelectorAll('.team-member');
            const windowHeight = window.innerHeight;

            // Add visible class to sections
            sections.forEach(section => {
                const position = section.getBoundingClientRect().top;
                if (position < windowHeight - 50) {
                    section.classList.add('visible');
                }
            });

            // Staggered visibility for value boxes
            valueBoxes.forEach((el, index) => {
                const position = el.getBoundingClientRect().top;
                if (position < windowHeight - 50) {
                    setTimeout(() => {
                        el.classList.add('visible');
                    }, index * 100); // Staggered delay
                }
            });

            // Staggered visibility for team members
            teamMembers.forEach((el, index) => {
                const position = el.getBoundingClientRect().top;
                if (position < windowHeight - 50) {
                    setTimeout(() => {
                        el.classList.add('visible');
                    }, index * 100); // Staggered delay
                }
            });
        }

        // Trigger animations when the page is scrolled
        window.addEventListener('scroll', handleScrollAnimation);

        // Trigger animations on page load
        window.addEventListener('load', handleScrollAnimation);
    </script>

</body>

</html>
