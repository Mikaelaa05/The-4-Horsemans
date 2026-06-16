document.addEventListener('DOMContentLoaded', function () {
    const team = window.teamData;
    const gallery = document.getElementById('team-gallery');
    const descBox = document.getElementById('team-desc-box');
    
    if (!team || !gallery || !descBox) return;
    let selected = 0;

    function renderGallery() {
        gallery.innerHTML = team.map((member, idx) => `
            <div class="carousel-card ${idx === selected ? 'center' : 'side'}" data-idx="${idx}">
                <img src="${member.img}" alt="${member.name}">
                <div class="card-title-text">${member.name}</div>
            </div>
        `).join('');
    }

    function renderDesc() {
        const member = team[selected];
        descBox.innerHTML = `
            <div class="character-info-box" style="width: 100%; text-align: left;">
                <div class="character-desc-img-row">
                    <div class="character-desc-text-side">
                        <div class="character-name">${member.name}</div>
                        <div class="character-desc-text" style="color: #ebd174; font-family: 'Luckiest Guy', cursive; font-size: 1.4rem; margin-bottom: 0.5rem;">
                            ${member.role}
                        </div>
                        <div class="character-desc-text" style="font-family: 'Montserrat', sans-serif;">
                            ${member.desc}
                        </div>
                    </div>
                    <div class="character-main-img-side">
                        <img src="${member.img}" alt="${member.name}">
                    </div>
                </div>
            </div>
        `;
    }

    gallery.addEventListener('click', function (e) {
        const card = e.target.closest('.carousel-card');
        if (!card) return;
        const idx = Number(card.dataset.idx);
        if (idx === selected) return;
        selected = idx;
        renderGallery();
        renderDesc();
        scrollToActiveElement();
    });

    function scrollToActiveElement() {
        const activeCard = gallery.children[selected];
        if (activeCard) {
            gallery.scrollTo({
                left: activeCard.offsetLeft - (gallery.offsetWidth / 2) + (activeCard.offsetWidth / 2),
                behavior: 'smooth'
            });
        }
    }

    // --- Fixed Procedural Chicken Generation Script (Home Page Method) ---
    function spawnDecorChickens() {
        const decorContainers = document.querySelectorAll('.chicken-decor');
        
        decorContainers.forEach(container => {
            // Clear any fallback CSS styles or previously drawn assets
            container.style.backgroundImage = 'none';

            const containerWidth = container.offsetWidth;
            // Spacing anchors (Matches the Home Page config values)
            let currentX = 30;

            while (currentX < (containerWidth - 60)) {
                const chicken = document.createElement('img');
                chicken.src = '/assets/img/Chicken Cartoon - NO BG.png';
                chicken.classList.add('generated-chicken');

                // 1. Random Size Variance (Width matches 30px to 55px layout specs)
                const randomWidth = Math.floor(Math.random() * (55 - 30 + 1)) + 30;
                chicken.style.width = randomWidth + 'px';

                // 2. Set pixel horizontal coordinates 
                chicken.style.left = currentX + 'px';

                // 3. Random Direction Face Flip (50% chance to flip horizontally)
                const faceLeft = Math.random() >= 0.5;
                if (faceLeft) {
                    chicken.style.transform = 'scaleX(-1)';
                }

                container.appendChild(chicken);

                // Advance position by an organic random pixel step sequence gap
                const nextGap = Math.floor(Math.random() * (220 - 130 + 1)) + 130;
                currentX += nextGap;
            }
        });
    }

    renderGallery();
    renderDesc();
    spawnDecorChickens();
});