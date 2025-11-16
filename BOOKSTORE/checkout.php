<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<?php
session_start();

if(!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
function formatIndianNumber($number) {
    $number = floatval($number);
    if ($number == 0) return '0.00';
    
    $integer_part = floor($number);
    $decimal_part = round(($number - $integer_part) * 100);
    
    $last_three = substr($integer_part, -3);
    $other_numbers = ($integer_part > 999) ? substr($integer_part, 0, -3) : '';
    
    if ($other_numbers != '') {
        $formatted = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $other_numbers) . "," . $last_three;
    } else {
        $formatted = $last_three;
    }
    
    return $formatted . '.' . str_pad($decimal_part, 2, '0', STR_PAD_LEFT);
}

function generateReceiptNumber($customerID) {
    $prefix = "BH";
    $datePart = date('Ymd');
    $customerPart = str_pad($customerID, 4, '0', STR_PAD_LEFT);
    $randomPart = strtoupper(substr(uniqid(), -6));
    
    return $prefix . $datePart . $customerPart . $randomPart;
}

$servername = "localhost:3307";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$sql = "USE bookstore";
$conn->query($sql);

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_data'])) {
    $cartData = json_decode($_POST['cart_data'], true);
    
    if(empty($cartData)) {
        $empty_cart = true;
    } else {
        $sql = "SELECT CustomerID from customer WHERE UserID = ".$_SESSION['id']."";
        $result = $conn->query($sql);
        
        if($result->num_rows == 0) {
            echo '<div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h2>Customer Not Found</h2>
                <p>We couldn\'t find your customer information.</p>
                <a href="contact.php" class="button">
                    <i class="fas fa-headset"></i> Contact Support
                </a>
            </div>';
            exit();
        }

        $row = $result->fetch_assoc();
        $cID = $row['CustomerID'];

        $receiptNo = generateReceiptNumber($cID);
        
        $subtotal = 0;
        $shippingFee = 400;

        foreach($cartData as $item) {
            $bookId = $item['id'];
            $quantity = $item['quantity'];
            $totalPrice = $item['totalPrice'];
            $subtotal += $totalPrice;
            
            $grandTotal = $subtotal + $shippingFee;

            $insertSql = "INSERT INTO `order` (CustomerID, BookID, DatePurchase, Quantity, TotalPrice, ShippingFee, GrandTotal, Status, ReceiptNo) 
                         VALUES (".$cID.", '".$bookId."', CURRENT_TIME, ".$quantity.", ".$totalPrice.", $shippingFee, $grandTotal, 'N', '".$receiptNo."')";
            $conn->query($insertSql);
        }

        $sql = "SELECT customer.CustomerID, customer.CustomerName, customer.CustomerIC, customer.CustomerGender, customer.CustomerAddress, customer.CustomerEmail, customer.CustomerPhone, 
                       book.BookTitle, book.Price, book.Image, `order`.`DatePurchase`, `order`.`Quantity`, `order`.`TotalPrice`, `order`.`ShippingFee`, `order`.`GrandTotal`, `order`.`ReceiptNo`
                FROM customer, book, `order`
                WHERE `order`.`CustomerID` = customer.CustomerID 
                AND `order`.`BookID` = book.BookID 
                AND `order`.`Status` = 'N' 
                AND `order`.`CustomerID` = ".$cID."";
        $result = $conn->query($sql);

        $sql = "UPDATE `order` SET Status = 'y' WHERE CustomerID = ".$cID." AND Status = 'N'";
        $conn->query($sql);

        $order = $result->fetch_assoc();
        $result->data_seek(0);

        $formattedTime = date("Y-m-d h:i:s A", strtotime($order['DatePurchase']));

        $orderDate = strtotime($order['DatePurchase']);
        $minDeliveryDate = date("M j, Y", strtotime('+4 days', $orderDate));
        $maxDeliveryDate = date("M j, Y", strtotime('+7 days', $orderDate));
        $expectedDeliveryRange = $minDeliveryDate . " - " . $maxDeliveryDate;

        $_SESSION['last_order_data'] = [
            'customer_id' => $order['CustomerID'],
            'order_date' => $order['DatePurchase'],
            'formatted_time' => $formattedTime,
            'delivery_range' => $expectedDeliveryRange,
            'receipt_no' => $receiptNo
        ];
    }
} else {

    $sql = "SELECT COUNT(*) as count FROM cart";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if($row['count'] == 0) {
        $empty_cart = true;
    } else {
        // Original database cart processing code here...
        // (Keep your original database cart processing as fallback)
    }
}

$pageTitle = "Checkout | Bookhaven";
include 'includes/header.php';
?>

