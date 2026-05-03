// Analyseur de spectre — Web Audio API
document.addEventListener('DOMContentLoaded', () => {

    const audio = document.getElementById('main-player');
    const canvas = document.getElementById('spectrum-canvas');
    if (!audio || !canvas) return;

    const minDecibels = -140,
        maxDecibels = 80,
        fftSize = 256 * 8,
        smoothingTimeConstant = 0.3,
        meterWidth = 2,
        gap = 0,
        meterTotalWidth = meterWidth + gap,
        capHeight = 1,
        capColor = 'lime',
        gradientColor1 = '#090909',
        gradientColor2 = '#100000',
        gradientColor3 = 'red';

    window.AudioContext = window.AudioContext || window.webkitAudioContext;

    let ctxAudio, analyser, animationId;
    const capYPositionArray = [];

    function initAudio() {
        if (ctxAudio) return;

        ctxAudio = new AudioContext();
        analyser = ctxAudio.createAnalyser();
        const src = ctxAudio.createMediaElementSource(audio);

        src.connect(analyser);
        analyser.connect(ctxAudio.destination);

        analyser.minDecibels = minDecibels;
        analyser.maxDecibels = maxDecibels;
        analyser.fftSize = fftSize;
        analyser.smoothingTimeConstant = smoothingTimeConstant;

        const canvasWidth = canvas.width = canvas.offsetWidth;
        const canvasHeight = canvas.height - capHeight * 2;
        const meterNum = Math.floor(canvasWidth / meterTotalWidth);

        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
        gradient.addColorStop(0.7, gradientColor1);
        gradient.addColorStop(0.5, gradientColor2);
        gradient.addColorStop(0.1, gradientColor3);

        function renderFrame() {
            animationId = requestAnimationFrame(renderFrame);

            const data = new Uint8Array(analyser.frequencyBinCount);
            analyser.getByteFrequencyData(data);

            const step = Math.round(data.length / meterNum);
            ctx.clearRect(0, 0, canvasWidth, canvasHeight);

            for (let i = 0; i < meterNum; i++) {
                const value = Math.ceil(data[i * step]);

                if (capYPositionArray.length <= i) capYPositionArray.push(value);

                ctx.fillStyle = capColor;
                if (value < capYPositionArray[i]) {
                    ctx.fillRect(i * meterTotalWidth, canvasHeight - (--capYPositionArray[i]), meterWidth, capHeight + 1);
                } else {
                    ctx.fillRect(i * meterTotalWidth, canvasHeight - value, meterWidth, capHeight + 1);
                    capYPositionArray[i] = value;
                }

                ctx.fillStyle = gradient;
                ctx.fillRect(i * meterTotalWidth, canvasHeight - value + capHeight, meterWidth, canvasHeight);
            }
        }

        renderFrame();
    }

    audio.addEventListener('play', initAudio, { once: true });
});
