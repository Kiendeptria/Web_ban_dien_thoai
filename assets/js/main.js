// Main JavaScript file

// CSRF Token for AJAX requests
function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

// Add to cart
function addToCart(productId, quantity = 1) {
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('csrf_token', getCSRFToken());

    fetch('api/cart.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Đã thêm vào giỏ hàng!', 'success');
                updateCartCount();
            } else {
                showNotification(data.message || 'Có lỗi xảy ra!', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Có lỗi xảy ra!', 'error');
        });
}

// =====================================================
// WISHLIST FUNCTIONS
// =====================================================

// Toggle wishlist (thêm/xóa khỏi yêu thích)
function toggleWishlist(productId, button) {
    console.log('=== Toggle Wishlist START ===');
    console.log('Product ID:', productId);

    const formData = new FormData();
    formData.append('action', 'toggle');
    formData.append('product_id', productId);
    formData.append('csrf_token', getCSRFToken());

    console.log('Sending request...');

    fetch('api/wishlist.php', {
        method: 'POST',
        body: formData
    })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('API response:', data);

            if (data.require_login) {
                showNotification('Vui lòng đăng nhập để sử dụng tính năng này', 'warning');
                return;
            }

            if (data.success) {
                console.log('Success! in_wishlist =', data.in_wishlist);

                // Cập nhật icon button (nếu có button parameter)
                if (button) {
                    const icon = button.querySelector('i');
                    if (data.in_wishlist) {
                        icon.className = 'bi bi-heart-fill';
                        button.classList.add('active');
                        button.title = 'Xóa khỏi yêu thích';
                    } else {
                        icon.className = 'bi bi-heart';
                        button.classList.remove('active');
                        button.title = 'Thêm vào yêu thích';
                    }
                }

                // Cập nhật UI cho nút wishlist trên product-detail page (nếu có)
                const wishlistBtn = document.getElementById('wishlistBtn');
                if (wishlistBtn) {
                    const icon = document.getElementById('wishlistIcon');
                    const text = document.getElementById('wishlistText');

                    if (data.in_wishlist) {
                        wishlistBtn.className = 'btn btn-danger btn-lg';
                        if (icon) icon.className = 'bi bi-heart-fill';
                        if (text) text.textContent = 'Đã thêm vào yêu thích';
                    } else {
                        wishlistBtn.className = 'btn btn-outline-danger btn-lg';
                        if (icon) icon.className = 'bi bi-heart';
                        if (text) text.textContent = 'Thêm vào yêu thích';
                    }
                }

                updateWishlistCount();
                showNotification(data.message, 'success');
                console.log('✓', data.message);
            } else {
                console.error('API error:', data.message);
                showNotification(data.message || 'Có lỗi xảy ra!', 'error');
            }
            console.log('=== Toggle Wishlist END ===');
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showNotification('Có lỗi xảy ra!', 'error');
        });
}

// Cập nhật số lượng wishlist trong navbar
function updateWishlistCount() {
    fetch('api/wishlist.php?action=count')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const badges = document.querySelectorAll('.wishlist-count');
                badges.forEach(badge => {
                    if (data.count > 0) {
                        badge.textContent = data.count;
                        badge.style.display = 'inline';
                    } else {
                        badge.style.display = 'none';
                    }
                });
            }
        })
        .catch(error => console.error('Wishlist count error:', error));
}

// Update cart quantity
function updateCartQuantity(cartId, quantity) {
    if (quantity < 1) {
        if (confirm('Bạn có muốn xóa sản phẩm này khỏi giỏ hàng?')) {
            removeFromCart(cartId);
        }
        return;
    }

    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);
    formData.append('csrf_token', getCSRFToken());

    fetch('api/cart.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                showNotification(data.message || 'Có lỗi xảy ra!', 'error');
            }
        });
}

// Remove from cart
function removeFromCart(cartId) {
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('cart_id', cartId);
    formData.append('csrf_token', getCSRFToken());

    fetch('api/cart.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                showNotification(data.message || 'Có lỗi xảy ra!', 'error');
            }
        });
}

// Update cart count in navbar
function updateCartCount() {
    fetch('api/cart.php?action=count')
        .then(response => response.json())
        .then(data => {
            const cartBadge = document.querySelector('.cart-count');
            if (cartBadge) {
                if (data.count > 0) {
                    cartBadge.textContent = data.count;
                    cartBadge.style.display = 'inline';
                } else {
                    cartBadge.style.display = 'none';
                }
            }
        });
}

