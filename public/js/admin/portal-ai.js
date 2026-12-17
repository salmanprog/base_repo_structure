(() => {
    const canvas = document.getElementById('portal-ai-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let width = 0;
    let height = 0;
    let nodes = [];
    let pulses = [];
    let mouse = { x: null, y: null };
    let raf = 0;

    const NODE_COUNT = () => Math.min(90, Math.floor((width * height) / 14000));
    const CONNECT_DIST = 140;

    function resize() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
        seed();
    }

    function seed() {
        const count = NODE_COUNT();
        nodes = Array.from({ length: count }, () => ({
            x: Math.random() * width,
            y: Math.random() * height,
            vx: (Math.random() - 0.5) * 0.45,
            vy: (Math.random() - 0.5) * 0.45,
            r: Math.random() * 1.8 + 1.2,
            glow: Math.random(),
        }));
        pulses = [];
    }

    function spawnPulse(a, b) {
        if (pulses.length > 28) return;
        pulses.push({
            x: a.x,
            y: a.y,
            tx: b.x,
            ty: b.y,
            t: 0,
            speed: 0.012 + Math.random() * 0.02,
        });
    }

    function draw() {
        ctx.clearRect(0, 0, width, height);

        const haze = ctx.createRadialGradient(
            width * 0.5,
            height * 0.45,
            40,
            width * 0.5,
            height * 0.45,
            Math.max(width, height) * 0.7
        );
        haze.addColorStop(0, 'rgba(26, 115, 232, 0.06)');
        haze.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = haze;
        ctx.fillRect(0, 0, width, height);

        for (let i = 0; i < nodes.length; i++) {
            const a = nodes[i];

            if (!reduceMotion) {
                a.x += a.vx;
                a.y += a.vy;
                if (a.x < 0 || a.x > width) a.vx *= -1;
                if (a.y < 0 || a.y > height) a.vy *= -1;
                a.glow += 0.02;
            }

            if (mouse.x !== null) {
                const dx = a.x - mouse.x;
                const dy = a.y - mouse.y;
                const dist = Math.hypot(dx, dy);
                if (dist < 160) {
                    a.x += dx * 0.01;
                    a.y += dy * 0.01;
                }
            }

            for (let j = i + 1; j < nodes.length; j++) {
                const b = nodes[j];
                const dx = a.x - b.x;
                const dy = a.y - b.y;
                const dist = Math.hypot(dx, dy);

                if (dist < CONNECT_DIST) {
                    const alpha = 1 - dist / CONNECT_DIST;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.strokeStyle = `rgba(26, 115, 232, ${alpha * 0.22})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();

                    if (!reduceMotion && Math.random() < 0.002) {
                        spawnPulse(a, b);
                    }
                }
            }

            const pulse = 0.55 + Math.sin(a.glow) * 0.45;
            ctx.beginPath();
            ctx.arc(a.x, a.y, a.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(18, 89, 196, ${0.35 + pulse * 0.3})`;
            ctx.fill();

            ctx.beginPath();
            ctx.arc(a.x, a.y, a.r * 3.2, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(14, 165, 233, ${0.04 + pulse * 0.06})`;
            ctx.fill();
        }

        for (let i = pulses.length - 1; i >= 0; i--) {
            const p = pulses[i];
            p.t += p.speed;
            if (p.t >= 1) {
                pulses.splice(i, 1);
                continue;
            }
            const x = p.x + (p.tx - p.x) * p.t;
            const y = p.y + (p.ty - p.y) * p.t;
            ctx.beginPath();
            ctx.arc(x, y, 2.2, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(126, 182, 248, 0.95)';
            ctx.shadowColor = '#1a73e8';
            ctx.shadowBlur = 10;
            ctx.fill();
            ctx.shadowBlur = 0;
        }

        raf = requestAnimationFrame(draw);
    }

    window.addEventListener('resize', resize);
    window.addEventListener('mousemove', (e) => {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
    });
    window.addEventListener('mouseleave', () => {
        mouse.x = null;
        mouse.y = null;
    });

    resize();
    draw();

    window.addEventListener('beforeunload', () => cancelAnimationFrame(raf));
})();
