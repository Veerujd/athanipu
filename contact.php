<?php
$page_title = "Contact Us | Athani PU Institute";
include 'includes/header.php';
?>

    <!-- Page Title Section -->
    <section class="hero-slider" style="background-image: url('assets/images/prayer.png'); height: 350px; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="watermark-text" style="font-size: 150px;">CONTACT</div>
        <div class="container" style="position: relative; z-index: 10;">
            <h1 class="hero-title" style="font-size: 56px; margin-bottom: 10px;">Contact Us</h1>
            <p style="color: var(--accent); text-transform: uppercase; font-weight: 700; letter-spacing: 2px;">We're here to help you grow</p>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="section-padding" style="background-color: var(--light-bg);">
        <div class="container">
            <div class="contact-info-grid" style="margin-top: -100px; position: relative; z-index: 20;">
                <div class="reveal" style="background: white; padding: 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-bottom: 4px solid var(--accent);">
                    <i class="fas fa-map-marker-alt" style="font-size: 40px; color: var(--primary); margin-bottom: 25px;"></i>
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 15px;">Our Address</h4>
                    <p style="font-size: 14px;"># 3308, 13th Main, M.C.C. 'B' Block, Davangere, Karnataka - 577 004.</p>
                </div>
                <div class="reveal" style="background: white; padding: 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-bottom: 4px solid var(--primary);">
                    <i class="fas fa-phone-alt" style="font-size: 40px; color: var(--accent); margin-bottom: 25px;"></i>
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 15px;">Call & WhatsApp</h4>
                    <p style="font-size: 14px;">08192-225550<br>+91 7026 225550</p>
                </div>
                <div class="reveal" style="background: white; padding: 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-bottom: 4px solid var(--accent);">
                    <i class="fas fa-envelope-open-text" style="font-size: 40px; color: var(--primary); margin-bottom: 25px;"></i>
                    <h4 style="font-family: 'Playfair Display', serif; font-size: 22px; margin-bottom: 15px;">Email Support</h4>
                    <p style="font-size: 14px;">athanipucollege@gmail.com<br>info@athanipu.edu</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="section-padding">
        <div class="container">
            <div class="contact-form-grid">
                <div class="reveal">
                    <div class="section-header">
                        <span class="sub-title">Get In Touch</span>
                        <h2 class="main-title">Have Any Questions? Send Us a Message</h2>
                    </div>
                    <p style="margin-bottom: 40px;">Feel free to contact us with any questions or enquiries regarding admissions, courses, or campus life. Our team will get back to you within 24 hours.</p>
                    
                    <div style="background-image: url('assets/images/unity.png'); background-size: cover; height: 300px; border-radius: 4px; display: flex; align-items: center; justify-content: center; position: relative;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,48,91,0.7);"></div>
                        <a href="https://wa.me/917026225550" class="btn-primary" style="position: relative; z-index: 10;"><i class="fab fa-whatsapp" style="margin-right: 10px;"></i> Chat on WhatsApp</a>
                    </div>
                </div>

                <div class="reveal">
                    <div style="background: white; padding: 50px; box-shadow: 0 30px 60px rgba(0,0,0,0.08); border-radius: 4px; border: 1px solid var(--border-color);">
                        <form id="contactForm">
                            <div class="form-row-grid" style="margin-bottom: 20px;">
                                <input type="text" placeholder="Your Name" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); outline: none;" required>
                                <input type="email" placeholder="Email Address" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); outline: none;" required>
                            </div>
                            <div style="margin-bottom: 20px;">
                                <input type="text" placeholder="Subject" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); outline: none;" required>
                            </div>
                            <div style="margin-bottom: 30px;">
                                <textarea placeholder="Message" rows="5" style="width: 100%; padding: 15px; border: 1px solid var(--border-color); outline: none;" required></textarea>
                            </div>
                            <button type="submit" class="btn-primary" style="width: 100%; padding: 20px;">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <div class="reveal" style="height: 450px; background-color: var(--border-color); overflow: hidden;">
        <img src="https://placehold.co/1800x450/00305b/ffffff?text=Interactive+Campus+Map+Loading..." alt="Map Illustration" style="width: 100%; height: 100%; object-fit: cover;">
    </div>

<?php include 'includes/footer.php'; ?>
