<?php
    session_start();
    if (isset($_SESSION['error'])) {
        $error = $_SESSION['error'];
        unset($_SESSION['error']);
        echo "<script>alert('".addslashes($error)."');</script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AccessBridge for PWD</title>
    <link rel="stylesheet" href="webpage.css">
</head>
<body>
<header>
    <nav class="navigation">
        <h2 class="logo">AccessBridge</h2>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="form_register.php">Register</a></li>

        </ul>
        <button class="btnLogin-popup">Login</button>
    </nav>
</header>

<section id="home" class="section home">
    <div class="hero">
        <h1>Empowering Senior Citizens Through Smart Information Management.</h1>
        <p>Access to information is a right. Discover tools, resources, and best practices to manage information efficiently and inclusively.</p>
    </div>
</section>


<div class="section_home_mini">
    <div class="home_mini_text_left">
        Empowering Senior Citizens Through Smart Information Management
    </div>
    <div class="home_mini_text_right">
        AccessBridge is a comprehensive information management system designed to enhance the quality of life for senior citizens. Our platform streamlines access to essential services, healthcare, and community resources, ensuring seniors and their families stay informed and connected.<br>
        <a href="#about" class="button">ABOUT US</a>
    </div>
</div>


<section id="about" class="section about">
    <div>
        <h1>About Us</h1>
        <p>AccessBridge is a comprehensive information management system designed to enhance the quality of life for senior citizens. Our platform streamlines access to essential services, healthcare, and community resources, ensuring seniors and their families stay informed and connected.</p>
        <br><br>
        <h1>Our Mission</h1><br>
        <p>At AccessBridge, we aim to bridge the gap between seniors and the services they need. Through our innovative platform, we provide a seamless way to manage medical records, appointments, benefits, and social programs in one place.</p>
    </div>
    
</section>


<section class="section image_info">
    <div class="container_info">
        <div>
            <div class="large-box">
                <a href="https://www.facebook.com/story.php?story_fbid=967885982159848&id=100068153666301">
                    <img style="width: 767px; height: 300px;" class="small-box-img" src="senior_img5.png" alt="">
                </a>

            </div>
            <h2>Cabadbaran Today's Post.</h2>
        </div>
        <div class="text-container">
            <h2>𝐓𝐮𝐥𝐨 𝐊𝐚 𝐌𝐠𝐚 𝐒𝐞𝐧𝐢𝐨𝐫 𝐂𝐢𝐭𝐢𝐳𝐞𝐧𝐬 𝐆𝐢𝐛𝐢𝐬𝐢𝐭𝐚𝐡𝐚𝐧 𝐍𝐢 𝐌𝐚𝐲𝐨𝐫 𝐀𝐦𝐚𝐧𝐭𝐞.</h2>
            <p>Personal nga gibisita ni City Mayor Judy Chin Amante ang Tulo (3) ka mga Senior Citizens sa Syudad, March 20, 2025, ubos sa programang MIlestone.
Ang 3 mao sila si HILARIA DALPA, 86 anyos, residente sa Barangay Comagascas, DAYLINDA BOTOY, 86 anyos, residente sa Barangay Caasinan, ug JOSEPINA JAPSON, 90 anyos, residente sa Barangay Poblacion 7.
Parehong nakadawat ug tag P20,000.00 ang nag edad ug 86 anyos, samtang P30,000.00 usab ang nadawat sa nag edad ug 90 anyos, lakip na ang cakes, balloons ug vitamins..</p>
        </div>
    </div>
    <div class="small-container">
        <div class="small-box-container">
            <div class="small-box">
                <a href="https://car.dswd.gov.ph/aramid-programs/social-pension-program/">
                    <img style="width: 330px; height: 200px;" class="small-box-img" src="senior_img1.png" alt="">
                </a>
            </div>
            <h2>(SPPISC) Social Pension Program for Indigent Senior <br>Citizens.</h2>
        </div>

        <div class="small-box-container">
            <div class="small-box">
                <a href="https://www.ncsc.gov.ph/#comp-m82sknib">
                    <img style="width: 330px; height: 200px;" class="small-box-img" src="senior_img2.png" alt="">
                </a>
            </div>
            <h2>NATIONAL COMMISSION OF SENIOR CITIZENS</h2>
        </div>
        <div class="small-box-container">
            <div class="small-box">
                <a href="https://www.ncsc.gov.ph/post/dswd-to-senior-citizens-register-in-nationwide-database">
                    <img style="width: 330px; height: 200px;" class="small-box-img" src="senior_img3.png" alt="">
                </a>
            </div>
            <h2>DSWD to senior citizens: Register in nationwide database</h2>
        </div>
    </div>
</section>




<section id="contact" class="section contact">
    <div class="container_contact">
        <div class="contact-info">
            <h2>CONTACT US</h2>
            <p>Access to information is a right. Discover tools, resources, and best practices to manage information efficiently and inclusively.</p><br>
            
            <h3>Contact details</h3>
            <p>
                <ion-icon name="location-outline"></ion-icon> Talosa Bliss Narra St.<br>
                Cabadbaran City, Agusan Del Norte
            </p>
            <p>
                <ion-icon name="call-outline"></ion-icon> (63) 951 461 8653
            </p>
            <p>
                <ion-icon name="mail-outline"></ion-icon> info@accessbridge.com
            </p>
        </div>
        <div class="contact-form">
            <form action="contact_process.php" method="post">
                <input type="text" name="name" placeholder="Name*" required>
                <input type="email" name="email" placeholder="E-mail*" required>
                <input type="text" name="contact_number" placeholder="Phone Number*" required>
                <input type="text" name="subject" placeholder="Subject*" required>
                <select name="reason_contact" required>
                    <option value="" disabled selected>Reason for contact*</option>
                    <option value="general">General Inquiry</option>
                    <option value="support">Support</option>
                    <option value="feedback">Feedback</option>
                </select>
                <select name="area_interest" required>
                    <option value="" disabled selected>Area of Interest*</option>
                    <option value="tech">Technology</option>
                    <option value="services">Services</option>
                    <option value="other">Other</option>
                </select>
                <select name="urgency_request" required>
                    <option value="" disabled selected>Urgency of Request*</option>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
                <textarea name="message" placeholder="Your Message*" required></textarea>
                <button name="submit_queries" type="submit">SUBMIT</button>
            </form>
        </div>
    </div>
</section>

<section class="section_end">
    <div class="container_end">
        <h1>Get Started Today!</h1>
        <p>Join thousands of seniors who trust AccessBridge for better information management. Sign up today and take control of your healthcare, benefits, and community connections!</p>
        <br><br>
        <a href="form_register.php" class="btn_end">Register Now</a>
        
    </div>
</section>












<div class="wrapper">
    <span class="icon-close">
        <ion-icon name="close-outline"></ion-icon>
    </span>

    <!-- Login Form -->
    <div class="form-box login">
        <h2>Login</h2><br><br>
        <form action="login_backend.php" method="post">
            <div class="input-box">
                <span style="display: flex; align-items: center;" class="icon">
                    <ion-icon name="mail"></ion-icon>
                </span>
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <br>
            <div class="input-box">
                <span style="display: flex; align-items: center;" class="icon">
                    <ion-icon name="lock-closed"></ion-icon>
                </span>
                <input type="password" name="password" required>
                <label>Password</label>
            </div>     
            <!-- Role Selection Dropdown -->
            <div class="input-box">
                <select name="role" required style="width: 100%; padding: 2px; border-radius: 5px; margin-top: -20px;">
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
            </div>   
            <br>
            <button type="submit" class="btn">Login</button>
            <div class="login-register">
                <p>Don't have an account? <a href="form_register.php" class="register-link">Register</a></p>
            </div>
        </form>
    </div>

</div>

<footer class="footer">
    <div class="footer_social-icons">
        <ion-icon name="mail" class="f_email"></ion-icon>
        <ion-icon name="logo-twitter" class="f_twitter"></ion-icon>
        <ion-icon name="logo-instagram" class="f_insta"></ion-icon>
        <ion-icon name="chatbubble-ellipses-outline" class="f_messenger"></ion-icon>
        <ion-icon name="logo-facebook" class="f_fb"></ion-icon>
    </div>
    <p style="color: black;">&copy; 2024 AccessBridge | All Rights Reserved</p>
</footer>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const registerLink = document.querySelector('.register-link');
        const loginLink = document.querySelector('.login-link');
        const loginForm = document.querySelector('.form-box.login');
        const wrapper = document.querySelector('.wrapper');
        const loginBtn = document.querySelector('.btnLogin-popup');
        const closeBtn = document.querySelector('.icon-close');

        registerLink.addEventListener('click', () => {});


        loginBtn.addEventListener('click', () => {
            wrapper.style.display = 'block';
            loginForm.style.display = 'block';
            registerForm.style.display = 'none';
        });

        closeBtn.addEventListener('click', () => {
            wrapper.style.display = 'none';
        });
    });
</script>
<script>
    document.querySelector('.btnLogin-popup').addEventListener('click', function () {
      document.querySelector('.wrapper').classList.add('active-popup');
    });
  
    document.querySelector('.icon-close').addEventListener('click', function () {
      document.querySelector('.wrapper').classList.remove('active-popup');
    });
  </script>
  

</body>
</html>
