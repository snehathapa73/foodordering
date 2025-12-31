// Extended menu data with Nepali Rupees and new categories
const menuItems = [
    // Momo Category
    { id: 1, name: "Chicken Momo", price: 300, category: "momo", image: " chicken momo.jpg" },
    { id: 2, name: "Buff Momo", price: 260, category: "momo", image: "buff momo.jpg" },
    { id: 3, name: "Veg Momo", price: 240, category: "momo", image: " veg momo.jpg" },
    
    // Sizzlers
    { id: 4, name: "Chicken Sizzler", price: 450, category: "sizzler", image: "chicken sizzler.jpg" },
    { id: 5, name: "veg Sizzler", price: 400, category: "sizzler", image: "veg sizzler.jpg" },
    
    // Pasta
    { id: 6, name: "Spaghetti Carbonara", price: 500, category: "spaghetti", image: "Spaghetti-Carbonara.jpg" },
    { id: 7, name: "Spaghetti Bolognese", price: 460, category: "spaghetti", image: "Spaghetti-bolognese.jpg" },
    
    // Salads
    { id: 8, name: "Caesar Salad", price: 300, category: "salad", image: "caesar salad.jpg" },
    { id: 9, name: "Greek Salad", price: 340, category: "salad", image: "greek salad.jpg" },
    
    // Desserts
    { id: 10, name: "Chocolate Cake", price: 1200, category: "dessert", image: "chocolate cake.jpg" },
    { id: 11, name: "Ice Cream", price: 200, category: "dessert", image: "ice cream.jpg" },

    // Mocktails
    { id: 12, name: "Blue Lagoon Mocktails", price: 180, category: "Mocktails", image: "Blue-Lagoon.jpg" },
    { id: 13, name: " Strawberry Mocktails", price: 180, category: "Mocktails", image: "Strawberry-Mocktail.jpg" },

];

// Cart functions
function getCart() {
    return JSON.parse(localStorage.getItem('cart')) || [];
}

function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function updateCartCount() {
    const cart = getCart();
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('#cartCount').forEach(el => {
        el.textContent = totalItems;
    });
}

function addToCart(itemId) {
    const cart = getCart();
    const item = menuItems.find(m => m.id === itemId);
    const existingItem = cart.find(c => c.id === itemId);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({ ...item, quantity: 1 });
    }
    
    saveCart(cart);
    updateCartCount();
    alert('Item added to cart!');
}

function removeFromCart(itemId) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== itemId);
    saveCart(cart);
    updateCartCount();
    loadCartItems();
}

function updateQuantity(itemId, change) {
    const cart = getCart();
    const item = cart.find(c => c.id === itemId);
    
    if (item) {
        item.quantity += change;
        if (item.quantity < 1) {
            removeFromCart(itemId);
            return;
        }
    }
    
    saveCart(cart);
    updateCartCount();
    loadCartItems();
}

// Filter menu by category
function filterMenu(category) {
    const tabs = document.querySelectorAll('.category-tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
    
    const menuGrid = document.getElementById('menuGrid');
    if (!menuGrid) return;
    
    let filteredItems = menuItems;
    if (category !== 'all') {
        filteredItems = menuItems.filter(item => item.category === category);
    }
    
    menuGrid.innerHTML = filteredItems.map(item => `
        <div class="menu-item">
            <img src="${item.image}" alt="${item.name}">
            <span class="category">${item.category.toUpperCase()}</span>
            <h3>${item.name}</h3>
            <div class="price">रु ${item.price}</div>
            <button class="add-to-cart" onclick="addToCart(${item.id})">Add to Cart</button>
        </div>
    `).join('');
}

// Load menu items
function loadMenuItems() {
    const menuGrid = document.getElementById('menuGrid');
    if (!menuGrid) return;
    
    menuGrid.innerHTML = menuItems.map(item => `
        <div class="menu-item">
            <img src="${item.image}" alt="${item.name}">
            <span class="category">${item.category.toUpperCase()}</span>
            <h3>${item.name}</h3>
            <div class="price">रु ${item.price}</div>
            <button class="add-to-cart" onclick="addToCart(${item.id})">Add to Cart</button>
        </div>
    `).join('');
}

// Load cart items
function loadCartItems() {
    const cartItems = document.getElementById('cartItems');
    if (!cartItems) return;
    
    const cart = getCart();
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p>Your cart is empty</p>';
        document.getElementById('totalPrice').textContent = '0';
        return;
    }
    
    let total = 0;
    cartItems.innerHTML = cart.map(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        return `
            <div class="cart-item">
                <div>${item.name}</div>
                <div class="quantity-controls">
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                    <span>${item.quantity}</span>
                    <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                </div>
                <div>रु ${itemTotal}</div>
                <button class="remove-btn" onclick="removeFromCart(${item.id})">Remove</button>
            </div>
        `;
    }).join('');
    
    document.getElementById('totalPrice').textContent = total;
}

