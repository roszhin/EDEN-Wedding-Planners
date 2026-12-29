<?php
$pageTitle = "Gallery";
$activePage = "gallery";
include 'includes/header.php';

// Configuration
$imagesPerPage = 12; // Number of images to show per page
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$activeFilter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Image directory structure
$categories = [
    'decorations' => 'Stage Decorations',
    'catering' => 'Catering Services',
    'kitchen' => 'Food Varieties',
    'snacks' => 'Snack Stations',
    'makeup' => 'Bridal Makeup'
];

// Get all images from the specified category
function getGalleryImages($category = 'all') {
    global $categories;
    $images = [];
    
    if ($category == 'all') {
        foreach ($categories as $cat => $name) {
            $catImages = glob("images/gallery/{$cat}/*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
            foreach ($catImages as $img) {
                $images[] = [
                    'path' => $img,
                    'category' => $cat,
                    'name' => $categories[$cat] // Show category name instead of filename
                ];
            }
        }
    } elseif (isset($categories[$category])) {
        $catImages = glob("images/gallery/{$category}/*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
        foreach ($catImages as $img) {
            $images[] = [
                'path' => $img,
                'category' => $category,
                'name' => $categories[$category] // Show category name instead of filename
            ];
        }
    }
    
    return $images;
}

// Get filtered images
$allImages = getGalleryImages($activeFilter);
$totalImages = count($allImages);
$totalPages = ceil($totalImages / $imagesPerPage);
$currentImages = array_slice($allImages, ($currentPage - 1) * $imagesPerPage, $imagesPerPage);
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
            <button class="filter-btn <?= $activeFilter == 'all' ? 'active' : '' ?>" 
                    data-filter="all" onclick="filterGallery('all')">All</button>
            
            <?php foreach ($categories as $cat => $name): ?>
                <button class="filter-btn <?= $activeFilter == $cat ? 'active' : '' ?>" 
                        data-filter="<?= $cat ?>" onclick="filterGallery('<?= $cat ?>')">
                    <?= $name ?>
                </button>
            <?php endforeach; ?>
        </div>
        
        <?php if ($totalImages > 0): ?>
            <div class="gallery-grid">
                <?php foreach ($currentImages as $image): ?>
                    <div class="gallery-item animate__animated animate__fadeIn" 
                         data-category="<?= $image['category'] ?>">
                        <img src="<?= $image['path'] ?>" alt="<?= $image['name'] ?>">
                        <div class="gallery-overlay">
                            <p><?= $image['name'] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPage > 1): ?>
                        <a href="?filter=<?= $activeFilter ?>&page=<?= $currentPage - 1 ?>" class="page-link">Previous</a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?filter=<?= $activeFilter ?>&page=<?= $i ?>" 
                           class="page-link <?= $i == $currentPage ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?filter=<?= $activeFilter ?>&page=<?= $currentPage + 1 ?>" class="page-link">Next</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <div class="no-images">
                <p>No images found in this category.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Video Section with Autoplay -->
<section class="video-section">
    <div class="container">
        <h2 class="section-title">Wedding Highlights</h2>
        <div class="video-container animate__animated animate__fadeIn">
            <div class="video-wrapper">
                <video id="weddingVideo" width="100%" controls muted playsinline>
                    <source src="images/gallery/video/eden.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <span class="close-lightbox">&times;</span>
    <img class="lightbox-content" id="lightbox-image">
    <div class="lightbox-caption"></div>
</div>

<script>
// Gallery filtering
function filterGallery(category) {
    window.location.href = `?filter=${category}&page=1`;
}

// Lightbox functionality
document.addEventListener('DOMContentLoaded', function() {
    // Get all gallery items
    const galleryItems = document.querySelectorAll('.gallery-item');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-image');
    const lightboxCaption = document.querySelector('.lightbox-caption');
    const closeBtn = document.querySelector('.close-lightbox');
    
    // Add click event to each gallery item
    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const imgSrc = this.querySelector('img').src;
            const imgAlt = this.querySelector('img').alt;
            
            lightboxImg.src = imgSrc;
            lightboxCaption.textContent = imgAlt;
            lightbox.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
    });
    
    // Close lightbox
    closeBtn.addEventListener('click', function() {
        lightbox.style.display = 'none';
        document.body.style.overflow = 'auto';
    });
    
    // Close when clicking outside the image
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            lightbox.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    });
    
    // Video autoplay on scroll
    const video = document.getElementById('weddingVideo');
    let isVideoPlaying = false;
    
    function handleScroll() {
        const videoRect = video.getBoundingClientRect();
        const isVisible = (
            videoRect.top >= 0 &&
            videoRect.left >= 0 &&
            videoRect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            videoRect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
        
        if (isVisible && !isVideoPlaying) {
            video.play();
            isVideoPlaying = true;
        } else if (!isVisible && isVideoPlaying) {
            video.pause();
            isVideoPlaying = false;
        }
    }
    
    // Throttle scroll events for better performance
    let isScrolling;
    window.addEventListener('scroll', function() {
        window.clearTimeout(isScrolling);
        isScrolling = setTimeout(function() {
            handleScroll();
        }, 100);
    }, false);
    
    // Initial check
    handleScroll();
});
</script>

<style>
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
    margin: 30px 0;
}

.gallery-item {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    aspect-ratio: 4/3;
    cursor: pointer;
}

.gallery-item:hover {
    transform: translateY(-5px);
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
    text-align: center;
    padding: 15px;
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay p {
    font-size: 1.1rem;
    font-weight: 500;
}

/* Lightbox styles */
.lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.lightbox-content {
    max-width: 90%;
    max-height: 80vh;
    object-fit: contain;
}

.close-lightbox {
    position: absolute;
    top: 20px;
    right: 30px;
    color: white;
    font-size: 40px;
    cursor: pointer;
}

.lightbox-caption {
    color: white;
    margin-top: 20px;
    font-size: 1.2rem;
    text-align: center;
    max-width: 80%;
}

/* Video section */
.video-section {
    margin: 60px 0;
}

.video-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 0 15px;
}

.video-wrapper {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.video-wrapper video {
    width: 100%;
    display: block;
    background: #000;
}

.section-title {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
    font-size: 2rem;
}

/* Rest of your existing styles... */
.filter-btn {
    padding: 8px 20px;
    margin: 0 5px;
    background: none;
    border: 2px solid #d4af37;
    color: #d4af37;
    border-radius: 30px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-btn.active, .filter-btn:hover {
    background: #d4af37;
    color: white;
}

.pagination {
    display: flex;
    justify-content: center;
    margin-top: 40px;
    gap: 5px;
}

.page-link {
    padding: 8px 15px;
    border: 1px solid #ddd;
    color: #333;
    text-decoration: none;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.page-link.active, .page-link:hover {
    background: #d4af37;
    color: white;
    border-color: #d4af37;
}

.no-images {
    text-align: center;
    padding: 50px 0;
    font-size: 1.2rem;
    color: #666;
}

@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .filter-btn {
        padding: 6px 12px;
        font-size: 0.9rem;
        margin: 0 3px 5px;
    }
    
    .lightbox-content {
        max-width: 95%;
    }
    
    .close-lightbox {
        font-size: 30px;
        top: 15px;
        right: 20px;
    }
    
    .video-container {
        max-width: 100%;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>