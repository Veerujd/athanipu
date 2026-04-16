<?php
$page_title = "About Us | Athani PU Institute";
include 'includes/header.php';
?>

    <!-- Page Title Section -->
    <section class="hero-slider" style="background-image: url('assets/images/prayer.png'); height: 400px; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="watermark-text" style="font-size: 150px;">ABOUT</div>
        <div class="container" style="position: relative; z-index: 10;">
            <h1 class="hero-title" style="font-size: 56px; margin-bottom: 10px;">About Our Institute</h1>
            <p style="color: var(--accent); text-transform: uppercase; font-weight: 700; letter-spacing: 2px;">Fueling the quest for knowledge since inception</p>
        </div>
    </section>

    <!-- About Content -->
    <section id="about-section" class="section-padding" style="position: relative; overflow: hidden;">
        <div class="about-decorations">
            <i class="fas fa-microscope decoration-icon microscope-bg"></i>
            <i class="fas fa-globe decoration-icon globe-bg"></i>
            <i class="fas fa-university decoration-icon university-bg"></i>
        </div>
        <div class="container" style="position: relative; z-index: 2;">
            <div class="about-grid">
                <div class="reveal">
                    <div class="section-header">
                        <span class="sub-title">Who We Are</span>
                        <h2 class="main-title">Shaping Professional Leaders of Tomorrow</h2>
                    </div>
                    <p style="margin-bottom: 25px;">Athani PU Institute of Advanced Management Studies plays a decisive role in shaping the intellectual revolution of the students by exploring all the avenues of knowledge, perception and decision making and helps to build the capabilities of leadership.</p>
                    <p style="margin-bottom: 35px;">Quality education is one of the most important factors in determining individual success. We believe in 'fueling the quest for knowledge'.</p>
                    
                    <div class="mission-grid">
                        <div style="padding: 30px; border: 1px solid var(--border-color); border-bottom: 4px solid var(--accent);">
                            <i class="fas fa-eye" style="font-size: 30px; color: var(--accent); margin-bottom: 20px;"></i>
                            <h4 style="font-family: 'Playfair Display', serif; font-size: 20px;">Our Vision</h4>
                            <p style="font-size: 14px;">To be a premier institution of learning in the region.</p>
                        </div>
                        <div style="padding: 30px; border: 1px solid var(--border-color); border-bottom: 4px solid var(--primary);">
                            <i class="fas fa-bullseye" style="font-size: 30px; color: var(--primary); margin-bottom: 20px;"></i>
                            <h4 style="font-family: 'Playfair Display', serif; font-size: 20px;">Our Mission</h4>
                            <p style="font-size: 14px;">Providing quality education and effective mentorship.</p>
                        </div>
                    </div>
                </div>
                <div class="reveal">
                    <div style="position: relative;">
                        <img src="assets/images/clg.jpeg" alt="Campus" style="width: 100%; border-radius: 4px; box-shadow: 0 40px 80px rgba(0,0,0,0.1);">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline / History -->
    <section class="section-padding" style="background: linear-gradient(rgba(248,249,250,0.95), rgba(248,249,250,0.98)), url('assets/images/clg.jpeg') center/cover fixed; position: relative; border-top: 1px solid var(--border-color);">
        <div class="container" style="position: relative; z-index: 2;">
            <div class="section-header text-center reveal">
                <span class="sub-title">Our Journey</span>
                <h2 class="main-title">A Timeline of Excellence</h2>

            </div>
            
            <div style="position: relative; max-width: 900px; margin: 0 auto;">
                <div style="position: absolute; left: 50%; width: 2px; height: 100%; background: var(--border-color); transform: translateX(-50%);"></div>
                
                <div class="timeline-item reveal">
                    <div style="width: 45%; text-align: right;">
                        <h3 style="margin-bottom: 10px;">Founding Year</h3>
                        <p>Established with a vision to revolutionize intermediate education in Davangere.</p>
                    </div>
                    <div style="position: absolute; left: 50%; transform: translateX(-50%); width: 20px; height: 20px; background: var(--primary); border-radius: 50%; border: 4px solid var(--white); box-shadow: 0 0 0 2px var(--accent);"></div>
                    <div style="width: 45%;">
                        <span style="font-size: 24px; font-weight: 700; color: var(--primary); font-family: 'Playfair Display', serif;">2000</span>
                    </div>
                </div>

                <div class="timeline-item reveal" style="flex-direction: row-reverse;">
                    <div style="width: 45%; text-align: left;">
                        <h3 style="margin-bottom: 10px;">Advanced Wing</h3>
                        <p>Introduction of Integrated Management modules and specialized science streams.</p>
                    </div>
                    <div style="position: absolute; left: 50%; transform: translateX(-50%); width: 20px; height: 20px; background: var(--primary); border-radius: 50%; border: 4px solid var(--white); box-shadow: 0 0 0 2px var(--accent);"></div>
                    <div style="width: 45%; text-align: right;">
                        <span style="font-size: 24px; font-weight: 700; color: var(--primary); font-family: 'Playfair Display', serif;">2012</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