// Checkout function
function checkout() {
    const cart = getCart();
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    // Redirect to order.php with cart data
    const cartData = encodeURIComponent(JSON.stringify(cart));
    window.location.href = `order.php?cart=${cartData}`;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    loadMenuItems();
    loadCartItems();
});
// Authentication functions
function openLoginModal() {
    document.getElementById('loginModal').style.display = 'block';
    document.getElementById('registerModal').style.display = 'none';
}

function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
}

function openRegisterModal() {
    document.getElementById('registerModal').style.display = 'block';
    document.getElementById('loginModal').style.display = 'none';
}

function closeRegisterModal() {
    document.getElementById('registerModal').style.display = 'none';
}

function switchToRegister() {
    closeLoginModal();
    openRegisterModal();
}

function switchToLogin() {
    closeRegisterModal();
    openLoginModal();
}

// Handle login form submission
document.getElementById('loginForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;
    
    try {
        const response = await fetch('login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            closeLoginModal();
            checkAuthStatus();
        } else {
            alert(result.message);
        }
    } catch (error) {
        alert('Login failed. Please try again.');
    }
});

// Handle registration form submission
document.getElementById('registerForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const name = document.getElementById('registerName').value;
    const email = document.getElementById('registerEmail').value;
    const phone = document.getElementById('registerPhone').value;
    const address = document.getElementById('registerAddress').value;
    const password = document.getElementById('registerPassword').value;
    const confirmPassword = document.getElementById('registerConfirmPassword').value;
    
    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return;
    }
    
    try {
        const response = await fetch('register.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}&address=${encodeURIComponent(address)}&password=${encodeURIComponent(password)}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            closeRegisterModal();
            checkAuthStatus();
        } else {
            alert(result.message);
        }
    } catch (error) {
        alert('Registration failed. Please try again.');
    }
});

// Check authentication status
async function checkAuthStatus() {
    try {
        const response = await fetch('check_auth.php');
        const result = await response.json();
        
        const nav = document.querySelector('nav');
        const loginLink = nav.querySelector('a[onclick="openLoginModal()"]');
        const registerLink = nav.querySelector('a[onclick="openRegisterModal()"]');
        
        if (result.loggedIn) {
            // Replace login/register links with user info
            const userInfoDiv = document.createElement('div');
            userInfoDiv.className = 'user-info';
            userInfoDiv.innerHTML = `
                <span class="user-email">${result.user.email}</span>
                <button class="logout-btn" onclick="logout()">Logout</button>
            `;
            
            loginLink.parentNode.replaceChild(userInfoDiv, loginLink);
            registerLink.parentNode.removeChild(registerLink);
        } else {
            // Ensure login/register links are visible
            if (!loginLink) {
                const newLoginLink = document.createElement('a');
                newLoginLink.href = '#';
                newLoginLink.onclick = openLoginModal;
                newLoginLink.textContent = 'Login';
                nav.insertBefore(newLoginLink, nav.querySelector('a[href="cart.html"]'));
            }
            
            if (!registerLink) {
                const newRegisterLink = document.createElement('a');
                newRegisterLink.href = '#';
                newRegisterLink.onclick = openRegisterModal;
                newRegisterLink.textContent = 'Register';
                nav.insertBefore(newRegisterLink, nav.querySelector('a[href="cart.html"]'));
            }
        }
    } catch (error) {
        console.error('Error checking auth status:', error);
    }
}

// Logout function
async function logout() {
    try {
        const response = await fetch('logout.php');
        const result = await response.json();
        
        if (result.success) {
            location.reload(); // Reload page to update UI
        }
    } catch (error) {
        console.error('Logout failed:', error);
    }
}

// Update the checkout function to save order to database if user is logged in
async function checkout() {
    const cart = getCart();
    if (cart.length === 0) {
        alert('Your cart is empty!');
        return;
    }
    
    try {
        const authResponse = await fetch('check_auth.php');
        const authResult = await authResponse.json();
        
        if (authResult.loggedIn) {
            // User is logged in, proceed to order page
            const cartData = encodeURIComponent(JSON.stringify(cart));
            window.location.href = `order.php?cart=${cartData}`;
        } else {
            // User is not logged in, prompt to login
            if (confirm('Please login to continue. Would you like to login now?')) {
                openLoginModal();
            }
        }
    } catch (error) {
        console.error('Error checking auth:', error);
        // Fallback to regular checkout
        const cartData = encodeURIComponent(JSON.stringify(cart));
        window.location.href = `order.php?cart=${cartData}`;
    }
}

// Update the DOMContentLoaded event listener
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    loadMenuItems();
    loadCartItems();
    checkAuthStatus(); // Add this line
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const loginModal = document.getElementById('loginModal');
        const registerModal = document.getElementById('registerModal');
        
        if (event.target == loginModal) {
            closeLoginModal();
        }
        if (event.target == registerModal) {
            closeRegisterModal();
        }
    };
});