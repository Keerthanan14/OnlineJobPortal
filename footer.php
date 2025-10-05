<!-- Footer  Section-->
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" >
    <link rel='stylesheet' href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' >
        <link rel="stylesheet" href="css/footer.css">
</head>

<footer class="footer">
    <div class="obj-width">
        <div class="top">
            <div>
                <img class="logo" src="img/logo.png" alt="">
                <p>Search your desiered jobs</p>
            </div>
            <div>
                <a href="#"><i class='bx bxl-instagram-alt' ></i></a>
                <a href="#"><i class='bx bxl-facebook-square' ></i></a>
                <a href="#"><i class='bx bxl-twitter' ></i></a>
                <a href="#"><i class='bx bxl-linkedin-square' ></i></a>
            </div> 
        </div>
        <div class="bottom">
            <div>
                <h3>Project</h3>
                <a href="#">Changelog</a>
                <a href="#">Status</a>
                <a href="#">License</a>
                <a href="#">All Versions</a>
            </div>
  
            <div>
                <h3>Community</h3>
                <a href="#">GitHub</a>
                <a href="#">Issues</a>
                <a href="#">Project</a>
                <a href="#">Twitter</a>
            </div>
  
            <div>
                <h3>Help</h3>
                <a href="#">Support</a>
                <a href="#">Troubleshooting</a>
                <a href="#">Contact Us</a>
            </div>
  
            <div>
                <h3>Others</h3>
                <a href="#">Terms of services</a>
                <a href="#">Privacy Policy</a>
                <a href="#">License</a>
            </div>
  
        </div>
    </div>
  </footer>

    <script>
        // Filter job listings based on search input
        function filterJobs() {
            let input = document.getElementById('job-search').value.toLowerCase();
            console.log(input);
            let jobCards = document.getElementsByClassName('job-card');

            for (let i = 0; i < jobCards.length; i++) {
                let jobTitle = jobCards[i].getElementsByTagName('h3')[0].innerText.toLowerCase();
                if (jobTitle.includes(input)) {
                    jobCards[i].style.display = "block";
                } else {
                    jobCards[i].style.display = "none";
                }
            }
        }

        // Filter jobs by type (Full Time, Part Time, Remote, Contract)
        function filterByType(type) {
            let jobCards = document.getElementsByClassName('job-card');
            console.log(jobCards);

            for (let i = 0; i < jobCards.length; i++) {
                let jobType = jobCards[i].getAttribute('data-type');
                console.log(jobType);
                if (jobType.includes(type)) {
                    jobCards[i].style.display = "block";
                } else {
                    jobCards[i].style.display = "none";
                }
            }
        }
        function scrollToJobs() {
            document.getElementById('featured-jobs').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>