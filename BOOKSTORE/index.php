<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<?php
session_start();
include 'includes/connectDB.php';
include 'includes/header.php';
try {
    $books = $pdo->query("SELECT * FROM Book")->fetchAll();
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
$genre_mapping = [
    'historical' => 'historical fiction',
    'historical fiction' => 'historical fiction',
    'computer' => 'computer science',
    'computer science' => 'computer science',
];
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
?>

<section class="books-section">
    <?php include 'bouncing-error/bouncing-error.php'; ?>
    <!-- MAIN HEADING - BOOK STORE TITLE -->
    <h1 class="main-heading interactive-title">BOOK STORE</h1>
    
    <!-- Slideshow Section -->
    <section class="slideshow">
        <img class="slide-image" src="" alt="">
        <div class="slide-content">
            <h2 class="slide-title"></h2>
            <p class="slide-subtitle"></p>
        </div>
        <div class="slide-nav">
            <button class="slide-prev"><i class="fas fa-chevron-left"></i></button>
            <button class="slide-next"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="slide-dots">
            <div class="slide-dot"></div>
            <div class="slide-dot"></div>
            <div class="slide-dot"></div>
            <div class="slide-dot"></div>
        </div>
    </section>
    
    <div class="genre-filter">
        <button class="genre-btn active" data-genre="all">All Genres</button>
        <button class="genre-btn" data-genre="adventure">Adventure</button>
        <button class="genre-btn" data-genre="cookbooks">Cookbooks</button>
        <button class="genre-btn" data-genre="computer science">Computer Science</button>
        <button class="genre-btn" data-genre="fantasy">Fantasy</button>
        <button class="genre-btn" data-genre="horror">Horror</button>
        <button class="genre-btn" data-genre="historical fiction">Historical Fiction</button>
        <button class="genre-btn" data-genre="mystery">Mystery</button>
        <button class="genre-btn" data-genre="romance">Romance</button>
        <button class="genre-btn" data-genre="thriller">Thriller</button>
    </div>
    
    <div class="books-grid">
        <?php foreach($books as $book): 
            // Normalize genre names for filtering
            $genre_lower = strtolower($book['Genre']);
            $filter_genre = $genre_mapping[$genre_lower] ?? $genre_lower;
            ?>
            <div class="book-card" data-book-id="<?= $book['BookID'] ?>" data-genre="<?= $filter_genre ?>">
                <div class="book-image">
                    <img src="<?= $book['Image'] ?>" alt="<?= $book['BookTitle'] ?>" class="book-cover">
                </div>
                <div class="book-info">
                    <h3 class="book-title"><?= $book['BookTitle'] ?></h3>
                    <p class="book-author"><?= $book['Author'] ?></p>
                    <p class="book-genre" style="background-color: <?php 
                        switch($filter_genre) {
                            case 'romance': echo '#ff6b6b'; break;
                            case 'fantasy': echo '#48dbfb'; break;
                            case 'mystery': echo '#1dd1a1'; break;
                            case 'thriller': echo '#ff9ff3'; break;
                            case 'horror': echo '#222f3e'; break;
                            case 'historical fiction': echo '#feca57'; break;
                            case 'adventure': echo '#5f27cd'; break;
                            case 'computer science': echo '#01a3a4'; break;
                            case 'cookbooks': echo '#10ac84'; break;
                            default: echo '#003366';
                        }
                    ?>; color: white; padding: 2px 8px; border-radius: 10px; display: inline-block;">
                        <?= $book['Genre'] ?>
                    </p>

                    <p class="book-price">PKR <?= formatIndianNumber($book['Price']) ?></p>
                    
                    <div class="book-actions">
                        <form class="add-to-cart-form">
                            <input type="hidden" name="book_id" value="<?= $book['BookID'] ?>">
                            <input type="number" name="quantity" value="1" min="1" class="quantity-input" aria-label="Quantity">
                            <button type="button" class="button add-to-cart">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<style>
/* MAIN HEADING STYLES */
.interactive-title {
    text-align: center;
    font-size: 3.5rem;
    font-weight: 700;
    color: #003366;
    text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.2),
                 0 0 20px rgba(0, 51, 102, 0.1);
    margin: 8px 0; 
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
}

.interactive-title:hover {
    transform: translateY(-2px);
    text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.3),
                 0 0 30px rgba(0, 51, 102, 0.2);
}

.interactive-title:active {
    transform: translateY(0);
}

.genre-filter {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    margin: 1.5rem 0;
    padding: 0 1rem;
}

.genre-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    color: white;
    font-size: 0.9rem;
    position: relative;
    overflow: hidden;
}

.genre-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.genre-btn:hover::before {
    left: 100%;
}

.genre-btn.active {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    border: 2px solid white;
}

