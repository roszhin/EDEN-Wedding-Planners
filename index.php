<?php
$pageTitle = "Home";
$activePage = "home";
include 'includes/header.php';
?>

<!-- Modern Hero Section with Background Image -->
<section class="hero" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('images/hero-bg.jpg');">
    <div class="container">
        <div class="hero-content animate__animated animate__fadeIn">
            <h1>Your Dream Wedding Starts Here</h1>
            <p class="hero-subtitle">We create magical moments that last a lifetime</p>
            <div class="hero-buttons">
                <a href="booking.php" class="btn-primary pulse">Plan Your Wedding</a>
                <a href="#services" class="btn-outline">Our Services</a>
            </div>
        </div>
    </div>
    <div class="scroll-down">
        <span></span>
    </div>
</section>

<!-- Intro Section with Modern Layout -->
<section class="intro">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-image animate__animated animate__fadeInLeft">
                <img src="images/intro-image.jpg" alt="Happy Couple">
            </div>
            <div class="intro-content animate__animated animate__fadeInRight">
                <span class="section-tag">ABOUT US</span>
                <h2>Welcome to EDED Wedding Planners</h2>
                <p>With years of experience in creating unforgettable weddings, we take pride in offering comprehensive services that cover every aspect of your special day. From stunning stage decorations to delicious catering, delightful snack stations, and professional bridal makeup, we've got you covered.</p>
                <div class="intro-stats">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Weddings Planned</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Client Satisfaction</span>
                    </div>
                </div>
                <a href="about.php" class="btn-secondary">Our Story <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section with Modern Cards -->
<section id="services" class="services">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">WHAT WE OFFER</span>
            <h2 class="section-title">Our Premium Services</h2>
            <p class="section-subtitle">Everything you need for your perfect wedding day</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card animate__animated animate__fadeInUp">
                <div class="service-icon">
                    <i class="fas fa-archway"></i>
                </div>
                <h3>Stage Decoration</h3>
                <p>Transform your venue with breathtaking stage designs tailored to your theme.</p>
                <a href="gallery.php?filter=decorations&page=1" class="service-link">View Gallery <i class="fas fa-long-arrow-alt-right"></i></a>
                <div class="service-overlay" style="background-image: url('images/service-decor.jpg');"></div>
            </div>
            
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="service-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3>Catering Services</h3>
                <p>Exquisite menus prepared by our professional chefs to delight your guests.</p>
                <a href="gallery.php?filter=kitchen&page=1" class="service-link">View Menus <i class="fas fa-long-arrow-alt-right"></i></a>
                <div class="service-overlay" style="background-image: url('images/service-catering.jpg');"></div>
            </div>
            
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="service-icon">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <h3>Snack Stations</h3>
                <p>Fun popcorn and ice cream stations to keep your guests entertained.</p>
                <a href="gallery.php?filter=snacks&page=1" class="service-link">View Options <i class="fas fa-long-arrow-alt-right"></i></a>
                <div class="service-overlay" style="background-image: url('images/service-snacks.jpg');"></div>
            </div>
            
            <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                <div class="service-icon">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <h3>Bridal Makeup</h3>
                <p>Professional makeup artists to make you look radiant on your special day.</p>
                <a href="gallery.php?filter=makeup&page=1" class="service-link">View Portfolio <i class="fas fa-long-arrow-alt-right"></i></a>
                <div class="service-overlay" style="background-image: url('images/service-makeup.jpg');"></div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section with Modern Slider -->
