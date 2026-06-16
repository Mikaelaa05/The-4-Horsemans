// gallery.js
document.addEventListener('DOMContentLoaded', function () {
    const data = window.galleryData;
    if (!data) {
        console.error("Gallery data source missing.");
        return;
    }

    // Interactive states trackers
    let currentCatIndex = 1; // Defaulting directly to "Characters" index
    let currentItemIndex = 0;

    const categories = data.categories;
    const catLabel = document.getElementById('current-category-label');
    const carousel = document.getElementById('character-carousel');
    const detailsContainer = document.getElementById('character-details');

    // Drag-to-Scroll State Variables
    let isDown = false;
    let startX;
    let scrollLeft;
    let dragDetected = false; // Flag to differentiate between clicking and dragging

    function syncGalleryView() {
        const categoryName = categories[currentCatIndex];
        if (catLabel) catLabel.textContent = categoryName;

        const items = data[categoryName] || [];
        carousel.innerHTML = '';

        // Verification safety boundary check
        if (currentItemIndex >= items.length) {
            currentItemIndex = 0;
        }

        // Render cards into horizontal layout viewport container
        items.forEach((item, index) => {
            const card = document.createElement('div');
            card.className = `carousel-card ${index === currentItemIndex ? 'center' : 'side'}`;
            card.setAttribute('data-idx', index);
            
            card.innerHTML = `
                <img src="${item.img}" alt="${item.name}" draggable="false"><br>
                <div class="card-title-text">${item.name}</div>
            `;

            // Make individual thumb cards independently clickable (only if they didn't drag)
            card.addEventListener('click', (e) => {
                if (dragDetected) {
                    e.preventDefault();
                    return;
                }
                currentItemIndex = index;
                syncGalleryView();
            });

            carousel.appendChild(card);
        });

        // Sync and render out details box layout split views
        if (items.length > 0) {
            renderDetailsPanel(items[currentItemIndex]);
        } else {
            detailsContainer.innerHTML = '';
        }
    }

    function renderDetailsPanel(item) {
        detailsContainer.innerHTML = `
            <div class="character-info-box">
                <div class="character-desc-img-row">
                    <div class="character-desc-text-side">
                        <div class="character-name">${item.name}</div>
                        <div class="character-desc-text">${item.desc}</div>
                    </div>
                    <div class="character-main-img-side">
                        <img src="${item.img}" alt="${item.name}" id="focused-gallery-view">
                    </div>
                </div>
            </div>
            <div class="character-art-row">
                <div class="character-art-box character-art-2d active-tab">
                    <img src="${item.art2d}" alt="2D Art of ${item.name}">
                    <div class="character-art-label">2D Concept View</div>
                </div>
                <div class="character-art-box character-art-3d">
                    <img src="${item.art3d}" alt="3D Model of ${item.name}">
                    <div class="character-art-label">3D Render View</div>
                </div>
            </div>
        `;

        // Handle interaction transitions between 2D & 3D tabs
        const mainDisplayImg = document.getElementById('focused-gallery-view');
        const artTabs = detailsContainer.querySelectorAll('.character-art-box');

        artTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                artTabs.forEach(t => t.classList.remove('active-tab'));
                tab.classList.add('active-tab');

                const chosenImgSource = tab.querySelector('img').getAttribute('src');
                if (mainDisplayImg) {
                    mainDisplayImg.src = chosenImgSource;
                }
            });
        });
    }

    // --- Drag-to-Scroll Mechanism Logic Setup ---

    carousel.addEventListener('mousedown', (e) => {
        isDown = true;
        dragDetected = false;
        carousel.classList.add('active-dragging');
        startX = e.pageX - carousel.offsetLeft;
        scrollLeft = carousel.scrollLeft;
    });

    carousel.addEventListener('mouseleave', () => {
        isDown = false;
        carousel.classList.remove('active-dragging');
    });

    carousel.addEventListener('mouseup', () => {
        isDown = false;
        carousel.classList.remove('active-dragging');
    });

    carousel.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        
        const x = e.pageX - carousel.offsetLeft;
        const walk = (x - startX) * 1.5; // Multiply by 1.5 to tweak drag sensitivity
        
        // If the movement is greater than 5 pixels, flag it as a drag
        if (Math.abs(walk) > 5) {
            dragDetected = true;
        }
        
        carousel.scrollLeft = scrollLeft - walk;
    });

    // --- Arrow Button Click Event Listeners ---

    // Category Cycles Left
    document.getElementById('category-left').addEventListener('click', () => {
        currentCatIndex = (currentCatIndex - 1 + categories.length) % categories.length;
        currentItemIndex = 0;
        syncGalleryView();
    });

    // Category Cycles Right
    document.getElementById('category-right').addEventListener('click', () => {
        currentCatIndex = (currentCatIndex + 1) % categories.length;
        currentItemIndex = 0;
        syncGalleryView();
    });

    // Item/Character Shifting Left
    document.getElementById('char-left').addEventListener('click', () => {
        const categoryName = categories[currentCatIndex];
        const items = data[categoryName] || [];
        if (items.length === 0) return;

        currentItemIndex = (currentItemIndex - 1 + items.length) % items.length;
        syncGalleryView();
        scrollToActiveElement();
    });

    // Item/Character Shifting Right
    document.getElementById('char-right').addEventListener('click', () => {
        const categoryName = categories[currentCatIndex];
        const items = data[categoryName] || [];
        if (items.length === 0) return;

        currentItemIndex = (currentItemIndex + 1) % items.length;
        syncGalleryView();
        scrollToActiveElement();
    });

    function scrollToActiveElement() {
        const activeCard = carousel.children[currentItemIndex];
        if (activeCard) {
            carousel.scrollTo({
                left: activeCard.offsetLeft - (carousel.offsetWidth / 2) + (activeCard.offsetWidth / 2),
                behavior: 'smooth'
            });
        }
    }

    // Run Initial Layout Render
    syncGalleryView();
});