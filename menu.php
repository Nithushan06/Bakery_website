<?php
require_once 'config.php';

$database = new Database();
$db = $database->getConnection();

// Products-ஐ database-லிருந்து fetch பண்ணுவது
try {
    $query = "SELECT * FROM products WHERE is_available = 1 ORDER BY category, name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Products-ஐ category வாரியாக group பண்ணுவது
    $categorized_products = [];
    foreach ($products as $product) {
        $categorized_products[$product['category']][] = $product;
    }
    
} catch (PDOException $e) {
    $products = [];
    $categorized_products = [];
    error_log("Menu Error: " . $e->getMessage());
}

$categories = ['Breads', 'Cakes', 'Pastries', 'Cookies', 'Desserts', 'Seasonal'];

// Order details data (உங்கள் order data-வை இங்கே பெறவும்)
$order_items = [
    ['name' => 'Curry Bun', 'quantity' => 1, 'unit_price' => 1000]
];

// Total amount கணக்கிடுதல்
$total_amount = 0;
foreach ($order_items as $item) {
    $total_amount += $item['quantity'] * $item['unit_price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu — Baker Best</title>
    <meta name="description" content="Browse the Baker Best menu — breads, pastries, cakes and beverages.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Reenie+Beanie&family=Dancing+Script:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <!-- Loading Animation -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loader">
            <div class="loader-bread"></div>
            <div class="loader-crumb"></div>
        </div>
    </div>

    <!-- Enhanced Animated Dots Background -->
    <div class="dots-background">
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
        <div class="dot"></div>
    </div>
    
    <!-- Smoke Effect -->
    <div class="smoke" id="smokeContainer"></div>
    
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header" role="banner">
        <div class="container header-inner">
            <div class="logo-container">
                <img src="images/logo.jpg" alt="Baker Best Logo" class="logo-image">
                <a class="logo" href="index.html">Baker Best Bakery</a>
            </div>
           
            <button id="navToggle" aria-expanded="false" aria-controls="mainNav" class="nav-toggle" aria-label="Toggle navigation menu">
                <i class="fas fa-bars"></i>
            </button>
            <nav id="mainNav" class="main-nav" role="navigation" aria-label="Main navigation">
                <ul>
                    <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="about.html"><i class="fas fa-history"></i> About</a></li>
                    <li><a href="menu.php" class="active"><i class="fas fa-utensils"></i> Menu</a></li>
                    <li><a href="gallery.html"><i class="fas fa-images"></i> Gallery</a></li>
                    <li><a href="order.php"><i class="fas fa-shopping-cart"></i> Order Online</a></li>
                    <li><a href="contact.html"><i class="fas fa-phone"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main" class="container">
        <h1 class="handwritten">Our Menu</h1>
        <p class="lead">Freshly baked each morning using family recipes and locally-sourced ingredients.</p>

        <!-- Category Filter Buttons -->
        <div class="category-filters">
            
            <button class="category-btn" data-category="Breads">
                <i class="fas fa-bread-slice"></i> Breads
            </button>
            <button class="category-btn" data-category="Cakes">
                <i class="fas fa-birthday-cake"></i> Cakes
            </button>
            <button class="category-btn" data-category="Pastries">
                <i class="fas fa-cookie-bite"></i> Pastries
            </button>
           
        </div>

        <?php if (empty($products)): ?>
            <!-- No Products Available Message -->
            <div class="menu-empty">
                <h3><i class="fas fa-shopping-basket"></i> Menu Coming Soon!</h3>
                <p>We're currently preparing our delicious baked goods for you. Our menu will be available shortly.</p>
                <p style="margin-top: 15px; font-size: 0.9rem; color: #AAAAAA;">
                    In the meantime, feel free to <a href="contact.html" style="color: #D4AF37; text-decoration: none;"><i class="fas fa-phone"></i> contact us</a> for special orders!
                </p>
            </div>
        <?php else: ?>
            <!-- Dynamic Menu Sections -->
            <?php foreach ($categories as $category): ?>
                <?php if (isset($categorized_products[$category]) && !empty($categorized_products[$category])): ?>
                    <section class="menu-section category-section" id="category-<?php echo strtolower($category); ?>" 
                             aria-labelledby="<?php echo strtolower($category); ?>"
                             data-category="<?php echo $category; ?>">
                        <h2 id="<?php echo strtolower($category); ?>">
                            <?php 
                            // Add icons based on category
                            $icon = '';
                            switch($category) {
                                case 'Breads': $icon = 'fas fa-bread-slice'; break;
                                case 'Cakes': $icon = 'fas fa-birthday-cake'; break;
                                case 'Pastries': $icon = 'fas fa-cookie-bite'; break;
                                case 'Cookies': $icon = 'fas fa-cookie'; break;
                                case 'Desserts': $icon = 'fas fa-ice-cream'; break;
                                case 'Seasonal': $icon = 'fas fa-leaf'; break;
                                default: $icon = 'fas fa-utensils';
                            }
                            ?>
                            <i class="<?php echo $icon; ?>"></i> <?php echo $category; ?>
                            <span class="category-badge"><?php echo count($categorized_products[$category]); ?> items</span>
                        </h2>
                        <div class="menu-grid">
                            <?php foreach ($categorized_products[$category] as $product): ?>
                                <div class="menu-item">
                                    <?php if ($product['is_available'] == 0): ?>
                                        <div class="seasonal-badge">Sold Out</div>
                                    <?php elseif ($category == 'Seasonal'): ?>
                                        <div class="seasonal-badge">Seasonal</div>
                                    <?php endif; ?>
                                    
                                    <img src="<?php echo !empty($product['image_path']) ? '../' . $product['image_path'] : 'assets/placeholder-product.jpg'; ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                         class="menu-item-img product-image"
                                         onerror="this.src='assets/placeholder-product.jpg'"
                                         loading="lazy">
                                    <div class="menu-item-content">
                                        <h3>
                                            <?php 
                                            // Add icon based on product type
                                            $product_icon = '';
                                            if (stripos($product['name'], 'bread') !== false || stripos($product['name'], 'loaf') !== false) {
                                                $product_icon = 'fas fa-bread-slice';
                                            } elseif (stripos($product['name'], 'cake') !== false) {
                                                $product_icon = 'fas fa-birthday-cake';
                                            } elseif (stripos($product['name'], 'cookie') !== false) {
                                                $product_icon = 'fas fa-cookie';
                                            } elseif (stripos($product['name'], 'croissant') !== false || stripos($product['name'], 'pastry') !== false) {
                                                $product_icon = 'fas fa-cookie-bite';
                                            } elseif (stripos($product['name'], 'dessert') !== false || stripos($product['name'], 'pudding') !== false) {
                                                $product_icon = 'fas fa-ice-cream';
                                            } else {
                                                $product_icon = 'fas fa-utensils';
                                            }
                                            ?>
                                            <i class="<?php echo $product_icon; ?>"></i> <?php echo htmlspecialchars($product['name']); ?>
                                        </h3>
                                        <p><?php echo htmlspecialchars($product['description']); ?></p>
                                        <p class="price">
                                            <i class="fas fa-tag"></i> LKR <?php echo number_format($product['price'], 2); ?>
                                        </p>
                                        <?php if ($product['is_available'] == 0): ?>
                                            <p style="color: #FF6B6B; font-style: italic; margin-top: 10px;">
                                                <i class="fas fa-clock"></i> Temporarily unavailable
                                            </p>
                                        <?php elseif ($category == 'Seasonal'): ?>
                                            <p style="color: #4CAF50; font-style: italic; margin-top: 10px;">
                                                <i class="fas fa-leaf"></i> Limited seasonal item
                                            </p>
                                        <?php else: ?>
                                            <p style="color: #4CAF50; font-style: italic; margin-top: 10px;">
                                                <i class="fas fa-check-circle"></i> Available for order
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            <?php endforeach; ?>
            
            <!-- All Products Summary -->
            <div style="text-align: center; margin-top: 40px; padding: 25px; background: linear-gradient(135deg, #1A1A1A, #252525); border-radius: 15px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2); border: 1px solid #333333;">
                <p style="margin: 0; color: #D4AF37; font-size: 1.1rem; font-weight: 600;">
                    <i class="fas fa-chart-pie"></i> Total: <?php echo count($products); ?> delicious products available 
                    across <?php echo count(array_filter($categories, function($cat) use ($categorized_products) { return isset($categorized_products[$cat]); })); ?> categories
                </p>
                <p style="margin: 10px 0 0; color: #AAAAAA; font-size: 0.9rem;">
                    <i class="fas fa-info-circle"></i> Click on any product for more details or visit our Order page to purchase
                </p>
            </div>
        <?php endif; ?>

     <!-- உங்கள் menu.php-ல் இந்த section-ஐ கண்டுபிடித்து replace பண்ணவும் -->

<div class="order-message">
    <p><i class="fas fa-shopping-cart"></i> To order, visit our Online Ordering page or contact us directly.</p>
    <div class="order-links">
        <a href="order.php" class="order-link" style="
            background: linear-gradient(135deg, #D4AF37, #B8860B);
            color: #121212 !important;
            border: 2px solid #D4AF37 !important;
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            min-width: 180px;
        ">
            <i class="fas fa-laptop"></i> Online Ordering
        </a>
        <a href="contact.html" class="order-link" style="
            background: linear-gradient(135deg, #D4AF37, #B8860B);
            color: #121212 !important;
            border: 2px solid #D4AF37 !important;
            padding: 12px 30px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            min-width: 180px;
        ">
            <i class="fas fa-phone"></i> Contact Us
        </a>
    </div>
</div>
    </main>

   <footer class="site-footer" role="contentinfo">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Baker Best</h3>
                    <p>Freshly baked happiness every day since 2004</p>
                    
                    <!-- Social Media Icons -->
                    <div class="social-media-panel">
                        <h4>Follow Our Journey</h4>
                        <div class="social-icons">
                            <a href="https://www.facebook.com" class="social-icon" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com" class="social-icon" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.twitter.com" class="social-icon" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.youtube.com" class="social-icon" aria-label="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="https://www.pinterest.com" class="social-icon" aria-label="Pinterest">
                                <i class="fab fa-pinterest-p"></i>
                            </a>
                            <a href="https://www.tiktok.com" class="social-icon" aria-label="TikTok">
                                <i class="fab fa-tiktok"></i>
                            </a>
                            <a href="https://www.linkedin.com" class="social-icon" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://www.whatsapp.com" class="social-icon" aria-label="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="about.html"><i class="fas fa-history"></i> About Us</a></li>
                        <li><a href="menu.php"><i class="fas fa-utensils"></i> Menu</a></li>
                        <li><a href="gallery.html"><i class="fas fa-images"></i> Gallery</a></li>
                        <li><a href="order.php"><i class="fas fa-shopping-cart"></i> Order Online</a></li>
                        <li><a href="contact.html"><i class="fas fa-phone"></i> Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> Kopay Junction, Jaffna, Sri Lanka.</p>
                        <p><i class="fas fa-phone"></i> +94 70 486 3454</p>
                        <p><i class="fas fa-phone"></i> 021 223 1146</p>
                        <p><i class="fas fa-globe"></i> www.bakerbest.lk</p>
                        <p><i class="fas fa-envelope"></i> info@bakerbest.lk</p>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Opening Hours</h3>
                    <ul>
                        <li><i class="fas fa-clock"></i> Monday - Friday: 7am - 8pm</li>
                        <li><i class="fas fa-clock"></i> Saturday: 7am - 9pm</li>
                        <li><i class="fas fa-clock"></i> Sunday: 7am - 8pm</li>
                        <li><i class="fas fa-clock"></i> Holidays: 8am - 7pm</li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Awards & Recognition</h3>
                    <ul>
                        <li><i class="fas fa-trophy"></i> Best Bakery 2023 - Jaffna</li>
                        <li><i class="fas fa-shield-alt"></i> Food Safety Certified</li>
                        <li><i class="fas fa-star"></i> 5-Star Hygiene Rating</li>
                        <li><i class="fas fa-award"></i> Customer Choice Award 2024</li>
                        <li><i class="fas fa-medal"></i> Sustainable Business Award</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2004-2025 Baker Best Artisan Bakery. All rights reserved. | Crafted with <i class="fas fa-heart"></i> in Jaffna</p>
                <p style="margin-top: 10px; font-size: 0.9rem; color: #AAAAAA;">
                    <a href="#" style="color: #AAAAAA; text-decoration: none;"><i class="fas fa-lock"></i> Privacy Policy</a> | 
                    <a href="#" style="color: #AAAAAA; text-decoration: none;"><i class="fas fa-file-contract"></i> Terms of Service</a> | 
                    <a href="#" style="color: #AAAAAA; text-decoration: none;"><i class="fas fa-sitemap"></i> Sitemap</a> |
                    <a href="#" style="color: #AAAAAA; text-decoration: none;"><i class="fas fa-cookie-bite"></i> Cookie Policy</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <script src="assets/js/script.js"></script>
    <script>
        // Enhanced Loading Animation
        window.addEventListener('load', function() {
            setTimeout(function() {
                const loadingOverlay = document.getElementById('loadingOverlay');
                loadingOverlay.style.opacity = '0';
                setTimeout(function() {
                    loadingOverlay.style.display = 'none';
                    // Initialize animations after loading
                    initMenuAnimations();
                }, 500);
            }, 1200);
        });

        // Back to Top Button
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.style.display = 'flex';
            } else {
                backToTopButton.style.display = 'none';
            }
        });
        
        backToTopButton.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Category Filter Functionality
        document.querySelectorAll('.category-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.category-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Add active class to clicked button
                this.classList.add('active');
                
                const category = this.dataset.category;
                
                if (category === 'all') {
                    // Show all sections
                    document.querySelectorAll('.menu-section').forEach(section => {
                        section.style.display = 'block';
                        section.style.opacity = '1';
                    });
                } else {
                    // Hide all sections, then show only selected category
                    document.querySelectorAll('.menu-section').forEach(section => {
                        if (section.dataset.category === category) {
                            section.style.display = 'block';
                            setTimeout(() => {
                                section.style.opacity = '1';
                            }, 10);
                        } else {
                            section.style.opacity = '0';
                            setTimeout(() => {
                                section.style.display = 'none';
                            }, 300);
                        }
                    });
                }
                
                // Scroll to first visible section
                setTimeout(() => {
                    const firstVisible = document.querySelector('.menu-section[style*="display: block"]');
                    if (firstVisible && category !== 'all') {
                        firstVisible.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 350);
            });
        });

        // Product Hover Effects
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
            
            // Click to show details (could be expanded)
            item.addEventListener('click', function() {
                const productName = this.querySelector('h3').textContent;
                console.log('Selected product:', productName);
                // You could add modal popup or redirect to order page here
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Mobile menu toggle
        document.getElementById('navToggle').addEventListener('click', function() {
            const nav = document.getElementById('mainNav');
            nav.classList.toggle('active');
            this.setAttribute('aria-expanded', nav.classList.contains('active'));
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const nav = document.getElementById('mainNav');
            const toggle = document.getElementById('navToggle');
            
            if (!nav.contains(e.target) && !toggle.contains(e.target) && nav.classList.contains('active')) {
                nav.classList.remove('active');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Initialize menu animations
        function initMenuAnimations() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-in');
                    }
                });
            }, { threshold: 0.1 });

            // Observe menu items
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => observer.observe(item));
        }

        // Create smoke particles
        function createSmokeParticles() {
            const smokeContainer = document.getElementById('smokeContainer');
            if (!smokeContainer) return;
            
            // Clear existing particles
            smokeContainer.innerHTML = '';
            
            // Create smoke particles
            for (let i = 0; i < 15; i++) {
                const particle = document.createElement('div');
                particle.className = 'smoke-particle';
                
                // Random properties
                const size = Math.random() * 80 + 40;
                const left = Math.random() * 100;
                const delay = Math.random() * 10;
                const duration = Math.random() * 8 + 12;
                
                particle.style.cssText = `
                    width: ${size}px;
                    height: ${size}px;
                    left: ${left}%;
                    animation-delay: ${delay}s;
                    animation-duration: ${duration}s;
                `;
                
                smokeContainer.appendChild(particle);
            }
        }

        // Initialize smoke particles
        createSmokeParticles();
        setInterval(createSmokeParticles, 20000);

        // Add current year to footer
        document.addEventListener('DOMContentLoaded', function() {
            const yearSpan = document.querySelector('.footer-bottom p');
            if (yearSpan) {
                yearSpan.innerHTML = yearSpan.innerHTML.replace('2025', new Date().getFullYear());
            }
            
            // Add animation to menu items on load
            setTimeout(() => {
                document.querySelectorAll('.menu-item').forEach((item, index) => {
                    item.style.animationDelay = `${index * 0.1}s`;
                });
            }, 500);
        });

        // Keyboard navigation for category filters
        document.addEventListener('keydown', function(e) {
            const categoryBtns = document.querySelectorAll('.category-btn');
            const activeBtn = document.querySelector('.category-btn.active');
            let index = Array.from(categoryBtns).indexOf(activeBtn);
            
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                e.preventDefault();
                index = (index + 1) % categoryBtns.length;
                categoryBtns[index].click();
                categoryBtns[index].focus();
            } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                e.preventDefault();
                index = (index - 1 + categoryBtns.length) % categoryBtns.length;
                categoryBtns[index].click();
                categoryBtns[index].focus();
            }
        });
    </script>
</body>
</html>