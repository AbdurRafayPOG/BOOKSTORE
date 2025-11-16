<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>

</main>
    
<footer class="site-footer">
    <div class="footer-container">
        <!-- Footer Columns -->
        <div class="footer-columns">
            <!-- About Column -->
            <div class="footer-column">
                <h3>About BookStore</h3>
                <p>Your literary paradise since 2025. We're passionate about connecting readers with their next favorite book.</p>
                <div class="newsletter">
                    <h4>Join our newsletter</h4>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email address">
                        <button type="submit" class="button">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <!-- Quick Links Column -->
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="https://www.goodreads.com/new_releases" target="_blank">New Releases</a></li>
                    <li><a href="https://www.nytimes.com/books/best-sellers/" target="_blank">Bestsellers</a></li>
                    <li><a href="https://www.goodreads.com/genres" target="_blank">Browse Genres</a></li>
                    <li><a href="https://www.famousauthors.org/famous-authors" target="_blank">Featured Authors</a></li>
                    <li><a href="https://www.literaryevents.org/" target="_blank">Book Events</a></li>
                    <li><a href="https://www.bookbrowse.com/" target="_blank">Reading Blog</a></li>
                </ul>
            </div>
            
            <!-- Contact Column -->
            <div class="footer-column">
                <h3>Contact Us</h3>
                <address>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Book Street, Knowledge City</p>
                    <p><i class="fas fa-phone"></i> <a href="tel:+1234567890">(123) 456-7890</a></p>
                    <p><i class="fas fa-envelope"></i> <a href="mailto:hello@booknook.com">hello@bookstore.com</a></p>
                </address>
                
                <div class="social-links">
                    <a href="https://www.facebook.com" aria-label="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.twitter.com" aria-label="Twitter" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com" aria-label="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.goodreads.com" aria-label="Goodreads" target="_blank"><i class="fab fa-goodreads-g"></i></a>
                    <a href="https://www.pinterest.com" aria-label="Pinterest" target="_blank"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; 2025 Book Store. All rights reserved. | <a href="https://www.example.com/privacy" target="_blank">Privacy Policy</a> | <a href="https://www.example.com/terms" target="_blank">Terms of Service</a></p>
            <p class="credits"> Crafted with ❤️ by <a href="https://github.com/AbdurRafayPOG" target="_blank" rel="noopener noreferrer"> Abdur-Rafay-Imran </a> </p>
            <div class="fun-fact">
                <p id="book-fact">Did you know? The longest novel ever written is "In Search of Lost Time" by Marcel Proust with about 1.2 million words.</p>
            </div>
        </div>
    </div>
    
    <!-- Back to Top Button -->
    <button id="back-to-top" title="Go to top"><i class="fas fa-arrow-up"></i></button>
</footer>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- Responsive CSS Reference -->
<link rel="stylesheet" href="css/responsive.css">

<style>
    /* Footer Styles */
    .site-footer {
        background: linear-gradient(135deg, #2c3e50 0%, #4a6491 100%);
        color: #ecf0f1;
        padding: 3rem 0 1rem;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        position: relative;
        box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
        width: 100%;
        margin-top: auto;
    }
    
    .footer-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .footer-columns {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 2rem;
    }
    
    .footer-column {
        flex: 1;
        min-width: 250px;
        margin-bottom: 2rem;
        padding: 0 15px;
    }
    
    .footer-column h3 {
        color: #f39c12;
        margin-bottom: 1.5rem;
        font-size: 1.3rem;
        position: relative;
        padding-bottom: 10px;
    }
    
    .footer-column h3::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 2px;
        background: #f39c12;
    }
    
    .footer-column p {
        margin-bottom: 1rem;
        line-height: 1.6;
    }
    
    .footer-links {
        list-style: none;
        padding: 0;
    }
    
    .footer-links li {
        margin-bottom: 10px;
    }
    
    .footer-links a {
        color: #bdc3c7;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .footer-links a:hover {
        color: #f39c12;
        padding-left: 5px;
    }
    
    address p {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    
    address i {
        margin-right: 10px;
        color: #f39c12;
        width: 20px;
        text-align: center;
    }
    
    .social-links {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    
    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        color: #ecf0f1;
        transition: all 0.3s ease;
    }
    
    .social-links a:hover {
        background: #f39c12;
        transform: translateY(-3px);
    }
    
    /* Newsletter Form Styles*/
    .newsletter-form {
        display: flex;
        margin-top: 15px;
        gap: 10px; 
    }
    
    .newsletter-form input {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        background: #ffffff; 
        color: #333333;
    }
    
    .newsletter-form input::placeholder {
        color: #666666; 
    }
    
    /* Button Styles*/
    .button {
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
        background: linear-gradient(135deg, #003366 0%, #166088 100%);
        color: #fff;
    }

    .button:hover {
        background: linear-gradient(135deg, #4fc3f7 0%, #00e1ff 100%);
        color: #212529;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 225, 255, 0.4);
        border-color: #003366;
    }
    
    .footer-bottom {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,0.1);
        font-size: 0.9rem;
    }
    
    .footer-bottom a {
        color: #bdc3c7;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .footer-bottom a:hover {
        color: #f39c12;
    }
    
    .credits {
        margin: 10px 0;
        font-style: italic;
    }
    
    .credits a {
        color: #f39c12;
    }
    
    .fun-fact {
        background: rgba(0,0,0,0.2);
        padding: 10px;
        border-radius: 5px;
        margin-top: 15px;
        font-style: italic;
    }
    
    #back-to-top {
        position: fixed;
        bottom: 20px;
        right: 12px;
        width: 40px;
        height: 40px;
        background: #f39c12;
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        transition: all 0.3s;
        z-index: 99;
        display: none;
    }
    
    #back-to-top:hover {
        background: #e67e22;
        transform: translateY(-3px);
    }
    
</style>



<script>
    // Back to Top Button
    window.onscroll = function() {
        scrollFunction();
    };
    
    function scrollFunction() {
        const backToTopBtn = document.getElementById("back-to-top");
        if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
            backToTopBtn.style.display = "flex";
        } else {
            backToTopBtn.style.display = "none";
        }
    }
    
    document.getElementById("back-to-top").addEventListener("click", function() {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
    
    // Book Facts Rotator
    const bookFacts = [
        "The first book ever printed was the Gutenberg Bible in 1455.",
        "The world's most expensive book sold at auction is Leonardo da Vinci's Codex Leicester for $30.8 million.",
        "The term 'bookworm' comes from tiny insects that feed on book pages.",
        "The longest sentence ever printed in a book is 823 words in Victor Hugo's Les Misérables.",
        "The Library of Congress is the largest library in the world with over 170 million items."
    ];
    
    function rotateFact() {
        const factElement = document.getElementById("book-fact");
        let currentIndex = 0;
        
        setInterval(() => {
            currentIndex = (currentIndex + 1) % bookFacts.length;
            factElement.style.opacity = 0;
            
            setTimeout(() => {
                factElement.textContent = "Did you know? " + bookFacts[currentIndex];
                factElement.style.opacity = 1;
            }, 500);
        }, 8000);
    }
    
    // Initialize when page loads
    window.onload = function() {
        rotateFact();
    };
</script>
</body>
</html>