<!-- Checkout Page Specific Styles -->
<style>
    :root {
        --primary:#003366;
        --secondary: #166088;
        --accent: #4fc3f7;
        --light: #f8f9fa;
        --dark: #212529;
        --success: #28a745;
        --warning: #ffc107;
    }
    
    .checkout-body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #ffffff;
        background-image: url('./image/assets/bg.gif');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        color: var(--dark);
        line-height: 1.6;
        position: relative;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        overflow-x: hidden;
    }

    .checkout-container-wrapper {
        position: relative;
        z-index: 1;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .checkout-main-container {
        max-width: 1600px;
        margin: 0 auto;
        padding: 15px;
        flex: 1;
        display: flex;
        flex-direction: column;
        height: calc(100vh - 100px);
    }
    
    .checkout-content-container {
        display: flex;
        flex-wrap: nowrap;
        gap: 30px;
        margin-top: 15px;
        flex: 1;
        height: 100%;
        min-height: 0;
    }
    
    .checkout-order-summary {
        flex: 1;
        min-width: 600px;
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }
    
    .checkout-order-details {
        flex: 1;
        min-width: 600px;
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }
    
    .checkout-h2 {
        color: var(--secondary);
        margin-bottom: 20px;
        font-size: 24px;
        position: relative;
        padding-bottom: 10px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .checkout-h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(135deg, var(--accent) 0%, var(--primary) 100%);
        border-radius: 3px;
    }
    
    .checkout-h2 i {
        color: var(--accent);
        font-size: 22px;
    }
    
    /* Order Items Layout */
    .checkout-order-items {
        flex: 1;
        margin-bottom: 15px;
        overflow-y: auto;
        max-height: calc(100% - 200px);
        background-color: #ffffff;
    }
    
    .checkout-order-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
        gap: 20px;
        background-color: #ffffff;
    }
    
    .checkout-order-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .checkout-order-item-img {
        width: 80px;
        height: 110px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        flex-shrink: 0;
    }
    
    .checkout-order-item-details {
        flex: 1;
        min-width: 0;
        background-color: #ffffff;
    }
    
    .checkout-order-item-title {
        font-weight: 700;
        margin-bottom: 8px;
        font-size: 1.1rem;
        color: var(--dark);
        line-height: 1.3;
    }
    
    .checkout-order-item-price {
        color: var(--primary);
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 6px;
    }
    
    .checkout-order-item-qty {
        color: #666;
        font-size: 0.9rem;
        font-weight: 500;
        background: #f8f9fa;
        padding: 4px 12px;
        border-radius: 20px;
        display: inline-block;
    }
    
    /* Customer Information Layout */
    .checkout-customer-info {
        margin-bottom: 15px;
        flex: 1;
        overflow-y: auto;
        max-height: calc(100% - 200px);
        background-color: #ffffff;
    }
    
    .checkout-info-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        border-left: 4px solid var(--accent);
    }
    
    .checkout-info-section:last-child {
        margin-bottom: 0;
    }
    
    .checkout-info-row {
        display: flex;
        margin-bottom: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #e9ecef;
        align-items: flex-start;
        min-height: 30px;
        background-color: #f8f9fa;
    }
    
    .checkout-info-row:last-child {
        border-bottom: none;
    }
    
    .checkout-info-label {
        font-weight: 600;
        width: 180px;
        color: #555;
        flex-shrink: 0;
        font-size: 0.95rem;
    }
    
    .checkout-info-value {
        flex: 1;
        color: var(--dark);
        font-weight: 500;
        font-size: 0.95rem;
        word-break: break-word;
        min-width: 0;
        overflow-wrap: break-word;
    }
    
    /* Order Summary Total Section */
    .checkout-order-summary .checkout-total-summary {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px;
        border-radius: 12px;
        margin-top: auto;
        border: 1px solid #dee2e6;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        flex-shrink: 0;
    }
    
    .checkout-order-summary .checkout-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px dashed #ced4da;
    }
    
    .checkout-order-summary .checkout-total-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .checkout-order-summary .checkout-total-label {
        font-weight: 600;
        font-size: 1rem;
        color: var(--dark);
    }
    
    .checkout-order-summary .checkout-total-amount {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--primary);
    }
    
    .checkout-order-summary .grand-total {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        margin: 15px -20px -20px -20px;
        padding: 20px;
        border-radius: 12px;
    }
    
    .checkout-order-summary .grand-total .checkout-total-label {
        font-size: 1.1rem;
        color: white;
    }
    
    .checkout-order-summary .grand-total .checkout-total-amount {
        font-size: 1.3rem;
        color: var(--accent);
    }
    
    .checkout-success-message {
        text-align: center;
        padding: 10px 15px;
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
        border-top: 5px solid var(--success);
        flex-shrink: 0;
    }
    
    .checkout-success-icon {
        font-size: 60px;
        color: var(--success);
        margin-bottom: 15px;
        animation: bounce 1s ease;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .checkout-success-icon:hover {
        transform: scale(1.2) rotate(5deg);
        color: #20c997;
        filter: drop-shadow(0 5px 15px rgba(40, 167, 69, 0.4));
    }
    
    .checkout-success-icon:active {
        transform: scale(0.95) rotate(-5deg);
        transition: all 0.1s ease;
    }
    
    .checkout-success-icon.pulse {
        animation: pulse 0.5s ease;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
        40% {transform: translateY(-10px);}
        60% {transform: translateY(-5px);}
    }
    
    @keyframes pulse {
        0% {transform: scale(1);}
        50% {transform: scale(1.3);}
        100% {transform: scale(1);}
    }
    
    .checkout-success-message h2 {
        color: var(--success);
        margin-bottom: 10px;
        font-size: 1.8rem;
        font-weight: 700;
    }
    
    .checkout-success-message p {
        color: #666;
        font-size: 1rem;
        margin-bottom: 15px;
        line-height: 1.5;
    }
    
    .checkout-empty-cart {
        text-align: center;
        padding: 60px 30px;
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin: 30px auto;
        max-width: 500px;
        border: 1px solid #e9ecef;
        flex-shrink: 0;
    }
    
    .checkout-empty-cart-icon {
        font-size: 100px;
        color: #dee2e6;
        margin-bottom: 20px;
    }
    
    .checkout-empty-cart h2 {
        margin-bottom: 15px;
        color: var(--dark);
        font-size: 1.8rem;
    }
    
    .checkout-empty-cart p {
        color: #666;
        margin-bottom: 25px;
        font-size: 1rem;
    }
    
    .checkout-order-summary .checkout-subtotal-row {
        font-weight: bold;
    }
    
    .checkout-order-summary .checkout-subtotal-amount {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
    }
    
    .checkout-order-summary .checkout-shipping-row {
        font-weight: bold;
    }
    
    .checkout-order-summary .checkout-shipping-amount {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
    }

    .checkout-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 25px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
        font-size: 1rem;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 45px;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }
    
    .checkout-btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        border: 2px solid transparent;
    }
    
    .checkout-btn-primary:hover {
        background: linear-gradient(135deg, var(--accent) 0%, #00e1ff 100%);
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 225, 255, 0.4);
        border-color: var(--primary);
    }

    .checkout-btn-secondary {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        border: 2px solid transparent;
    }
    
    .checkout-btn-secondary:hover {
        background: linear-gradient(135deg, #20c997 0%, #00e1ff 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(32, 201, 151, 0.4);
    }

    .order-date-highlight {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        border: 1px solid #ffd43b;
        border-radius: 8px;
        padding: 10px 15px;
        margin: 10px 0;
        text-align: center;
        font-weight: 600;
        color: #856404;
        font-size: 0.9rem;
    }

    .section-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent 0%, var(--accent) 50%, transparent 100%);
        margin: 20px 0;
        border: none;
    }

    .button-group {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }

    .button-group .checkout-btn {
        flex: 1;
    }

    /* Scrollbar styling */
    .checkout-order-items::-webkit-scrollbar,
    .checkout-customer-info::-webkit-scrollbar {
        width: 6px;
    }

    .checkout-order-items::-webkit-scrollbar-track,
    .checkout-customer-info::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }

    .checkout-order-items::-webkit-scrollbar-thumb,
    .checkout-customer-info::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }

    .checkout-order-items::-webkit-scrollbar-thumb:hover,
    .checkout-customer-info::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    .checkout-order-item {
        transition: none;
    }
    
    .checkout-order-item-img {
        transition: none;
    }

    /* Responsive Design for All Devices */
    
    /* Mobile Phones */
    @media (max-width: 768px) {
        .checkout-content-container {
            flex-direction: column;
            gap: 20px;
        }
        
        .checkout-order-summary, .checkout-order-details {
            min-width: 100%;
            height: auto;
            max-height: none;
        }
        
        .checkout-order-items, .checkout-customer-info {
            max-height: 300px;
        }
        
        .button-group {
            flex-direction: column;
        }
        
        .button-group .checkout-btn {
            width: 100%;
        }
        
        .checkout-h2 {
            font-size: 1.3rem;
        }
    }

    /* Small Phones */
    @media (max-width: 480px) {
        .checkout-main-container {
            padding: 10px;
        }
        
        .checkout-order-summary, .checkout-order-details {
            padding: 15px;
        }
        
        .checkout-order-item {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .checkout-order-item-img {
            width: 100px;
            height: 140px;
            margin: 0 auto;
        }
        
        .checkout-info-row {
            flex-direction: column;
            gap: 5px;
        }
        
        .checkout-info-label {
            width: 100%;
            text-align: left;
        }
        
        .checkout-success-message {
            padding: 15px;
        }
        
        .checkout-success-message h2 {
            font-size: 1.4rem;
        }
    }

    /* Very Small Phones */
    @media (max-width: 374px) {
        .checkout-main-container {
            padding: 8px;
        }
        
        .checkout-order-summary, .checkout-order-details {
            padding: 12px;
        }
        
        .checkout-h2 {
            font-size: 1.1rem;
        }
        
        .checkout-order-item-title {
            font-size: 1rem;
        }
        
        .checkout-order-item-price {
            font-size: 1rem;
        }
        
        .button-group {
            gap: 10px;
        }
    }

    /* Tablets */
    @media (min-width: 769px) and (max-width: 1024px) {
        .checkout-content-container {
            gap: 25px;
        }
        
        .checkout-order-summary, .checkout-order-details {
            min-width: calc(50% - 12.5px);
            padding: 20px;
        }
    }

    /* Large Screens */
    @media (min-width: 1025px) {
        .checkout-content-container {
            gap: 30px;
        }
        
        .checkout-order-summary, .checkout-order-details {
            min-width: calc(50% - 15px);
            padding: 25px;
        }
    }

    /* Specific Device Optimizations */
    
    /* iPhone SE */
    @media (width: 375px) and (height: 667px) {
        .checkout-main-container {
            padding: 8px;
        }
        
        .checkout-order-items, .checkout-customer-info {
            max-height: 200px;
        }
    }

    /* iPad Pro */
    @media (width: 1024px) and (height: 1366px) {
        .checkout-order-items, .checkout-customer-info {
            max-height: 500px;
        }
    }

    /* Surface Duo */
    @media (width: 540px) and (height: 720px) {
        .checkout-content-container {
            gap: 15px;
        }
        
        .checkout-order-summary, .checkout-order-details {
            padding: 18px;
        }
    }

    /* Nest Hub */
    @media (width: 1024px) and (height: 600px) {
        .checkout-order-items, .checkout-customer-info {
            max-height: 180px;
        }
        
        .checkout-main-container {
            height: calc(100vh - 80px);
        }
    }
</style>

</head>
<body class="checkout-body">
<div class="checkout-container-wrapper">
    
    <div class="checkout-main-container">
        <?php if(isset($empty_cart)) : ?>
            <div class="checkout-empty-cart">
                <div class="checkout-empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Your Cart is Empty</h2>
                <p>There are no items in your cart to checkout.</p>
                <a href="index.php" class="checkout-btn checkout-btn-primary">
                    <i class="fas fa-book"></i> Browse Books
                </a>
            </div>
        <?php else : ?>
            <div class="checkout-success-message">
                <div class="checkout-success-icon" id="successIcon" title="Click me!">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Order Successful!</h2>
                <p>Thank you for your purchase. Your order has been placed successfully.</p>
                <div class="order-date-highlight">
                    <i class="fas fa-receipt"></i> 
                    Receipt Number: <?php echo isset($receiptNo) ? htmlspecialchars($receiptNo) : generateReceiptNumber($cID); ?>
                </div>
                <p>You will receive a confirmation email shortly with your order details.</p>
            </div>
            
            <div class="checkout-content-container">
                <div class="checkout-order-details">
                    <h2 class="checkout-h2"><i class="fas fa-user-circle"></i> Customer Information</h2>
                    <?php if(isset($order) && $result->num_rows > 0) : ?>
                        <div class="checkout-customer-info">
                            <div class="checkout-info-section">
                                <h3 style="color: var(--primary); margin-bottom: 12px; font-size: 1.1rem;">
                                    <i class="fas fa-id-card"></i> Personal Details
                                </h3>
                                    <div class="checkout-info-row">
                                        <span class="checkout-info-label">Customer ID:</span>
                                        <span class="checkout-info-value"><?php echo htmlspecialchars($order['CustomerID']); ?></span>
                                    </div>                  
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">Full Name:</span>
                                    <span class="checkout-info-value"><?php echo htmlspecialchars($order['CustomerName']); ?></span>
                                </div>
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">IC Number:</span>
                                    <span class="checkout-info-value"><?php echo htmlspecialchars($order['CustomerIC']); ?></span>
                                </div>
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">Gender:</span>
                                    <span class="checkout-info-value"><?php echo htmlspecialchars($order['CustomerGender']); ?></span>
                                </div>
                                
                            </div>
                            
                            <div class="checkout-info-section">
                                <h3 style="color: var(--primary); margin-bottom: 12px; font-size: 1.1rem;">
                                    <i class="fas fa-address-book"></i> Contact Information
                                </h3>
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">Email Address:</span>
                                    <span class="checkout-info-value"><?php echo htmlspecialchars($order['CustomerEmail']); ?></span>
                                </div>
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">Phone Number:</span>
                                    <span class="checkout-info-value"><?php echo htmlspecialchars($order['CustomerPhone']); ?></span>
                                </div>
                            </div>
                            
                            <div class="checkout-info-section">
                                <h3 style="color: var(--primary); margin-bottom: 12px; font-size: 1.1rem;">
                                    <i class="fas fa-truck"></i> Delivery Information
                                </h3>
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">Delivery Address:</span>
                                    <span class="checkout-info-value"><?php echo htmlspecialchars($order['CustomerAddress']); ?></span>
                                </div>
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">Order Date:</span>
                                    <span class="checkout-info-value"><?php echo htmlspecialchars($formattedTime); ?></span>
                                </div>
                                <div class="checkout-info-row">
                                    <span class="checkout-info-label">Estimated Delivery:</span>
                                    <span class="checkout-info-value"><?php echo isset($expectedDeliveryRange) ? htmlspecialchars($expectedDeliveryRange) : 'Within 4-7 business days'; ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="checkout-order-summary">
                    <h2 class="checkout-h2"><i class="fas fa-book-open"></i> Order Summary</h2>
                    
                    <div class="checkout-order-items">
                        <?php if(isset($result)) : ?>
                            <?php while($row = $result->fetch_assoc()) : ?>
                                <div class="checkout-order-item">
                                    <img src="<?php echo htmlspecialchars($row['Image']); ?>" alt="<?php echo htmlspecialchars($row['BookTitle']); ?>" class="checkout-order-item-img">
                                    <div class="checkout-order-item-details">
                                        <div class="checkout-order-item-title"><?php echo htmlspecialchars($row['BookTitle']); ?></div>
                                        <div class="checkout-order-item-price">PKR <?php echo formatIndianNumber($row['Price']); ?></div>
                                        <div class="checkout-order-item-qty">
                                            <i class="fas fa-cube"></i> Quantity: <?php echo htmlspecialchars($row['Quantity']); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                    
                    <hr class="section-divider">
                    
                    <div class="checkout-total-summary">
                        <div class="checkout-total-row checkout-subtotal-row">
                            <span class="checkout-total-label">Subtotal:</span>
                            <span class="checkout-subtotal-amount">PKR <?php echo isset($order) ? formatIndianNumber($order['GrandTotal'] - $order['ShippingFee']) : '0.00'; ?></span>
                        </div>
                        <div class="checkout-total-row checkout-shipping-row">
                            <span class="checkout-total-label">Shipping Fee:</span>
                            <span class="checkout-shipping-amount">PKR <?php echo isset($order) ? formatIndianNumber($order['ShippingFee']) : formatIndianNumber(400); ?></span>
                        </div>
                        <div class="checkout-total-row grand-total">
                            <span class="checkout-total-label">Total Amount:</span>
                            <span class="checkout-total-amount">PKR <?php echo isset($order) ? formatIndianNumber($order['GrandTotal']) : formatIndianNumber(400); ?></span>
                        </div>
                    </div>
                    
                    <div class="button-group">
                            <a href="generate_pdf.php" class="checkout-btn checkout-btn-secondary" target="_blank">
                                <i class="fas fa-file-pdf"></i> Download Receipt PDF
                            </a>
                        <a href="index.php" class="checkout-btn checkout-btn-primary">
                            <i class="fas fa-shopping-bag"></i> Continue Shopping
                        </a>

                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const successIcon = document.getElementById('successIcon');
        
        if (successIcon) {
            successIcon.addEventListener('click', function() {
                this.classList.add('pulse');
                setTimeout(() => {
                    this.classList.remove('pulse');
                }, 500);
            });
            successIcon.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.2) rotate(5deg)';
            });
            
            successIcon.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotate(0deg)';
            });
        }
        const cartData = localStorage.getItem('cart');
        if (cartData) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'cart_data';
            input.value = cartData;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
            localStorage.removeItem('cart');
        }
    });
</script>

<?php include 'includes/footer.php'; ?>