document.addEventListener("DOMContentLoaded", function() {
    const container = document.getElementById('globalParticles');
    if (!container) return;

    // Determine particle flavor based on pathname
    const path = window.location.pathname;
    let particleCount = 15; // Lightweight
    let color = '255, 255, 255';
    let sizeMin = 3;
    let sizeMax = 7;
    let animName = 'floatUp';
    let durationMin = 6;
    let durationMax = 12;

    if (path.includes('kalkulator')) {
        // Gold/Aqua mix for Kalkulator
        animName = 'floatDiagonal';
        sizeMax = 6;
        particleCount = 20;
    } else if (path.includes('pendidikan')) {
        // Blueish for pendidikan
        color = '200, 240, 255';
        animName = 'floatSlow';
    } else if (path.includes('kesehatan')) {
        // Greenish tint
        color = '200, 255, 220';
        animName = 'floatUp';
    } else if (path.includes('ekonomi')) {
        // Gold tint
        color = '255, 240, 200';
    } else if (path.includes('tentang')) {
        animName = 'floatDiagonal';
    }

    // Generate
    for (let i = 0; i < particleCount; i++) {
        const p = document.createElement('div');
        p.className = 'g-particle';
        
        const size = sizeMin + Math.random() * (sizeMax - sizeMin);
        const left = Math.random() * 100;
        const top = Math.random() * 100;
        const delay = Math.random() * 5;
        const duration = durationMin + Math.random() * (durationMax - durationMin);
        const opacity = 0.1 + Math.random() * 0.3;

        // For kalkulator, make some particles gold
        let finalColor = color;
        if (path.includes('kalkulator') && Math.random() > 0.5) {
            finalColor = '250, 200, 100'; // Gold-ish
        }

        p.style.cssText = `
            left: ${left}%;
            top: ${top}%;
            width: ${size}px;
            height: ${size}px;
            background: rgba(${finalColor}, ${opacity});
            animation: ${animName} ${duration}s linear ${delay}s infinite;
        `;
        container.appendChild(p);
    }
});