// Show notification
function showNotification(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'warning': 'alert-warning',
        'info': 'alert-info'
    }[type] || 'alert-info';

    const alert = document.createElement('div');
    alert.className = `alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    alert.style.zIndex = '9999';
    alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(alert);

    setTimeout(() => {
        alert.remove();
    }, 3000);
}

// Image preview
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById(previewId).src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Confirm delete
function confirmDelete(message = 'Bạn có chắc chắn muốn xóa?') {
    return confirm(message);
}

// Format price
function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN').format(price) + ' đ';
}

// Loading overlay
function showLoading() {
    const overlay = document.createElement('div');
    overlay.className = 'spinner-overlay';
    overlay.id = 'loading-overlay';
    overlay.innerHTML = `
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) {
        overlay.remove();
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide only dismissible alerts (flash messages), not static ones
    const alerts = document.querySelectorAll('.alert.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Update cart count
    if (document.querySelector('.cart-count')) {
        updateCartCount();
    }

    // Initialize autocomplete for search inputs
    initAutocomplete();

    // Initialize infinite scroll on products page
    initInfiniteScroll();

    // Initialize form validation
    initFormValidation();
});

// =====================================================
// CLIENT-SIDE FORM VALIDATION
// =====================================================

const FormValidator = {
    rules: {
        required: {
            validate: (value) => value.trim() !== '',
            message: 'Trường này là bắt buộc'
        },
        email: {
            validate: (value) => {
                if (!value.trim()) return true; // Skip if empty (use required rule for that)
                const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regex.test(value);
            },
            message: 'Email không hợp lệ'
        },
        phone: {
            validate: (value) => {
                if (!value.trim()) return true;
                const cleaned = value.replace(/[^0-9]/g, '');
                return /^0[0-9]{9,10}$/.test(cleaned);
            },
            message: 'Số điện thoại không hợp lệ (10-11 số, bắt đầu bằng 0)'
        },
        minLength: {
            validate: (value, param) => {
                if (!value.trim()) return true;
                return value.length >= parseInt(param);
            },
            message: (param) => `Tối thiểu ${param} ký tự`
        },
        maxLength: {
            validate: (value, param) => {
                return value.length <= parseInt(param);
            },
            message: (param) => `Tối đa ${param} ký tự`
        },
        password: {
            validate: (value) => {
                if (!value) return true;
                return value.length >= 6;
            },
            message: 'Mật khẩu phải có ít nhất 6 ký tự'
        },
        confirmPassword: {
            validate: (value, param, form) => {
                const passwordField = form.querySelector('[name="password"]');
                if (!passwordField) return true;
                return value === passwordField.value;
            },
            message: 'Mật khẩu xác nhận không khớp'
        }
    },

    validateField(input) {
        const form = input.closest('form');
        const rules = input.dataset.validate ? input.dataset.validate.split('|') : [];
        let isValid = true;
        let errorMessage = '';

        // Auto-detect rules from attributes
        if (input.required && !rules.includes('required')) {
            rules.unshift('required');
        }
        if (input.type === 'email' && !rules.includes('email')) {
            rules.push('email');
        }
        if (input.type === 'tel' && !rules.includes('phone')) {
            rules.push('phone');
        }
        if (input.type === 'password' && !rules.includes('password')) {
            rules.push('password');
        }
        if (input.name === 'confirm_password' || input.name === 'password_confirm') {
            rules.push('confirmPassword');
        }
        if (input.minLength > 0) {
            rules.push(`minLength:${input.minLength}`);
        }
        if (input.maxLength > 0 && input.maxLength < 524288) {
            rules.push(`maxLength:${input.maxLength}`);
        }

        for (const rule of rules) {
            const [ruleName, param] = rule.split(':');
            const ruleConfig = this.rules[ruleName];

            if (ruleConfig) {
                const valid = ruleConfig.validate(input.value, param, form);
                if (!valid) {
                    isValid = false;
                    errorMessage = typeof ruleConfig.message === 'function'
                        ? ruleConfig.message(param)
                        : ruleConfig.message;
                    break;
                }
            }
        }

        this.updateFieldStatus(input, isValid, errorMessage);
        return isValid;
    },

    updateFieldStatus(input, isValid, errorMessage) {
        const formGroup = input.closest('.mb-3') || input.parentElement;
        let feedback = formGroup.querySelector('.invalid-feedback');

        // Remove existing classes
        input.classList.remove('is-valid', 'is-invalid');

        if (!isValid) {
            input.classList.add('is-invalid');

            if (!feedback) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                input.parentNode.insertBefore(feedback, input.nextSibling);
            }
            feedback.textContent = errorMessage;
        } else if (input.value.trim()) {
            input.classList.add('is-valid');
            if (feedback) {
                feedback.textContent = '';
            }
        }
    },

    validateForm(form) {
        const inputs = form.querySelectorAll('input, textarea, select');
        let isFormValid = true;

        inputs.forEach(input => {
            if (input.type !== 'hidden' && input.type !== 'submit') {
                const isValid = this.validateField(input);
                if (!isValid) {
                    isFormValid = false;
                }
            }
        });

        return isFormValid;
    }
};

