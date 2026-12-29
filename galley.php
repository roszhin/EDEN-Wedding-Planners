<?php
$pageTitle = "Gallery";
$activePage = "gallery";
include 'includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Our Gallery</h1>
        <p class="animate__animated animate__fadeInUp">A glimpse of our beautiful weddings</p>
    </div>
</section>

<section class="gallery-section">
    <div class="container">
        <div class="gallery-filter animate__animated animate__fadeIn">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="decorations">Decorations</button>
            <button class="filter-btn" data-filter="catering">Catering</button>
            <button class="filter-btn" data-filter="snacks">Snack Stations</button>
            <button class="filter-btn" data-filter="makeup">Bridal Makeup</button>
        </div>
        
        <div class="gallery-grid">
            <div class="gallery-item animate__animated animate__fadeIn" data-category="decorations">
                <img src="images/gallery/deco1.jpg" alt="Wedding Decoration">
                <div class="gallery-overlay">
                    <h3>Elegant Floral Stage</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="catering">
                <img src="images/gallery/catering1.jpg" alt="Wedding Catering">
                <div class="gallery-overlay">
                    <h3>Gourmet Buffet</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="snacks">
                <img src="images/gallery/snack1.jpg" alt="Popcorn Station">
                <div class="gallery-overlay">
                    <h3>Popcorn Bar</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="makeup">
                <img src="images/gallery/makeup1.jpg" alt="Bridal Makeup">
                <div class="gallery-overlay">
                    <h3>Bridal Look</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="decorations">
                <img src="images/gallery/deco2.jpg" alt="Wedding Decoration">
                <div class="gallery-overlay">
                    <h3>Romantic Arch</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="catering">
                <img src="images/gallery/catering2.jpg" alt="Wedding Catering">
                <div class="gallery-overlay">
                    <h3>Plated Dinner</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="snacks">
                <img src="images/gallery/snack2.jpg" alt="Ice Cream Station">
                <div class="gallery-overlay">
                    <h3>Ice Cream Cart</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="makeup">
                <img src="images/gallery/makeup2.jpg" alt="Bridal Makeup">
                <div class="gallery-overlay">
                    <h3>Natural Glam</h3>
                </div>
            </div>
            <div class="gallery-item animate__animated animate__fadeIn" data-category="decorations">
                <img src="images/gallery/deco3.jpg" alt="Wedding Decoration">
                <div class="gallery-overlay">
                    <h3>Modern Minimalist</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="video-section">
    <div class="container">
        <h2 class="section-title">Wedding Highlights</h2>
        <div class="video-container animate__animated animate__fadeIn">
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/example" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>