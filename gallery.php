<?php
$page_title = "Gallery | Athani PU Institute";
include 'includes/header.php';
?>

    <!-- Page Title Section -->
    <section class="hero-slider" style="background-image: url('assets/images/prayer.png'); height: 350px; display: flex; align-items: center; justify-content: center; text-align: center;">
        <div class="watermark-text" style="font-size: 150px;">GALLERY</div>
        <div class="container" style="position: relative; z-index: 10;">
            <h1 class="hero-title" style="font-size: 56px; margin-bottom: 10px;">Photo Gallery</h1>
            <p style="color: var(--accent); text-transform: uppercase; font-weight: 700; letter-spacing: 2px;">Capturing Excellence & Memories</p>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section-padding">
        <div class="container">
            <div class="gallery-grid">
                <div class="gallery-item reveal" style="overflow: hidden; border-radius: 4px; position: relative; cursor: pointer;">
                    <img src="assets/images/unity.png" alt="Gallery" style="width: 100%; transition: transform 0.5s;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,48,91,0.6); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-search-plus" style="color: white; font-size: 30px;"></i>
                    </div>
                </div>
                <!-- ... Repeat for more items ... -->
                <div class="gallery-item reveal" style="overflow: hidden; border-radius: 4px; position: relative; cursor: pointer;">
                    <img src="assets/images/Untitled.png" alt="Gallery" style="width: 100%; transition: transform 0.5s;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,48,91,0.6); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-search-plus" style="color: white; font-size: 30px;"></i>
                    </div>
                </div>
                <div class="gallery-item reveal" style="overflow: hidden; border-radius: 4px; position: relative; cursor: pointer;">
                    <img src="assets/images/Untitled.jpeg" alt="Gallery" style="width: 100%; transition: transform 0.5s;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,48,91,0.6); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-search-plus" style="color: white; font-size: 30px;"></i>
                    </div>
                </div>
                <div class="gallery-item reveal" style="overflow: hidden; border-radius: 4px; position: relative; cursor: pointer;">
                    <img src="assets/images/clg.jpeg" alt="Gallery" style="width: 100%; transition: transform 0.5s;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,48,91,0.6); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-search-plus" style="color: white; font-size: 30px;"></i>
                    </div>
                </div>
                <div class="gallery-item reveal" style="overflow: hidden; border-radius: 4px; position: relative; cursor: pointer;">
                    <img src="assets/images/prayer.png" alt="Gallery" style="width: 100%; transition: transform 0.5s;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,48,91,0.6); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-search-plus" style="color: white; font-size: 30px;"></i>
                    </div>
                </div>
                <div class="gallery-item reveal" style="overflow: hidden; border-radius: 4px; position: relative; cursor: pointer;">
                    <img src="assets/images/unity.png" alt="Gallery" style="width: 100%; transition: transform 0.5s;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,48,91,0.6); opacity: 0; transition: 0.3s; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-search-plus" style="color: white; font-size: 30px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .gallery-item:hover img { transform: scale(1.1); }
        .gallery-item:hover div { opacity: 1; }
    </style>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <span class="close-modal">&times;</span>
        <img class="modal-content" id="modalImg">
    </div>

<?php include 'includes/footer.php'; ?>