function initFormValidation() {
    // Forms to validate
    const forms = document.querySelectorAll('form:not(.no-validate)');

    forms.forEach(form => {
        // Real-time validation on blur
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            if (input.type !== 'hidden' && input.type !== 'submit') {
                input.addEventListener('blur', () => {
                    FormValidator.validateField(input);
                });

                // Clear error on input
                input.addEventListener('input', () => {
                    if (input.classList.contains('is-invalid')) {
                        FormValidator.validateField(input);
                    }
                });
            }
        });

        // Validate on submit
        form.addEventListener('submit', (e) => {
            const isValid = FormValidator.validateForm(form);
            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();

                // Focus first invalid field
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }

                showNotification('Vui lòng kiểm tra lại thông tin nhập', 'error');
            }
        });
    });
}

// =====================================================
// AUTOCOMPLETE SEARCH
// =====================================================
let autocompleteTimeout = null;

function initAutocomplete() {
    const searchInputs = document.querySelectorAll('.search-autocomplete, input[name="search"]');

    searchInputs.forEach(input => {
        // Find the correct wrapper for dropdown
        // If input is inside .input-group, use that; otherwise use parentElement
        const wrapper = input.closest('.input-group') || input.parentElement;

        // Create dropdown container
        let dropdown = wrapper.querySelector('.autocomplete-dropdown');
        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'autocomplete-dropdown';
            wrapper.style.position = 'relative';
            wrapper.appendChild(dropdown);
        }

        // Input event
        input.addEventListener('input', function () {
            const query = this.value.trim();

            // Clear previous timeout
            if (autocompleteTimeout) {
                clearTimeout(autocompleteTimeout);
            }

            // Hide dropdown if query is too short
            if (query.length < 2) {
                dropdown.innerHTML = '';
                dropdown.style.display = 'none';
                return;
            }

            // Debounce search
            autocompleteTimeout = setTimeout(() => {
                searchAutocomplete(query, dropdown, input);
            }, 300);
        });

        // Hide dropdown on blur (with delay to allow click)
        input.addEventListener('blur', function () {
            setTimeout(() => {
                dropdown.style.display = 'none';
            }, 200);
        });

        // Show dropdown on focus if has results
        input.addEventListener('focus', function () {
            if (dropdown.innerHTML.trim() !== '') {
                dropdown.style.display = 'block';
            }
        });

        // Hide dropdown on scroll
        window.addEventListener('scroll', function () {
            dropdown.style.display = 'none';
        });
    });
}

// Position dropdown for fixed positioning
function positionDropdown(input, dropdown) {
    const rect = input.getBoundingClientRect();
    const wrapper = input.closest('.input-group') || input.parentElement;
    const wrapperRect = wrapper.getBoundingClientRect();

    dropdown.style.top = (wrapperRect.bottom + 8) + 'px';
    dropdown.style.left = wrapperRect.left + 'px';
    dropdown.style.width = wrapperRect.width + 'px';
}

function escapeHtml(text) {
    if (!text) return text;
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function searchAutocomplete(query, dropdown, input) {
    fetch(`api/search.php?q=${encodeURIComponent(query)}&limit=5`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.results.length > 0) {
                let html = '';
                data.results.forEach(product => {
                    const imageHtml = product.image
                        ? `<img src="${product.image}" alt="${escapeHtml(product.name)}">`
                        : `<div class="no-image"><i class="bi bi-phone"></i></div>`;

                    html += `
                        <a href="${product.url}" class="autocomplete-item">
                            <div class="autocomplete-image">${imageHtml}</div>
                            <div class="autocomplete-info">
                                <div class="autocomplete-name">${highlightMatch(escapeHtml(product.name), query)}</div>
                                <div class="autocomplete-price">${product.price}</div>
                            </div>
                        </a>
                    `;
                });

                // Add "View all results" link
                html += `
                    <a href="products.php?search=${encodeURIComponent(query)}" class="autocomplete-view-all">
                        Xem tất cả kết quả cho "${escapeHtml(query)}"
                    </a>
                `;

                dropdown.innerHTML = html;
                dropdown.style.display = 'block';
            } else {
                dropdown.innerHTML = '<div class="autocomplete-empty">Không tìm thấy sản phẩm</div>';
                dropdown.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Autocomplete error:', error);
            dropdown.style.display = 'none';
        });
}

