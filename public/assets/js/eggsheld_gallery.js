// eggsheld_gallery.js

document.addEventListener('DOMContentLoaded', function () {
    const gallery = window.galleryData;
    let categoryIndex = 1; // Start at "Characters"
    let charIndex = 0;

    const categories = gallery.categories;
    const categoryList = document.getElementById('category-list');
    const leftBtn = document.getElementById('category-left');
    const rightBtn = document.getElementById('category-right');
    const carousel = document.getElementById('character-carousel');
    const charLeftBtn = document.getElementById('char-left');
    const charRightBtn = document.getElementById('char-right');
    const details = document.getElementById('character-details');

    // --- CATEGORY CAROUSEL ---
    function renderCategories(slideDir = null) {
        // Only show prev, center, next
        const prevIdx = (categoryIndex - 1 + categories.length) % categories.length;
        const nextIdx = (categoryIndex + 1) % categories.length;

        categoryList.innerHTML = `
        <span class="category-item side" data-idx="${prevIdx}">${categories[prevIdx]}</span>
        <span class="category-arrow-mid" data-dir="left">&#8592;</span>
        <span class="category-item center" data-idx="${categoryIndex}">${categories[categoryIndex]}</span>
        <span class="category-arrow-mid" data-dir="right">&#8594;</span>
        <span class="category-item side" data-idx="${nextIdx}">${categories[nextIdx]}</span>
    `;

        if (slideDir) {
            categoryList.classList.add(slideDir === 'left' ? 'slide-left' : 'slide-right');
            setTimeout(() => {
                categoryList.classList.remove('slide-left', 'slide-right');
            }, 400);
        }
    }

    // --- CHARACTER CAROUSEL ---
    function renderCarousel(slideDir = null) {
        const chars = gallery[categories[categoryIndex]];
        // Only show prev, center, next
        const prevIdx = (charIndex - 1 + chars.length) % chars.length;
        const nextIdx = (charIndex + 1) % chars.length;

        carousel.innerHTML = `
            <div class="carousel-card side" data-idx="${prevIdx}">
                <img src="${chars[prevIdx].img}" alt="${chars[prevIdx].name}" style="height:60px;"><br>
                ${chars[prevIdx].name}
            </div>
            <div class="carousel-card center" data-idx="${charIndex}">
                <img src="${chars[charIndex].img}" alt="${chars[charIndex].name}" style="height:80px;"><br>
                ${chars[charIndex].name}
            </div>
            <div class="carousel-card side" data-idx="${nextIdx}">
                <img src="${chars[nextIdx].img}" alt="${chars[nextIdx].name}" style="height:60px;"><br>
                ${chars[nextIdx].name}
            </div>
        `;

        if (slideDir) {
            carousel.classList.add(slideDir === 'left' ? 'slide-left' : 'slide-right');
            setTimeout(() => {
                carousel.classList.remove('slide-left', 'slide-right');
            }, 400);
        }
    }

    function renderDetails() {
    const chars = gallery[categories[categoryIndex]];
    const char = chars[charIndex];

    details.innerHTML = `
        <div class="character-info-box">
            <div class="character-desc-img-row">
                <div class="character-desc-text-side">
                    <div class="character-desc-text">${char.desc}</div>
                    <div class="character-name">${char.name}</div>
                </div>
                <div class="character-main-img-side">
                    <img src="${char.img}" alt="${char.name}">
                </div>
            </div>
        </div>
        <div class="character-art-row">
            <div class="character-art-box character-art-2d">
                <img src="${char.art2d}" alt="2D Art of ${char.name}">
                <div class="character-art-label">2D Art of ${char.name}</div>
            </div>
            <div class="character-art-box character-art-3d">
                <img src="${char.art3d}" alt="3D Model of ${char.name}">
                <div class="character-art-label">3D Model of ${char.name}</div>
            </div>
        </div>
    `;
}

    function updateAll(slideCat = null, slideChar = null) {
        renderCategories(slideCat);
        renderCarousel(slideChar);
        renderDetails();
    }

    // --- CATEGORY NAVIGATION ---
    leftBtn.onclick = () => {
        categoryIndex = (categoryIndex - 1 + categories.length) % categories.length;
        charIndex = 0;
        updateAll('left', null);
    };
    rightBtn.onclick = () => {
        categoryIndex = (categoryIndex + 1) % categories.length;
        charIndex = 0;
        updateAll('right', null);
    };
    // Click on category name
    categoryList.onclick = (e) => {
        if (e.target.classList.contains('category-arrow-mid')) {
        if (e.target.dataset.dir === 'left') {
            categoryIndex = (categoryIndex - 1 + categories.length) % categories.length;
            charIndex = 0;
            updateAll('left');
        } else {
            categoryIndex = (categoryIndex + 1) % categories.length;
            charIndex = 0;
            updateAll('right');
        }
    }
    };

    // --- CHARACTER NAVIGATION ---
    charLeftBtn.onclick = () => {
        const chars = gallery[categories[categoryIndex]];
        charIndex = (charIndex - 1 + chars.length) % chars.length;
        updateAll(null, 'left');
    };
    charRightBtn.onclick = () => {
        const chars = gallery[categories[categoryIndex]];
        charIndex = (charIndex + 1) % chars.length;
        updateAll(null, 'right');
    };
    // Click on character card
    carousel.onclick = (e) => {
        const card = e.target.closest('.carousel-card');
        if (!card) return;
        const idx = Number(card.dataset.idx);
        if (idx === charIndex) return;
        const chars = gallery[categories[categoryIndex]];
        const dir = (idx > charIndex || (charIndex === chars.length - 1 && idx === 0)) ? 'right' : 'left';
        charIndex = idx;
        updateAll(null, dir);
    };

    updateAll();
});