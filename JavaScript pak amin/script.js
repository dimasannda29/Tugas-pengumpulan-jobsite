$(document).ready(function() {
    // Collapse Sidebar
    $('#toggleBtn').click(function() {
        $('#sidebar').toggleClass('collapsed');
        
        if ($('#sidebar').hasClass('collapsed')) {
            $('#toggleBtn').html('☰');
        } else {
            $('#toggleBtn').html('✕');
        }
    });
    
    // Smooth scroll untuk link internal
    $('.nav-link').click(function(e) {
        if (this.hash !== '') {
            e.preventDefault();
            
            const hash = this.hash;
            
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 80
            }, 800);
            
            // Update URL tanpa refresh halaman
            window.location.hash = hash;
        }
    });
    
    // Image Slider
    let currentSlide = 0;
    const slides = $('.slide');
    const totalSlides = slides.length;
    
    // Fungsi untuk menampilkan slide tertentu
    function showSlide(index) {
        if (index >= totalSlides) {
            currentSlide = 0;
        } else if (index < 0) {
            currentSlide = totalSlides - 1;
        } else {
            currentSlide = index;
        }
        
        $('.slider').css('transform', `translateX(-${currentSlide * 100}%)`);
        
        // Update dots
        $('.dot').removeClass('active');
        $(`.dot[data-slide="${currentSlide}"]`).addClass('active');
    }
    
    // Tombol next
    $('.next-btn').click(function() {
        showSlide(currentSlide + 1);
    });
    
    // Tombol previous
    $('.prev-btn').click(function() {
        showSlide(currentSlide - 1);
    });
    
    // Dot navigation
    $('.dot').click(function() {
        const slideIndex = parseInt($(this).attr('data-slide'));
        showSlide(slideIndex);
    });
    
    // Auto slide
    setInterval(function() {
        showSlide(currentSlide + 1);
    }, 5000);
    
    // Highlight menu aktif berdasarkan scroll
    $(window).scroll(function() {
        const scrollPos = $(document).scrollTop() + 100;
        
        $('.nav-link').each(function() {
            const currLink = $(this);
            const refElement = $(currLink.attr('href'));
            
            if (refElement.position().top <= scrollPos && refElement.position().top + refElement.height() > scrollPos) {
                $('.nav-link').removeClass('active');
                currLink.addClass('active');
            }
        });
    });
    
    // Animasi saat halaman dimuat
    $('.section').hide().fadeIn(1000);
});