// ===== BURGER MENU =====
const burger = document.getElementById('burger');
const menu = document.getElementById('menu');

burger.addEventListener('click', () => {
    burger.classList.toggle('active');
    menu.classList.toggle('active');
});

menu.querySelectorAll('.menu__list-link').forEach(link => {
    link.addEventListener('click', () => {
        burger.classList.remove('active');
        menu.classList.remove('active');
    });
});

// ===== SLIDER =====
// Переменная `slides` приходит из Games.php как JSON

const COLS = 8;
const ROWS = 5;
const TILE_DELAY_MAX = 400;
const TILE_DURATION  = 500;

let current     = 0;
let isAnimating = false;

const canvasWrapper = document.getElementById('sliderCanvas');
const sliderTitle   = document.getElementById('sliderTitle');
const sliderDesc    = document.getElementById('sliderDesc');
const sliderInfo    = document.getElementById('sliderInfo');
const dotsContainer = document.getElementById('sliderDots');

// Предзагрузка изображений
const images = [];
slides.forEach((s, i) => {
    const img = new Image();
    img.src = s.src;
    images[i] = img;
});

// Создаём точки-индикаторы
slides.forEach((_, i) => {
    const dot = document.createElement('span');
    dot.className = 'slider__dot' + (i === 0 ? ' active' : '');
    dot.addEventListener('click', () => goTo(i));
    dotsContainer.appendChild(dot);
});

function updateDots() {
    document.querySelectorAll('.slider__dot').forEach((d, i) => {
        d.classList.toggle('active', i === current);
    });
}

function updateInfo(index) {
    sliderInfo.classList.remove('visible');
    setTimeout(() => {
        sliderTitle.textContent = slides[index].title;
        sliderDesc.textContent  = slides[index].desc;
        sliderInfo.classList.add('visible');
    }, 200);
}

function renderSlide(imgEl, wrapper) {
    wrapper.innerHTML = '';
    const wrapW = wrapper.offsetWidth  || window.innerWidth;
    const wrapH = wrapper.offsetHeight || Math.round(wrapW * 0.5);
    const tileW = Math.ceil(wrapW / COLS);
    const tileH = Math.ceil(wrapH / ROWS);
    const imgRatio  = imgEl.naturalWidth / imgEl.naturalHeight;
    const wrapRatio = wrapW / wrapH;
    let drawW, drawH, offsetX, offsetY;
    if (imgRatio > wrapRatio) {
        drawH = wrapH; drawW = wrapH * imgRatio;
        offsetX = -(drawW - wrapW) / 2; offsetY = 0;
    } else {
        drawW = wrapW; drawH = wrapW / imgRatio;
        offsetX = 0; offsetY = -(drawH - wrapH) / 2;
    }
    const tiles = [];
    for (let row = 0; row < ROWS; row++) {
        for (let col = 0; col < COLS; col++) {
            const canvas = document.createElement('canvas');
            canvas.width  = tileW;
            canvas.height = tileH;
            canvas.style.cssText = `
                position:absolute;
                left:${col*tileW}px;top:${row*tileH}px;
                width:${tileW}px;height:${tileH}px;
                opacity:0;
                transform:scale(0.6) rotate(${(Math.random()-0.5)*30}deg);
                transition:opacity ${TILE_DURATION}ms ease,transform ${TILE_DURATION}ms ease;
            `;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(imgEl, offsetX - col*tileW, offsetY - row*tileH, drawW, drawH);
            wrapper.appendChild(canvas);
            tiles.push(canvas);
        }
    }
    return tiles;
}

function animateIn(tiles) {
    const shuffled = [...tiles].sort(() => Math.random() - 0.5);
    shuffled.forEach((tile, i) => {
        const delay = (i / shuffled.length) * TILE_DELAY_MAX;
        setTimeout(() => {
            tile.style.opacity   = '1';
            tile.style.transform = 'scale(1) rotate(0deg)';
        }, delay);
    });
}

function animateOut(tiles, cb) {
    const shuffled = [...tiles].sort(() => Math.random() - 0.5);
    shuffled.forEach((tile, i) => {
        const delay = (i / shuffled.length) * TILE_DELAY_MAX;
        setTimeout(() => {
            tile.style.opacity   = '0';
            tile.style.transform = `scale(0.5) rotate(${(Math.random()-0.5)*40}deg)`;
        }, delay);
    });
    setTimeout(cb, TILE_DELAY_MAX + TILE_DURATION);
}

function goTo(index) {
    if (isAnimating || index === current) return;
    isAnimating = true;
    const oldTiles = Array.from(canvasWrapper.querySelectorAll('canvas'));
    animateOut(oldTiles, () => {
        current = index;
        const img = images[current];
        const loadAndRender = () => {
            const tiles = renderSlide(img, canvasWrapper);
            animateIn(tiles);
            updateDots();
            updateInfo(current);
            setTimeout(() => { isAnimating = false; }, TILE_DELAY_MAX + TILE_DURATION);
        };
        if (img.complete && img.naturalWidth > 0) loadAndRender();
        else img.onload = loadAndRender;
    });
}

function next() { goTo((current + 1) % slides.length); }
function prev() { goTo((current - 1 + slides.length) % slides.length); }

document.getElementById('btnNext').addEventListener('click', next);
document.getElementById('btnPrev').addEventListener('click', prev);

let touchStartX = 0;
const sliderEl = document.getElementById('slider');
sliderEl.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
sliderEl.addEventListener('touchend',   e => {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) diff > 0 ? next() : prev();
});

let autoplay = setInterval(next, 4000);
sliderEl.addEventListener('mouseenter', () => clearInterval(autoplay));
sliderEl.addEventListener('mouseleave', () => { autoplay = setInterval(next, 4000); });

function init() {
    const img = images[0];
    const start = () => {
        const tiles = renderSlide(img, canvasWrapper);
        animateIn(tiles);
        updateInfo(0);
    };
    if (img.complete && img.naturalWidth > 0) start();
    else img.onload = start;
}

window.addEventListener('load', init);
if (document.readyState === 'complete') init();
