    <!-- Footer Section -->
    <footer>
        <div class="container">
            <div class="footer-inner">
                <!-- Status Available -->
                <div class="status-badge">
                    <span class="status-dot"></span>
                    <span>Available for Select Q3-Q4 projects</span>
                </div>

                <!-- Copyright information -->
                <div class="footer-info">
                    &copy; <?php echo date('Y'); ?> Aurelius Thorne. Created with meticulous detail.
                </div>

                <!-- Social links -->
                <div class="footer-socials">
                    <a href="https://linkedin.com" target="_blank" rel="noopener">LinkedIn</a>
                    <a href="https://dribbble.com" target="_blank" rel="noopener">Dribbble</a>
                    <a href="https://behance.net" target="_blank" rel="noopener">Behance</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Interactive Scripts -->
    <script>
        // Custom Luxury Cursor Tracking
        const cursor = document.getElementById('custom-cursor');
        const follower = document.getElementById('custom-cursor-follower');
        
        let cx = 0;
        let cy = 0;
        let mx = 0;
        let my = 0;
        
        // Track mouse position
        window.addEventListener('mousemove', (e) => {
            mx = e.clientX;
            my = e.clientY;
            cursor.style.left = mx + 'px';
            cursor.style.top = my + 'px';
        });

        // Follower lerping (smooth transition effect)
        function animateFollower() {
            cx += (mx - cx) * 0.12;
            cy += (my - cy) * 0.12;
            follower.style.left = cx + 'px';
            follower.style.top = cy + 'px';
            requestAnimationFrame(animateFollower);
        }
        animateFollower();
        
        // Custom interactive cursor scale-ups on hover
        const interactiveElements = document.querySelectorAll('a, button, .project-card, .slider-btn, .form-input');
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursor.style.transform = 'translate(-50%, -50%) scale(1.5)';
                cursor.style.backgroundColor = 'var(--champagne)';
                follower.style.transform = 'translate(-50%, -50%) scale(1.4)';
                follower.style.borderColor = 'var(--gold)';
            });
            el.addEventListener('mouseleave', () => {
                cursor.style.transform = 'translate(-50%, -50%) scale(1)';
                cursor.style.backgroundColor = 'var(--gold)';
                follower.style.transform = 'translate(-50%, -50%) scale(1)';
                follower.style.borderColor = 'rgba(212, 175, 55, 0.3)';
            });
        });

        // Mobile Nav Menu Activation Toggle
        const mobileToggle = document.getElementById('mobile-toggle-btn');
        const mainNav = document.getElementById('main-nav');
        if (mobileToggle && mainNav) {
            mobileToggle.addEventListener('click', () => {
                mainNav.classList.toggle('active');
                mobileToggle.classList.toggle('active');
                
                // Animate bars
                const spans = mobileToggle.querySelectorAll('span');
                if (mainNav.classList.contains('active')) {
                    spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                    spans[1].style.opacity = '0';
                    spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
                } else {
                    spans[0].style.transform = 'none';
                    spans[1].style.opacity = '1';
                    spans[2].style.transform = 'none';
                }
            });
        }

        // Testimonial Slide Controller
        let currentSlide = 0;
        const track = document.getElementById('testimonial-track');
        const cards = document.querySelectorAll('.testimonial-card');
        
        function updateTestimonialSlider() {
            if (!track || cards.length === 0) return;
            const cardWidth = cards[0].offsetWidth;
            const gap = 48; // 3rem spacing
            const offset = -currentSlide * (cardWidth + gap);
            track.style.transform = `translateX(${offset}px)`;
        }
        
        function nextSlide() {
            if (cards.length === 0) return;
            currentSlide = (currentSlide + 1) % cards.length;
            updateTestimonialSlider();
        }
        
        function prevSlide() {
            if (cards.length === 0) return;
            currentSlide = (currentSlide - 1 + cards.length) % cards.length;
            updateTestimonialSlider();
        }

        // Resize observer to align slide size recalculations
        window.addEventListener('resize', () => {
            currentSlide = 0;
            if (track) track.style.transform = 'translateX(0)';
        });
    </script>
</body>
</html>
