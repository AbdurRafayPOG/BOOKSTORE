/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */



document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.querySelector('.mobile-menu-button');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    const genreButtons = document.querySelectorAll('.genre-btn');
    const bookCards = document.querySelectorAll('.book-card');
    
    genreButtons.forEach(button => {
        button.addEventListener('click', function() {
            genreButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');    
            const genre = this.dataset.genre.toLowerCase();
            bookCards.forEach(card => {
                const cardGenre = card.dataset.genre.toLowerCase();
                if (genre === 'all' || cardGenre.includes(genre)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const requiredFields = this.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
});

function formatIndianNumber(number) {
    const num = parseFloat(number);
    if (isNaN(num)) return '0.00';
    const integerPart = Math.floor(num);
    const decimalPart = Math.round((num - integerPart) * 100);
    let formattedInteger = integerPart.toString();
    if (formattedInteger.length > 3) {
        const lastThree = formattedInteger.slice(-3);
        const otherNumbers = formattedInteger.slice(0, -3);
        formattedInteger = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThree;
    }
    const formattedDecimal = decimalPart.toString().padStart(2, '0');
    
    return formattedInteger + '.' + formattedDecimal;
}