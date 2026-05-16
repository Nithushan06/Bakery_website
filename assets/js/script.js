// Baker Best Bakery - Main JavaScript File
// Consolidated from all HTML files

// ===== DOM CONTENT LOADED =====
document.addEventListener('DOMContentLoaded', function() {
    initializeAllFunctions();
});

// ===== INITIALIZATION FUNCTION =====
function initializeAllFunctions() {
    setCurrentYear();
    initializeMobileNavigation();
    initializeScrollAnimations();
    initializeSmokeEffect();
    
    // Page-specific initializations
    initializeMenuPage();
    initializeGalleryPage();
    initializeContactPage();
    initializeOrderPage();
    initializeHomePage();
}

// ===== UNIVERSAL FUNCTIONS =====

// Set current year in footer
function setCurrentYear() {
    const footerElements = document.querySelectorAll('.footer-bottom p');
    footerElements.forEach(element => {
        if (element.innerHTML.includes('2025')) {
            element.innerHTML = `&copy; ${new Date().getFullYear()} Baker Best. All rights reserved. | Made with <i class="fas fa-heart"></i>`;
        }
    });
}

// Mobile navigation toggle
function initializeMobileNavigation() {
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');
    
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function() {
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !expanded);
            mainNav.classList.toggle('active');
        });
    }
}

// Scroll animation for elements
function initializeScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe common elements for animation
    const animatedElements = document.querySelectorAll(
        '.card, .about-preview, .section-title, .menu-item, .menu-section, .menu-empty, ' +
        '.contact-details, .map-container, .contact-info, .form-message, ' +
        '.products-selection, .order-summary, .masonry-item'
    );
    
    animatedElements.forEach(el => {
        if (el) observer.observe(el);
    });
}

