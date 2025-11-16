<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<?php
session_start();
// Redirect non-logged-in users
if(!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
// Database connection
$servername = "localhost:3307";
$username = "root";
$password = "";

$conn = new mysqli($servername, $username, $password); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$sql = "USE bookstore";
$conn->query($sql);
// Get customer ID
$sql = "SELECT CustomerID from customer WHERE UserID = ".$_SESSION['id']."";
$result = $conn->query($sql);

if($result->num_rows == 0) {
    die("Customer not found");
}

$row = $result->fetch_assoc();
$cID = $row['CustomerID'];

$receiptNo = null;
if(isset($_SESSION['last_order_data']) && isset($_SESSION['last_order_data']['receipt_no'])) {
    $receiptNo = $_SESSION['last_order_data']['receipt_no'];
}

if($receiptNo) {
    $sql = "SELECT customer.CustomerName, customer.CustomerIC, customer.CustomerGender, customer.CustomerAddress, customer.CustomerEmail, customer.CustomerPhone, 
                   book.BookTitle, book.Price, book.Image, `order`.`DatePurchase`, `order`.`Quantity`, `order`.`TotalPrice`, `order`.`ShippingFee`, `order`.`GrandTotal`,
                   `order`.`OrderID`, `order`.`ReceiptNo`
            FROM customer, book, `order`
            WHERE `order`.`CustomerID` = customer.CustomerID 
            AND `order`.`BookID` = book.BookID 
            AND `order`.`CustomerID` = ".$cID."
            AND `order`.`ReceiptNo` = '".$receiptNo."'
            ORDER BY `order`.`OrderID` DESC";
} else {
    $sql = "SELECT customer.CustomerName, customer.CustomerIC, customer.CustomerGender, customer.CustomerAddress, customer.CustomerEmail, customer.CustomerPhone, 
                   book.BookTitle, book.Price, book.Image, `order`.`DatePurchase`, `order`.`Quantity`, `order`.`TotalPrice`, `order`.`ShippingFee`, `order`.`GrandTotal`,
                   `order`.`OrderID`, `order`.`ReceiptNo`
            FROM customer, book, `order`
            WHERE `order`.`CustomerID` = customer.CustomerID 
            AND `order`.`BookID` = book.BookID 
            AND `order`.`CustomerID` = ".$cID."
            ORDER BY `order`.`DatePurchase` DESC, `order`.`OrderID` DESC
            LIMIT 10";
}

$result = $conn->query($sql);
if($result->num_rows == 0) {
    die("No orders found");
}
$orderItems = [];
$subtotal = 0;
$grandTotal = 0;
$shippingFee = 0;
$customerInfo = null;
$receiptNoFromDB = null;

while($row = $result->fetch_assoc()) {
    $orderItems[] = $row;
    $subtotal += $row['TotalPrice'];
    $grandTotal = $row['GrandTotal'];
    $shippingFee = $row['ShippingFee'];
    $receiptNoFromDB = $row['ReceiptNo'];
    if ($customerInfo === null) {
        $customerInfo = [
            'CustomerName' => $row['CustomerName'],
            'CustomerIC' => $row['CustomerIC'],
            'CustomerGender' => $row['CustomerGender'],
            'CustomerAddress' => $row['CustomerAddress'],
            'CustomerEmail' => $row['CustomerEmail'],
            'CustomerPhone' => $row['CustomerPhone'],
            'DatePurchase' => $row['DatePurchase']
        ];
    }
}
$finalReceiptNo = $receiptNoFromDB ?: (isset($_SESSION['last_order_data']['receipt_no']) ? $_SESSION['last_order_data']['receipt_no'] : "BH" . date('Ymd') . $cID);
$orderDate = strtotime($customerInfo['DatePurchase']);
$minDeliveryDate = date("M j, Y", strtotime('+4 days', $orderDate));
$maxDeliveryDate = date("M j, Y", strtotime('+7 days', $orderDate));
$expectedDeliveryRange = $minDeliveryDate . " - " . $maxDeliveryDate;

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

function imageToBase64($imagePath) {

    $cleanPath = ltrim($imagePath, './');

    if (file_exists($cleanPath)) {
        $imageData = file_get_contents($cleanPath);
        $imageInfo = getimagesize($cleanPath);
        $mimeType = $imageInfo['mime'];
        return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
    }
    return createPlaceholderImage();
}

function createPlaceholderImage() {
    $width = 30;
    $height = 40;
    
    $image = imagecreate($width, $height);
    $bgColor = imagecolorallocate($image, 240, 240, 240);
    $textColor = imagecolorallocate($image, 153, 153, 153);
    $borderColor = imagecolorallocate($image, 221, 221, 221);

    imagerectangle($image, 0, 0, $width-1, $height-1, $borderColor);

    $text = "No Image";
    $font = 1; 
    $textWidth = imagefontwidth($font) * strlen($text);
    $textHeight = imagefontheight($font);
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2;
    
    imagestring($image, $font, $x, $y, $text, $textColor);

    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    imagedestroy($image);
    
    return 'data:image/png;base64,' . base64_encode($imageData);
}

function getLogoImage() {
    $logoPath = 'image/assets/logo.jpg';
    $cleanPath = ltrim($logoPath, './');
    
    if (file_exists($cleanPath)) {
        $imageData = file_get_contents($cleanPath);
        $imageInfo = getimagesize($cleanPath);
        $mimeType = $imageInfo['mime'];
        return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
    }
    return createPlaceholderImage();
}

header('Content-Type: text/html');
header('Content-Disposition: attachment; filename="bookhaven_receipt_'.$finalReceiptNo.'.html"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookhaven Receipt - Order Confirmation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* CSS Variables */
        :root {
            --primary-color: #003366;
            --secondary-color: #4fc3f7;
            --accent-color: #28a745;
            --text-color: #333;
            --light-bg: #f9f9f9;
            --border-color: #ddd;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }  
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.4;
            color: var(--text-color);
            background: white;
            margin: 0;
            padding: 15px;
            max-width: 700px;
            margin: 0 auto;
            font-size: 12px;
        }     
        .receipt-container {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
        }  
        .print-header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-color);
            margin-top: 20px;
        }        
        .print-header h1 {
            color: var(--primary-color);
            font-size: 18px;
            margin: 8px 0 3px 0;
            font-weight: bold;
        }      
        .print-header p {
            color: #666;
            font-size: 11px;
            margin-bottom: 5px;
        }      
        .logo-container {
            text-align: center;
            margin-bottom: 8px;
            background: var(--primary-color);
            padding: 15px;
            border-radius: 8px;
            display: inline-block;
            margin: 0 auto;
        }       
        .logo {
            max-width: 120px;
            height: auto;
            display: block;
        }     
        .delivery-info {
            background: #fff3cd;
            border: 1px solid #ffd43b;
            border-radius: 5px;
            padding: 8px;
            margin: 10px 0;
            text-align: center;
            font-weight: bold;
            color: #856404;
            font-size: 11px;
        }      
        .section {
            margin-bottom: 15px;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: var(--light-bg);
        }    
        .section-title {
            color: var(--primary-color);
            font-size: 13px;
            margin-bottom: 10px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--secondary-color);
            font-weight: bold;
        }     
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }  
        .info-item {
            margin-bottom: 8px;
            display: flex;
        }  
        .info-label {
            font-weight: bold;
            color: #555;
            min-width: 100px;
            font-size: 11px;
        }    
        .info-value {
            flex: 1;
            color: var(--text-color);
            font-size: 11px;
        }   
        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: white;
            font-size: 10px;
        }   
        .order-table th {
            background: var(--primary-color);
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
        }    
        .order-table td {
            padding: 6px;
            border-bottom: 1px solid #eee;
        }  
        .book-image {
            width: 30px;
            height: 40px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid var(--border-color);
        } 
        .total-section {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 5px;
            margin-top: 12px;
            border: 1px solid #dee2e6;
        } 
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 11px;
        }  
        .total-label {
            font-weight: bold;
            color: var(--text-color);
        }   
        .total-amount {
            font-weight: bold;
            color: var(--primary-color);
        }   
        .grand-total {
            background: var(--primary-color);
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-top: 8px;
            font-weight: bold;
        }    
        .grand-total .total-label {
            color: white;
        }  
        .grand-total .total-amount {
            color: var(--secondary-color);
        }  
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid var(--border-color);
            color: #666;
            font-size: 10px;
        }
        
        .company-name {
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 6px;
            font-size: 12px;
        }
        
        .contact-info {
            margin: 8px 0;
            line-height: 1.4;
        }
        
        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            z-index: 1000;
            font-size: 11px;
            display: flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .print-btn:hover {
            background: #218838;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
           
        @media print {
            @page {
                margin: 1.5cm; 
                size: auto;
            }
            
            body {
                margin: 0 !important;
                padding: 0 !important;
                font-size: 10px;
                background: white;
                width: 100%;
                display: block;
            }
            
            .receipt-container {
                width: 100% !important;
                max-width: 700px !important;
                margin: 0 auto !important;
                position: relative;
                left: 0;
                right: 0;
            }
            
            .print-btn {
                display: none;
            }
            
            .section {
                margin-bottom: 8px;
                padding: 8px;
                page-break-inside: avoid;
            }
            
            .order-table {
                font-size: 9px;
            }
            
            .order-table th,
            .order-table td {
                padding: 5px 4px;
            }
            
            .book-image {
                width: 25px;
                height: 35px;
            }

            html, body {
                height: 100%;
                margin: 0 !important;
                padding: 0 !important;
            }

            .footer::after {
                content: none !important;
            }
        }
        @media print {
            @page {
                margin: 1.5cm;
                size: auto;
            }
            
            body {
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                width: 100%;
            }
            .receipt-container {
                width: 100% !important;
                max-width: 700px !important;
                margin-left: auto !important;
                margin-right: auto !important;
                margin-top: 0.5cm !important;
            }
            @page {
                margin: 1.5cm;
                @top-left { content: ''; }
                @top-center { content: ''; }
                @top-right { content: ''; }
                @bottom-left { content: ''; }
                @bottom-center { content: ''; }
                @bottom-right { content: ''; }
            }
        }
        
        @media screen and (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }
            
            .logo-container {
                padding: 10px;
            }
            
            .logo {
                max-width: 100px;
            }
            
            .receipt-container {
                padding: 0 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <button class="print-btn" onclick="window.print()">
        <i class="fas fa-print"></i> Print Receipt
    </button>

    <div class="receipt-container">
        <div class="print-header">
            <div class="logo-container">
                <img src="<?php echo getLogoImage(); ?>" alt="Bookhaven Logo" class="logo">
            </div>
            <h1>ORDER RECEIPT</h1>
            <p>Thank you for your purchase!</p>
        </div>

        <div class="delivery-info">
            <i class="fas fa-truck"></i>
            Estimated Delivery: <?php echo $expectedDeliveryRange; ?>
        </div>

        <div class="section">
            <h2 class="section-title">
                <i class="fas fa-user-circle"></i>
                Customer Information
            </h2>
            <div class="info-grid">
                <div>
                    <div class="info-item">
                        <span class="info-label">Full Name:</span>
                        <span class="info-value"><?php echo htmlspecialchars($customerInfo['CustomerName']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">IC Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($customerInfo['CustomerIC']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Gender:</span>
                        <span class="info-value"><?php echo htmlspecialchars($customerInfo['CustomerGender']); ?></span>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <span class="info-label">Order Date:</span>
                        <span class="info-value"><?php echo date("M j, Y g:i A", strtotime($customerInfo['DatePurchase'])); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Receipt No:</span>
                        <span class="info-value"><?php echo $finalReceiptNo; ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Customer ID:</span>
                        <span class="info-value"><?php echo $cID; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">
                <i class="fas fa-address-book"></i>
                Contact Information
            </h2>
            <div class="info-grid">
                <div>
                    <div class="info-item">
                        <span class="info-label">Email Address:</span>
                        <span class="info-value"><?php echo htmlspecialchars($customerInfo['CustomerEmail']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone Number:</span>
                        <span class="info-value"><?php echo htmlspecialchars($customerInfo['CustomerPhone']); ?></span>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <span class="info-label">Delivery Address:</span>
                        <span class="info-value"><?php echo htmlspecialchars($customerInfo['CustomerAddress']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title">
                <i class="fas fa-book-open"></i>
                Order Summary
            </h2>
            <table class="order-table">
                <thead>
                    <tr>
                        <th width="35px">Image</th>
                        <th>Book Title</th>
                        <th width="60px">Price</th>
                        <th width="40px">Qty</th>
                        <th width="70px">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td>
                            <img src="<?php echo imageToBase64($item['Image']); ?>" alt="Book Cover" class="book-image">
                        </td>
                        <td style="font-weight: bold;"><?php echo htmlspecialchars($item['BookTitle']); ?></td>
                        <td>PKR <?php echo formatIndianNumber($item['Price']); ?></td>
                        <td style="text-align: center;"><?php echo $item['Quantity']; ?></td>
                        <td style="font-weight: bold;">PKR <?php echo formatIndianNumber($item['TotalPrice']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-section">
                <div class="total-row">
                    <span class="total-label">Subtotal:</span>
                    <span class="total-amount">PKR <?php echo formatIndianNumber($subtotal); ?></span>
                </div>
                <div class="total-row">
                    <span class="total-label">Shipping Fee:</span>
                    <span class="total-amount">PKR <?php echo formatIndianNumber($shippingFee); ?></span>
                </div>
                <div class="total-row grand-total">
                    <span class="total-label">Grand Total:</span>
                    <span class="total-amount">PKR <?php echo formatIndianNumber($grandTotal); ?></span>
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="company-name">BookStore – Discover. Order. Enjoy.</div>
            <div class="contact-info">
                <div>Email: support@bookstore.com | Phone: +92-300-1234567</div>
            </div>
            <div style="margin-top: 8px; color: #999; font-size: 9px;">
                Receipt generated on: <?php echo date('M j, Y g:i A'); ?>
            </div>
        </div>
    </div>

    <script>
        // Enhanced print functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Add print styles dynamically
            const printStyles = `
                @media print {
                    @page {
                        margin: 1.5cm;
                        size: auto;
                    }
                    body {
                        margin: 0 !important;
                        padding: 0 !important;
                        width: 100% !important;
                        display: block !important;
                    }
                    .receipt-container {
                        width: 100% !important;
                        max-width: 700px !important;
                        margin-left: auto !important;
                        margin-right: auto !important;
                        margin-top: 0.5cm !important;
                    }
                    html, body {
                        height: auto;
                        overflow: visible;
                    }
                }
            `;
            
            const styleSheet = document.createElement("style");
            styleSheet.type = "text/css";
            styleSheet.innerText = printStyles;
            document.head.appendChild(styleSheet);
        });

        // Force centering on print
        window.onbeforeprint = function() {
            document.querySelector('.receipt-container').style.marginLeft = 'auto';
            document.querySelector('.receipt-container').style.marginRight = 'auto';
        };
    </script>

</body>
</html>
<?php
$conn->close();
?>