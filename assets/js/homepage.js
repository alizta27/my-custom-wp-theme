// Mobile Menu Toggle
      function toggleMobileMenu() {
         const mobileMenu = document.getElementById('mobileMenu');
         const toggle = document.getElementById('mobileMenuToggle');
         mobileMenu.classList.toggle('active');
         toggle.classList.toggle('active');
      }

      function closeMobileMenu() {
         const mobileMenu = document.getElementById('mobileMenu');
         const toggle = document.getElementById('mobileMenuToggle');
         mobileMenu.classList.remove('active');
         toggle.classList.remove('active');
      }

      // Smooth scroll for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
         anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const target = document.querySelector(targetId);
            if (target) {
               const headerOffset = 80;
               const elementPosition = target.getBoundingClientRect().top;
               const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

               window.scrollTo({
                  top: offsetPosition,
                  behavior: 'smooth'
               });
            }
         });
      });

      // Intersection Observer for fade-in animations
      const observerOptions = {
         threshold: 0.1,
         rootMargin: '0px 0px -100px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
         entries.forEach(entry => {
            if (entry.isIntersecting) {
               entry.target.classList.add('fade-in-up');
               observer.unobserve(entry.target);
            }
         });
      }, observerOptions);

      // Observe sections and cards for animation
      document.querySelectorAll('.section, .feature-card, .cta-section, .pricing-card').forEach(el => {
         observer.observe(el);
      });

      // Header scroll shadow
      window.addEventListener('scroll', () => {
         const header = document.getElementById('header');
         if (window.scrollY > 10) {
            header.classList.add('scrolled');
         } else {
            header.classList.remove('scrolled');
         }
      });

      // Button Click Handlers
      function handleStartTrial() {
         // In production, this would redirect to the signup page
         alert('Starting your 14-day free trial!\n\nIn production, this would redirect to the signup page.');
         console.log('Redirecting to signup...');
      }

      function handleWatchDemo() {
         // In production, this would open a demo modal or video
         alert('Opening demo video!\n\nIn production, this would open a demo modal or video player.');
         console.log('Opening demo...');
      }

      function handleSignIn() {
         // In production, this would redirect to the login page
         alert('Signing in!\n\nIn production, this would redirect to the login page.');
         console.log('Redirecting to login...');
      }

      function handleContactSales() {
         // In production, this would open a contact form or calendar
         alert('Contacting sales!\n\nIn production, this would open a contact form or calendar booking.');
         console.log('Opening contact form...');
      }

      // Close mobile menu when clicking outside
      document.addEventListener('click', function (event) {
         const mobileMenu = document.getElementById('mobileMenu');
         const toggle = document.getElementById('mobileMenuToggle');

         if (mobileMenu.classList.contains('active') &&
            !mobileMenu.contains(event.target) &&
            !toggle.contains(event.target)) {
            closeMobileMenu();
         }
      });

      // Prevent body scroll when mobile menu is open
      const mobileMenu = document.getElementById('mobileMenu');
      const mobileMenuObserver = new MutationObserver(() => {
         if (mobileMenu.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
         } else {
            document.body.style.overflow = '';
         }
      });

      mobileMenuObserver.observe(mobileMenu, {
         attributes: true,
         attributeFilter: ['class']
      });

      // Feature Slide Navigation
      let currentFeatureTab = 0;
      function switchFeatureTab(index) {
         currentFeatureTab = index;

         const btns = document.querySelectorAll('.tabs-navigation .tab-btn');
         btns.forEach((btn, i) => {
            if (i === index) btn.classList.add('active');
            else btn.classList.remove('active');
         });

         const track = document.getElementById('featureSliderTrack');
         const slides = document.querySelectorAll('.feature-slide');

         if (slides.length > 0) {
            slides.forEach((slide, i) => {
               if (i === index) {
                  slide.classList.add('active-slide');
               } else {
                  slide.classList.remove('active-slide');
               }
            });
            updateSliderPosition();
         }
      }

      function updateSliderPosition() {
         if (window.innerWidth <= 900) {
            const track = document.getElementById('featureSliderTrack');
            if (track) track.style.transform = 'none';
            return;
         }
         const container = document.querySelector('.feature-slider-container');
         const track = document.getElementById('featureSliderTrack');
         const slides = document.querySelectorAll('.feature-slide');
         if (!container || !track || slides.length === 0) return;

         const containerWidth = container.clientWidth;
         const slideWidth = slides[0].offsetWidth;

         const centerOffset = (containerWidth - slideWidth) / 2;
         const targetX = centerOffset - (currentFeatureTab * slideWidth);

         track.style.transform = `translateX(${targetX}px)`;
      }

      window.addEventListener('resize', updateSliderPosition);
      window.addEventListener('load', () => setTimeout(() => switchFeatureTab(0), 100));

      // Testimonial Slider
      let currentTestimonial = 0;
      const TESTIMONIAL_COUNT = 4;

      function testimonialGoTo(index) {
         if (index === currentTestimonial) return;
         // Stop any playing video for current
         stopTestimonialVideo(currentTestimonial);
         currentTestimonial = index;
         updateTestimonialSlider();
      }

      function testimonialPrev() {
         if (currentTestimonial <= 0) return;
         stopTestimonialVideo(currentTestimonial);
         currentTestimonial = currentTestimonial - 1;
         updateTestimonialSlider();
      }

      function testimonialNext() {
         if (currentTestimonial >= TESTIMONIAL_COUNT - 1) return;
         stopTestimonialVideo(currentTestimonial);
         currentTestimonial = currentTestimonial + 1;
         updateTestimonialSlider();
      }

      function stopTestimonialVideo(index) {
         const vid = document.getElementById('tVideo' + index);
         if (vid) {
            vid.pause();
            vid.currentTime = 0;
            vid.classList.remove('playing');
         }
         const thumb = document.getElementById('tThumb' + index);
         if (thumb) thumb.style.opacity = '1';
         const overlay = document.getElementById('tOverlay' + index);
         if (overlay) overlay.style.display = '';
         const playBtn = document.getElementById('tPlay' + index);
         if (playBtn) playBtn.style.display = '';
      }

      function playTestimonial(event, index) {
         event.stopPropagation();

         // If desktop and not active slide → switch instead of play
         if (index !== currentTestimonial && window.innerWidth >= 900) {
            testimonialGoTo(index);
            return;
         }

         // 🔴 Pause ALL videos first (important for mobile)
         const allVideos = document.querySelectorAll('video[id^="tVideo"]');
         allVideos.forEach((video, i) => {
            if (i !== index) {
               video.pause();
               video.currentTime = 0; // optional: reset
               video.classList.remove('playing');

               // reset UI
               const thumb = document.getElementById('tThumb' + i);
               const overlay = document.getElementById('tOverlay' + i);
               const playBtn = document.getElementById('tPlay' + i);

               if (thumb) thumb.style.opacity = '1';
               if (overlay) overlay.style.display = 'block';
               if (playBtn) playBtn.style.display = 'block';
            }
         });

         // ▶️ Play selected video
         const vid = document.getElementById('tVideo' + index);
         const thumb = document.getElementById('tThumb' + index);
         const overlay = document.getElementById('tOverlay' + index);
         const playBtn = document.getElementById('tPlay' + index);

         if (vid) {
            vid.classList.add('playing');
            vid.play();
         }

         if (thumb) thumb.style.opacity = '0';
         if (overlay) overlay.style.display = 'none';
         if (playBtn) playBtn.style.display = 'none';
      }

      function updateNavButtons() {
         const prevBtn = document.querySelector('.t-nav-btn.prev');
         const nextBtn = document.querySelector('.t-nav-btn.next');
         if (!prevBtn || !nextBtn) return;

         const isFirst = currentTestimonial === 0;
         const isLast = currentTestimonial === TESTIMONIAL_COUNT - 1;

         // Prev button
         if (isFirst) {
            prevBtn.classList.add('t-disabled');
            prevBtn.classList.remove('active');
         } else {
            prevBtn.classList.remove('t-disabled');
            prevBtn.classList.add('active');
         }

         // Next button
         if (isLast) {
            nextBtn.classList.add('t-disabled');
         } else {
            nextBtn.classList.remove('t-disabled');
         }
      }

      function updateTestimonialSlider() {
         if (window.innerWidth <= 900) {
            const track = document.getElementById('testimonialTrack');
            if (track) track.style.transform = 'none';
            return;
         }
         const track = document.getElementById('testimonialTrack');
         const cards = document.querySelectorAll('.testimonial-card');
         const wrapper = document.querySelector('.testimonial-slider-wrapper');
         if (!track || cards.length === 0 || !wrapper) return;

         cards.forEach((card, i) => {
            if (i === currentTestimonial) {
               card.classList.add('t-active');
            } else {
               card.classList.remove('t-active');
            }
         });

         updateNavButtons();
      }

      window.addEventListener('load', () => setTimeout(() => updateTestimonialSlider(), 150));
      window.addEventListener('resize', () => updateTestimonialSlider());

      // FAQ Accordion
      function toggleFaq(btn) {
         const answer = btn.nextElementSibling;
         const isOpen = btn.classList.contains('open');

         // Close all open items first
         document.querySelectorAll('.faq-question.open').forEach(openBtn => {
            openBtn.classList.remove('open');
            openBtn.nextElementSibling.classList.remove('open');
         });

         // If it wasn't open, open it now
         if (!isOpen) {
            btn.classList.add('open');
            answer.classList.add('open');
         }
      }

      // Initialize
      console.log('GrowReach.ai landing page loaded successfully');