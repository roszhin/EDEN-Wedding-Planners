<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDED Wedding Groups - <?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --header-height: 80px;
            --gold: #d4af37;
            --dark: #222;
            --transition: all 0.3s ease;
        }
        
        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: var(--header-height);
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }
        
        .header-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            height: 50px;
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 60px;
            width: auto;
            transition: var(--transition);
        }
        
        .logo span {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            margin-left: 10px;
            color: var(--dark);
            font-weight: 600;
        }
.logo a {
    display: flex;
    align-items: center;
    text-decoration: none;
}
        
        .nav {
            display: flex;
            align-items: center;
        }
        
        .nav-list {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .nav-item {
            margin-left: 25px;
            position: relative;
        }
        
        .nav-link {
            color: var(--dark);
            text-decoration: none;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            padding: 8px 0;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--gold);
        }
        
        .nav-link.active {
            color: var(--gold);
            font-weight: 600;
        }
        
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--gold);
        }
        
        .btn-book {
            background: var(--gold);
            color: white !important;
            padding: 10px 20px !important;
            border-radius: 4px;
            font-weight: 600 !important;
            transition: var(--transition);
        }
        
        .btn-book:hover {
            background: #c9a227;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .mobile-menu {
            display: none;
            cursor: pointer;
            font-size: 1.5rem;
            color: var(--dark);
        }
        
        /* Header Scroll Effect */
        .header.scrolled {
            height: 70px;
            background: rgba(255, 255, 255, 0.98);
        }
        
        .header.scrolled .logo img {
            height: 35px;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .nav {
                position: fixed;
                top: var(--header-height);
                left: -100%;
                width: 80%;
                height: calc(100vh - var(--header-height));
                background: white;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
                transition: var(--transition);
                z-index: 999;
                flex-direction: column;
                justify-content: flex-start;
                padding: 20px;
            }
            
            .nav.active {
                left: 0;
            }
            
            .nav-list {
                flex-direction: column;
                width: 100%;
            }
            
            .nav-item {
                margin: 15px 0;
                width: 100%;
            }
            
            .nav-link {
                padding: 10px 0;
                display: block;
            }
            
            .mobile-menu {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Add padding to main content to account for fixed header -->
    <main style="padding-top: var(--header-height);">
    
    <header class="header">
        <div class="header-container">
            <div class="logo animate__animated animate__fadeIn">
                <a href="index.php">
                    <img src="images/logo.png" alt="EDED Wedding Planners">
                    <span>EDED Wedding Groups</span>
                </a>
            </div>
            <nav class="nav">
                <ul class="nav-list">
                    <li class="nav-item"><a href="index.php" class="nav-link <?php echo $activePage == 'home' ? 'active' : ''; ?>">Home</a></li>
                    <li class="nav-item"><a href="about.php" class="nav-link <?php echo $activePage == 'about' ? 'active' : ''; ?>">About</a></li>
                    <li class="nav-item"><a href="services.php" class="nav-link <?php echo $activePage == 'services' ? 'active' : ''; ?>">Services</a></li>
                    <li class="nav-item"><a href="gallery.php" class="nav-link <?php echo $activePage == 'gallery' ? 'active' : ''; ?>">Gallery</a></li>
                    <li class="nav-item"><a href="contact.php" class="nav-link <?php echo $activePage == 'contact' ? 'active' : ''; ?>">Contact</a></li>
                    <li class="nav-item"><a href="booking.php" class="nav-link btn-book <?php echo $activePage == 'booking' ? 'active' : ''; ?>">Book Now</a></li>
                </ul>
            </nav>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile Menu Toggle
        const mobileMenu = document.querySelector('.mobile-menu');
        const nav = document.querySelector('.nav');
        
        mobileMenu.addEventListener('click', function() {
            nav.classList.toggle('active');
            this.querySelector('i').classList.toggle('fa-times');
            this.querySelector('i').classList.toggle('fa-bars');
        });
        
        // Header Scroll Effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        // Close mobile menu when clicking a link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                nav.classList.remove('active');
                document.querySelector('.mobile-menu i').classList.remove('fa-times');
                document.querySelector('.mobile-menu i').classList.add('fa-bars');
            });
        });
    });
    </script>