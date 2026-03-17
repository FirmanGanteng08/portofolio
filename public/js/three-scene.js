/**
 * Three.js Scene — Firman Portfolio 2026
 * Neural Network Particle System with Geometric Objects
 */

(function () {
    'use strict';

    const canvas = document.getElementById('threeCanvas');
    if (!canvas || typeof THREE === 'undefined') return;

    /* ──────────────── CONFIG ──────────────── */
    const CONFIG = {
        particles:    { count: 120, spread: 20, size: 0.04, speed: 0.0003 },
        connections:  { maxDist: 3.5, opacity: 0.15 },
        colors: {
            primary:   new THREE.Color(0x00d4ff),
            secondary: new THREE.Color(0x7b2fff),
            accent:    new THREE.Color(0xff2d78),
            white:     new THREE.Color(0xffffff),
        },
        mouse:        { influence: 0.001 },
        geo:          { count: 6 },
    };

    /* ──────────────── INIT ──────────────── */
    let W = window.innerWidth;
    let H = window.innerHeight;

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: true,
        powerPreference: 'high-performance',
    });
    renderer.setSize(W, H);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setClearColor(0x000000, 0);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, W / H, 0.1, 100);
    camera.position.z = 12;

    /* ──────────────── PARTICLES ──────────────── */
    const particleCount = CONFIG.particles.count;
    const positions = new Float32Array(particleCount * 3);
    const velocities = [];
    const colors = new Float32Array(particleCount * 3);
    const sizes = new Float32Array(particleCount);

    const colorPalette = [
        CONFIG.colors.primary,
        CONFIG.colors.secondary,
        CONFIG.colors.accent,
        CONFIG.colors.white,
    ];

    for (let i = 0; i < particleCount; i++) {
        const s = CONFIG.particles.spread;
        positions[i * 3]     = (Math.random() - 0.5) * s;
        positions[i * 3 + 1] = (Math.random() - 0.5) * s * 0.6;
        positions[i * 3 + 2] = (Math.random() - 0.5) * s * 0.5;

        velocities.push({
            x: (Math.random() - 0.5) * 0.006,
            y: (Math.random() - 0.5) * 0.004,
            z: (Math.random() - 0.5) * 0.003,
        });

        const col = colorPalette[Math.floor(Math.random() * colorPalette.length)];
        colors[i * 3]     = col.r;
        colors[i * 3 + 1] = col.g;
        colors[i * 3 + 2] = col.b;

        sizes[i] = Math.random() * 0.03 + 0.02;
    }

    const particleGeo = new THREE.BufferGeometry();
    particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    particleGeo.setAttribute('color',    new THREE.BufferAttribute(colors,    3));
    particleGeo.setAttribute('size',     new THREE.BufferAttribute(sizes,     1));

    const particleMat = new THREE.ShaderMaterial({
        uniforms: { time: { value: 0 } },
        vertexShader: `
            attribute float size;
            attribute vec3 color;
            varying vec3 vColor;
            void main() {
                vColor = color;
                vec4 mvPos = modelViewMatrix * vec4(position, 1.0);
                gl_PointSize = size * (280.0 / -mvPos.z);
                gl_Position  = projectionMatrix * mvPos;
            }
        `,
        fragmentShader: `
            varying vec3 vColor;
            void main() {
                float d = length(gl_PointCoord - vec2(0.5));
                if (d > 0.5) discard;
                float alpha = smoothstep(0.5, 0.1, d) * 0.85;
                gl_FragColor = vec4(vColor, alpha);
            }
        `,
        transparent: true,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
        vertexColors: true,
    });

    const particleMesh = new THREE.Points(particleGeo, particleMat);
    scene.add(particleMesh);

    /* ──────────────── CONNECTION LINES ──────────────── */
    const linePositions  = new Float32Array(particleCount * particleCount * 6);
    const lineColors     = new Float32Array(particleCount * particleCount * 6);
    const lineGeo = new THREE.BufferGeometry();
    lineGeo.setAttribute('position', new THREE.BufferAttribute(linePositions, 3));
    lineGeo.setAttribute('color',    new THREE.BufferAttribute(lineColors,    3));

    const lineMat = new THREE.LineSegments(lineGeo, new THREE.LineBasicMaterial({
        vertexColors:  true,
        transparent:   true,
        blending:      THREE.AdditiveBlending,
        depthWrite:    false,
    }));
    scene.add(lineMat);

    function updateConnections() {
        let idx = 0;
        const maxD = CONFIG.connections.maxDist;

        for (let i = 0; i < particleCount; i++) {
            for (let j = i + 1; j < particleCount; j++) {
                const dx = positions[i*3]   - positions[j*3];
                const dy = positions[i*3+1] - positions[j*3+1];
                const dz = positions[i*3+2] - positions[j*3+2];
                const d  = Math.sqrt(dx*dx + dy*dy + dz*dz);

                if (d < maxD) {
                    const alpha = (1 - d / maxD) * CONFIG.connections.opacity;
                    linePositions[idx]     = positions[i*3];
                    linePositions[idx+1]   = positions[i*3+1];
                    linePositions[idx+2]   = positions[i*3+2];
                    linePositions[idx+3]   = positions[j*3];
                    linePositions[idx+4]   = positions[j*3+1];
                    linePositions[idx+5]   = positions[j*3+2];
                    lineColors[idx]     = colors[i*3]   * alpha;
                    lineColors[idx+1]   = colors[i*3+1] * alpha;
                    lineColors[idx+2]   = colors[i*3+2] * alpha;
                    lineColors[idx+3]   = colors[j*3]   * alpha;
                    lineColors[idx+4]   = colors[j*3+1] * alpha;
                    lineColors[idx+5]   = colors[j*3+2] * alpha;
                    idx += 6;
                }
            }
        }

        lineGeo.setDrawRange(0, idx / 3);
        lineGeo.attributes.position.needsUpdate = true;
        lineGeo.attributes.color.needsUpdate    = true;
    }

    /* ──────────────── FLOATING GEOMETRIES ──────────────── */
    const geoObjects = [];
    const geoShapes = [
        new THREE.IcosahedronGeometry(0.4, 0),
        new THREE.OctahedronGeometry(0.5, 0),
        new THREE.TetrahedronGeometry(0.4, 0),
        new THREE.DodecahedronGeometry(0.4, 0),
        new THREE.IcosahedronGeometry(0.3, 1),
        new THREE.OctahedronGeometry(0.3, 0),
    ];
    const geoColors = [0x00d4ff, 0x7b2fff, 0xff2d78, 0x00d4ff, 0x7b2fff, 0xff2d78];

    for (let i = 0; i < CONFIG.geo.count; i++) {
        const geo = geoShapes[i];
        const mat = new THREE.MeshBasicMaterial({
            color: geoColors[i],
            wireframe: true,
            transparent: true,
            opacity: 0.12,
        });
        const mesh = new THREE.Mesh(geo, mat);
        mesh.position.set(
            (Math.random() - 0.5) * 14,
            (Math.random() - 0.5) * 8,
            (Math.random() - 0.5) * 4 - 3
        );
        mesh.userData = {
            rotX: (Math.random() - 0.5) * 0.008,
            rotY: (Math.random() - 0.5) * 0.008,
            rotZ: (Math.random() - 0.5) * 0.005,
            floatAmp: Math.random() * 0.4 + 0.2,
            floatSpeed: Math.random() * 0.003 + 0.001,
            floatOffset: Math.random() * Math.PI * 2,
        };
        scene.add(mesh);
        geoObjects.push(mesh);
    }

    /* ──────────────── MOUSE PARALLAX ──────────────── */
    const mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };

    document.addEventListener('mousemove', (e) => {
        mouse.targetX = (e.clientX / W - 0.5) * 2;
        mouse.targetY = (e.clientY / H - 0.5) * 2;
    });

    /* ──────────────── ANIMATION LOOP ──────────────── */
    let frame = 0;
    const clock = new THREE.Clock();

    function animate() {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        frame++;

        /* Smooth mouse */
        mouse.x += (mouse.targetX - mouse.x) * 0.04;
        mouse.y += (mouse.targetY - mouse.y) * 0.04;

        /* Camera subtle drift */
        camera.position.x = mouse.x * 0.8;
        camera.position.y = -mouse.y * 0.5;

        /* Update particles */
        for (let i = 0; i < particleCount; i++) {
            positions[i*3]   += velocities[i].x;
            positions[i*3+1] += velocities[i].y;
            positions[i*3+2] += velocities[i].z;

            /* Bounce bounds */
            const hs = CONFIG.particles.spread / 2;
            if (Math.abs(positions[i*3])   > hs) velocities[i].x *= -1;
            if (Math.abs(positions[i*3+1]) > hs * 0.6) velocities[i].y *= -1;
            if (Math.abs(positions[i*3+2]) > hs * 0.5) velocities[i].z *= -1;
        }
        particleGeo.attributes.position.needsUpdate = true;

        /* Update connections every 2nd frame for perf */
        if (frame % 2 === 0) updateConnections();

        /* Floating geo objects */
        geoObjects.forEach((obj) => {
            obj.rotation.x += obj.userData.rotX;
            obj.rotation.y += obj.userData.rotY;
            obj.rotation.z += obj.userData.rotZ;
            obj.position.y +=
                Math.sin(t * obj.userData.floatSpeed * 1000 + obj.userData.floatOffset)
                * obj.userData.floatAmp * 0.001;
        });

        /* Gentle scene rotation based on mouse */
        particleMesh.rotation.y = mouse.x * 0.05;
        particleMesh.rotation.x = mouse.y * 0.03;

        renderer.render(scene, camera);
    }

    animate();

    /* ──────────────── RESIZE ──────────────── */
    window.addEventListener('resize', () => {
        W = window.innerWidth;
        H = window.innerHeight;
        camera.aspect = W / H;
        camera.updateProjectionMatrix();
        renderer.setSize(W, H);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    });

    /* ──────────────── SCROLL FADE ──────────────── */
    window.addEventListener('scroll', () => {
        const hero = document.getElementById('home');
        if (!hero) return;
        const scrolled = window.scrollY;
        const heroH = hero.offsetHeight;
        const opacity = Math.max(0, 1 - scrolled / (heroH * 0.6));
        canvas.style.opacity = opacity;
    }, { passive: true });
})();
