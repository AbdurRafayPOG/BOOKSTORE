<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Book Store'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/responsive.css">
    <link rel="stylesheet" href="./css/animations.css">
    <script src="./js/main.js" defer></script>
    <script src="./js/cart.js" defer></script>
    <script src="./js/slideshow.js" defer></script>
    <style>
        /* USER GREETING STYLES */
        .header-buttons .user-greeting {
            position: relative;
            margin-right: 20px;
            animation: popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .header-buttons .user-greeting:hover {
            transform: translateY(-3px);
        }

        .header-buttons .greeting-bubble {
            position: relative;
            background: linear-gradient(135deg, #4a6fa5 0%, #166088 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            font-size: 1rem;
            transform-origin: center;
            transition: all 0.4s ease;
            cursor: pointer;
            min-width: 200px;
            white-space: nowrap;
        }

        .header-buttons .user-greeting:hover .greeting-bubble {
            background: linear-gradient(135deg, #5a7fb5 0%, #2670a8 100%);
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            transform: scale(1.08);
        }

        .header-buttons .greeting-content {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: center;
        }

        .header-buttons .greeting-text {
            font-weight: 600;
            font-size: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            white-space: nowrap;
            transition: all 0.4s ease;
        }

        .header-buttons .user-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: #00e1ff;
            text-shadow: 0 2px 8px rgba(0, 225, 255, 0.6);
            transition: all 0.4s ease;
            white-space: nowrap;
        }

        .header-buttons .user-greeting:hover .user-name {
            color: #00ffff;
            text-shadow: 0 0 15px rgba(0, 255, 255, 0.9);
            animation: cyanGlow 1.5s ease-in-out infinite alternate;
            transform: scale(1.05);
        }

        .header-buttons .greeting-arrow {
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-top: 10px solid #166088;
            transition: all 0.3s ease;
        }

        .header-buttons .user-greeting:hover .greeting-arrow {
            border-top-color: #2670a8;
            transform: translateX(-50%) scale(1.1);
        }

        @keyframes popIn {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(10px);
            }
            80% {
                transform: scale(1.05);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes cyanGlow {
            from {
                text-shadow: 0 0 10px #00e1ff, 0 0 20px #00e1ff, 0 0 30px #00e1ff;
            }
            to {
                text-shadow: 0 0 15px #00ffff, 0 0 30px #00ffff, 0 0 45px #00ffff;
            }
        }

        @keyframes celebrate {
            0% { transform: scale(1) translateY(0); }
            25% { transform: scale(1.1) translateY(-5px) rotate(2deg); }
            50% { transform: scale(1.05) translateY(2px) rotate(-1deg); }
            75% { transform: scale(1.1) translateY(-3px) rotate(1deg); }
            100% { transform: scale(1) translateY(0) rotate(0deg); }
        }

        @keyframes textChange {
            0% { 
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
            25% { 
                transform: scale(0.9) rotate(-3deg);
                opacity: 0.8;
            }
            50% { 
                transform: scale(1.05) rotate(2deg);
                opacity: 0.9;
            }
            75% { 
                transform: scale(0.95) rotate(-1deg);
                opacity: 0.85;
            }
            100% { 
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        .text-change {
            animation: textChange 0.6s ease-in-out;
        }

        .celebrate {
            animation: celebrate 0.8s ease-in-out;
        }

        .confetti {
            position: absolute;
            width: 8px;
            height: 8px;
            background: #00e1ff;
            opacity: 0;
            pointer-events: none;
            z-index: 1001;
            border-radius: 50%;
        }

        .confetti.active {
            animation: confettiFall 1.5s ease-out forwards;
        }

        @keyframes confettiFall {
            0% {
                transform: translateY(0) rotate(0deg) scale(1);
                opacity: 1;
            }
            70% {
                transform: translateY(120px) rotate(250deg) scale(1.1);
                opacity: 0.7;
            }
            100% {
                transform: translateY(150px) rotate(360deg) scale(0);
                opacity: 0;
            }
        }
        
        .header-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-buttons .button {
            border-radius: 25px;
            padding: 10px 20px;
            white-space: nowrap;
            font-weight: 600;
        }
        
        .cart-button {
            border-radius: 25px;
            padding: 10px 20px;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            gap: 20px;
            min-height: 70px;
        }
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 380px;
            height: 100%;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
            transition: right 0.3s ease;
            z-index: 10002;
            overflow-y: auto;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0;
            padding: 20px;
            background: linear-gradient(135deg, #003366 0%, #166088 100%);
            color: white;
        }

        .cart-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .cart-title i {
            font-size: 1.8rem;
            color: #ffffffff;
        }

        .cart-items {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            max-height: calc(100vh - 200px);
        }

        .cart-item {
            display: flex;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #dee2e6;
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .cart-item-image {
            width: 80px;
            height: 100px;
            margin-right: 1rem;
            border-radius: 8px;
            overflow: hidden;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #003366;
            font-size: 1rem;
        }

        .cart-item-price {
            color: #166088;
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

    .cart-item-qty {
        color: #000000 !important;
        background-color: #ffffff !important;
        border: 2px solid #003366 !important;
        width: 60px !important;
        padding: 5px !important;
        border-radius: 6px !important;
        text-align: center !important;
        font-weight: 600 !important;
    }
        .remove-item {
            background: linear-gradient(135deg, #b31217 0%, #e52d27 100%) !important;
            color: white !important;
            border: none !important;
            padding: 6px 12px !important;
            border-radius: 6px !important;
            cursor: pointer !important;
            font-size: 0.9rem !important;
            transition: all 0.3s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 5px !important;
            font-weight: 600 !important;
        }

        .remove-item:hover {
            background: linear-gradient(135deg, #ff1e2d 0%, #ff4d4d 100%) !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(255, 30, 45, 0.4) !important;
        }

        .cart-total {
            padding: 20px;
            background: white;
            border-top: 2px solid #e9ecef;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #dee2e6;
        }

        .total-row:last-child {
            border-bottom: none;
        }

        .grand-total {
            font-weight: 700;
            font-size: 1.2rem;
            color: #003366;
            border-top: 2px solid #003366;
            padding-top: 10px;
            margin-top: 10px;
        }

        .cart-actions {
            display: flex;
            gap: 10px;
            padding: 20px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }

        .cart-actions .button {
            flex: 1;
            text-align: center;
            padding: 12px;
            font-weight: 600;
        }

        /* UPDATED: Empty cart button with working styles */
        .clear-cart {
            background: linear-gradient(135deg, #b31217 0%, #e52d27 100%) !important;
            color: #fff !important;
            border: 2px solid transparent !important;
            transition: all 0.3s ease !important;
            padding: 12px !important;
            border-radius: 25px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            cursor: pointer !important;
            font-size: 1rem !important;
            min-height: 45px !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
            flex: 1 !important;
            text-align: center !important;
        }
        .clear-cart:hover {
            background: linear-gradient(135deg, #ff1e2d 0%, #ff4d4d 100%) !important;
            color: #fff !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(255, 30, 45, 0.55) !important;
            border-color: #ff1e2d !important;
        }

        .close-cart {
            background: none;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: white;
            padding: 5px;
            border-radius: 50%;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-cart:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.1);
        }

        .empty-cart-message {
            text-align: center;
            color: #000000ff;
            font-style: italic;
            padding: 40px 20px;
            background: white;
            border-radius: 10px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php"><img src="./image/assets/logo.jpg" alt="Book Store Logo"></a>
            
            <div class="header-buttons">
                <?php if(isset($_SESSION['id'])): ?>
                    <?php if(isset($_SESSION['name'])): ?>
                        <div class="user-greeting">
                            <div class="greeting-bubble">
                                <div class="greeting-content">
                                    <span class="greeting-text">
                                        <?php 
                                        if (isset($_SESSION['first_login']) && $_SESSION['first_login'] === true) {
                                            echo "Welcome!";
                                            unset($_SESSION['first_login']);
                                        } else {
                                            echo "Welcome Back!";
                                        }
                                        ?>
                                    </span>
                                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
                                </div>
                                <div class="greeting-arrow"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <a href="edituser.php" class="button">Edit Profile</a>
                    <a href="logout.php" class="button">Logout</a>
                <?php else: ?>
                    <a href="register.php" class="button">Register</a>
                    <a href="login.php" class="button">Login</a>
                <?php endif; ?>
                
                <button class="button cart-button">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </button>
            </div>
        </div>
    </header>
    
    <div class="overlay"></div>
    
    <div class="cart-sidebar">
        <div class="cart-header">
            <h2 class="cart-title">
                <i class="fas fa-shopping-cart"></i> Your Cart
            </h2>
            <button class="close-cart">&times;</button>
        </div>
        
        <div class="cart-items"></div>
        
        <div class="cart-total">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>PKR 0.00</span>
            </div>
            <div class="total-row">
                <span>Shipping:</span>
                <span>PKR 0.00</span>
            </div>
            <div class="total-row grand-total">
                <span>Total:</span>
                <span>PKR 0.00</span>
            </div>
        </div>
        
        <div class="cart-actions">
            <button class="button clear-cart">Empty Cart</button>
            <a href="checkout.php" class="button">Checkout</a>
        </div>
    </div>
    
    <main class="main-container">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userGreeting = document.querySelector('.user-greeting');
    if (userGreeting) {
        let clickCount = 0;
        const greetings = [
            "Welcome Back!",
            "Great to see you!",
            "Hello there!",
            "Nice to have you!",
            "Hey there!"
        ];
        
        userGreeting.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); 
            if (this.classList.contains('celebrate')) {
                return; 
            }
            clickCount++;
            this.classList.add('celebrate');
            createConfetti(this);
            const greetingText = this.querySelector('.greeting-text');
            const currentGreeting = greetings[clickCount % greetings.length];
            greetingText.classList.add('text-change');
            setTimeout(() => {
                greetingText.textContent = currentGreeting;
            }, 200);
            setTimeout(() => {
                this.classList.remove('celebrate');
                greetingText.classList.remove('text-change');
            }, 800);
        });
        function createConfetti(element) {
            const rect = element.getBoundingClientRect();
            for (let i = 0; i < 20; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * rect.width + 'px';
                confetti.style.top = '0px';
                confetti.style.background = getRandomColor();
                confetti.style.width = (Math.random() * 6 + 4) + 'px';
                confetti.style.height = (Math.random() * 6 + 4) + 'px';
                element.appendChild(confetti);
                setTimeout(() => {
                    confetti.classList.add('active');
                }, i * 50);
                  setTimeout(() => {
                    if (confetti.parentNode) {
                        confetti.remove();
                    }
                }, 1600);
            }
        }
        function getRandomColor() {
            const colors = ['#00e1ff', '#00ffff', '#4fc3f7', '#00bcd4', '#0097a7', '#80deea', '#26c6da', '#00acc1'];
            return colors[Math.floor(Math.random() * colors.length)];
        }
    }
});
</script>