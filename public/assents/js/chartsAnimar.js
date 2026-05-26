document.addEventListener('DOMContentLoaded', () => {
    const chart = document.querySelector('.chart-container');
    const targetProgress = 78; // O valor final em %
    const duration = 2000;     // 2 segundos, igual à contagem numérica
    const startTime = performance.now();

    const animateChart = (currentTime) => {
        const elapsedTime = currentTime - startTime;
        const progress = Math.min(elapsedTime / duration, 1);

        // Aplicamos a mesma fórmula de suavização (Ease Out)
        const easeOutProgress = 1 - Math.pow(1 - progress, 3);
        const currentPercent = easeOutProgress * targetProgress;

        // Atualiza a variável CSS --pg
        chart.style.setProperty('--pg', `${currentPercent}%`);

        if (progress < 1) {
            requestAnimationFrame(animateChart);
        }
    };

    requestAnimationFrame(animateChart);
});