.genre-btn[data-genre="all"] { background-color: #003366; }
.genre-btn[data-genre="adventure"] { background-color: #5f27cd; }
.genre-btn[data-genre="cookbooks"] { background-color: #10ac84; }
.genre-btn[data-genre="computer science"] { background-color: #01a3a4; }
.genre-btn[data-genre="fantasy"] { background-color: #48dbfb; }
.genre-btn[data-genre="horror"] { background-color: #222f3e; }
.genre-btn[data-genre="historical fiction"] { background-color: #feca57; }
.genre-btn[data-genre="mystery"] { background-color: #1dd1a1; }
.genre-btn[data-genre="romance"] { background-color: #ff6b6b; }
.genre-btn[data-genre="thriller"] { background-color: #ff9ff3; }

.slide-prev, .slide-next {
    background: rgba(0, 51, 102, 0.8) !important;
    color: white !important;
    border: none !important;
    padding: 15px !important;
    border-radius: 50% !important;
    cursor: pointer !important;
    font-size: 18px !important;
    transition: all 0.3s ease !important;
}

.slide-prev:hover, .slide-next:hover {
    background: #003366 !important;
    transform: scale(1.1) !important;
}

.books-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    padding: 0 1rem 2rem;
}
.book-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    min-height: 520px;
    height: 100%;
}

.book-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 34px rgba(0,0,0,0.12);
}
.book-image {
    height: 420px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #f6f8fa;
    position: relative;
    flex-shrink: 0;
    border-radius: 20px 20px 0 0;
}

.book-cover {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform 0.3s ease;
    background: white;
    padding: 16px;
    box-sizing: border-box;
}

.book-card:hover .book-cover {
    transform: scale(1.05);
}

/* Book Info */
.book-info {
    padding: 15px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1 1 auto;
    box-sizing: border-box;
    min-height: 140px;
}

.book-title {
    font-size: 1.05rem;
    margin: 0 0 4px 0;
    line-height: 1.2;
    font-weight: 600;
    color: #003366;
    min-height: 2.4em;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-author {
    margin: 0 0 6px 0;
    color: #555;
    font-size: 0.95rem;
    font-weight: 500;
    min-height: 1.2em;
}

.book-genre {
    margin: 4px 0;
    font-size: 0.8rem;
    font-weight: 600;
}

.book-price {
    margin: 8px 0;
    font-weight: 700;
    font-size: 1.1rem;
    color: #003366;
    position: relative;
    z-index: 1;
    min-height: 1.4em;
}

/* Add to Cart Section */
.book-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px 0 0 0;
    gap: 12px;
    min-height: 60px;
    box-sizing: border-box;
    margin-top: auto;
    border-top: 1px solid #f0f0f0;
    background: #fafafa;
    padding: 12px 15px;
    border-radius: 0 0 20px 20px;
}

.add-to-cart-form {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    flex-wrap: nowrap;
    width: 100%;
}

.quantity-input {
    width: 70px;
    min-width: 60px;
    text-align: center;
    border: 2px solid #003366;
    border-radius: 12px;
    padding: 8px 10px;
    font-size: 0.95rem;
    background: white;
    box-sizing: border-box;
    font-weight: 600;
}

.quantity-input::-webkit-outer-spin-button,
.quantity-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.quantity-input[type=number] {
    -moz-appearance: textfield;
}

.add-to-cart {
    background-color: #003366;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.3s ease;
    flex: 1;
    min-width: 120px;
    font-size: 0.95rem;
}

.add-to-cart:hover {
    background-color: #00e1ff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 225, 255, 0.3);
}

.add-to-cart:active {
    transform: translateY(0);
}

/* Sidebar Overlay Styles */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9998;
    display: none;
    cursor: pointer;
}

.cart-sidebar {
    z-index: 9999;
}

/* Button Styles */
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

/* Genre filter animation */
.genre-btn.active {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const genreButtons = document.querySelectorAll('.genre-btn');
    const bookCards = document.querySelectorAll('.book-card');
    
    genreButtons.forEach(button => {
        button.addEventListener('click', function() {
            genreButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.style.transform = 'translateY(0)';
                btn.style.boxShadow = 'none';
            });
            
            this.classList.add('active');
            this.style.transform = 'translateY(-3px)';
            this.style.boxShadow = '0 6px 20px rgba(0,0,0,0.2)';
            
            const genre = this.dataset.genre.toLowerCase();
            
            bookCards.forEach(card => {
                const cardGenre = card.dataset.genre.toLowerCase();
                if (genre === 'all' || cardGenre.includes(genre)) {
                    card.style.display = 'flex';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    const mainTitle = document.querySelector('.interactive-title');
    if (mainTitle) {
        mainTitle.addEventListener('click', function() {
            this.style.transform = 'scale(1.05)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
        });
    }
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const originalText = this.textContent;
            this.textContent = 'Added!';
            this.style.backgroundColor = '#28a745';
            setTimeout(() => {
                this.textContent = originalText;
                this.style.backgroundColor = '#003366';
            }, 500);
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>