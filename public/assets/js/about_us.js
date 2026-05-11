document.addEventListener('DOMContentLoaded', function () {
    const team = window.teamData;
    const gallery = document.getElementById('team-gallery');
    const descBox = document.getElementById('team-desc-box');
    let selected = 0;

    function renderGallery() {
        gallery.innerHTML = team.map((member, idx) => `
            <div class="team-card${idx === selected ? ' selected' : ''}" data-idx="${idx}">
                <img src="${member.img}" alt="${member.name}">
                <div class="team-name">${member.name}</div>
                <div class="team-role">${member.role}</div>
            </div>
        `).join('');
    }

    function renderDesc() {
        const member = team[selected];
        descBox.innerHTML = `
            <div class="team-desc-main">
                <div class="team-desc-title">${member.name} - ${member.role}</div>
                <div class="team-desc-text">${member.desc}</div>
            </div>
        `;
    }

    gallery.addEventListener('click', function (e) {
        const card = e.target.closest('.team-card');
        if (!card) return;
        const idx = Number(card.dataset.idx);
        if (idx === selected) return;
        selected = idx;
        renderGallery();
        renderDesc();
    });

    renderGallery();
    renderDesc();
});