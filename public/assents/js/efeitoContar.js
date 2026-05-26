document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('.count-up');
    const duration = 2000; // Tempo total da animação em milissegundos (2 segundos)

    counters.forEach(counter => {
        const target = +counter.getAttribute('data-target');
        const startValue = 0;
        const startTime = performance.now();
        
        // Verifica se o texto original contém "%" para manter o formato
        const hasPercent = counter.innerText.includes('%');

        const updateCount = (currentTime) => {
            const elapsedTime = currentTime - startTime;
            const progress = Math.min(elapsedTime / duration, 1); // Garante que não passe de 1

            // Efeito de "Ease Out" para a contagem ficar mais lenta no final
            const easeOutProgress = 1 - Math.pow(1 - progress, 3);
            const currentCount = Math.floor(easeOutProgress * target);

            // Atualiza o texto, adicionando o % se necessário
            counter.innerText = hasPercent ? `${currentCount}%` : currentCount;

            if (progress < 1) {
                requestAnimationFrame(updateCount);
            } else {
                counter.innerText = hasPercent ? `${target}%` : target;
            }
        };

        requestAnimationFrame(updateCount);
    });
});