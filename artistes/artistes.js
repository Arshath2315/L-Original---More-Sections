
    (() => {
      const artists = [
        {
          name: "Indiana Brierley",
          description: "Indiana Briedley, a versatile artist based in Montreal, Quebec, Canada, embodies creativity across a variety of artistic mediums. Born and raised in the Quebec metropolis in 1997, he stands out as an illustrator, muralist, painter, draftsman, and animator. Nourished by Montreal’s culture, Indiana Briedley brings…"
        },
        {
          name: "Lager",
          description: "Lager is an emerging artist who incorporates bold colors and abstract styles, evoking strong emotions and challenging traditional norms."
        },
        {
          name: "Anyo",
          description: "Anyo explores the fusion between digital and classical art techniques, creating innovative visual narratives."
        },
        {
          name: "Timoh Garcia",
          description: "Timoh Garcia is known for his textured collages that reflect urban stories and cultural intersections."
        },
        {
          name: "Sabrina Desmarteau",
          description: "Sabrina Desmarteau uses soft palettes and organic shapes to deliver a calming and reflective artistic experience."
        }
      ];

      const artistElements = document.querySelectorAll('.artist');
      const descriptionEl = document.getElementById('artist-description');

      artistElements.forEach((artistEl, idx) => {
        artistEl.addEventListener('click', () => {
          document.querySelector('.artist.selected').classList.remove('selected');
          artistEl.classList.add('selected');
          descriptionEl.textContent = artists[idx].description;
          artistEl.focus();
        });
        artistEl.addEventListener('keydown', (e) => {
          if(e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            artistEl.click();
          }
        });
      });

      const track = document.getElementById('carousel-track');
      const slides = track.children;
      const prevBtn = document.querySelector('.carousel-button.prev');
      const nextBtn = document.querySelector('.carousel-button.next');
      let currentIndex = 0;

      const getSlidesVisible = () => {
        if(window.innerWidth <= 480) return 1;
        if(window.innerWidth <= 900) return 2;
        return 4;
      };

      function updateCarousel() {
        const slidesVisible = getSlidesVisible();

        if(currentIndex > slides.length - slidesVisible) currentIndex = slides.length - slidesVisible;
        if(currentIndex < 0) currentIndex = 0;
        const slideWidth = slides[0].getBoundingClientRect().width;
        track.style.transform = `translateX(${-slideWidth * currentIndex}px)`;
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= slides.length - slidesVisible;
      }

      prevBtn.addEventListener('click', () => {
        currentIndex--;
        updateCarousel();
      });
      nextBtn.addEventListener('click', () => {
        currentIndex++;
        updateCarousel();
      });

      let startX = 0;
      let isDragging = false;
      let currentTranslate = 0;
      let animationID = 0;

      const carouselContainer = document.querySelector('.carousel-container');

      carouselContainer.addEventListener('touchstart', touchStart);
      carouselContainer.addEventListener('touchmove', touchMove);
      carouselContainer.addEventListener('touchend', touchEnd);
      carouselContainer.addEventListener('touchcancel', touchEnd);

      function touchStart(event) {
        startX = event.touches[0].clientX;
        isDragging = true;
        carouselContainer.style.cursor = 'grabbing';
      }
      function touchMove(event) {
        if(!isDragging) return;
        const currentX = event.touches[0].clientX;
        const diffX = startX - currentX;
        if (Math.abs(diffX) > 40) {
          if (diffX > 0) {
            // Swipe left - next
            currentIndex++;
            updateCarousel();
          } else {
            // Swipe right - prev
            currentIndex--;
            updateCarousel();
          }
          isDragging = false;
          carouselContainer.style.cursor = 'grab';
        }
      }
      function touchEnd() {
        isDragging = false;
        carouselContainer.style.cursor = 'grab';
      }

      window.addEventListener('resize', updateCarousel);
      updateCarousel();
    })();
