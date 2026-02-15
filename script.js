// ========================================
// EL CORPUS VITAE - INTERACTIVE EFFECTS
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    // Lightning effect
    const lightning = document.getElementById('lightning');
    
    function triggerLightning() {
        if (lightning) {
            lightning.classList.add('active');
            setTimeout(() => {
                lightning.classList.remove('active');
            }, 100);
            
            // Sometimes double flash
            if (Math.random() > 0.7) {
                setTimeout(() => {
                    lightning.classList.add('active');
                    setTimeout(() => {
                        lightning.classList.remove('active');
                    }, 50);
                }, 200);
            }
        }
    }
    
    // Random lightning every 10-30 seconds
    function scheduleLightning() {
        const delay = 10000 + Math.random() * 20000; // 10-30 seconds
        setTimeout(() => {
            triggerLightning();
            scheduleLightning();
        }, delay);
    }
    
    scheduleLightning();
    
    // Smooth scroll for navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Fade in elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '0';
                entry.target.style.transform = 'translateY(20px)';
                entry.target.style.transition = 'opacity 0.6s, transform 0.6s';
                
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, 100);
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all content boxes
    document.querySelectorAll('.content-box, .gallery-item').forEach(el => {
        observer.observe(el);
    });
    
    // Heartbeat effect for blood-related elements
    const heartbeatElements = document.querySelectorAll('.stat-number, .card-icon');
    heartbeatElements.forEach(el => {
        if (el.textContent.includes('❤️') || el.textContent.includes('🫀')) {
            setInterval(() => {
                el.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    el.style.transform = 'scale(1)';
                }, 100);
            }, 1000);
        }
    });
    
    // Electric pulse effect on hover
    document.querySelectorAll('.system-card, .nav-button').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 0 20px rgba(0, 206, 209, 0.8), 0 0 40px rgba(0, 206, 209, 0.4)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.boxShadow = '';
        });
    });
    
    // Add typing effect to quotes
    function typeWriter(element, text, speed = 50) {
        let i = 0;
        element.textContent = '';
        
        function type() {
            if (i < text.length) {
                element.textContent += text.charAt(i);
                i++;
                setTimeout(type, speed);
            }
        }
        
        type();
    }
    
    // Observe quotes for typing effect (optional - can be disabled if too much)
    const quotes = document.querySelectorAll('.hero-quote');
    const quoteObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.dataset.typed) {
                const originalText = entry.target.textContent;
                typeWriter(entry.target, originalText, 30);
                entry.target.dataset.typed = 'true';
                quoteObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    // Uncomment to enable typing effect
    // quotes.forEach(quote => quoteObserver.observe(quote));
    
    // Random flickering for title
    const title = document.querySelector('.main-title');
    if (title) {
        setInterval(() => {
            if (Math.random() > 0.95) {
                title.style.opacity = '0.8';
                setTimeout(() => {
                    title.style.opacity = '1';
                }, 50);
            }
        }, 100);
    }
    
    // Add glow to Frankenstein notes on scroll
    const frankensteinNotes = document.querySelectorAll('.frankenstein-note');
    const noteObserver = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.boxShadow = '0 0 20px rgba(255, 215, 0, 0.3)';
            } else {
                entry.target.style.boxShadow = 'none';
            }
        });
    }, { threshold: 0.3 });
    
    frankensteinNotes.forEach(note => noteObserver.observe(note));
    
    // SVG animations
    const svgs = document.querySelectorAll('svg path, svg circle, svg line, svg ellipse');
    svgs.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transition = 'opacity 0.5s';
        
        setTimeout(() => {
            element.style.opacity = '1';
        }, index * 50);
    });
    
    // Add pulse effect to important numbers
    const statNumbers = document.querySelectorAll('.stat-number');
    statNumbers.forEach(num => {
        num.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.2)';
            this.style.transition = 'transform 0.3s';
        });
        
        num.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Blood drop effect (optional visual enhancement)
    function createBloodDrop() {
        const drop = document.createElement('div');
        drop.style.position = 'fixed';
        drop.style.width = '2px';
        drop.style.height = '20px';
        drop.style.background = 'linear-gradient(180deg, transparent, #8B0000)';
        drop.style.left = Math.random() * window.innerWidth + 'px';
        drop.style.top = '-20px';
        drop.style.pointerEvents = 'none';
        drop.style.zIndex = '1';
        drop.style.opacity = '0.5';
        
        document.body.appendChild(drop);
        
        let pos = -20;
        const interval = setInterval(() => {
            pos += 3;
            drop.style.top = pos + 'px';
            
            if (pos > window.innerHeight) {
                clearInterval(interval);
                drop.remove();
            }
        }, 20);
    }
    
    // Uncomment to enable blood drops effect
    // setInterval(() => {
    //     if (Math.random() > 0.95) {
    //         createBloodDrop();
    //     }
    // }, 100);
    
    // Add electric spark effect to navigation
    const navLinks = document.querySelectorAll('.navigation a');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Create spark effect
            const spark = document.createElement('div');
            spark.style.position = 'absolute';
            spark.style.width = '10px';
            spark.style.height = '10px';
            spark.style.borderRadius = '50%';
            spark.style.background = 'var(--accent-electric)';
            spark.style.boxShadow = '0 0 10px var(--accent-electric)';
            spark.style.left = e.clientX + 'px';
            spark.style.top = e.clientY + 'px';
            spark.style.pointerEvents = 'none';
            spark.style.zIndex = '9999';
            
            document.body.appendChild(spark);
            
            setTimeout(() => {
                spark.style.transition = 'all 0.5s';
                spark.style.transform = 'scale(0)';
                spark.style.opacity = '0';
            }, 10);
            
            setTimeout(() => {
                spark.remove();
            }, 500);
        });
    });
    
    // Console message
    console.log('%c⚡ EL CORPUS VITAE ⚡', 'color: #00CED1; font-size: 24px; font-weight: bold;');
    console.log('%c"La vida es una chispa eléctrica en la carne."', 'color: #FFD700; font-size: 14px; font-style: italic;');
    console.log('%c- Dr. Victor Frankenstein', 'color: #8B0000; font-size: 12px;');
});