<section class="testimonials" style="background-image: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), url('images/testimonial-bg.jpg');">
    <div class="container">
        <div class="section-header light">
            <span class="section-tag">HAPPY COUPLES</span>
            <h2 class="section-title">What Couples Say</h2>
        </div>
        
        <div class="testimonial-slider">
            <div class="testimonial active">
                <div class="testimonial-content">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p>"EDED Wedding Planners made our day absolutely perfect! Their attention to detail and creative stage decoration was beyond our expectations."</p>
                    <div class="author">
                        <img src="images/testimonial-1.jpg" alt="Sarah & Michael">
                        <div class="author-info">
                            <span class="author-name">Sarah & Michael</span>
                            <span class="wedding-date">June 2023</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial">
                <div class="testimonial-content">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p>"The food was delicious, the decorations were stunning, and the team was so professional. We couldn't have asked for a better wedding planner!"</p>
                    <div class="author">
                        <img src="images/testimonial-2.jpg" alt="Priya & Raj">
                        <div class="author-info">
                            <span class="author-name">Priya & Raj</span>
                            <span class="wedding-date">March 2023</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial">
                <div class="testimonial-content">
                    <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                    <p>"From the first meeting to the wedding day, EDED took care of everything. Our guests are still talking about the amazing ice cream station!"</p>
                    <div class="author">
                        <img src="images/testimonial-3.jpg" alt="Emily & James">
                        <div class="author-info">
                            <span class="author-name">Emily & James</span>
                            <span class="wedding-date">September 2023</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section with Modern Design -->
<section class="cta">
    <div class="container">
        <div class="cta-box animate__animated animate__zoomIn">
            <div class="cta-content">
                <h2>Ready to Start Planning?</h2>
                <p>Contact us today for a free consultation and let's make your wedding dreams come true!</p>
            </div>
            <div class="cta-buttons">
                <a href="contact.php" class="btn-primary">Get in Touch</a>
                <a href="booking.php" class="btn-outline">Book Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Add this CSS to your style.css file -->
<style>
/* Modern Hero Section */
.hero {
    position: relative;
    height: 100vh;
    min-height: 600px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    color: white;
    text-align: center;
    overflow: hidden;
}

.hero .container {
    position: relative;
    z-index: 2;
}

.hero h1 {
    font-size: 3.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
}

.hero-subtitle {
    font-size: 1.5rem;
    margin-bottom: 2rem;
    font-weight: 300;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 2rem;
}

.btn-primary {
    background: #d4af37;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid #d4af37;
}

.btn-primary:hover {
    background: transparent;
    color: #d4af37;
}

.btn-primary.pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.7); }
    70% { box-shadow: 0 0 0 15px rgba(212, 175, 55, 0); }
    100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0); }
}

.btn-outline {
    background: transparent;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid white;
}

.btn-outline:hover {
    background: white;
    color: #333;
}

.scroll-down {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    color: white;
    cursor: pointer;
}

.scroll-down span {
    display: block;
    width: 20px;
    height: 20px;
    border-bottom: 2px solid white;
    border-right: 2px solid white;
    transform: rotate(45deg);
    margin: -10px;
    animation: animate 2s infinite;
}

.scroll-down span:nth-child(2) {
    animation-delay: -0.2s;
}

.scroll-down span:nth-child(3) {
    animation-delay: -0.4s;
}

@keyframes animate {
    0% {
        opacity: 0;
        transform: rotate(45deg) translate(-20px, -20px);
    }
    50% {
        opacity: 1;
    }
    100% {
        opacity: 0;
        transform: rotate(45deg) translate(20px, 20px);
    }
}

/* Intro Section */
.intro {
    padding: 100px 0;
    background: #f9f9f9;
}

.intro-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.intro-image {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 20px 30px rgba(0,0,0,0.1);
}

.intro-image img {
    width: 100%;
    height: auto;
    display: block;
}

.section-tag {
    display: inline-block;
    color: #d4af37;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 15px;
    text-transform: uppercase;
    font-size: 0.9rem;
}

.intro h2 {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    font-family: 'Playfair Display', serif;
}

.intro p {
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 2rem;
    color: #555;
}

.intro-stats {
    display: flex;
    gap: 30px;
    margin: 30px 0;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2.5rem;
    font-weight: 700;
    color: #d4af37;
    line-height: 1;
}

