/**
 * tooth-3d.js — Three.js Interactive Tooth Background
 * Premium Dental Clinic
 */
(function() {
    'use strict';

    const canvas = document.getElementById('tooth-canvas');
    if (!canvas || typeof THREE === 'undefined') return;

    // ── Renderer ──────────────────────────────────────────
    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(canvas.offsetWidth, canvas.offsetHeight);
    renderer.setClearColor(0x000000, 0);
    renderer.shadowMap.enabled = true;

    // ── Scene & Camera ────────────────────────────────────
    const scene  = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, canvas.offsetWidth / canvas.offsetHeight, 0.1, 100);
    camera.position.set(0, 0, 8);

    // ── Lights ────────────────────────────────────────────
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.4);
    scene.add(ambientLight);

    const pointLight1 = new THREE.PointLight(0x00D9FF, 2, 20);
    pointLight1.position.set(4, 5, 4);
    scene.add(pointLight1);

    const pointLight2 = new THREE.PointLight(0x6C5CE7, 1.5, 20);
    pointLight2.position.set(-4, -3, 2);
    scene.add(pointLight2);

    const dirLight = new THREE.DirectionalLight(0xffffff, 0.8);
    dirLight.position.set(2, 8, 5);
    scene.add(dirLight);

    // ── Create tooth shape (procedural) ───────────────────
    function createToothGeometry() {
        const shape = new THREE.Shape();
        // Crown (top part)
        shape.moveTo(0, 3.2);
        shape.bezierCurveTo(-0.3, 3.8,  -1.2, 4.0, -1.4, 3.2);
        shape.bezierCurveTo(-1.8, 2.5,  -1.6, 1.5, -1.5, 0.8);
        shape.bezierCurveTo(-1.3, 0.0,  -1.0, -0.5, -0.8, -1.2);
        shape.bezierCurveTo(-0.5, -2.2,  0.0, -2.5,  0.0, -2.5);
        shape.bezierCurveTo( 0.0, -2.5,  0.5, -2.2,  0.8, -1.2);
        shape.bezierCurveTo( 1.0, -0.5,  1.3,  0.0,  1.5,  0.8);
        shape.bezierCurveTo( 1.6,  1.5,  1.8,  2.5,  1.4,  3.2);
        shape.bezierCurveTo( 1.2,  4.0,  0.3,  3.8,  0.0,  3.2);

        const extrudeSettings = {
            depth: 0.8,
            bevelEnabled: true,
            bevelThickness: 0.12,
            bevelSize: 0.1,
            bevelSegments: 8,
            curveSegments: 24,
        };
        return new THREE.ExtrudeGeometry(shape, extrudeSettings);
    }

    // ── Materials ─────────────────────────────────────────
    const toothMaterial = new THREE.MeshPhongMaterial({
        color: 0xF8FAFF,
        specular: 0x8EEEFF,
        shininess: 160,
        transparent: true,
        opacity: 0.92,
    });

    const wireMaterial = new THREE.MeshBasicMaterial({
        color: 0x00D9FF,
        wireframe: true,
        transparent: true,
        opacity: 0.06,
    });

    // ── Tooth Group ───────────────────────────────────────
    const toothGroup = new THREE.Group();
    scene.add(toothGroup);

    const toothGeo  = createToothGeometry();
    const toothMesh = new THREE.Mesh(toothGeo, toothMaterial);
    const wireMesh  = new THREE.Mesh(toothGeo, wireMaterial);
    toothMesh.scale.set(0.72, 0.72, 0.72);
    toothMesh.position.set(0, -0.3, -0.4);
    toothMesh.castShadow = true;
    wireMesh.scale.copy(toothMesh.scale);
    wireMesh.position.copy(toothMesh.position);
    toothGroup.add(toothMesh);
    toothGroup.add(wireMesh);

    toothGroup.position.set(3.5, 0, 0);
    toothGroup.rotation.z = 0.15;

    // ── Floating DNA-like particles ───────────────────────
    const particleCount = 180;
    const particleGeo   = new THREE.BufferGeometry();
    const positions = new Float32Array(particleCount * 3);
    const colors    = new Float32Array(particleCount * 3);

    for (let i = 0; i < particleCount; i++) {
        positions[i * 3]     = (Math.random() - 0.5) * 22;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 16;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 10 - 5;
        const t = Math.random();
        // Interpolate between cyan and purple
        colors[i * 3]     = t * (108/255) + (1-t) * (0/255);
        colors[i * 3 + 1] = t * (92/255)  + (1-t) * (217/255);
        colors[i * 3 + 2] = t * (231/255) + (1-t) * (255/255);
    }
    particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    particleGeo.setAttribute('color', new THREE.BufferAttribute(colors, 3));

    const particleMat = new THREE.PointsMaterial({
        size: 0.07,
        vertexColors: true,
        transparent: true,
        opacity: 0.75,
        sizeAttenuation: true,
    });
    const particles = new THREE.Points(particleGeo, particleMat);
    scene.add(particles);

    // ── Ring orbits ───────────────────────────────────────
    function createRing(radius, color, opacity) {
        const geo = new THREE.RingGeometry(radius, radius + 0.02, 80);
        const mat = new THREE.MeshBasicMaterial({
            color,
            side: THREE.DoubleSide,
            transparent: true,
            opacity,
        });
        return new THREE.Mesh(geo, mat);
    }
    const ring1 = createRing(2.2, 0x00D9FF, 0.15);
    const ring2 = createRing(3.2, 0x6C5CE7, 0.10);
    const ring3 = createRing(4.5, 0x00D9FF, 0.06);
    ring1.rotation.x = 1.2; ring1.position.set(3.5, 0, 0);
    ring2.rotation.x = 0.8; ring2.position.set(3.5, 0, 0);
    ring3.rotation.x = 0.5; ring3.position.set(3.5, 0, 0);
    scene.add(ring1, ring2, ring3);

    // ── Mouse interaction ─────────────────────────────────
    const mouse = { x: 0, y: 0 };
    const targetRotation = { x: 0, y: 0 };
    const currentRotation = { x: 0, y: 0 };

    window.addEventListener('mousemove', (e) => {
        mouse.x = (e.clientX / window.innerWidth  - 0.5) * 2;
        mouse.y = (e.clientY / window.innerHeight - 0.5) * 2;
    });

    // ── Intro animation (GSAP if available) ──────────────
    if (typeof gsap !== 'undefined') {
        gsap.from(toothGroup.scale, { x:0, y:0, z:0, duration:1.8, ease:'elastic.out(1,0.5)', delay:0.8 });
        gsap.from(toothGroup.position, { x:6, duration:1.4, ease:'power3.out', delay:0.5 });
    }

    // ── Animate ───────────────────────────────────────────
    const clock = new THREE.Clock();
    let frame;

    function animate() {
        frame = requestAnimationFrame(animate);
        const elapsed = clock.getElapsedTime();

        // Mouse follow — smooth lerp
        targetRotation.y = mouse.x * 0.45;
        targetRotation.x = -mouse.y * 0.25;
        currentRotation.x += (targetRotation.x - currentRotation.x) * 0.06;
        currentRotation.y += (targetRotation.y - currentRotation.y) * 0.06;

        // Tooth idle float + mouse
        toothGroup.rotation.y = currentRotation.y + elapsed * 0.35;
        toothGroup.rotation.x = currentRotation.x + Math.sin(elapsed * 0.4) * 0.08;
        toothGroup.position.y = Math.sin(elapsed * 0.6) * 0.3;

        // Rings orbit
        ring1.rotation.z = elapsed * 0.5;
        ring2.rotation.z = -elapsed * 0.3;
        ring3.rotation.z = elapsed * 0.2;

        // Particles drift
        particles.rotation.y = elapsed * 0.04;
        particles.rotation.x = elapsed * 0.02;

        // Light orbit
        pointLight1.position.x = Math.sin(elapsed * 0.7) * 6;
        pointLight1.position.z = Math.cos(elapsed * 0.7) * 6;
        pointLight2.position.x = Math.cos(elapsed * 0.5) * 5;
        pointLight2.position.z = Math.sin(elapsed * 0.5) * 5;

        renderer.render(scene, camera);
    }

    animate();

    // ── Resize ────────────────────────────────────────────
    function onResize() {
        const w = canvas.offsetWidth;
        const h = canvas.offsetHeight;
        renderer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }
    window.addEventListener('resize', onResize);

    // ── Visibility pause ─────────────────────────────────
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            cancelAnimationFrame(frame);
        } else {
            clock.start();
            animate();
        }
    });

})();
