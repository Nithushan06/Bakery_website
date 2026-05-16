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
    
} catch (PDOException $e) {
    $products = [];
    error_log("Order Page Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Online — Baker Best</title>
    <meta name="description" content="Place your order online with Baker Best Bakery. Fresh breads, pastries, cakes for pickup. Easy ordering system with instant confirmation.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Reenie+Beanie&family=Dancing+Script:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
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
                <img src="images/logo.jpg" alt="Baker Best Logo - Premium Bakery in Jaffna" class="logo-image">
                <a class="logo" href="index.html">Baker Best Bakery</a>
            </div>
           
            <button id="navToggle" aria-expanded="false" aria-controls="mainNav" class="nav-toggle" aria-label="Toggle navigation menu">
                <i class="fas fa-bars"></i>
            </button>
            <nav id="mainNav" class="main-nav" role="navigation" aria-label="Main navigation">
                <ul>
                    <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="about.html"><i class="fas fa-history"></i> About</a></li>
                    <li><a href="menu.php"><i class="fas fa-utensils"></i> Menu</a></li>
                    <li><a href="gallery.html"><i class="fas fa-images"></i> Gallery</a></li>
                    <li><a href="order.php" class="active"><i class="fas fa-shopping-cart"></i> Order Online</a></li>
                    <li><a href="contact.html"><i class="fas fa-phone"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main">
        <!-- Order Hero Section -->
        <section class="order-hero" aria-labelledby="order-hero-title">
            <div class="container">
                <h1 id="order-hero-title" class="handwritten">Order Fresh Bakery Online</h1>
                <p class="lead">Browse our selection of artisan breads, celebration cakes, and French pastries. Add items to your cart, choose pickup time, and we'll have everything ready for you!</p>
                <div style="margin-top: 30px; color: #E8DBC9; font-size: 1.1rem;">
                    <i class="fas fa-clock"></i> Same-day pickup available | 
                    <i class="fas fa-star"></i> Freshly baked to order | 
                    <i class="fas fa-truck"></i> Pickup only (no delivery)
                </div>
            </div>
        </section>

        <!-- Centered Form Container -->
        <div class="form-container">
            <div class="form-page" id="formPage">
                <h1 class="handwritten">Place Your Order</h1>
                <p class="lead">Fill in your details and select items below. We'll confirm your order via email.</p>

                <form id="orderForm">
                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-user-circle"></i> Personal Information</h3>
                        <div class="form-grid-centered">
                            <div class="form-group">
                                <label for="name"><i class="fas fa-user"></i> Full Name *</label>
                                <input id="name" name="name" type="text" required placeholder="Enter your full name">
                                <div class="form-help">
                                    <i class="fas fa-info-circle"></i> As per your identification
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                                <input id="email" name="email" type="email" required placeholder="your.email@example.com">
                                <div class="form-help">
                                    <i class="fas fa-info-circle"></i> Order confirmation will be sent here
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="phone"><i class="fas fa-phone"></i> Phone Number *</label>
                                <input id="phone" name="phone" type="tel" required placeholder="+94 70 123 4567">
                                <div class="form-help">
                                    <i class="fas fa-info-circle"></i> We'll contact you if needed
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pickup Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-calendar-alt"></i> Pickup Details</h3>
                        <div class="form-grid-centered">
                            <div class="form-group">
                                <label for="pickup_date"><i class="fas fa-calendar-day"></i> Pickup Date *</label>
                                <input id="pickup_date" name="pickup_date" type="date" required>
                                <div class="form-help">
                                    <i class="fas fa-info-circle"></i> Orders must be placed at least 3 hours in advance
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="pickup_time"><i class="fas fa-clock"></i> Pickup Time *</label>
                                <input id="pickup_time" name="pickup_time" type="time" min="07:00" max="20:00" required>
                                <div class="form-help">
                                    <i class="fas fa-store"></i> Bakery hours: 7:00 AM - 8:00 PM
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Products Selection Section -->
                    <?php if (!empty($products)): ?>
                    <div class="products-selection">
                        <h3><i class="fas fa-shopping-basket"></i> Select Products from Our Menu</h3>
                        <p style="color: #AAAAAA; margin-bottom: 20px; text-align: center;">Choose from our freshly baked products below:</p>
                        
                        <!-- Category Filter Buttons -->
                        <div class="category-filters">
                            <button type="button" class="category-btn active" data-category="Breads">
                                <i class="fas fa-bread-slice"></i> Breads
                            </button>
                            <button type="button" class="category-btn" data-category="Cakes">
                                <i class="fas fa-birthday-cake"></i> Cakes
                            </button>
                            <button type="button" class="category-btn" data-category="Pastries">
                                <i class="fas fa-cookie-bite"></i> Pastries
                            </button>
                        </div>
                        
                        <!-- Search Bar -->
                        <div class="search-container">
                            <input type="text" id="productSearch" placeholder="Search products by name..." class="search-input" autocomplete="off">
                        </div>
                        
                        <!-- Products Container -->
                        <div class="products-container">
                            <div id="productsList">
                                <?php foreach ($products as $product): 
                                    $icon = '';
                                    if ($product['category'] === 'Breads') $icon = 'fas fa-bread-slice';
                                    elseif ($product['category'] === 'Cakes') $icon = 'fas fa-birthday-cake';
                                    else $icon = 'fas fa-cookie-bite';
                                ?>
                                <div class="product-item" data-name="<?php echo htmlspecialchars(strtolower($product['name'])); ?>" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                                    <div class="product-info">
                                        <span class="product-name">
                                            <i class="<?php echo $icon; ?>" style="color: #D4AF37; margin-right: 8px;"></i>
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </span>
                                        <span class="product-price">LKR <?php echo number_format($product['price'], 2); ?></span>
                                    </div>
                                    <div class="product-actions">
                                        <input type="number" class="product-quantity" id="qty_<?php echo $product['id']; ?>" 
                                               value="1" min="1" max="25">
                                        <button type="button" class="add-to-order" onclick="addToOrder(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>)">
                                            <i class="fas fa-plus-circle"></i> Add
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary Section -->
                    <div class="order-summary" id="orderSummary">
                        <h4><i class="fas fa-receipt"></i> Order Summary</h4>
                        
                        <div class="order-summary-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="orderSummaryBody">
                                    <!-- Products dynamically added here -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="summary-total">
                            <span><i class="fas fa-shopping-cart"></i> Total Amount:</span>
                            <span>LKR <span id="displayTotal">0.00</span></span>
                        </div>
                    </div>

                    <?php else: ?>
                    <div class="products-selection">
                        <h3><i class="fas fa-exclamation-triangle"></i> Currently Unavailable</h3>
                        <p style="color: #FF6B6B; margin-bottom: 20px; text-align: center;">We're currently updating our menu. Please check back soon!</p>
                        <div style="text-align: center;">
                            <a href="menu.php" class="btn-primary" style="text-decoration: none; display: inline-block; padding: 12px 30px;">
                                <i class="fas fa-book-open"></i> View Menu
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Hidden Fields -->
                    <textarea id="order_details" name="order_details" style="display: none;"></textarea>
                    <input type="hidden" id="quantity" name="quantity" value="0">
                    <input type="hidden" id="total_amount" name="total_amount" value="0">
                </form>

                <!-- Order Actions -->
                <div class="form-actions">
                    <button type="submit" form="orderForm" class="btn-primary" id="submitBtn">
                        <i class="fas fa-shopping-cart"></i> Place Order
                    </button>
                    <div id="orderResult" role="status" aria-live="polite" style="margin-top: 20px;"></div>
                    <p style="color: #AAAAAA; margin-top: 15px; font-size: 0.9rem;">
                        <i class="fas fa-lock"></i> Your information is secure. We don't store payment details.
                    </p>
                </div>
            </div>

            <!-- Success Page -->
            <div class="success-page" id="successPage">
                <div class="success-message-container">
                    <div class="success-content" id="successContent">
                        <!-- Success content will be inserted here by JavaScript -->
                    </div>
                </div>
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
        // Order Management
        let selectedItems = [];
        let orderTotal = 0;
        let totalQuantity = 0;

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set minimum date to today and default to tomorrow
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            
            const pickupDate = document.getElementById('pickup_date');
            if (pickupDate) {
                pickupDate.min = today.toISOString().split('T')[0];
                pickupDate.value = tomorrow.toISOString().split('T')[0];
                
                // Add click event to open calendar
                pickupDate.addEventListener('focus', function() {
                    this.showPicker ? this.showPicker() : this.type = 'date';
                });
            }
            
            // Set default pickup time to next available slot
            const pickupTime = document.getElementById('pickup_time');
            if (pickupTime) {
                const currentHour = today.getHours();
                const nextHour = currentHour >= 19 ? 7 : currentHour + 1;
                pickupTime.value = `${nextHour.toString().padStart(2, '0')}:00`;
                
                // Add click event to open time picker
                pickupTime.addEventListener('focus', function() {
                    this.showPicker ? this.showPicker() : this.type = 'time';
                });
            }

            // Initialize category filters
            initCategoryFilters();
            
            // Initialize search functionality
            initSearch();
            
            // Initialize counters animation
            initCounters();
        });

        // Category Filter Functionality
        function initCategoryFilters() {
            const categoryButtons = document.querySelectorAll('.category-btn');
            const productItems = document.querySelectorAll('.product-item');
            
            categoryButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const selectedCategory = this.dataset.category;
                    
                    // Update button states
                    categoryButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Filter products
                    productItems.forEach(item => {
                        if (item.dataset.category === selectedCategory) {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                    
                    // Clear search
                    const searchInput = document.getElementById('productSearch');
                    if (searchInput) {
                        searchInput.value = '';
                    }
                });
            });
        }

        // Search Functionality
        function initSearch() {
            const searchInput = document.getElementById('productSearch');
            const productItems = document.querySelectorAll('.product-item');
            const categoryButtons = document.querySelectorAll('.category-btn');
            
            if (!searchInput) return;
            
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const activeCategory = document.querySelector('.category-btn.active')?.dataset.category;
                
                productItems.forEach(item => {
                    const productName = item.dataset.name;
                    const productCategory = item.dataset.category;
                    const matchesSearch = productName.includes(searchTerm);
                    const matchesCategory = !activeCategory || productCategory === activeCategory;
                    
                    if (matchesSearch && matchesCategory) {
                        item.style.display = 'flex';
                        // Highlight search term
                        const nameElement = item.querySelector('.product-name');
                        if (nameElement && searchTerm) {
                            const text = nameElement.textContent;
                            const regex = new RegExp(`(${searchTerm})`, 'gi');
                            nameElement.innerHTML = text.replace(regex, '<span style="background-color: rgba(212, 175, 55, 0.3); padding: 2px 4px; border-radius: 4px;">$1</span>');
                        }
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        // Add to Order Function
        function addToOrder(productId, productName, productPrice) {
            const quantityInput = document.getElementById('qty_' + productId);
            const quantity = parseInt(quantityInput.value) || 1;
            
            // Check if product already in cart
            const existingItemIndex = selectedItems.findIndex(item => item.id === productId);
            
            if (existingItemIndex > -1) {
                selectedItems[existingItemIndex].quantity += quantity;
            } else {
                selectedItems.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    quantity: quantity
                });
            }
            
            updateOrderDisplay();
            updateOrderDetailsField();
            
            // Show success animation
            showAddToCartAnimation(productName, quantity);
            
            // Reset quantity input
            quantityInput.value = 1;
        }

        // Remove from Order Function
        function removeFromOrder(productId) {
            selectedItems = selectedItems.filter(item => item.id !== productId);
            updateOrderDisplay();
            updateOrderDetailsField();
        }

        // Update Order Display
        function updateOrderDisplay() {
            const orderSummaryDiv = document.getElementById('orderSummary');
            const orderSummaryBody = document.getElementById('orderSummaryBody');
            const displayTotalSpan = document.getElementById('displayTotal');
            const quantityInput = document.getElementById('quantity');
            const totalAmountInput = document.getElementById('total_amount');
            
            if (!orderSummaryDiv || !orderSummaryBody || !displayTotalSpan) return;
            
            if (selectedItems.length === 0) {
                orderSummaryDiv.style.display = 'none';
                if (quantityInput) quantityInput.value = '0';
                if (totalAmountInput) totalAmountInput.value = '0';
                return;
            }
            
            orderSummaryDiv.style.display = 'block';
            orderTotal = 0;
            totalQuantity = 0;
            
            // Update Order Summary Table
            let tableHTML = '';
            selectedItems.forEach(item => {
                const itemTotal = item.price * item.quantity;
                orderTotal += itemTotal;
                totalQuantity += item.quantity;
                
                tableHTML += `
                    <tr>
                        <td>${item.name}</td>
                        <td>${item.quantity}</td>
                        <td>LKR ${item.price.toFixed(2)}</td>
                        <td>LKR ${itemTotal.toFixed(2)}</td>
                        <td>
                            <button type="button" class="table-remove-btn" onclick="removeFromOrder(${item.id})">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            orderSummaryBody.innerHTML = tableHTML;
            
            // Update totals
            displayTotalSpan.textContent = orderTotal.toFixed(2);
            if (quantityInput) quantityInput.value = totalQuantity;
            if (totalAmountInput) totalAmountInput.value = orderTotal;
        }

        // Update Order Details Field
        function updateOrderDetailsField() {
            const orderDetailsTextarea = document.getElementById('order_details');
            if (!orderDetailsTextarea) return;
            
            let orderText = 'ORDER DETAILS:\n\n';
            
            if (selectedItems.length > 0) {
                selectedItems.forEach(item => {
                    orderText += `• ${item.name}\n`;
                    orderText += `  Quantity: ${item.quantity}\n`;
                    orderText += `  Price: LKR ${item.price.toFixed(2)} each\n`;
                    orderText += `  Total: LKR ${(item.price * item.quantity).toFixed(2)}\n\n`;
                });
                orderText += `\nSUMMARY:\n`;
                orderText += `Total Items: ${totalQuantity}\n`;
                orderText += `Total Amount: LKR ${orderTotal.toFixed(2)}`;
            }
            
            orderDetailsTextarea.value = orderText;
        }

        // Form Submission
        document.getElementById('orderForm').addEventListener('submit', async function(event) {
            event.preventDefault();
            
            // Form validation
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const pickupDate = document.getElementById('pickup_date').value;
            const pickupTime = document.getElementById('pickup_time').value;
            const submitBtn = document.getElementById('submitBtn');
            const orderResult = document.getElementById('orderResult');
            
            // Validation
            if (!name || !email || !phone || !pickupDate || !pickupTime) {
                showOrderMessage('Please fill all required fields', 'error');
                return;
            }
            
            if (selectedItems.length === 0) {
                showOrderMessage('Please add at least one product to your order', 'error');
                return;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showOrderMessage('Please enter a valid email address', 'error');
                return;
            }
            
            // Check pickup date (minimum 3 hours in advance)
            const selectedDateTime = new Date(`${pickupDate}T${pickupTime}`);
            const now = new Date();
            const minPickupTime = new Date(now.getTime() + (3 * 60 * 60 * 1000));
            
            if (selectedDateTime < minPickupTime) {
                showOrderMessage('Please select a pickup time at least 3 hours from now', 'error');
                return;
            }
            
            // Update order details before submission
            updateOrderDetailsField();
            
            // Show loading state
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing Order...';
            submitBtn.disabled = true;
            showOrderMessage('Processing your order...', 'loading');
            
            try {
                // Prepare form data
                const formData = new FormData();
                formData.append('name', name);
                formData.append('email', email);
                formData.append('phone', phone);
                formData.append('pickup_date', pickupDate);
                formData.append('pickup_time', pickupTime);
                formData.append('order_details', document.getElementById('order_details').value);
                formData.append('selected_items', JSON.stringify(selectedItems));
                formData.append('quantity', totalQuantity);
                formData.append('total_amount', orderTotal);
                
                const response = await fetch('process_order.php', {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    // Show success page
                    showSuccessPage(
                        name, email, phone, pickupDate, pickupTime, 
                        document.getElementById('order_details').value, 
                        result.order_id, 
                        totalQuantity, 
                        orderTotal
                    );
                    
                } else {
                    showOrderMessage(result.message, 'error');
                }
                
            } catch (error) {
                console.error('Order Error:', error);
                showOrderMessage('Cannot connect to server. Please check your internet connection.', 'error');
            } finally {
                submitBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Place Order';
                submitBtn.disabled = false;
            }
        });

        // Show Order Message
        function showOrderMessage(message, type) {
            const orderResult = document.getElementById('orderResult');
            if (!orderResult) return;
            
            const icon = type === 'error' ? 'fas fa-exclamation-circle' : 
                        type === 'loading' ? 'fas fa-spinner fa-spin' : 
                        'fas fa-check-circle';
            const color = type === 'error' ? '#FF6B6B' : 
                         type === 'loading' ? '#D4AF37' : 
                         '#4CAF50';
            
            orderResult.innerHTML = `
                <div style="background: ${color}10; border-left: 4px solid ${color}; padding: 15px; border-radius: 8px; color: #F5F5F5; text-align: center;">
                    <i class="${icon}" style="color: ${color}; margin-right: 10px;"></i>
                    ${message}
                </div>
            `;
        }

        // Format Time
        function formatTime(timeString) {
            const [hours, minutes] = timeString.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const formattedHour = hour % 12 || 12;
            return `${formattedHour}:${minutes} ${ampm}`;
        }

        // Show Success Page
        function showSuccessPage(name, email, phone, pickupDate, pickupTime, orderDetails, orderId, quantity, total) {
            const formPage = document.getElementById('formPage');
            const successPage = document.getElementById('successPage');
            const successContent = document.getElementById('successContent');
            
            if (!formPage || !successPage || !successContent) return;
            
            // Hide form page
            formPage.style.display = 'none';
            
            // Show success page
            successPage.classList.add('active');
            
            // Format date and time
            const formattedDate = new Date(pickupDate).toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            const formattedTime = formatTime(pickupTime);
            const now = new Date();
            const orderTime = now.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            
            // Calculate preparation time
            const pickupDateTime = new Date(`${pickupDate}T${pickupTime}`);
            const readyTime = new Date(pickupDateTime.getTime() - (30 * 60000));
            const readyTimeFormatted = readyTime.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });

            // Parse order items
            const orderItems = orderDetails.split('\n')
                .filter(line => line.trim().startsWith('•'))
                .map(line => {
                    const match = line.match(/• (.+?)\n  Quantity: (\d+)\n  Price: LKR ([\d.]+) each\n  Total: LKR ([\d.]+)/);
                    if (match) {
                        return {
                            name: match[1],
                            quantity: parseInt(match[2]),
                            price: parseFloat(match[3]),
                            total: parseFloat(match[4])
                        };
                    }
                    return null;
                })
                .filter(item => item !== null);

            // Create confetti
            let confettiHTML = '';
            for (let i = 0; i < 15; i++) {
                const left = Math.random() * 100;
                const delay = Math.random() * 3;
                const duration = Math.random() * 2 + 2;
                const colors = ['#4CAF50', '#D4AF37', '#FF6B6B', '#2196F3', '#9C27B0'];
                const color = colors[Math.floor(Math.random() * colors.length)];
                
                confettiHTML += `
                    <div class="confetti" style="
                        left: ${left}%;
                        background: ${color};
                        animation-delay: ${delay}s;
                        animation-duration: ${duration}s;
                    "></div>
                `;
            }

            const successHTML = `
                <!-- Success Animation -->
                <div class="success-animation">
                    <div class="success-icon-circle">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="confetti-container">
                        ${confettiHTML}
                    </div>
                </div>
                
                <!-- Success Header -->
                <h1 class="success-header">Order Confirmed!</h1>
                <div class="success-subtitle">
                    Thank you <strong style="color: #D4AF37;">${name}</strong>! Your order has been received and will be ready for pickup as scheduled.
                    A confirmation email has been sent to <strong style="color: #4CAF50;">${email}</strong>.
                </div>

                <!-- Order Cards Grid -->
                <div class="success-cards-grid">
                    <!-- Order Details Card -->
                    <div class="success-card">
                        <div class="card-header">
                            <i class="fas fa-receipt"></i>
                            Order Details
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <span class="detail-label">Order ID:</span>
                                <span class="detail-value">${orderId}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Order Time:</span>
                                <span class="detail-value">${orderTime}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Total Items:</span>
                                <span class="detail-value">${quantity} items</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Total Amount:</span>
                                <span class="detail-value">LKR ${parseFloat(total).toFixed(2)}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pickup Details Card -->
                    <div class="success-card">
                        <div class="card-header">
                            <i class="fas fa-store-alt"></i>
                            Pickup Details
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <span class="detail-label">Pickup Date:</span>
                                <span class="detail-value">${formattedDate}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Pickup Time:</span>
                                <span class="detail-value">${formattedTime}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Ready By:</span>
                                <span class="detail-value">${readyTimeFormatted}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Location:</span>
                                <span class="detail-value">Baker Best</span>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Details Card -->
                    <div class="success-card">
                        <div class="card-header">
                            <i class="fas fa-user-circle"></i>
                            Customer Details
                        </div>
                        <div class="card-body">
                            <div class="detail-item">
                                <span class="detail-label">Name:</span>
                                <span class="detail-value">${name}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Email:</span>
                                <span class="detail-value">${email}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Phone:</span>
                                <span class="detail-value">${phone}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items Card -->
                <div class="success-card" style="grid-column: 1 / -1;">
                    <div class="card-header">
                        <i class="fas fa-shopping-basket"></i>
                        Order Items (${quantity} items)
                    </div>
                    <div class="card-body">
                        <div class="order-items">
                            ${orderItems.map(item => `
                                <div class="order-item">
                                    <span class="order-item-name">${item.name}</span>
                                    <span class="order-item-details">
                                        ${item.quantity} × LKR ${item.price.toFixed(2)} = LKR ${item.total.toFixed(2)}
                                    </span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Order Confirmed</h4>
                            <p>Your order has been received and is being processed. We'll start preparing your items soon.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Preparation Started</h4>
                            <p>Our bakers have started preparing your order fresh. Each item is made with care and attention.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Ready for Pickup</h4>
                            <p>Your order will be ready by ${readyTimeFormatted}. Please arrive on time for the best freshness.</p>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="timeline-content">
                            <h4>Pickup & Enjoy</h4>
                            <p>Visit our bakery at your scheduled time. Show your Order ID at the counter to collect.</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button type="button" onclick="placeAnotherOrder()" class="action-btn primary">
                        <i class="fas fa-plus-circle"></i>
                        Place Another Order
                    </button>
                    <a href="index.html" class="action-btn secondary">
                        <i class="fas fa-home"></i>
                        Go to Homepage
                    </a>
                    <a href="menu.php" class="action-btn secondary">
                        <i class="fas fa-utensils"></i>
                        View Full Menu
                    </a>
                </div>

                <!-- Contact Info -->
                <div class="contact-info-box">
                    <h3><i class="fas fa-phone-alt"></i> Need Help?</h3>
                    <p style="color: #F5F5F5; margin-bottom: 20px;">
                        If you have any questions about your order or need to make changes, please contact us:
                    </p>
                    <div class="contact-details">
                        <div class="contact-detail">
                            <i class="fas fa-phone"></i>
                            <span>+94 70 486 3454</span>
                        </div>
                        <div class="contact-detail">
                            <i class="fas fa-envelope"></i>
                            <span>orders@bakerbest.lk</span>
                        </div>
                        <div class="contact-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Kopay Junction, Jaffna</span>
                        </div>
                        <div class="contact-detail">
                            <i class="fas fa-clock"></i>
                            <span>7:00 AM - 8:00 PM</span>
                        </div>
                    </div>
                </div>

                <!-- Final Note -->
                <div class="success-subtitle" style="margin-top: 30px; padding: 20px; background: rgba(76, 175, 80, 0.05); border-radius: 12px; border-left: 4px solid #4CAF50;">
                    <i class="fas fa-info-circle" style="color: #4CAF50; margin-right: 10px;"></i>
                    <strong>Important:</strong> Please bring your Order ID (<strong>${orderId}</strong>) and a valid ID for verification when picking up your order. 
                    We'll contact you at <strong>${phone}</strong> if we need to confirm any details.
                </div>
            `;
            
            successContent.innerHTML = successHTML;
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Initialize counters in timeline
            initCounters();
        }

        // Place Another Order
        function placeAnotherOrder() {
            const formPage = document.getElementById('formPage');
            const successPage = document.getElementById('successPage');
            
            if (!formPage || !successPage) return;
            
            // Reset form
            selectedItems = [];
            updateOrderDisplay();
            
            // Reset form values
            document.getElementById('orderForm').reset();
            
            // Set default date and time
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            document.getElementById('pickup_date').value = tomorrow.toISOString().split('T')[0];
            
            const now = new Date();
            const nextHour = now.getHours() >= 19 ? 7 : now.getHours() + 1;
            document.getElementById('pickup_time').value = `${nextHour.toString().padStart(2, '0')}:00`;
            
            // Reset category filter
            document.querySelectorAll('.category-btn').forEach(btn => {
                if (btn.dataset.category === 'Breads') {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
            
            // Show all bread products
            document.querySelectorAll('.product-item').forEach(item => {
                if (item.dataset.category === 'Breads') {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Clear search
            const searchInput = document.getElementById('productSearch');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Show form page, hide success page
            formPage.style.display = 'block';
            successPage.classList.remove('active');
            
            // Scroll to top
            formPage.scrollIntoView({ behavior: 'smooth' });
        }

        // Counter Animation
        function initCounters() {
            const counters = document.querySelectorAll('.counter-number');
            
            counters.forEach(counter => {
                if (!counter.hasAttribute('data-animated')) {
                    const target = parseInt(counter.getAttribute('data-count'));
                    const increment = target / 50;
                    let current = 0;
                    
                    const updateCounter = () => {
                        if (current < target) {
                            current += increment;
                            counter.textContent = Math.ceil(current);
                            requestAnimationFrame(updateCounter);
                        } else {
                            counter.textContent = target;
                            counter.setAttribute('data-animated', 'true');
                        }
                    };
                    
                    // Start animation when in viewport
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                updateCounter();
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.5 });
                    
                    observer.observe(counter);
                }
            });
        }

        // Add to Cart Animation
        function showAddToCartAnimation(productName, quantity) {
            // Create notification
            const notification = document.createElement('div');
            notification.className = 'cart-notification';
            notification.innerHTML = `
                <i class="fas fa-check-circle"></i>
                <span>${quantity} × ${productName} added to cart!</span>
            `;
            
            // Add styles
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: linear-gradient(135deg, #4CAF50, #2E7D32);
                color: white;
                padding: 15px 25px;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                z-index: 10000;
                display: flex;
                align-items: center;
                gap: 10px;
                animation: slideIn 0.3s ease-out;
                font-weight: 600;
            `;
            
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Add CSS for animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);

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

        // Mobile menu toggle
        document.getElementById('navToggle').addEventListener('click', function() {
            const nav = document.getElementById('mainNav');
            nav.classList.toggle('active');
            this.setAttribute('aria-expanded', nav.classList.contains('active'));
        });

        // Make functions available globally
        window.addToOrder = addToOrder;
        window.removeFromOrder = removeFromOrder;
        window.placeAnotherOrder = placeAnotherOrder;
    </script>
</body>
</html>