document.addEventListener('DOMContentLoaded', () => {
    // 1. FAQ Accordion Toggle
    const faqToggles = document.querySelectorAll('.ml-faq-toggle');
    faqToggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            const item = toggle.closest('.ml-faq-item');
            const content = toggle.nextElementSibling;
            
            const isOpen = item.classList.contains('is-open');
            
            // Close all
            document.querySelectorAll('.ml-faq-item').forEach(i => {
                i.classList.remove('is-open');
                i.querySelector('.ml-faq-content').style.display = 'none';
            });
            
            // Open this one if it was closed
            if (!isOpen) {
                item.classList.add('is-open');
                content.style.display = 'block';
            }
        });
    });

    // 2. Navbar Solid on Scroll
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // 3. Stats Counter Animation on Scroll intersection
    const statsSection = document.getElementById('stats');
    const statNumbers = document.querySelectorAll('.ml-stat-number');
    let hasCounted = false;

    const animateCounters = () => {
        statNumbers.forEach(stat => {
            const target = +stat.getAttribute('data-target');
            const suffix = stat.getAttribute('data-suffix') || '';
            const prefix = stat.getAttribute('data-prefix') || '';
            const duration = 2000; // ms
            const stepTime = Math.abs(Math.floor(duration / (target > 0 ? target : 1)));
            let current = 0;
            
            // Handle large numbers with custom increments
            const increment = target > 1000 ? Math.ceil(target / 50) : 1;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    stat.innerText = prefix + target + suffix;
                    clearInterval(timer);
                } else {
                    stat.innerText = prefix + current + suffix;
                }
            }, target > 1000 ? 40 : stepTime);
        });
    };

    if (statsSection && statNumbers.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !hasCounted) {
                    hasCounted = true;
                    animateCounters();
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(statsSection);
    }

    // 4. Word Carousel Animation
    const wordElement = document.getElementById('sliding-word');
    if (wordElement) {
        const wordsAttr = wordElement.getAttribute('data-words');
        const words = wordsAttr ? wordsAttr.split(',') : ["Instantly", "Smarter", "Clearly", "Faster"];
        let currentIndex = 0;

        setInterval(() => {
            wordElement.classList.remove("slide-in-up");
            wordElement.classList.add("slide-out-up");
            
            setTimeout(() => {
                currentIndex = (currentIndex + 1) % words.length;
                wordElement.textContent = words[currentIndex];
                
                wordElement.classList.remove("slide-out-up");
                wordElement.classList.add("slide-in-up");
            }, 500); // Wait for exit animation
        }, 3000);
    }

    // 5. Mobile Menu Toggle
    const hamburger = document.getElementById('ml-hamburger');
    const navLinks = document.getElementById('ml-nav-links');
    
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('is-open');
            navLinks.classList.toggle('is-open');
        });

        // Close menu when a link is clicked
        const links = navLinks.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('is-open');
                navLinks.classList.remove('is-open');
            });
        });
    }
});
