<?php
$page_title = "Notices | Athani PU Institute";
include 'includes/header.php';
?>

    <!-- Page Title Section -->
    <section class="hero-slider" style="background-image: url('assets/images/prayer.png'); height: 350px; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="watermark-text" style="font-size: 150px;">NOTICES</div>
        <div class="container" style="position: relative; z-index: 10;">
            <h1 class="hero-title" style="font-size: 56px; margin-bottom: 10px;">Latest Notices</h1>
            <p style="color: var(--accent); text-transform: uppercase; font-weight: 700; letter-spacing: 2px;">Announcements & Campus News</p>
        </div>
    </section>

    <!-- Notices Section -->
    <section class="section-padding">
        <div class="container">
            <div style="max-width: 1000px; margin: 0 auto;">
                <!-- Important Notice -->
                <div class="reveal" style="display: flex; gap: 40px; margin-bottom: 40px; border: 1px solid var(--border-color); padding: 40px; border-left: 5px solid #EF4444; background: white; transition: 0.3s;">
                    <div style="text-align: center; border-right: 1px solid var(--border-color); padding-right: 40px;">
                        <span style="font-size: 48px; font-weight: 700; color: #EF4444; font-family: 'Playfair Display', serif; display: block; line-height: 1;">10</span>
                        <span style="text-transform: uppercase; font-weight: 700; font-size: 14px; color: var(--text-color);">APRil</span>
                    </div>
                    <div>
                        <span style="background: #FEE2E2; color: #EF4444; padding: 4px 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; border-radius: 20px; margin-bottom: 15px; display: inline-block;">Important Admission</span>
                        <h3 style="margin-bottom: 15px;">Admissions Open for Academic Year 2026-27</h3>
                        <p>Applications are now being accepted for all PUC Science and Commerce streams. Limited seats available for specialized management modules. Interested candidates should submit their forms by end of next week.</p>
                        <a href="contact.php" style="color: var(--primary); font-weight: 700; margin-top: 20px; display: inline-block;">Enroll Now <i class="fas fa-arrow-right" style="margin-left: 5px;"></i></a>
                    </div>
                </div>

                <!-- Revised Exam Notice -->
                <div class="reveal" style="display: flex; gap: 40px; margin-bottom: 40px; border: 1px solid var(--border-color); padding: 40px; border-left: 5px solid var(--primary); background: white; transition: 0.3s;">
                    <div style="text-align: center; border-right: 1px solid var(--border-color); padding-right: 40px;">
                        <span style="font-size: 48px; font-weight: 700; color: var(--primary); font-family: 'Playfair Display', serif; display: block; line-height: 1;">12</span>
                        <span style="text-transform: uppercase; font-weight: 700; font-size: 14px; color: var(--text-color);">APRil</span>
                    </div>
                    <div>
                        <span style="background: rgba(0,48,91,0.1); color: var(--primary); padding: 4px 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; border-radius: 20px; margin-bottom: 15px; display: inline-block;">Examination</span>
                        <h3 style="margin-bottom: 15px;">Revised End Semester Examination Time-table</h3>
                        <p>The updated schedule for the upcoming board examinations is available for download. All students are advised to check the revised dates for laboratory examinations.</p>
                        <a href="#" style="color: var(--primary); font-weight: 700; margin-top: 20px; display: inline-block;">Download PDF <i class="fas fa-file-pdf" style="margin-left: 5px;"></i></a>
                    </div>
                </div>

                <!-- Event Notice -->
                <div class="reveal" style="display: flex; gap: 40px; margin-bottom: 40px; border: 1px solid var(--border-color); padding: 40px; border-left: 5px solid var(--accent); background: white; transition: 0.3s;">
                    <div style="text-align: center; border-right: 1px solid var(--border-color); padding-right: 40px;">
                        <span style="font-size: 48px; font-weight: 700; color: var(--accent); font-family: 'Playfair Display', serif; display: block; line-height: 1;">05</span>
                        <span style="text-transform: uppercase; font-weight: 700; font-size: 14px; color: var(--text-color);">APRil</span>
                    </div>
                    <div>
                        <span style="background: #FFFBEB; color: var(--accent-dark); padding: 4px 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; border-radius: 20px; margin-bottom: 15px; display: inline-block;">Library</span>
                        <h3 style="margin-bottom: 15px;">Induction Program on Digital Resources</h3>
                        <p>A mandatory session for all first-year students on digital library resources and management systems. The session will held in the e-library wing.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .reveal:hover { box-shadow: 0 15px 40px rgba(0,0,0,0.1); transform: translateY(-5px); }
    </style>

<?php include 'includes/footer.php'; ?>
