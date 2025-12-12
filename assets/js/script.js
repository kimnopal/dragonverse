document.addEventListener('DOMContentLoaded', () => {
    // Logo hover effect
    const logo = document.querySelector('.logo') || document.querySelector('header div:first-child');
    if (logo) {
        logo.addEventListener('mouseover', () => {
            logo.style.color = '#FF4500';
            logo.style.textShadow = '0 0 5px #FFD700';
        });
        logo.addEventListener('mouseout', () => {
            logo.style.color = '#ffd700'; 
            logo.style.textShadow = '0 0 8px rgba(255, 215, 0, 0.5)';
        });
    }

    // Hero Carousel - Swiper initialization
    const heroCarousel = document.getElementById('heroCarousel');
    if (heroCarousel) {
        const heroSwiper = new Swiper('#heroCarousel', {
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            speed: 600,
        });
    }

    // Trending Top 3 Carousel - Swiper initialization
    const trendingCarousel = document.getElementById('trendingCarousel');
    if (trendingCarousel) {
        const trendingSwiper = new Swiper('#trendingCarousel', {
            slidesPerView: 3,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                320: {
                    slidesPerView: 1,
                    spaceBetween: 20
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 25
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30
                }
            },
            speed: 600,
        });
    }


    // Search functionality
    const searchBtn = document.getElementById('searchBtn');
    const searchInput = document.getElementById('searchInput');
    
    if (searchBtn && searchInput) {
        searchBtn.addEventListener('click', () => {
            const query = searchInput.value.trim();
            if (query) {
                // You can implement search functionality here
                // For now, just log it
                console.log('Searching for:', query);
                // Example: window.location.href = `search.php?q=${encodeURIComponent(query)}`;
            } else {
                searchInput.focus();
            }
        });

        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                searchBtn.click();
            }
        });
    }
});