// Smoke effect
function initializeSmokeEffect() {
    const smokeContainer = document.getElementById('smokeContainer');
    if (!smokeContainer) return;
    
    const particleCount = 15;
    
    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('smoke-particle');
        
        // Randomize size and position
        const size = Math.random() * 100 + 50;
        const left = Math.random() * 100;
        const animationDuration = Math.random() * 20 + 15;
        const animationDelay = Math.random() * 20;
        
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${left}%`;
        particle.style.animationDuration = `${animationDuration}s`;
        particle.style.animationDelay = `${animationDelay}s`;
        
        smokeContainer.appendChild(particle);
    }
}

// ===== MENU PAGE FUNCTIONS =====
function initializeMenuPage() {
    const categoryButtons = document.querySelectorAll('.category-btn');
    const categorySections = document.querySelectorAll('.category-section');
    
    if (categoryButtons.length === 0 || categorySections.length === 0) return;
    
    function filterCategories(selectedCategory) {
        // Update button states
        categoryButtons.forEach(btn => {
            if (btn.dataset.category === selectedCategory) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        
        // Show/hide category sections
        categorySections.forEach(section => {
            if (section.dataset.category === selectedCategory) {
                section.classList.remove('hidden');
                // Trigger animation
                section.style.animation = 'none';
                setTimeout(() => {
                    section.style.animation = 'fadeInUp 0.8s ease-out';
                }, 10);
            } else {
                section.classList.add('hidden');
            }
        });
    }
    
    // Add click event listeners to category buttons
    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const selectedCategory = this.dataset.category;
            filterCategories(selectedCategory);
        });
    });
    
    // Initialize with Breads selected
    filterCategories('Breads');
}

// ===== GALLERY PAGE FUNCTIONS =====
function initializeGalleryPage() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.masonry-item');
    
    if (filterButtons.length === 0) return;
    
    // Function to get URL parameters
    function getUrlParameter(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }
    
    // Function to filter gallery
    function filterGallery(category) {
        // Remove active class from all buttons
        filterButtons.forEach(btn => btn.classList.remove('active'));
        
        // Add active class to the appropriate button
        const activeButton = document.querySelector(`.filter-btn[data-filter="${category}"]`);
        if (activeButton) {
            activeButton.classList.add('active');
        }
        
        // Show/hide items based on category
        galleryItems.forEach(item => {
            const itemCategory = item.getAttribute('data-category');
            
            // Show only items that belong to the selected category
            if (category === 'all') {
                // Show only items with 'all' category
                if (itemCategory === 'all') {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            } else {
                // Show only items with the specific category
                if (itemCategory === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            }
        });
    }
    
    // Get category from URL parameter
    const urlCategory = getUrlParameter('category');
    
    // If URL has category parameter, filter to that category
    if (urlCategory && ['bread', 'cake', 'pastry'].includes(urlCategory)) {
        filterGallery(urlCategory);
    } else {
        // Default to showing only 'all' category items
        filterGallery('all');
    }
    
    // Add click event listeners to filter buttons
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filterValue = this.getAttribute('data-filter');
            filterGallery(filterValue);
            
            // Update URL without page reload
            const newUrl = filterValue === 'all' 
                ? 'gallery.html' 
                : `gallery.html?category=${filterValue}`;
            window.history.pushState({}, '', newUrl);
        });
    });
}

// ===== CONTACT PAGE FUNCTIONS =====
function initializeContactPage() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;
    
    contactForm.addEventListener('submit', handleContactFormSubmit);
    
    // Add smooth scrolling for contact items
    document.querySelectorAll('.contact-item').forEach(item => {
        item.style.cursor = 'pointer';
        item.addEventListener('click', function() {
            this.style.transform = 'translateX(0)';
            setTimeout(() => {
                this.style.transform = 'translateX(5px)';
            }, 150);
        });
    });
}

async function handleContactFormSubmit(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = document.getElementById('submitBtn');
    const formMessage = document.getElementById('formMessage');
    
    // Get form values
    const formData = {
        name: document.getElementById('name').value.trim(),
        email: document.getElementById('email').value.trim(),
        subject: document.getElementById('subject').value.trim(),
        message: document.getElementById('message').value.trim()
    };
    
    // Validation
    if (!formData.name || !formData.email || !formData.subject || !formData.message) {
        showMessage('Please fill all required fields', 'error');
        return;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(formData.email)) {
        showMessage('Please enter a valid email address', 'error');
        return;
    }
    
    // Show loading
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i> Sending...';
    submitBtn.disabled = true;
    showMessage('Sending your message...', 'loading');
    
    try {
        // Send to process_contact.php
        const formDataObj = new FormData();
        formDataObj.append('name', formData.name);
        formDataObj.append('email', formData.email);
        formDataObj.append('subject', formData.subject);
        formDataObj.append('message', formData.message);
        formDataObj.append('rating', 0);
        
        const response = await fetch('process_contact.php', {
            method: 'POST',
            body: formDataObj
        });

        if (!response.ok) {
            throw new Error(`Server error: ${response.status}`);
        }

        const result = await response.json();
        
        if (result.status === 'success') {
            // SUCCESS - Show rating modal
            showSuccessMessage(result.message_id);
            form.reset();
        } else {
            showMessage('Error: ' + result.message, 'error');
        }
        
    } catch (error) {
        console.error('Error:', error);
        showMessage('Cannot connect to server. Please try again later.', 'error');
    } finally {
        submitBtn.innerHTML = 'Send Message';
        submitBtn.disabled = false;
    }
}

function showMessage(message, type) {
    const messageDiv = document.getElementById('formMessage');
    if (!messageDiv) return;
    
    messageDiv.innerHTML = `<div class="form-message ${type}">${message}</div>`;
    messageDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function showSuccessMessage(messageId) {
    const main = document.querySelector('main');
    if (!main) return;
    
    // Create success page with rating modal
    main.innerHTML = `
        <div class="success-message">
            <h1 class="handwritten">🎉 Thank You!</h1>
            <div class="success-content">
                <p>Your message has been sent successfully! We will get back to you within 24 hours.</p>
                <p><strong>Reference ID:</strong> #${messageId}</p>
                
                <div class="btn-container">
                    <a href="contact.html" class="btn-secondary">Send Another Message</a>
                    <a href="index.html" class="btn-secondary">Go to Homepage</a>
                </div>
            </div>
        </div>

        <!-- RATING MODAL - AUTOMATICALLY SHOWS -->
        <div id="ratingModal" class="rating-modal">
            <div class="rating-modal-content">
                <h2>How was your experience?</h2>
                <p>Rate our service to help us improve</p>
                
                <!-- Stars -->
                <div class="stars">
                    <span class="star" data-value="1">★</span>
                    <span class="star" data-value="2">★</span>
                    <span class="star" data-value="3">★</span>
                    <span class="star" data-value="4">★</span>
                    <span class="star" data-value="5">★</span>
                </div>
                
                <!-- Rating Text -->
                <div id="ratingText" class="rating-text">
                    Please select your rating
                </div>
                
                <!-- Rating Buttons -->
                <div class="rating-buttons">
                    <button id="notNowBtn" class="btn-rating btn-not-now">
                        Skip Rating
                    </button>
                    <button id="submitRatingBtn" class="btn-rating btn-submit-rating" disabled>
                        Submit Rating
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Initialize rating system
    initializeRatingSystem(messageId);
}

