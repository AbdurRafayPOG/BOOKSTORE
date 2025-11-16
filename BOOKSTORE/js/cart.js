/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */



class Cart {
    constructor() {
        this.cartItems = [];
        this.loadCart();
        this.updateCartUI();
        this.setupEventListeners();
    }
    
    loadCart() {
        const cartData = localStorage.getItem('cart');
        if (cartData) {
            this.cartItems = JSON.parse(cartData);
        }
    }
    
    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cartItems));
    }
    
    addItem(bookId, title, price, image, quantity = 1) {
        const existingItem = this.cartItems.find(item => item.id === bookId);
        
        if (existingItem) {
            existingItem.quantity += quantity;
            existingItem.totalPrice = existingItem.quantity * existingItem.price;
        } else {
            this.cartItems.push({
                id: bookId,
                title: title,
                price: price,
                image: image,
                quantity: quantity,
                totalPrice: price * quantity
            });
        }
        
        this.saveCart();
        this.updateCartUI();
        this.showAddedToCartNotification(title);
    }
    
    removeItem(bookId) {
        this.cartItems = this.cartItems.filter(item => item.id !== bookId);
        this.saveCart();
        this.updateCartUI();
    }
    
    updateQuantity(bookId, quantity) {
        const item = this.cartItems.find(item => item.id === bookId);
        if (item) {
            item.quantity = quantity;
            item.totalPrice = item.price * quantity;
            this.saveCart();
            this.updateCartUI();
        }
    }
    
    clearCart() {
        this.cartItems = [];
        this.saveCart();
        this.updateCartUI();
    }
    
    getTotal() {
        const subtotal = this.cartItems.reduce((total, item) => total + item.totalPrice, 0);
        const shippingFee = 400; // Shipping fee
        return {
            subtotal: subtotal,
            shipping: shippingFee,
            total: subtotal + shippingFee
        };
    }
    // Indian number system formatting function
    formatIndianNumber(num) {
        const number = parseFloat(num);
        if (isNaN(number)) return '0.00';

        const integerPart = Math.floor(number);
        const decimalPart = Math.round((number - integerPart) * 100);

        const integerStr = integerPart.toString();
        const length = integerStr.length;
        
        let formattedInteger;
        if (length <= 3) {
            formattedInteger = integerStr;
        } else {
            const lastThree = integerStr.substring(length - 3);
            const otherNumbers = integerStr.substring(0, length - 3);
            formattedInteger = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThree;
        }

        const formattedDecimal = decimalPart.toString().padStart(2, '0');
        
        return formattedInteger + '.' + formattedDecimal;
    }
    
    updateCartUI() {
        const cartCount = document.querySelector('.cart-count');
        const cartItemsContainer = document.querySelector('.cart-items');
        const cartTotalElement = document.querySelector('.cart-total');
        
        if (cartCount) {
            cartCount.textContent = this.cartItems.reduce((count, item) => count + item.quantity, 0);
        }
        
        if (cartItemsContainer) {
            cartItemsContainer.innerHTML = '';
            
            if (this.cartItems.length === 0) {
                cartItemsContainer.innerHTML = '<p class="empty-cart-message">Your cart is empty</p>';
            } else {
                this.cartItems.forEach(item => {
                    const cartItemElement = document.createElement('div');
                    cartItemElement.className = 'cart-item';
                    cartItemElement.innerHTML = `
                        <div class="cart-item-image">
                            <img src="${item.image}" alt="${item.title}">
                        </div>
                        <div class="cart-item-details">
                            <h4 class="cart-item-title">${item.title}</h4>
                            <p class="cart-item-price">PKR ${this.formatIndianNumber(item.price)}</p>
                            <div class="quantity-controls">
                                <input type="number" 
                                       value="${item.quantity}" 
                                       min="1" 
                                       data-book-id="${item.id}" 
                                       class="cart-item-qty">
                                <button class="remove-item button" data-book-id="${item.id}">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    `;
                    cartItemsContainer.appendChild(cartItemElement);
                });
            }
        }
        
        if (cartTotalElement) {
            const totals = this.getTotal();
            cartTotalElement.innerHTML = `
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>PKR ${this.formatIndianNumber(totals.subtotal)}</span>
                </div>
                <div class="total-row">
                    <span>Shipping:</span>
                    <span>PKR ${this.formatIndianNumber(totals.shipping)}</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total:</span>
                    <span>PKR ${this.formatIndianNumber(totals.total)}</span>
                </div>
            `;
        }
    }
    
    showAddedToCartNotification(title) {
        const notification = document.createElement('div');
        notification.className = 'notification pulse';
        notification.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <span>"${title}" added to cart!</span>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('fade-out');
            setTimeout(() => notification.remove(), 300);
        }, 2000);
    }
    
    setupEventListeners() {
        const cartButton = document.querySelector('.cart-button');
        const cartSidebar = document.querySelector('.cart-sidebar');
        const overlay = document.querySelector('.overlay');
        const closeCart = document.querySelector('.close-cart');
        if (cartButton && cartSidebar && !window.location.href.includes('checkout.php')) {
            cartButton.addEventListener('click', this.toggleCart.bind(this));
        }
        
        if (closeCart && cartSidebar) {
            closeCart.addEventListener('click', this.closeCart.bind(this));
        }
        
        if (overlay) {
            overlay.addEventListener('click', this.closeCart.bind(this));
        }
        document.addEventListener('click', this.handleCartActions.bind(this));
        document.addEventListener('change', this.handleCartChanges.bind(this));
    }
    
    toggleCart() {
        const cartSidebar = document.querySelector('.cart-sidebar');
        const overlay = document.querySelector('.overlay');
        
        if (cartSidebar && overlay) {
            cartSidebar.classList.toggle('open');
            if (cartSidebar.classList.contains('open')) {
                overlay.style.display = 'block';
                document.body.style.overflow = 'hidden';
            } else {
                overlay.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }
    }
    
    closeCart() {
        const cartSidebar = document.querySelector('.cart-sidebar');
        const overlay = document.querySelector('.overlay');
        
        if (cartSidebar && overlay) {
            cartSidebar.classList.remove('open');
            overlay.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
    
    handleCartActions(e) {
        // Add to cart functionality
        if (e.target.classList.contains('add-to-cart') || 
            e.target.closest('.add-to-cart')) {
            const button = e.target.classList.contains('add-to-cart') ? 
                          e.target : e.target.closest('.add-to-cart');
            const bookCard = button.closest('.book-card');
            
            if (bookCard) {
                const bookId = bookCard.dataset.bookId;
                const title = bookCard.querySelector('.book-title').textContent;
                const priceText = bookCard.querySelector('.book-price').textContent;
                const price = parseFloat(priceText.replace(/[^\d.]/g, ''));
                const image = bookCard.querySelector('.book-image img').src;
                const quantityInput = bookCard.querySelector('.quantity-input');
                const quantity = quantityInput ? parseInt(quantityInput.value) || 1 : 1;
                this.addItem(bookId, title, price, image, quantity);
            }
        }
         if (e.target.classList.contains('remove-item') || 
            e.target.closest('.remove-item')) {
            const button = e.target.classList.contains('remove-item') ? 
                          e.target : e.target.closest('.remove-item');
            const bookId = button.dataset.bookId;
            this.removeItem(bookId);
        }
        if (e.target.classList.contains('clear-cart') || 
            e.target.closest('.clear-cart')) {
            this.clearCart();
        }
    }
    
    handleCartChanges(e) {
        if (e.target.classList.contains('cart-item-qty')) {
            const bookId = e.target.dataset.bookId;
            const quantity = parseInt(e.target.value) || 1;
            if (quantity < 1) {
                e.target.value = 1;
                this.updateQuantity(bookId, 1);
            } else {
                this.updateQuantity(bookId, quantity);
            }
        }
    }
}
if (!window.location.href.includes('checkout.php')) {
    const cart = new Cart();
    window.cart = cart;
} else {
    const checkoutCart = {
        loadCart: function() {
            const cartData = localStorage.getItem('cart');
            return cartData ? JSON.parse(cartData) : [];
        },
        
        formatIndianNumber: function(num) {
            const number = parseFloat(num);
            if (isNaN(number)) return '0.00';
            
            const integerPart = Math.floor(number);
            const decimalPart = Math.round((number - integerPart) * 100);
            
            const integerStr = integerPart.toString();
            const length = integerStr.length;
            
            let formattedInteger;
            if (length <= 3) {
                formattedInteger = integerStr;
            } else {
                const lastThree = integerStr.substring(length - 3);
                const otherNumbers = integerStr.substring(0, length - 3);
                formattedInteger = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThree;
            }
            
            const formattedDecimal = decimalPart.toString().padStart(2, '0');
            return formattedInteger + '.' + formattedDecimal;
        },
        
        getTotal: function(cartItems) {
            const subtotal = cartItems.reduce((total, item) => total + (item.price * item.quantity), 0);
            const shippingFee = 400;
            return {
                subtotal: subtotal,
                shipping: shippingFee,
                total: subtotal + shippingFee
            };
        }
    };
    
    window.cart = checkoutCart;
}