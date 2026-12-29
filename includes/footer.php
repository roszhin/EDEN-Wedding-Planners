<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Brand Info -->
            <div class="footer-brand">
                <h3 class="footer-logo">EDED Wedding Planners</h3>
                <p class="footer-tagline">Creating magical moments that last a lifetime</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/share/1CBMH3qGdj/" target="_blank" class="social-icon">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/eden_wedding_groups?igsh=MTlvbnV3aGlucnZ1Nw==" target="_blank" class="social-icon">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/919750372642" target="_blank" class="social-icon">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-links">
                <h4 class="footer-heading">Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-contact">
                <h4 class="footer-heading">Contact Us</h4>
                <address>
                    <p><i class="fas fa-map-marker-alt"></i> Choozhal junction, Kollemcode Rd</p>
                    <p><i class="fas fa-phone"></i> <a href="tel:+919750372642">+91 9750372642</a></p>
                    <p><i class="fas fa-envelope"></i> <a href="mailto:edenweddinggroups1@gmail.com">edenweddinggroups1@gmail.com</a></p>
                </address>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> EDED Wedding Planners. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<style>
/* Footer Styles */
.footer {
    background: #2a2a2a;
    color: #fff;
    padding: 40px 0 20px;
    font-family: 'Montserrat', sans-serif;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-brand {
    margin-bottom: 20px;
}

.footer-logo {
    color: #d4af37;
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 10px;
    font-family: 'Playfair Display', serif;
}

.footer-tagline {
    color: #bbb;
    line-height: 1.6;
    margin-bottom: 15px;
}

.social-links {
    display: flex;
    gap: 15px;
}

.social-icon {
    color: #fff;
    background: rgba(255,255,255,0.1);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.social-icon:hover {
    background: #d4af37;
    transform: translateY(-3px);
}

.footer-heading {
    color: #d4af37;
    font-size: 1.2rem;
    margin-bottom: 20px;
    font-weight: 600;
    position: relative;
    padding-bottom: 8px;
}

.footer-heading::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 2px;
    background: #d4af37;
}

.footer-links ul {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 10px;
}

.footer-links a {
    color: #bbb;
    text-decoration: none;
    transition: all 0.3s ease;
    display: block;
}

.footer-links a:hover {
    color: #d4af37;
    padding-left: 5px;
}

.footer-contact address {
    font-style: normal;
    color: #bbb;
}

.footer-contact p {
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.footer-contact a {
    color: #bbb;
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-contact a:hover {
    color: #d4af37;
}

.footer-contact i {
    color: #bbb;
    width: 20px;
    text-align: center;
}

.footer-bottom {
    text-align: center;
    padding-top: 30px;
    margin-top: 30px;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #999;
    font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .footer-brand, 
    .footer-links,
    .footer-contact {
        text-align: center;
    }
    
    .footer-heading::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    .social-links {
        justify-content: center;
    }
    
    .footer-links a:hover {
        padding-left: 0;
    }
}
</style>