function initializeRatingSystem(messageId) {
    // Wait a bit for DOM to be ready
    setTimeout(() => {
        const stars = document.querySelectorAll('.star');
        const ratingText = document.getElementById('ratingText');
        const submitBtn = document.getElementById('submitRatingBtn');
        const notNowBtn = document.getElementById('notNowBtn');
        const ratingModal = document.getElementById('ratingModal');
        
        let selectedRating = 0;
        
        if (!stars.length || !ratingText || !submitBtn || !notNowBtn || !ratingModal) return;

        // Close modal function
        function closeRatingModal() {
            ratingModal.style.opacity = '0';
            setTimeout(() => {
                ratingModal.style.display = 'none';
                // Show success message after modal closes
                showFinalSuccessMessage(selectedRating);
            }, 500);
        }

        // Show final success message
        function showFinalSuccessMessage(rating) {
            const successContent = document.querySelector('.success-content');
            let ratingHtml = '';
            
            if (rating > 0) {
                ratingHtml = `
                    <div style="margin: 20px 0; padding: 20px; background: linear-gradient(135deg, #d4edda, #c3e6cb); border: 2px solid #28a745; border-radius: 10px; text-align: center;">
                        <h4 style="color: #155724; margin: 0;">✅ Thank you for your ${rating}-star rating!</h4>
                        <p style="color: #155724; margin: 10px 0 0 0;">We appreciate your feedback!</p>
                    </div>
                `;
            } else {
                ratingHtml = `
                    <div style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px; text-align: center;">
                        <p style="margin: 0; color: #6c757d;">Your message has been received successfully.</p>
                    </div>
                `;
            }
            
            successContent.insertAdjacentHTML('afterbegin', ratingHtml);
        }

        // Star click functionality
        stars.forEach(star => {
            star.addEventListener('click', function() {
                selectedRating = parseInt(this.getAttribute('data-value'));
                
                // Update stars appearance
                stars.forEach(s => {
                    const starValue = parseInt(s.getAttribute('data-value'));
                    if (starValue <= selectedRating) {
                        s.style.color = '#ffc107';
                        s.style.textShadow = '0 0 15px rgba(255,193,7,0.8)';
                        s.style.transform = 'scale(1.1)';
                    } else {
                        s.style.color = '#ddd';
                        s.style.textShadow = 'none';
                        s.style.transform = 'scale(1)';
                    }
                });
                
                // Update rating text
                const ratingMessages = {
                    1: "😞 Poor - We're sorry to hear that",
                    2: "🙂 Fair - We'll try to do better", 
                    3: "😊 Good - Thank you for your feedback",
                    4: "😄 Very Good - We're glad you liked it!",
                    5: "🤩 Excellent - We're thrilled you loved it!"
                };
                
                ratingText.innerHTML = `<span style="color: var(--text-accent);">${ratingMessages[selectedRating]}</span>`;
                
                // Enable submit button
                submitBtn.disabled = false;
                submitBtn.style.backgroundColor = '#28a745';
                submitBtn.style.cursor = 'pointer';
                submitBtn.style.opacity = '1';
                submitBtn.textContent = `Submit ${selectedRating} Star${selectedRating > 1 ? 's' : ''}`;
            });
            
            // Hover effects
            star.addEventListener('mouseover', function() {
                const hoverValue = parseInt(this.getAttribute('data-value'));
                stars.forEach(s => {
                    if (parseInt(s.getAttribute('data-value')) <= hoverValue) {
                        s.style.color = '#ffeb3b';
                    }
                });
            });
            
            star.addEventListener('mouseout', function() {
                stars.forEach(s => {
                    const starValue = parseInt(s.getAttribute('data-value'));
                    if (starValue > selectedRating) {
                        s.style.color = '#ddd';
                    }
                });
            });
        });

        // SUBMIT RATING BUTTON
        submitBtn.addEventListener('click', async function() {
            if (selectedRating === 0) return;
            
            // Disable buttons
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
            notNowBtn.disabled = true;
            
            try {
                // Send rating to server
                const formData = new FormData();
                formData.append('update_rating', '1');
                formData.append('message_id', messageId);
                formData.append('rating', selectedRating);
                
                const response = await fetch('process_contact.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                console.log('Rating submission result:', result);
                
            } catch (error) {
                console.error('Rating submission error:', error);
            } finally {
                // Always close modal
                closeRatingModal();
            }
        });

        // SKIP RATING BUTTON
        notNowBtn.addEventListener('click', function() {
            closeRatingModal();
        });

    }, 100); // Small delay to ensure DOM is ready
}

// ===== ORDER PAGE FUNCTIONS =====
function initializeOrderPage() {
    initializeOrderCategoryFilters();
    initializeProductSearch();
    initializeOrderForm();
    setOrderMinimumDate();
}

function initializeOrderCategoryFilters() {
    const categoryButtons = document.querySelectorAll('.category-btn');
    const productItems = document.querySelectorAll('.product-item');
    
    if (categoryButtons.length === 0 || productItems.length === 0) return;
    
    function filterCategories(selectedCategory) {
        // Update button states
        categoryButtons.forEach(btn => {
            if (btn.dataset.category === selectedCategory) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        
        // Show/hide product items
        let visibleCount = 0;
        productItems.forEach(item => {
            if (item.dataset.category === selectedCategory) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show message if no results
        const productsList = document.getElementById('productsList');
        let noResultsMsg = productsList.querySelector('.no-results');
        
        if (visibleCount === 0) {
            if (!noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.className = 'no-results';
                noResultsMsg.textContent = 'No products found in this category';
                productsList.appendChild(noResultsMsg);
            }
        } else if (noResultsMsg) {
            noResultsMsg.remove();
        }
    }
    
    // Add click event listeners to category buttons - ONLY FOR FILTERING
    categoryButtons.forEach(button => {
        button.addEventListener('click', function() {
            const selectedCategory = this.dataset.category;
            filterCategories(selectedCategory);
            
            // Clear search when changing category
            const productSearch = document.getElementById('productSearch');
            if (productSearch) {
                productSearch.value = '';
            }
        });
    });
    
    // Initialize with Breads selected
    filterCategories('Breads');
}

function initializeProductSearch() {
    const productSearch = document.getElementById('productSearch');
    const searchSuggestions = document.getElementById('searchSuggestions');
    const productItems = document.querySelectorAll('.product-item');
    
    if (!productSearch || !searchSuggestions) return;
    
    // Get all product names for suggestions
    const productNames = Array.from(productItems).map(item => {
        const productNameElement = item.querySelector('.product-name');
        return productNameElement ? productNameElement.textContent.trim() : '';
    }).filter(name => name !== '');

    // Show suggestions on input
    productSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        showSearchSuggestions(searchTerm);
        filterOrderProducts(searchTerm);
    });
    
    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!productSearch.contains(e.target) && !searchSuggestions.contains(e.target)) {
            searchSuggestions.style.display = 'none';
        }
    });
    
    // Handle keyboard navigation
    productSearch.addEventListener('keydown', function(e) {
        const suggestions = searchSuggestions.querySelectorAll('.suggestion-item');
        const activeSuggestion = searchSuggestions.querySelector('.suggestion-active');
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            navigateSuggestions(1, suggestions, activeSuggestion);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            navigateSuggestions(-1, suggestions, activeSuggestion);
        } else if (e.key === 'Enter' && activeSuggestion) {
            e.preventDefault();
            activeSuggestion.click();
        } else if (e.key === 'Escape') {
            searchSuggestions.style.display = 'none';
        }
    });

    function showSearchSuggestions(searchTerm) {
        if (!searchTerm) {
            searchSuggestions.style.display = 'none';
            return;
        }
        
        const filteredSuggestions = productNames.filter(name => 
            name.toLowerCase().includes(searchTerm)
        );
        
        if (filteredSuggestions.length === 0) {
            searchSuggestions.style.display = 'none';
            return;
        }
        
        let suggestionsHTML = '';
        filteredSuggestions.forEach(name => {
            const regex = new RegExp(`(${searchTerm})`, 'gi');
            const highlightedName = name.replace(regex, '<span class="suggestion-highlight">$1</span>');
            
            suggestionsHTML += `
                <div class="suggestion-item" data-product-name="${name}">
                    ${highlightedName}
                </div>
            `;
        });
        
        searchSuggestions.innerHTML = suggestionsHTML;
        searchSuggestions.style.display = 'block';
        
        // Add click event to suggestions
        const suggestionItems = searchSuggestions.querySelectorAll('.suggestion-item');
        suggestionItems.forEach(item => {
            item.addEventListener('click', function() {
                const productName = this.getAttribute('data-product-name');
                productSearch.value = productName;
                searchSuggestions.style.display = 'none';
                filterOrderProducts(productName.toLowerCase());
            });
            
            item.addEventListener('mouseenter', function() {
                // Remove active class from all
                suggestionItems.forEach(s => s.classList.remove('suggestion-active'));
                // Add active class to current
                this.classList.add('suggestion-active');
            });
        });
    }

    function filterOrderProducts(searchTerm) {
        const categoryButtons = document.querySelectorAll('.category-btn');
        const activeCategory = Array.from(categoryButtons).find(btn => btn.classList.contains('active'))?.dataset.category;
        
        let visibleCount = 0;
        
        productItems.forEach(item => {
            const productElement = item.querySelector('.product-name');
            const productText = productElement ? productElement.textContent.toLowerCase() : '';
            const productCategory = item.dataset.category;
            
            // Check if product matches both search term and active category
            const matchesSearch = !searchTerm || productText.includes(searchTerm);
            const matchesCategory = !activeCategory || productCategory === activeCategory;
            
            if (matchesSearch && matchesCategory) {
                item.style.display = 'flex';
                visibleCount++;
                
                // Highlight matching text
                if (searchTerm && productElement) {
                    const regex = new RegExp(`(${searchTerm})`, 'gi');
                    productElement.innerHTML = productElement.textContent.replace(
                        regex, 
                        '<span class="highlight">$1</span>'
                    );
                }
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show message if no results
        const productsList = document.getElementById('productsList');
        let noResultsMsg = productsList.querySelector('.no-results');
        
        if (visibleCount === 0 && searchTerm) {
            if (!noResultsMsg) {
                noResultsMsg = document.createElement('div');
                noResultsMsg.className = 'no-results';
                noResultsMsg.textContent = 'No products found matching "' + searchTerm + '"';
                productsList.appendChild(noResultsMsg);
            }
        } else if (noResultsMsg) {
            noResultsMsg.remove();
        }
    }

    function navigateSuggestions(direction, suggestions, activeSuggestion) {
        let currentIndex = -1;
        
        if (activeSuggestion) {
            currentIndex = Array.from(suggestions).indexOf(activeSuggestion);
        }
        
        let newIndex = currentIndex + direction;
        
        if (newIndex < 0) newIndex = suggestions.length - 1;
        if (newIndex >= suggestions.length) newIndex = 0;
        
        // Remove active class from all
        suggestions.forEach(s => s.classList.remove('suggestion-active'));
        // Add active class to new one
        suggestions[newIndex].classList.add('suggestion-active');
        
        // Scroll into view if needed
        suggestions[newIndex].scrollIntoView({ block: 'nearest' });
    }
}

// Order Management
let selectedItems = [];
let orderTotal = 0;
let totalQuantity = 0;

function addToOrder(productId, productName, productPrice) {
    const quantityInput = document.getElementById('qty_' + productId);
    const quantity = parseInt(quantityInput.value) || 1;
    
    // Check if product already in cart
    const existingItemIndex = selectedItems.findIndex(item => item.id === productId);
    
    if (existingItemIndex > -1) {
        // Update quantity if already exists
        selectedItems[existingItemIndex].quantity += quantity;
    } else {
        // Add new item
        selectedItems.push({
            id: productId,
            name: productName,
            price: productPrice,
            quantity: quantity
        });
    }
    
    updateOrderDisplay();
    updateOrderDetailsField();
    
    // Reset quantity input
    quantityInput.value = 1;
}

function removeFromOrder(productId) {
    selectedItems = selectedItems.filter(item => item.id !== productId);
    updateOrderDisplay();
    updateOrderDetailsField();
}

function updateOrderDisplay() {
    const orderSummaryDiv = document.getElementById('orderSummary');
    const orderSummaryBody = document.getElementById('orderSummaryBody');
    const displayTotalSpan = document.getElementById('displayTotal');
    
    if (!orderSummaryDiv || !orderSummaryBody || !displayTotalSpan) return;
    
    if (selectedItems.length === 0) {
        orderSummaryDiv.style.display = 'none';
        return;
    }
    
    orderSummaryDiv.style.display = 'block';
    orderTotal = 0;
    totalQuantity = 0;
    
    // Update Order Summary Table with Remove buttons
    let tableHTML = '';
    selectedItems.forEach(item => {
        const itemTotal = item.price * item.quantity;
        orderTotal += itemTotal;
        totalQuantity += item.quantity;
        
        tableHTML += `
            <tr>
                <td>${item.name}</td>
                <td>${item.quantity}</td>
                <td>${item.price.toFixed(2)}</td>
                <td>${itemTotal.toFixed(2)}</td>
                <td>
                    <button type="button" class="table-remove-btn" onclick="removeFromOrder(${item.id})">
                        Remove
                    </button>
                </td>
            </tr>
        `;
    });
    
    orderSummaryBody.innerHTML = tableHTML;
    
    // Update Order Summary Total
    displayTotalSpan.textContent = orderTotal.toFixed(2);
}

function updateOrderDetailsField() {
    const orderDetailsTextarea = document.getElementById('order_details');
    if (!orderDetailsTextarea) return;
    
    let orderText = '';
    
    if (selectedItems.length > 0) {
        selectedItems.forEach(item => {
            orderText += `${item.name} - Quantity: ${item.quantity} - LKR ${(item.price * item.quantity).toFixed(2)}\n`;
        });
    }
    
    orderDetailsTextarea.value = orderText;
}

function initializeOrderForm() {
    const orderForm = document.getElementById('orderForm');
    if (!orderForm) return;
    
    orderForm.addEventListener('submit', handleOrderFormSubmit);
}

async function handleOrderFormSubmit(event) {
    event.preventDefault();
    
    // Form validation
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const pickupDate = document.getElementById('pickup_date').value;
    const pickupTime = document.getElementById('pickup_time').value;
    const submitBtn = document.getElementById('submitBtn');
    const orderResult = document.getElementById('orderResult');
    
    // Basic validation
    if (!name || !email || !phone || !pickupDate || !pickupTime) {
        showOrderMessage('Please fill all required fields', 'error');
        return;
    }
    
    // Check if any products are selected
    if (selectedItems.length === 0) {
        showOrderMessage('Please add at least one product to your order', 'error');
        return;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showOrderMessage('Please enter a valid email address', 'error');
        return;
    }
    
    // Auto-update order details before submission
    updateOrderDetailsField();
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i> Placing Order...';
    submitBtn.disabled = true;
    showOrderMessage('Processing your order...', 'loading');
    
    try {
        // Simple FormData approach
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
            // USE THE NEW SUCCESS PAGE FUNCTION
            showSuccessPage(name, email, phone, pickupDate, pickupTime, 
                          document.getElementById('order_details').value, 
                          result.order_id, totalQuantity, orderTotal);
            
            // Reset form data but don't show form
            document.getElementById('orderForm').reset();
            selectedItems = [];
            
        } else {
            showOrderMessage(result.message, 'error');
        }
        
    } catch (error) {
        console.error('Order Error:', error);
        showOrderMessage('Cannot connect to server. Please check if PHP is running.', 'error');
    } finally {
        submitBtn.innerHTML = '<i class="fas fa-shopping-cart" style="margin-right: 8px;"></i> Place Order';
        submitBtn.disabled = false;
    }
}

function showOrderMessage(message, type) {
    const orderResult = document.getElementById('orderResult');
    if (!orderResult) return;
    
    orderResult.innerHTML = `<div class="form-message ${type}">${message}</div>`;
    orderResult.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Helper function to format time
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const formattedHour = hour % 12 || 12;
    return `${formattedHour}:${minutes} ${ampm}`;
}

// Function to show success page
function showSuccessPage(name, email, phone, pickupDate, pickupTime, orderDetails, orderId, quantity, total) {
    const formPage = document.getElementById('formPage');
    const successPage = document.getElementById('successPage');
    const successContent = document.getElementById('successContent');
    
    if (!formPage || !successPage || !successContent) return;
    
    // Hide form page
    formPage.classList.add('hidden');
    
    // Show success page
    successPage.classList.add('active');
    
    // Format the pickup date and time
    const formattedDate = new Date(pickupDate).toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    const formattedTime = formatTime(pickupTime);
    
    // Create order items list
    const orderItemsList = orderDetails.split('\n')
        .filter(item => item.trim() !== '')
        .map(item => {
            return `<div class="order-detail-item">
                <span class="order-detail-icon">•</span>
                <span>${item}</span>
            </div>`;
        })
        .join('');

    const successHTML = `
        <!-- Success Icon -->
        <div class="success-icon-animation">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <!-- Main Title -->
        <h1 class="success-header">Order Placed Successfully!</h1>
        
        <!-- Thank You Message -->
        <div class="success-subtitle">
            Thank you <strong style="color: var(--primary-accent);">${name}</strong> for choosing Baker Best! 
            Your order has been received and will be ready for pickup as scheduled.
        </div>

        <!-- Order ID Badge -->
        <div class="order-id-badge">
            Order ID: #${orderId}
        </div>

        <!-- Order Details -->
        <div class="order-details-box">
            <div class="order-detail-item">
                <span class="order-detail-icon">👤</span>
                <strong>Customer:</strong> ${name}
            </div>
            <div class="order-detail-item">
                <span class="order-detail-icon">📧</span>
                <strong>Email:</strong> ${email}
            </div>
            <div class="order-detail-item">
                <span class="order-detail-icon">📞</span>
                <strong>Phone:</strong> ${phone}
            </div>
            <div class="order-detail-item">
                <span class="order-detail-icon">📅</span>
                <strong>Pickup Date:</strong> ${formattedDate}
            </div>
            <div class="order-detail-item">
                <span class="order-detail-icon">⏰</span>
                <strong>Pickup Time:</strong> ${formattedTime}
            </div>
            <div class="order-detail-item">
                <span class="order-detail-icon">📦</span>
                <strong>Total Items:</strong> ${quantity} items
            </div>
        </div>

        <!-- Order Items -->
        <div class="visit-section">
            <h3 class="visit-title">
                <i class="fas fa-receipt"></i>
                Your Order Details
            </h3>
            <div class="visit-details">
                ${orderItemsList}
            </div>
        </div>

        <!-- Total Amount -->
        <div class="total-amount">
             Total Amount: LKR ${parseFloat(total).toFixed(2)}
        </div>

        <!-- Divider -->
        <div class="success-divider"></div>

        <!-- Action Section -->
        <div class="action-section">
            <h3 class="action-title">What would you like to do next?</h3>
            <div class="action-buttons">
                <button type="button" onclick="placeAnotherOrder()" class="action-btn">
                    <i class="fas fa-plus"></i>
                    Place Another Order
                </button>
                <a href="index.html" class="action-btn secondary">
                    <i class="fas fa-home"></i>
                    Go to Homepage
                </a>
                <a href="menu.php" class="action-btn secondary">
                    <i class="fas fa-utensils"></i>
                    View Our Menu
                </a>
            </div>
        </div>

        <!-- Visit Section -->
        <div class="visit-section">
            <h3 class="visit-title">
                <i class="fas fa-store"></i>
                Visit Our Bakery
            </h3>
            <div class="visit-details">
                <p><strong>📍 Address:</strong> Kopay Junction,Jaffna</p>
                <p><strong>🕒 Opening Hours:</strong> Monday - Sunday: 7:00 AM - 8:00 PM</p>
                <p><strong>📞 Phone:</strong> +94 11 234 5678</p>
            </div>
        </div>

        <!-- Final Note -->
        <div class="success-subtitle" style="margin-top: 30px; font-style: italic;">
            <i class="fas fa-info-circle" style="color: var(--primary-accent); margin-right: 8px;"></i>
            We'll contact you at <strong>${phone}</strong> if we need to confirm any details about your order.
            Thank you for trusting Baker Best!
        </div>
    `;
    
    successContent.innerHTML = successHTML;
    
    // Scroll to top of success page
    successPage.scrollIntoView({ behavior: 'smooth' });
}

// Function to place another order
function placeAnotherOrder() {
    const formPage = document.getElementById('formPage');
    const successPage = document.getElementById('successPage');
    
    if (!formPage || !successPage) return;
    
    // Show form page
    formPage.classList.remove('hidden');
    
    // Hide success page
    successPage.classList.remove('active');
    
    // Reset form
    resetOrderForm();
    
    // Scroll to top of form
    formPage.scrollIntoView({ behavior: 'smooth' });
}

function resetOrderForm() {
    const orderResult = document.getElementById('orderResult');
    const orderForm = document.getElementById('orderForm');
    const productSearch = document.getElementById('productSearch');
    const categoryButtons = document.querySelectorAll('.category-btn');
    const productItems = document.querySelectorAll('.product-item');
    
    if (orderResult) orderResult.innerHTML = '';
    if (orderForm) orderForm.reset();
    
    selectedItems = [];
    updateOrderDisplay();
    
    // Reset minimum date to today
    const today = new Date().toISOString().split('T')[0];
    const pickupDate = document.getElementById('pickup_date');
    if (pickupDate) pickupDate.min = today;
    
    // Clear any search
    if (productSearch) {
        productSearch.value = '';
        // Trigger search to reset display
        const event = new Event('input');
        productSearch.dispatchEvent(event);
    }
    
    // Reset category filter to Breads
    categoryButtons.forEach(btn => {
        if (btn.dataset.category === 'Breads') {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
    
    // Re-apply Breads filter
    productItems.forEach(item => {
        if (item.dataset.category === 'Breads') {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

function setOrderMinimumDate() {
    const pickupDate = document.getElementById('pickup_date');
    if (pickupDate) {
        const today = new Date().toISOString().split('T')[0];
        pickupDate.min = today;
    }
}

// ===== HOME PAGE FUNCTIONS =====
function initializeHomePage() {
    // Card click functionality to redirect to gallery with category filter
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            // Redirect to gallery page with category parameter
            window.location.href = `gallery.html?category=${category}`;
        });
    });
}

// ===== GLOBAL FUNCTIONS =====
// Make functions available globally
window.addToOrder = addToOrder;
window.removeFromOrder = removeFromOrder;
window.placeAnotherOrder = placeAnotherOrder;