    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-widget reveal">
                    <a href="index.php" class="logo" style="margin-bottom: 30px;">
                        <img src="assets/images/logo.jpeg" alt="Logo" style="height: 40px;">
                        <div class="logo-text" style="color: white; font-size: 20px;">
                            ATHANI <span>PU INSTITUTE</span>
                        </div>
                    </a>
                    <p>Fueling the quest for knowledge through perception and decision making. Shaping the intellectual revolution of the students.</p>
                    <div class="top-social" style="margin-top: 25px; gap: 10px;">
                        <a href="#" class="social-circle"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-circle"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-circle"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-widget reveal">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="courses.php">Academics</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="login.php">Portal Login</a></li>
                    </ul>
                </div>
                <div class="footer-widget reveal">
                    <h3>Our Courses</h3>
                    <ul class="footer-links">
                        <li><a href="courses.php">PUC Commerce</a></li>
                        <li><a href="courses.php">PUC Science</a></li>
                        <li><a href="courses.php">Management Studies</a></li>
                        <li><a href="courses.php">BCA / BBA / BBM</a></li>
                    </ul>
                </div>
                <div class="footer-widget reveal">
                    <h3>Find Us</h3>
                    <div style="border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15440.407137887556!2d75.914!3d14.478!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bba25777bb500dd%3A0xe7f975852dc829eb!2sDavangere%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; 2026 Athani PU Institute. All Rights Reserved. Designed for Excellence.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <script src="assets/js/main.js"></script>
    <style>
        .social-circle {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: var(--transition);
        }
        .social-circle:hover {
            background: var(--accent);
            color: var(--primary);
            transform: rotateY(360deg);
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--accent);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            border-radius: 0;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        .back-to-top:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-5px);
        }
    </style>
</body>

</html>
