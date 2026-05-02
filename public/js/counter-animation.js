const counters = document.querySelectorAll(".counter");

counters.forEach(counter => {
    const targetStr = counter.dataset.count;
    const target = parseFloat(targetStr);
    const isRating = targetStr.includes('.');

    let count = 0;
    const duration = 2000; // 2 segundos de animación
    const fps = 60;
    const frames = Math.round((duration / 1000) * fps);
    const increment = target / frames;
    
    let currentFrame = 0;

    let counting = setInterval(() => {
        currentFrame++;
        count += increment;

        if (currentFrame >= frames) {
            count = target; // Asegurarse de terminar en el valor exacto
            clearInterval(counting);
        }

        if (isRating) {
            counter.innerText = count.toFixed(1) + '★';
        } else if (count >= 1000) {
            let kCount = count / 1000;
            // Al finalizar, si el número de miles es entero (ej. 50), mostramos '50K+' sin decimales
            if (currentFrame >= frames && (kCount % 1 === 0)) {
                counter.innerText = kCount.toFixed(0) + 'K+';
            } else {
                // Durante la animación o si es un decimal como 1.5K
                counter.innerText = kCount.toFixed(1) + 'K+';
            }
        } else {
            counter.innerText = Math.floor(count) + '+';
        }
    }, 1000 / fps);
});