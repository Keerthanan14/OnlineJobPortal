<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/home.css">
</head>
<body>
<div class="homePage">

     <!-- Hero Section -->

            <section class="container hero-section">
                <div class="hero-content">
                    <h1>Remote Work Platform for Digital Teams</h1>
                    <p>Getting a new job is never easy. Check out what new jobs we have in store for you on Job Stock. We provide lifetime support for your career growth.</p>
                    <button onclick="scrollToJobs()" id="findJob">Find Jobs</button>
                </div>
                <div class="hero-images">
                    <img src="img/img1.jpg" >
                    <img src="img/img2.jpg" >
                    <img src="img/img3.jpg" >
                </div>
            </section>

        <!-- Features  Section-->

            <section class="features sec-space obj-width">
                <h3>Need something done?</h3>
                <p>Most viewed and all-time top-selling services</p>

                <div class="fe-box">
                    <div>
                        <img src="img/features1.png" alt="">
                        <h3>Post a jobs</h3>
                    </div>
                

                    <div>
                        <img src="img/features2.png" alt="">
                        <h3>Choose freelancers</h3>
                    </div>
                

                    <div>
                        <img src="img/features3.png" alt="">
                        <h3>Pay safely</h3>
                    </div>
                

                    <div>
                        <img src="img/features4.png" alt="">
                        <h3>We're here to help</h3>
                    </div>
                </div>
            </section>

        <!-- Featured Jobs Section -->

            <section class="featured-jobs" id="featured-jobs">
                <h2>Featured Jobs</h2>

                <p>Most viewed and all-time top-selling services</p>

                <ul class="job-id">
                    <li onclick="filterByType('all')" class="active">Recent Jobs</li>
                    <li onclick="filterByType('Freelancer')">Freelancer</li>
                    <li onclick="filterByType('Full Time')">Full Time</li>
                    <li onclick="filterByType('Part Time')">Part Time</li>
                </ul>
                    <br>

                <div class="job-filter">
                    <input type="text" id="job-search" placeholder="Search jobs..." onkeyup="filterJobs()" />
                </div>

                <div class="job-listings">
                    <div class="job-card" data-type="Full Time all">
                        <img src="img/google.png" alt="Company 1">
                        <h3>Software Engineer</h3>
                        <p> Full Time</p>
                        <span>$100k - $120k</span>
                    </div>
                    <div class="job-card" data-type="Freelancer all">
                        <img src="img/apple.png" alt="Company 2">
                        <h3>Product Manager</h3>
                        <p>Freelancer</p>
                        <span>$80k - $100k</span>
                    </div>
                    <div class="job-card" data-type="Part Time all">
                        <img src="img/facebook.png" alt="Company 3">
                        <h3>UI/UX Designer</h3>
                        <p> Part Time</p>
                        <span>$60k - $80k</span>
                    </div>
                </div>
            </section>

        <!-- Brand  Section-->

    <section class="trust sec-space obj-width" >
        <h2>Trusted by the world's best</h2>

        <div class="t-box">
            <img src="img/brand1.png" alt="">
            <img src="img/brand2.png" alt="">
            <img src="img/brand3.png" alt="">
            <img src="img/brand4.png" alt="">
            <img src="img/brand5.png" alt="">
            <img src="img/brand6.png" alt="">
        </div>

    </section>

    <?php include_once"footer.php";?>

    <Script>
         // filter button
            const sortBtns= document.querySelectorAll(".job-id > *");
            sortBtns.forEach(btn => {
                btn.addEventListener("click",()=>{
                    sortBtns.forEach(btn => btn.classList.remove("active"));
                    btn.classList.add("active");
                
                });
            });
            
    </Script>

</div>