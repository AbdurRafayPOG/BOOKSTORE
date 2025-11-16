/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */


document.addEventListener('DOMContentLoaded', function() {
    const slides = [
        {
            image: './image/slideshow/slideshow_1.jpg',
            title: 'Book Launch',
            subtitle: 'Join us for exciting new book releases every Friday!'
        },
        {
            image: './image/slideshow/slideshow_2.jpg',
            title: 'National Library Workers Day',
            subtitle: 'Celebrating our hardworking librarians - Special discounts today!'
        },
        {
            image: './image/slideshow/slideshow_3.jpg',
            title: 'Literary Analysis and Interpretation',
            subtitle: 'Enhance your reading experience with our expert-led workshops'
        },
        {
            image: './image/slideshow/slideshow_4.jpg',
            title: 'Language Arts Subject for High School',
            subtitle: 'Essential reading lists and study guides for students'
        }
    ];

    let currentSlide = 0;
    const slideImage = document.querySelector('.slide-image');
    const slideTitle = document.querySelector('.slide-title');
    const slideSubtitle = document.querySelector('.slide-subtitle');
    const prevButton = document.querySelector('.slide-prev');
    const nextButton = document.querySelector('.slide-next');
    const dots = document.querySelectorAll('.slide-dot');

    function showSlide(index) {
        if (index >= slides.length) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = slides.length - 1;
        } else {
            currentSlide = index;
        }
        slideImage.src = slides[currentSlide].image;
        slideImage.alt = slides[currentSlide].title;
        slideTitle.textContent = slides[currentSlide].title;
        slideSubtitle.textContent = slides[currentSlide].subtitle;

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentSlide);
        });
    }

    prevButton.addEventListener('click', () => showSlide(currentSlide - 1));
    nextButton.addEventListener('click', () => showSlide(currentSlide + 1));

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => showSlide(i));
    });

    setInterval(() => showSlide(currentSlide + 1), 5000);

    showSlide(0);
});