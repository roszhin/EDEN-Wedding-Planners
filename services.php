<?php
$pageTitle = "Our Services";
$activePage = "services";
include 'includes/header.php';
?>

<style>
.page-header {
    background: url('images/pexels.webp') center/cover no-repeat;
    padding: 150px 0 100px;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.page-header::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 0;
}
.page-header .container {
    position: relative;
    z-index: 1;
}
.page-header h1 {
    font-size: 3rem;
    font-weight: 700;
    animation: fadeInDown 1s ease-in-out;
}
.page-header p {
    font-size: 1.2rem;
    animation: fadeInUp 1s ease-in-out;
}

.services-section .service-detail {
    display: flex;
    flex-wrap: wrap;
    margin-bottom: 60px;
    align-items: center;
    gap: 20px;
}
.services-section .service-detail.reverse {
    flex-direction: row-reverse;
}
.service-image img {
    width: 100%;
    max-width: 500px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}
.service-content h2 {
    font-size: 1.8rem;
    color: #222;
    margin-bottom: 15px;
}
.service-features {
    list-style: none;
    padding: 0;
    margin-top: 15px;
}
.service-features li {
    margin-bottom: 10px;
    font-size: 1rem;
    color: #444;
}
.service-features i {
    color: #d4af37;
    margin-right: 10px;
}

.package-section {
    background-color: #fdf9f3;
    padding: 60px 20px;
    text-align: center;
}
.package-section h2 {
    font-size: 2rem;
    color: #222;
    margin-bottom: 40px;
}
.package-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}
.package-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease;
}
.package-card:hover {
    transform: translateY(-5px);
}
.package-card h3 {
    font-size: 1.4rem;
    margin-bottom: 10px;
}
.package-card .price {
    font-size: 1.6rem;
    color: #d4af37;
    margin: 15px 0;
}
.package-features {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}
.package-features li {
    font-size: 0.95rem;
    margin-bottom: 8px;
    color: #555;
}
.popular-badge {
    background: #d4af37;
    color: white;
    font-size: 0.8rem;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
    margin-bottom: 10px;
}
.btn-primary, .btn-secondary {
    padding: 10px 20px;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    display: inline-block;
    transition: background 0.3s ease;
}
.btn-primary {
    background: #d4af37;
    color: white;
}
.btn-secondary {
    background: #333;
    color: white;
}
.btn-primary:hover {
    background: #b89c2b;
}
.btn-secondary:hover {
    background: #555;
}
.custom-package {
    margin-top: 40px;
}
.custom-package h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<section class="page-header">
    <div class="container">
        <h1>Our Services</h1>
        <p>Comprehensive wedding solutions tailored to your needs</p>
    </div>
</section>

<section class="services-section">
    <div class="container">
        <!-- Services (reused code structure) -->
        <!-- ... Keep your service-detail blocks here ... -->
    </div>
</section>

<section class="package-section">
    <div class="container">
        <h2 class="section-title">Wedding Packages</h2>
        <div class="package-grid">
            <!-- Package cards -->
            <!-- ... Keep your package-card blocks here ... -->
        </div>
        <div class="custom-package animate__animated animate__fadeIn">
            <h3>Customize Your Package</h3>
            <p>Don't see exactly what you're looking for? We're happy to create a custom package tailored to your specific needs and budget.</p>
            <a href="contact.php" class="btn-primary">Request Custom Package</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
