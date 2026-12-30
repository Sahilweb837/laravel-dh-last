// Dhauladhar Heights Resort — Vite Enhancements (zero conflict with public/script.js)
document.addEventListener('DOMContentLoaded', () => {
    // Booking date min guard (FAQ, sliders, nav, weather all handled by public/script.js)
    const checkIn = document.getElementById('checkIn');
    const checkOut = document.getElementById('checkOut');
    if (checkIn && checkOut) {
        const today = new Date().toISOString().split('T')[0];
        checkIn.min = today;
        checkOut.min = today;
        checkIn.addEventListener('change', () => {
            if (checkIn.value) {
                checkOut.min = checkIn.value;
                if (checkOut.value && checkOut.value < checkIn.value) {
                    checkOut.value = checkIn.value;
                }
            }
        });
    }

    // Gallery page lightbox (fallback for /gallery grid)
    const galleryImgs = document.querySelectorAll('figure img');
    if (galleryImgs.length && window.location.pathname.includes('/gallery')) {
        const lb = document.createElement('div');
        lb.style.cssText = 'position:fixed;inset:0;background:rgba(11,22,44,0.92);z-index:9999;display:none;align-items:center;justify-content:center;padding:24px;';
        lb.innerHTML = '<button aria-label="Close" style="position:absolute;top:20px;right:26px;background:rgba(255,255,255,0.14);color:#fff;border:none;width:44px;height:44px;border-radius:50%;font-size:22px;cursor:pointer;">&times;</button><img style="max-width:92vw;max-height:84vh;border-radius:8px;">';
        document.body.appendChild(lb);
        const imgEl = lb.querySelector('img');
        const close = () => { lb.style.display = 'none'; };
        lb.querySelector('button').addEventListener('click', close);
        lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
        galleryImgs.forEach((img) => {
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', () => {
                imgEl.src = img.currentSrc || img.src;
                lb.style.display = 'flex';
            });
        });
    }
});