function highlightMatch(text, query) {
    // Escape special regex characters in query to prevent errors
    const safeQuery = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const regex = new RegExp(`(${safeQuery})`, 'gi');
    return text.replace(regex, '<strong>$1</strong>');
}

// =====================================================
// INFINITE SCROLL
// =====================================================
let isLoading = false;
let currentPage = 1;
let hasMore = true;
let infiniteScrollContainer = null;

function initInfiniteScroll() {
    infiniteScrollContainer = document.getElementById('products-grid');

    if (!infiniteScrollContainer) return;

    // Check if infinite scroll is enabled for this page
    if (!infiniteScrollContainer.dataset.infiniteScroll) return;

    // Get initial state
    currentPage = parseInt(infiniteScrollContainer.dataset.currentPage) || 1;
    hasMore = infiniteScrollContainer.dataset.hasMore === 'true';

    // Create load more button (optional, for manual trigger)
    const loadMoreBtn = document.getElementById('load-more-btn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', loadMoreProducts);
    }

    // Scroll event for auto-loading
    window.addEventListener('scroll', handleScroll);
}

function handleScroll() {
    if (isLoading || !hasMore) return;

    const scrollPosition = window.innerHeight + window.scrollY;
    const documentHeight = document.documentElement.scrollHeight;

    // Load more when 300px from bottom
    if (scrollPosition >= documentHeight - 300) {
        loadMoreProducts();
    }
}

function loadMoreProducts() {
    if (isLoading || !hasMore) return;

    isLoading = true;
    currentPage++;

    // Show loading indicator
    const loadingIndicator = document.getElementById('loading-indicator');
    if (loadingIndicator) {
        loadingIndicator.style.display = 'block';
    }

    // Get current filters from URL
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('page', currentPage);

    fetch(`api/products.php?${urlParams.toString()}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.products.length > 0) {
                // Append new products
                data.products.forEach(product => {
                    const productHtml = createProductCard(product);
                    infiniteScrollContainer.insertAdjacentHTML('beforeend', productHtml);
                });

                hasMore = data.has_more;

                // Update load more button
                const loadMoreBtn = document.getElementById('load-more-btn');
                if (loadMoreBtn) {
                    if (!hasMore) {
                        loadMoreBtn.style.display = 'none';
                    }
                }
            } else {
                hasMore = false;
            }
        })
        .catch(error => {
            console.error('Load more error:', error);
            currentPage--; // Revert page
        })
        .finally(() => {
            isLoading = false;
            if (loadingIndicator) {
                loadingIndicator.style.display = 'none';
            }
        });
}

function createProductCard(product) {
    const discountBadge = product.discount > 0
        ? `<span class="product-sale-badge">-${product.discount}%</span>`
        : '';

    const imageHtml = product.image
        ? `<img src="${product.image}" class="card-img-top" alt="${product.name}" onerror="this.src='assets/images/no-image.jpg'">`
        : `<div class="card-img-top d-flex align-items-center justify-content-center" style="height: 280px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);"><i class="bi bi-phone" style="font-size: 5rem; color: #c3cfe2;"></i></div>`;

    const priceHtml = product.sale_price
        ? `${product.price_formatted}<span class="product-price-old">${product.original_price_formatted}</span>`
        : product.price_formatted;

    const ratingHtml = generateRatingStars(product.rating, product.rating_count);

    const buttonHtml = product.stock > 0
        ? `<button class="btn btn-primary w-100" onclick="addToCart(${product.id})"><i class="bi bi-cart-plus"></i> Thêm vào giỏ</button>`
        : `<button class="btn btn-secondary w-100" disabled>Hết hàng</button>`;

    return `
        <div class="col-lg-4 col-md-6 product-item" data-aos="fade-up">
            <div class="card product-card">
                ${discountBadge}
                <a href="${product.url}">
                    ${imageHtml}
                </a>
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="${product.url}" class="text-decoration-none text-dark">
                            ${product.name}
                        </a>
                    </h5>
                    <div class="product-price">
                        ${priceHtml}
                    </div>
                    <div class="mt-2">
                        ${ratingHtml}
                    </div>
                    <div class="mt-3">
                        ${buttonHtml}
                    </div>
                </div>
            </div>
        </div>
    `;
}

function generateRatingStars(rating, count) {
    let stars = '<div class="rating">';
    for (let i = 1; i <= 5; i++) {
        stars += `<i class="bi bi-star${i <= Math.round(rating) ? '-fill' : ''}"></i>`;
    }
    stars += `<small class="text-muted">(${count})</small></div>`;
    return stars;
}
