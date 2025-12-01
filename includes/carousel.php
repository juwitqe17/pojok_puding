<section class="py-10">
    <h2 class="text-center text-3xl font-bold mb-8" style="font-family: 'Fraunces'; color: #3b4d3b;">Menu Puding Populer</h2>
    
    <div id="custom-carousel" class="relative max-w-2xl mx-auto overflow-hidden rounded-lg shadow-lg">
        <div class="carousel-slides flex transition-transform duration-700 ease-in-out">
            <div class="carousel-slide w-full flex-shrink-0 relative">
                <img src="assets/puding_matcha.jpg" alt="Puding Matcha" class="w-full h-auto object-cover">
                <div class="absolute inset-x-0 bottom-0 bg-black bg-opacity-50 text-white p-4 text-center">
                    <h5 class="text-xl font-semibold">Puding Matcha Istimewa</h5>
                    <p class="text-sm hidden md:block">Kelembutan matcha dengan sentuhan manis yang pas.</p>
                </div>
            </div>
            <div class="carousel-slide w-full flex-shrink-0 relative">
                <img src="assets/puding_soberi.jpg" alt="Puding Stroberi" class="w-full h-auto object-cover">
                <div class="absolute inset-x-0 bottom-0 bg-black bg-opacity-50 text-white p-4 text-center">
                    <h5 class="text-xl font-semibold">Puding Stroberi Segar</h5>
                    <p class="text-sm hidden md:block">Manisnya stroberi pilihan, sempurna untuk hari Anda.</p>
                </div>
            </div>
            <div class="carousel-slide w-full flex-shrink-0 relative">
                <img src="assets/puding_jagung.jpg" alt="Puding Jagung" class="w-full h-auto object-cover">
                <div class="absolute inset-x-0 bottom-0 bg-black bg-opacity-50 text-white p-4 text-center">
                    <h5 class="text-xl font-semibold">Puding Jagung Manis</h5>
                    <p class="text-sm hidden md:block">Sensasi unik jagung manis dalam setiap gigitan.</p>
                </div>
            </div>
            <div class="carousel-slide w-full flex-shrink-0 relative">
                <img src="assets/puding_coklat.jpg" alt="Puding Jagung" class="w-full h-auto object-cover">
                <div class="absolute inset-x-0 bottom-0 bg-black bg-opacity-50 text-white p-4 text-center">
                    <h5 class="text-xl font-semibold">Puding Coklat Nyoklat</h5>
                    <p class="text-sm hidden md:block">Nikmatnya coklat, jadikan semua menyenangkan.</p>
                </div>
            </div>
        </div>

        <button class="carousel-btn prev absolute top-1/2 left-4 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-75 transition-all duration-300">
            &#10094;
        </button>
        <button class="carousel-btn next absolute top-1/2 right-4 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-75 transition-all duration-300">
            &#10095;
        </button>

        <div class="carousel-indicators-custom absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
            <span class="indicator-dot w-3 h-3 bg-white bg-opacity-50 rounded-full cursor-pointer transition-all duration-300"></span>
            <span class="indicator-dot w-3 h-3 bg-white bg-opacity-50 rounded-full cursor-pointer transition-all duration-300"></span>
            <span class="indicator-dot w-3 h-3 bg-white bg-opacity-50 rounded-full cursor-pointer transition-all duration-300"></span>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carousel = document.getElementById('custom-carousel');
        const slidesContainer = carousel.querySelector('.carousel-slides');
        const slides = carousel.querySelectorAll('.carousel-slide');
        const prevBtn = carousel.querySelector('.carousel-btn.prev');
        const nextBtn = carousel.querySelector('.carousel-btn.next');
        const indicatorsContainer = carousel.querySelector('.carousel-indicators-custom');
        let currentIndex = 0;
        let slideInterval;
        const intervalTime = 5000; // 5 seconds for auto-slide

        // Create indicators dynamically
        indicatorsContainer.innerHTML = ''; // Clear existing
        slides.forEach((_, index) => {
            const dot = document.createElement('span');
            dot.classList.add('indicator-dot', 'w-3', 'h-3', 'bg-white', 'bg-opacity-50', 'rounded-full', 'cursor-pointer', 'transition-all', 'duration-300');
            if (index === 0) dot.classList.add('bg-opacity-100');
            dot.addEventListener('click', () => goToSlide(index));
            indicatorsContainer.appendChild(dot);
        });
        const indicatorDots = carousel.querySelectorAll('.indicator-dot');

        function updateCarousel() {
            slidesContainer.style.transform = `translateX(${-currentIndex * 100}%)`;
            indicatorDots.forEach((dot, index) => {
                dot.classList.toggle('bg-opacity-100', index === currentIndex);
                dot.classList.toggle('bg-opacity-50', index !== currentIndex);
            });
        }

        function goToSlide(index) {
            currentIndex = (index + slides.length) % slides.length;
            updateCarousel();
            resetAutoSlide();
        }

        function nextSlide() {
            goToSlide(currentIndex + 1);
        }

        function prevSlide() {
            goToSlide(currentIndex - 1);
        }

        function startAutoSlide() {
            slideInterval = setInterval(nextSlide, intervalTime);
        }

        function resetAutoSlide() {
            clearInterval(slideInterval);
            startAutoSlide();
        }

        prevBtn.addEventListener('click', prevSlide);
        nextBtn.addEventListener('click', nextSlide);

        // Initial setup
        updateCarousel();
        startAutoSlide();

        // Pause auto-slide on hover (optional)
        carousel.addEventListener('mouseenter', () => clearInterval(slideInterval));
        carousel.addEventListener('mouseleave', startAutoSlide);
    });
</script>