.stat-label {
    font-size: 0.9rem;
    color: #777;
}

.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #333;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: #d4af37;
    color: white;
}

/* Services Section */
.services {
    padding: 100px 0;
}

.section-header {
    text-align: center;
    margin-bottom: 50px;
}

.section-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #777;
    max-width: 700px;
    margin: 0 auto;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.service-card {
    position: relative;
    background: white;
    border-radius: 10px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    overflow: hidden;
    z-index: 1;
}

.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.service-icon {
    font-size: 2.5rem;
    color: #d4af37;
    margin-bottom: 20px;
}

.service-card h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
}

.service-card p {
    color: #666;
    margin-bottom: 20px;
    font-size: 0.95rem;
}

.service-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #d4af37;
    font-weight: 600;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.service-link:hover {
    gap: 10px;
}

.service-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: all 0.3s ease;
    z-index: -1;
}

.service-card:hover .service-overlay {
    opacity: 0.1;
}

/* Testimonials Section */
.testimonials {
    padding: 100px 0;
    background-size: cover;
    background-position: center;
    color: white;
    position: relative;
}

.section-header.light .section-tag {
    color: #d4af37;
}

.section-header.light .section-title,
.section-header.light .section-subtitle {
    color: white;
}

.testimonial-slider {
    max-width: 800px;
    margin: 0 auto;
}

.testimonial {
    text-align: center;
    padding: 0 20px;
    display: none;
}

.testimonial.active {
    display: block;
}

.testimonial-content {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 40px;
    border-radius: 10px;
    position: relative;
}

.quote-icon {
    font-size: 2rem;
    color: #d4af37;
    margin-bottom: 20px;
}

.testimonial p {
    font-size: 1.2rem;
    line-height: 1.8;
    font-style: italic;
    margin-bottom: 30px;
}

.author {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
}

.author img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #d4af37;
}

.author-info {
    text-align: left;
}

.author-name {
    display: block;
    font-weight: 600;
    font-size: 1.1rem;
}

.wedding-date {
    font-size: 0.9rem;
    opacity: 0.8;
}

/* CTA Section */
.cta {
    padding: 80px 0;
    background: #f9f9f9;
}

.cta-box {
    background: white;
    border-radius: 10px;
    padding: 60px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 30px;
}

.cta-content h2 {
    font-size: 2rem;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.cta-content p {
    font-size: 1.1rem;
    color: #555;
    max-width: 500px;
}

.cta-buttons {
    display: flex;
    gap: 15px;
}

/* Responsive Styles */
@media (max-width: 992px) {
    .intro-grid {
        grid-template-columns: 1fr;
    }
    
    .intro-image {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .hero h1 {
        font-size: 2.8rem;
    }
}

@media (max-width: 768px) {
    .hero h1 {
        font-size: 2.2rem;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
    }
    
    .hero-buttons, .cta-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-primary, .btn-outline, .btn-secondary {
        width: 100%;
        text-align: center;
    }
    
    .cta-box {
        padding: 40px;
        text-align: center;
        justify-content: center;
    }
    
    .cta-content {
        text-align: center;
    }
    
    .testimonial-content {
        padding: 30px 20px;
    }
}

@media (max-width: 576px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .intro-stats {
        flex-direction: column;
        gap: 20px;
    }
}
</style>

<!-- Add this JavaScript for testimonial slider -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const testimonials = document.querySelectorAll('.testimonial');
    let currentIndex = 0;
    
    function showTestimonial(index) {
        testimonials.forEach(testimonial => {
            testimonial.classList.remove('active');
        });
        testimonials[index].classList.add('active');
    }
    
    function nextTestimonial() {
        currentIndex = (currentIndex + 1) % testimonials.length;
        showTestimonial(currentIndex);
    }
    
    // Change testimonial every 5 seconds
    setInterval(nextTestimonial, 5000);
    
    // Initial display
    showTestimonial(0);
});
</script>

<?php include 'includes/footer.php'; ?>