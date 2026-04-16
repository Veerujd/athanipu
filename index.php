<?php
$page_title = "Athani PU Institute | Advanced Management Studies";
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero-slider" style="background-image: url('assets/images/clg.jpeg');">
        <div class="watermark-text">ATHANI</div>
        <div class="container">
            <div class="hero-content reveal">
                <span class="hero-subtitle"><i class="fas fa-graduation-cap"></i> Welcome to Athani PU</span>
                <h1 class="hero-title">Shaping the Intellectual Revolution.</h1>
                <p style="margin-bottom: 40px; font-size: 18px; color: rgba(255,255,255,0.9);">Fueling the quest for knowledge through quality education and building decisiveness for the industry.</p>
                <div class="hero-btns" style="display: flex; gap: 20px;">
                    <a href="courses.php" class="btn-primary">
                        <span class="btn-text-wrap">
                            <span class="btn-text">Our Programs</span>
                            <span class="btn-text-hover">Our Programs</span>
                        </span>
                        <i class="fas fa-graduation-cap"></i>
                    </a>
                    <a href="about.php" class="btn-outline">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Section -->
    <section class="feature-section">
        <div class="container">
            <div class="feature-grid reveal">
                <div class="feature-card">
                    <i class="fas fa-book-reader"></i>
                    <div>
                        <h3>Quality Education</h3>
                        <p>Providing an unending journey of learning with decisive focus.</p>
                    </div>
                </div>
                <div class="feature-card highlight">
                    <i class="fas fa-user-tie"></i>
                    <div>
                        <h3>Expert Faculty</h3>
                        <p>Experienced educators dedicated to building leadership.</p>
                    </div>
                </div>
                <div class="feature-card">
                    <i class="fas fa-microscope"></i>
                    <div>
                        <h3>Modern Labs</h3>
                        <p>Advanced labs equipped with technology for practical learning.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about-section" class="section-padding" style="position: relative; overflow: hidden;">
        <div class="about-decorations">
            <i class="fas fa-microscope decoration-icon microscope-bg"></i>
            <i class="fas fa-globe decoration-icon globe-bg"></i>
            <i class="fas fa-university decoration-icon university-bg"></i>
        </div>
        <div class="container">
            <div class="about-grid">
                <div class="reveal">
                    <div class="about-img-group" style="position: relative; padding-bottom: 50px;">
                        <img src="assets/images/unity.png" alt="About" style="width: 100%; border-radius: 4px; box-shadow: 0 30px 60px rgba(0,0,0,0.1);">
                        <div class="about-experience-badge" style="position: absolute; bottom: 0; left: 30px; background: var(--accent); padding: 30px; border-radius: 4px; display: flex; align-items: center; gap: 20px;">
                            <span style="font-size: 48px; font-weight: 700; color: var(--primary); font-family: 'Playfair Display', serif;">25+</span>
                            <span style="font-size: 14px; font-weight: 700; color: var(--primary); line-height: 1.2; text-transform: uppercase;">Years of Experience<br>In Education</span>
                        </div>
                    </div>
                </div>
                <div class="reveal">
                    <div class="section-header">
                        <span class="sub-title">About Our Institute</span>
                        <h2 class="main-title">Fueling the Quest for Knowledge Since Inception</h2>
                    </div>
                    <p style="margin-bottom: 25px;">Doors are opened widely at Athani PU to gain knowledge and ensure that our students have every opportunity, encouragement and wide exposure to the needs of the corporate/industry.</p>
                    <ul style="margin-bottom: 35px;">
                        <li class="reveal" style="margin-bottom: 12px; display: flex; gap: 15px; transition-delay: 0.1s;"><i class="fas fa-check-circle" style="color: var(--accent); margin-top: 5px;"></i> Decisive role in intellectual revolution</li>
                        <li class="reveal" style="margin-bottom: 12px; display: flex; gap: 15px; transition-delay: 0.2s;"><i class="fas fa-check-circle" style="color: var(--accent); margin-top: 5px;"></i> Building leadership capabilities</li>
                        <li class="reveal" style="margin-bottom: 12px; display: flex; gap: 15px; transition-delay: 0.3s;"><i class="fas fa-check-circle" style="color: var(--accent); margin-top: 5px;"></i> Perception and decision making focus</li>
                    </ul>
                    <a href="about.php" class="btn-primary">Discover More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-decorations">
            <i class="fas fa-graduation-cap decoration-icon cap-1"></i>
            <i class="fas fa-book decoration-icon book-1"></i>
            <i class="fas fa-pen-nib decoration-icon pen-1"></i>
            <i class="fas fa-lightbulb decoration-icon bulb-1"></i>
        </div>
        <div class="container">
            <div class="stats-grid reveal">
                <div class="stat-item">
                    <i class="fas fa-graduation-cap stat-icon"></i>
                    <span class="stat-count">1500+</span>
                    <span class="stat-title">Students Enrolled</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-chalkboard-teacher stat-icon"></i>
                    <span class="stat-count">45+</span>
                    <span class="stat-title">Expert Faculty</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-microscope stat-icon"></i>
                    <span class="stat-count">20+</span>
                    <span class="stat-title">Modern Labs</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-award stat-icon"></i>
                    <span class="stat-count">99%</span>
                    <span class="stat-title">Pass Percentage</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="section-padding" style="background-color: var(--light-bg); overflow: hidden;">
        <div class="container">
            <div class="section-header text-center reveal">
                <span class="sub-title">Popular Courses</span>
                <h2 class="main-title">Explore Our Programs</h2>
            </div>

            <div class="course-grid">
                <!-- Course 1 -->
                <div class="course-item reveal">
                    <div class="course-img">
                        <img src="assets/images/Untitled.jpeg" alt="Commerce" style="width: 100%; height: 250px; object-fit: cover;">
                        <span class="course-price">Commerce</span>
                    </div>
                    <div class="course-info">
                        <div class="course-meta">
                            <span><i class="fas fa-user"></i> 1500 Students</span>
                            <span><i class="fas fa-star"></i> 4.9</span>
                        </div>
                        <h3><a href="courses.php">PUC Commerce Wing</a></h3>
                        <p>Comprehensive commerce modules focused on foundations of management and economy.</p>
                        <a href="courses.php" style="color: var(--primary); font-weight: 700; display: block; margin-top: 20px;">Read More <i class="fas fa-plus" style="font-size: 10px; margin-left: 5px;"></i></a>
                    </div>
                </div>

                <!-- Course 2 -->
                <div class="course-item reveal">
                    <div class="course-img">
                        <img src="assets/images/Untitled.png" alt="Science" style="width: 100%; height: 250px; object-fit: cover;">
                        <span class="course-price">Science</span>
                    </div>
                    <div class="course-info">
                        <div class="course-meta">
                            <span><i class="fas fa-user"></i> 1200 Students</span>
                            <span><i class="fas fa-star"></i> 4.8</span>
                        </div>
                        <h3><a href="courses.php">PUC Science Specialization</a></h3>
                        <p>Integrated NEET/JEE coaching with modern laboratory facilities and support.</p>
                        <a href="courses.php" style="color: var(--primary); font-weight: 700; display: block; margin-top: 20px;">Read More <i class="fas fa-plus" style="font-size: 10px; margin-left: 5px;"></i></a>
                    </div>
                </div>

                <!-- Course 3 -->
                <div class="course-item reveal">
                    <div class="course-img">
                        <img src="assets/images/unity.png" alt="Management" style="width: 100%; height: 250px; object-fit: cover;">
                        <span class="course-price">Advanced</span>
                    </div>
                    <div class="course-info">
                        <div class="course-meta">
                            <span><i class="fas fa-user"></i> 800 Students</span>
                            <span><i class="fas fa-star"></i> 5.0</span>
                        </div>
                        <h3><a href="courses.php">Management Studies</a></h3>
                        <p>Advanced perception and decision-making modules for future professional leaders.</p>
                        <a href="courses.php" style="color: var(--primary); font-weight: 700; display: block; margin-top: 20px;">Read More <i class="fas fa-plus" style="font-size: 10px; margin-left: 5px;"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>


<?php include 'includes/footer.php'; ?>
