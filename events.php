<?php
$page_title = "Events & News | Athani PU Institute";
include 'includes/header.php';
?>

    <!-- Page Title Section -->
    <section class="hero-slider" style="background-image: url('assets/images/prayer.png'); height: 350px; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="watermark-text" style="font-size: 150px;">EVENTS</div>
        <div class="container" style="position: relative; z-index: 10;">
            <h1 class="hero-title" style="font-size: 56px; margin-bottom: 10px;">Events & Gallery</h1>
            <p style="color: var(--accent); text-transform: uppercase; font-weight: 700; letter-spacing: 2px;">Campus Life & Academic Milestones</p>
        </div>
    </section>

    <!-- Events Section -->
    <section class="section-padding">
        <div class="container">
            <div class="course-grid">
                <!-- Academic Event -->
                <div class="course-item reveal">
                    <div class="course-img">
                        <img src="assets/images/Untitled.jpeg" alt="Event" style="width: 100%; height: 250px; object-fit: cover;">
                        <span class="course-price" style="background: var(--primary); color: white;">24 MAY</span>
                    </div>
                    <div class="course-info">
                        <div class="course-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Main Auditorium</span>
                            <span><i class="fas fa-clock"></i> 10:00 AM</span>
                        </div>
                        <h3><a href="#">Integrated NEET/JEE Seminar 2026</a></h3>
                        <p>Specialized guidance session for science students with industry experts from across the state.</p>
                        <a href="#" style="color: var(--primary); font-weight: 700; display: block; margin-top: 15px;">Read More <i class="fas fa-arrow-right" style="font-size: 12px; margin-left: 5px;"></i></a>
                    </div>
                </div>

                <!-- Cultural Event -->
                <div class="course-item reveal">
                    <div class="course-img">
                        <img src="assets/images/Untitled.png" alt="Event" style="width: 100%; height: 250px; object-fit: cover;">
                        <span class="course-price" style="background: var(--accent); color: var(--primary);">12 JUNE</span>
                    </div>
                    <div class="course-info">
                        <div class="course-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Campus Ground</span>
                            <span><i class="fas fa-clock"></i> 4:00 PM</span>
                        </div>
                        <h3><a href="#">Athani Cultural Fest 'Pratibha'</a></h3>
                        <p>A grand celebration of talent, art, and music where students showcase their creativity and spirit.</p>
                        <a href="#" style="color: var(--primary); font-weight: 700; display: block; margin-top: 15px;">Read More <i class="fas fa-arrow-right" style="font-size: 12px; margin-left: 5px;"></i></a>
                    </div>
                </div>

                <!-- Sports Event -->
                <div class="course-item reveal">
                    <div class="course-img">
                        <img src="assets/images/unity.png" alt="Event" style="width: 100%; height: 250px; object-fit: cover;">
                        <span class="course-price" style="background: var(--primary); color: white;">10 SEPT</span>
                    </div>
                    <div class="course-info">
                        <div class="course-meta">
                            <span><i class="fas fa-map-marker-alt"></i> City Stadium</span>
                            <span><i class="fas fa-clock"></i> 9:00 AM</span>
                        </div>
                        <h3><a href="#">Annual Sports Meet 2026</a></h3>
                        <p>Track, field, and team sports events held at the city stadium for all Athani students.</p>
                        <a href="#" style="color: var(--primary); font-weight: 700; display: block; margin-top: 15px;">Read More <i class="fas fa-arrow-right" style="font-size: 12px; margin-left: 5px;"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
