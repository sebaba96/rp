const ModelViewer = customElements.get('model-viewer');
const heroModel = document.querySelector('#hero-model');

// Pages whose model carries data-adaptive-quality let model-viewer draw a little below
// full resolution while the model turns, when a device cannot keep up; it is sharp again
// when still. Other pages always draw at full resolution.
if (ModelViewer) {
    ModelViewer.minimumRenderScale = heroModel?.hasAttribute('data-adaptive-quality') ? 0.75 : 1;
}

// Screens that get the phone layout of the hero (model above, headline pushed to the
// bottom): phones, and tablets held upright up to 1100 px wide (e.g. an iPad at 810 px).
// Keep in step with the matching media queries in style.css. In the notes below, "phones"
// means this layout.
const PHONE_LAYOUT_QUERY = '(max-width: 760px), (max-width: 1100px) and (orientation: portrait)';

function phoneLayout() {
    return window.matchMedia(PHONE_LAYOUT_QUERY).matches;
}

// How many degrees the camera looks down onto the model (0 = straight on).
const CAMERA_TILT_DEG = 15;
// Same, but in the phone layout (see PHONE_LAYOUT_QUERY).
const CAMERA_TILT_PHONE_DEG = 30;

// Slow spin of the model on its own axis, and how long it waits after the visitor moves it.
const SPIN_DEG_PER_SECOND = 6;
const SPIN_PAUSE_MS = 10000;

// How much larger the model starts on a phone held upright (1.3 = 30% larger;
// 1.69 = 30% and then another 30% on top).
const PHONE_PORTRAIT_ZOOM = 1.69;

// Outside the phone layout the camera steps back by this factor after the model
// fits, so the model shows about 20% smaller (1 / 1.24 = 0.8): first 30% smaller, then
// 15% larger again.
const DESKTOP_ZOOM_OUT = 1.24;

// On phones the model starts already turned this many degrees, in the same direction it spins.
const PHONE_START_TURN_DEG = 45;

// On phones the model is lifted until the top of its bounding box reaches this height
// (0 = middle of the screen, 1 = just under the top bar). The box is roomier than the
// visible pipes, so a value above 1 is what puts the visible model near the top bar.
const PHONE_MODEL_TOP = 1.15;

// On phones the camera turns around a point this many metres above the bottom of the frame
// box, which is the middle of the concrete slab. The picture is then shifted up on screen so
// the model stays where PHONE_MODEL_TOP puts it, instead of aiming the camera at a point far
// below the slab (which made a hand tilt swing the model around that low point).
const PHONE_PIVOT_HEIGHT = 0.1;

// On phones an up-down drag tilts the camera only this share of the usual amount (0.3 = 70%
// less), so the model does not swing as far up and down the screen.
const PHONE_TILT_SENSITIVITY = 0.3;
// Same for a left-right drag on phones, which turns the camera around the model. Zoom stays
// as it is.
const PHONE_TURN_SENSITIVITY = 0.3;

// Colours of the loading strips: mostly the page's pale greys, now and then a site accent.
const SCRAMBLE_SHADES = ['#ffffff', '#f4f7f9', '#eef3f6', '#e4ebf0', '#d9e2e9', '#cbd7df'];
const SCRAMBLE_ACCENTS = ['#5a9faf', '#4a8a99', '#fec274'];

const viewer = document.querySelector('#hero-model');

if (viewer) {
    initHero(viewer);
}

/**
 * Shows load progress and frames the boiler once model-viewer has it.
 */
function initHero(viewer) {
    const loaderBox = document.querySelector('#hero-loader');
    const loaderLabel = document.querySelector('#hero-loader-label');
    const scramble = buildScramble(document.querySelector('#hero-scramble'));

    viewer.addEventListener('load', () => {
        frameModel(viewer);
        prepareMaterials(viewer);
        softenPhoneTilt(viewer);
        startSpin(viewer);
        loaderBox?.classList.add('is-done');
        if (loaderLabel) {
            loaderLabel.textContent = '3D model kotlovnice je učitan.';
        }
        revealScramble(scramble);
    });

    // Re-frame when the window changes shape, so the boiler room keeps fitting the screen.
    let resizeTimer = 0;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (viewer.loaded) {
                frameModel(viewer);
            }
        }, 200);
    });

    viewer.addEventListener('error', () => {
        loaderBox?.classList.add('is-error');
        if (loaderLabel) {
            loaderLabel.textContent = 'Model kotlovnice nije moguće prikazati.';
        }
        revealScramble(scramble);
    });
}

/**
 * Fills the hero with vertical strips of uneven width that keep jumping up and down
 * while the boiler model downloads. Returns the strip layer, or null when there is none.
 */
function buildScramble(layer) {
    if (!layer) {
        return null;
    }

    const pick = (list) => list[Math.floor(Math.random() * list.length)];
    const count = phoneLayout() ? 11 : 22;
    const accentEvery = 7;

    for (let i = 0; i < count; i += 1) {
        const strip = document.createElement('span');
        strip.className = 'scramble-strip';
        strip.style.flexGrow = String(0.25 + Math.random() * 1.75);

        const accent = i % accentEvery === 3 ? pick(SCRAMBLE_ACCENTS) : null;
        const top = accent || pick(SCRAMBLE_SHADES);
        const middle = pick(SCRAMBLE_SHADES);
        const bottom = pick(SCRAMBLE_SHADES);
        const cutA = Math.round(20 + Math.random() * 25);
        const cutB = Math.round(55 + Math.random() * 25);

        const band = document.createElement('span');
        band.className = 'scramble-band';
        band.style.background = `linear-gradient(180deg, ${top} 0 ${cutA}%, ${middle} ${cutA}% ${cutB}%, ${bottom} ${cutB}% 100%)`;
        band.style.setProperty('--a', `${Math.round(-18 + Math.random() * 36)}%`);
        band.style.setProperty('--b', `${Math.round(-18 + Math.random() * 36)}%`);
        band.style.setProperty('--c', `${Math.round(-18 + Math.random() * 36)}%`);
        band.style.animationDuration = `${(1.6 + Math.random() * 1.8).toFixed(2)}s`;
        band.style.animationDelay = `${(-Math.random() * 3).toFixed(2)}s`;

        strip.style.setProperty('--out', Math.random() < 0.5 ? '-102%' : '102%');
        strip.style.setProperty('--delay', `${Math.round(Math.random() * 650)}ms`);
        strip.appendChild(band);
        layer.appendChild(strip);
    }

    for (let i = 0; i < 4; i += 1) {
        const line = document.createElement('span');
        line.className = 'scramble-glitch';
        line.style.top = `${Math.round(10 + Math.random() * 80)}%`;
        line.style.left = `${Math.round(Math.random() * 55)}%`;
        line.style.width = `${Math.round(15 + Math.random() * 35)}%`;
        line.style.setProperty('--delay', `${Math.round(Math.random() * 500)}ms`);
        layer.appendChild(line);
    }

    return layer;
}

/**
 * Slides the strips away up or down, each at its own moment, and removes the layer after.
 */
function revealScramble(layer) {
    if (!layer || layer.classList.contains('is-revealing')) {
        return;
    }

    // Let the framed model paint one frame first, so the strips open onto the finished view.
    requestAnimationFrame(() => {
        requestAnimationFrame(() => layer.classList.add('is-revealing'));
    });

    setTimeout(() => layer.remove(), 1900);
}

/**
 * On phones, scales down the up-down part of a drag by PHONE_TILT_SENSITIVITY and the
 * left-right part by PHONE_TURN_SENSITIVITY, so the model turns more calmly under a finger.
 */
function softenPhoneTilt(viewer) {
    const controlsSymbol = Object.getOwnPropertySymbols(viewer)
        .find((symbol) => String(symbol) === 'Symbol(controls)');
    const controls = controlsSymbol ? viewer[controlsSymbol] : null;

    if (typeof controls?.userAdjustOrbit !== 'function') {
        return;
    }

    const adjust = controls.userAdjustOrbit.bind(controls);
    // Checked on every move, so turning the phone or resizing the window still applies.
    controls.userAdjustOrbit = (deltaTheta, deltaPhi, deltaZoom) => {
        const phone = phoneLayout();
        adjust(
            phone ? deltaTheta * PHONE_TURN_SENSITIVITY : deltaTheta,
            phone ? deltaPhi * PHONE_TILT_SENSITIVITY : deltaPhi,
            deltaZoom
        );
    };
}

/**
 * Turns the boiler room slowly around its own vertical axis. When the visitor rotates or
 * zooms with the mouse, the spin stops and picks up again after SPIN_PAUSE_MS, keeping
 * whatever zoom and angle the visitor left.
 */
function startSpin(viewer) {
    // The spin runs even when the device asks for reduced motion: the owner wants the
    // model turning for every visitor, as with the loading animation.
    let angle = 0;
    let pausedUntil = 0;
    let last = performance.now();

    // Turn the loaded model directly (much lighter than updating the `orientation` attribute
    // every frame), and ask model-viewer to redraw, since it only redraws on camera moves.
    const sceneSymbol = Object.getOwnPropertySymbols(viewer)
        .find((symbol) => String(symbol) === 'Symbol(scene)');
    const scene = sceneSymbol ? viewer[sceneSymbol] : null;
    const model = scene?.target?.children?.[0];

    if (!model?.rotation || !model.position || typeof scene.queueRender !== 'function') {
        return;
    }

    // Turn around the middle of the model (the frame box centre), not around the file's own
    // origin: the model's middle lies away from the origin, and turning about the origin
    // swings it from side to side, off the middle of the screen.
    const box = contentBox(viewer);
    const pivot = box ? box.center : { x: 0, z: 0 };
    const base = { x: model.position.x, z: model.position.z };

    function turnTo(deg) {
        const a = (deg * Math.PI) / 180;
        const cos = Math.cos(a);
        const sin = Math.sin(a);
        model.rotation.y = a;
        // Rotating about the origin moves the pivot to (cos*x + sin*z, -sin*x + cos*z);
        // shift the model back by that much so the pivot stays put.
        model.position.x = base.x + pivot.x - (cos * pivot.x + sin * pivot.z);
        model.position.z = base.z + pivot.z - (-sin * pivot.x + cos * pivot.z);
        scene.queueRender();
    }

    // The phone layout starts a bit further into the turn.
    if (phoneLayout()) {
        angle = -PHONE_START_TURN_DEG;
        turnTo(angle);
    }

    viewer.addEventListener('camera-change', (event) => {
        if (event.detail?.source === 'user-interaction') {
            pausedUntil = performance.now() + SPIN_PAUSE_MS;
        }
    });

    // With data-pause-offscreen the spin stops while the model is scrolled out of view,
    // so the phone is not redrawing it behind the rest of the page.
    let onScreen = true;
    if (viewer.hasAttribute('data-pause-offscreen') && 'IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            onScreen = entries.some((entry) => entry.isIntersecting);
        }).observe(viewer);
    }

    function step(now) {
        // Phones draw this heavy model at only a few frames per second, so allow long frames
        // (up to 1 s) to keep the same turning speed; the cap only stops a jump after a pause.
        const elapsed = Math.min(now - last, 1000);
        last = now;

        if (now >= pausedUntil && !document.hidden && onScreen) {
            // Negative angle: clockwise when seen from above.
            angle = (angle - (SPIN_DEG_PER_SECOND * elapsed) / 1000) % 360;
            turnTo(angle);
        }

        requestAnimationFrame(step);
    }

    requestAnimationFrame(step);
}

/**
 * Draws both sides of CAD surfaces so thin pipes stay visible from the camera.
 */
async function prepareMaterials(viewer) {
    const materials = viewer.model?.materials ?? [];

    await Promise.all(materials.map(async (material) => {
        try {
            await material.ensureLoaded();
            material.setDoubleSided(true);
        } catch (error) {
            // One unfinished material should not hide the rest of the room.
        }
    }));
}

/**
 * Places the camera so the boiler room sits right of the headline.
 */
function frameModel(viewer) {
    const box = contentBox(viewer);
    const center = box?.center ?? viewer.getBoundingBoxCenter();
    const size = box?.size ?? viewer.getDimensions();
    const radius = Math.max(size.x, size.y, size.z) * 0.5;

    if (!Number.isFinite(radius) || radius === 0) {
        return;
    }

    const baseDistance = (radius / Math.sin((32 * Math.PI) / 360)) * 0.92;
    const aspect = viewer.clientWidth / Math.max(1, viewer.clientHeight);
    // model-viewer caps the requested 32deg, so measure with the angle it really uses.
    const fovDeg = Math.min(32, viewer.getFieldOfView?.() || 30);
    const tanHalfFov = Math.tan((fovDeg * Math.PI) / 360);

    // The phone layout (see PHONE_LAYOUT_QUERY) stacks the headline at the bottom of the hero,
    // so there the model is centred in the empty space above the text.
    const phone = phoneLayout();
    const screenArea = phone
        ? { left: -0.92, right: 0.92, bottom: 0.12, top: 0.9 }
        : { left: -0.94, right: 0.94, bottom: -0.9, top: 0.9 };

    /**
     * Point the camera looks at. On desktop it sits left of the model so the boiler room
     * lands right of the headline; on phones it sits below the model so the model rises
     * into the upper part of the screen.
     */
    function targetFor(distance, lift = 0.5) {
        if (phone) {
            return {
                x: center.x,
                y: center.y - distance * tanHalfFov * lift,
                z: center.z,
            };
        }
        return {
            x: center.x - radius * 0.55,
            y: center.y + radius * 0.16,
            z: center.z,
        };
    }

    /**
     * Camera orbit for a given distance.
     */
    function orbitFor(distance) {
        const dx = phone ? 0 : distance * 0.15 + radius * 0.55;
        // Camera sits a little above the model, so we look slightly down onto the boiler room.
        const tiltDeg = phone ? CAMERA_TILT_PHONE_DEG : CAMERA_TILT_DEG;
        const dy = Math.hypot(dx, distance) * Math.tan((tiltDeg * Math.PI) / 180);
        const orbitRadius = Math.hypot(dx, dy, distance);
        return {
            orbitRadius,
            theta: Math.atan2(dx, distance),
            phi: Math.acos(dy / orbitRadius),
        };
    }

    // The default distance can push the model out of its area (past the right edge on wide
    // screens, behind the text on phones), so step back until the whole boiler room fits.
    let distance = baseDistance;
    if (box) {
        for (
            let i = 0;
            i < 60 && !fitsOnScreen(box, targetFor(distance), orbitFor(distance), aspect, fovDeg, screenArea);
            i += 1
        ) {
            distance *= 1.05;
        }
    }

    if (!phone) {
        distance *= DESKTOP_ZOOM_OUT;
    }

    // Phones held upright: show the model 30% larger on first load (camera 1.3x closer),
    // even if the outer edges then run slightly past the screen while it turns.
    if (phone && viewer.clientHeight > viewer.clientWidth) {
        distance /= PHONE_PORTRAIT_ZOOM;
    }

    // Phones: lift the model until its top edge reaches PHONE_MODEL_TOP, just under the top
    // bar. Upright tablets are less tall for their width, so that rule leaves a wide empty
    // gap above the headline; there the model is lifted only to the middle of the free space
    // between the top bar and the headline instead.
    let lift = 0.5;
    if (phone && box) {
        const orbit = orbitFor(distance);
        const tallPhone = viewer.clientHeight / Math.max(1, viewer.clientWidth) >= 1.7;
        const goal = tallPhone ? null : freeSpaceMiddle(viewer);
        for (let i = 0; i < 100; i += 1) {
            const bounds = screenBounds(box, targetFor(distance, lift), orbit, aspect, fovDeg);
            if (!bounds) {
                break;
            }
            const reached = goal === null
                ? bounds.maxY >= PHONE_MODEL_TOP
                : (bounds.minY + bounds.maxY) / 2 >= goal;
            if (reached) {
                break;
            }
            lift += 0.02;
        }
    }

    let target = targetFor(distance, lift);
    let { orbitRadius, theta, phi } = orbitFor(distance);

    // Phones: move the turning point up into the slab. The camera moves up with it, in its
    // own picture plane (so the model keeps its size and place in the view), and the
    // picture is shifted up by that same amount, so the model stays where it was on screen.
    let rise = 0;
    const depth = orbitRadius;
    if (phone && box) {
        const pivotY = box.center.y - box.size.y / 2 + PHONE_PIVOT_HEIGHT;
        const up = pivotY - target.y;
        if (up > 0) {
            rise = up * Math.sin(phi);
            orbitRadius -= up * Math.cos(phi);
            target = { x: target.x, y: pivotY, z: target.z };
        }
    }

    viewer.minCameraOrbit = `auto auto ${distance * 0.45}m`;
    viewer.maxCameraOrbit = `auto auto ${distance * 2.8}m`;
    viewer.cameraTarget = `${target.x}m ${target.y}m ${target.z}m`;
    viewer.cameraOrbit = `${(theta * 180) / Math.PI}deg ${(phi * 180) / Math.PI}deg ${orbitRadius}m`;
    viewer.fieldOfView = '32deg';
    viewer.jumpCameraToGoal();
    shiftPicture(viewer, rise, depth);
    // Again once model-viewer has settled the camera's angle for this screen shape.
    requestAnimationFrame(() => {
        viewer.jumpCameraToGoal();
        shiftPicture(viewer, rise, depth);
    });
}

/**
 * Shifts the drawn picture up by as much as `rise` metres measures at `depth` metres from
 * the camera, without moving the camera or the point it turns around. A rise of 0 puts the
 * picture back in the middle.
 */
function shiftPicture(viewer, rise, depth) {
    const sceneSymbol = Object.getOwnPropertySymbols(viewer)
        .find((symbol) => String(symbol) === 'Symbol(scene)');
    const scene = sceneSymbol ? viewer[sceneSymbol] : null;
    const camera = scene?.getCamera?.() ?? scene?.camera;

    if (typeof camera?.setViewOffset !== 'function') {
        return;
    }

    // Use the camera's own vertical angle: on upright phones model-viewer widens it well
    // past the 32deg asked for, so the width still fits.
    const tanHalf = Math.tan(((camera.fov || 32) * Math.PI) / 360);
    const amount = rise > 0 && depth > 0 ? rise / (depth * tanHalf) : 0;

    if (amount) {
        // A window the size of the element, slid down by half the shift: the picture moves
        // up. setViewOffset also sets the camera's aspect, so pass the element's real size.
        const width = Math.max(1, viewer.clientWidth);
        const height = Math.max(1, viewer.clientHeight);
        camera.setViewOffset(width, height, 0, (amount / 2) * height, width, height);
    } else {
        camera.clearViewOffset();
    }
    scene.queueRender?.();
}

/**
 * Projects the model box through the camera and checks it stays inside the screen.
 */
function fitsOnScreen(box, target, orbit, aspect, fovDeg, area) {
    const bounds = screenBounds(box, target, orbit, aspect, fovDeg);
    return Boolean(bounds)
        && bounds.maxX <= area.right && bounds.minX >= area.left
        && bounds.maxY <= area.top && bounds.minY >= area.bottom;
}

/**
 * Where the model box lands on screen, in -1..1 units (null if part of it is behind the camera).
 */
function screenBounds(box, target, orbit, aspect, fovDeg) {
    const halfFov = (fovDeg * Math.PI) / 360;
    const tanV = Math.tan(halfFov);
    const tanH = tanV * aspect;
    const sinPhi = Math.sin(orbit.phi);
    const cam = {
        x: target.x + orbit.orbitRadius * sinPhi * Math.sin(orbit.theta),
        y: target.y + orbit.orbitRadius * Math.cos(orbit.phi),
        z: target.z + orbit.orbitRadius * sinPhi * Math.cos(orbit.theta),
    };
    const forward = normalize({ x: target.x - cam.x, y: target.y - cam.y, z: target.z - cam.z });
    const right = normalize(cross(forward, { x: 0, y: 1, z: 0 }));
    const up = cross(right, forward);
    const half = { x: box.size.x / 2, y: box.size.y / 2, z: box.size.z / 2 };
    const bounds = { minX: Infinity, maxX: -Infinity, minY: Infinity, maxY: -Infinity };

    for (const sx of [-1, 1]) {
        for (const sy of [-1, 1]) {
            for (const sz of [-1, 1]) {
                const p = {
                    x: box.center.x + sx * half.x - cam.x,
                    y: box.center.y + sy * half.y - cam.y,
                    z: box.center.z + sz * half.z - cam.z,
                };
                const depth = dot(p, forward);
                if (depth <= 0) {
                    return null;
                }
                const ndcX = dot(p, right) / (depth * tanH);
                const ndcY = dot(p, up) / (depth * tanV);
                bounds.minX = Math.min(bounds.minX, ndcX);
                bounds.maxX = Math.max(bounds.maxX, ndcX);
                bounds.minY = Math.min(bounds.minY, ndcY);
                bounds.maxY = Math.max(bounds.maxY, ndcY);
            }
        }
    }

    return bounds;
}

function dot(a, b) {
    return a.x * b.x + a.y * b.y + a.z * b.z;
}

function cross(a, b) {
    return {
        x: a.y * b.z - a.z * b.y,
        y: a.z * b.x - a.x * b.z,
        z: a.x * b.y - a.y * b.x,
    };
}

function normalize(a) {
    const length = Math.hypot(a.x, a.y, a.z) || 1;
    return { x: a.x / length, y: a.y / length, z: a.z / length };
}

/**
 * Builds a box around the dense part of the export, leaving out stray high and low parts.
 */
/**
 * Height (in screen units from -1 at the bottom to 1 at the top of the model area) of the
 * middle of the free space between the top bar and the headline, or null if unknown.
 */
function freeSpaceMiddle(viewer) {
    const area = viewer.getBoundingClientRect();
    const nav = document.querySelector('.site-nav')?.getBoundingClientRect();
    const copy = document.querySelector('.hero-copy-inner')?.getBoundingClientRect();

    if (!nav || !copy || area.height <= 0 || copy.top <= nav.bottom) {
        return null;
    }

    const middle = (nav.bottom + copy.top) / 2 - area.top;
    return 1 - (2 * middle) / area.height;
}

function contentBox(viewer) {
    // A model whose parts were merged for speed cannot be measured part by part, so its
    // page passes the box measured on the original model: "cx,cy,cz,sx,sy,sz".
    const fixed = (viewer.dataset.frameBox || '').split(',').map(Number);
    if (fixed.length === 6 && fixed.every(Number.isFinite)) {
        return {
            center: { x: fixed[0], y: fixed[1], z: fixed[2] },
            size: { x: fixed[3], y: fixed[4], z: fixed[5] },
        };
    }

    const sceneSymbol = Object.getOwnPropertySymbols(viewer)
        .find((symbol) => String(symbol) === 'Symbol(scene)');
    const root = sceneSymbol ? viewer[sceneSymbol]?.target?.children?.[0] : null;

    if (!root?.traverse || !root.matrixWorld?.clone) {
        return null;
    }

    root.updateWorldMatrix(true, true);
    const inverse = root.matrixWorld.clone().invert();
    const boxes = [];

    root.traverse((child) => {
        if (!child.isMesh || !child.geometry) {
            return;
        }

        if (!child.geometry.boundingBox) {
            child.geometry.computeBoundingBox();
        }

        const bounds = child.geometry.boundingBox;
        if (!bounds) {
            return;
        }

        const m = child.matrixWorld.clone().premultiply(inverse).elements;
        let minX = Infinity;
        let minY = Infinity;
        let minZ = Infinity;
        let maxX = -Infinity;
        let maxY = -Infinity;
        let maxZ = -Infinity;

        [bounds.min.x, bounds.max.x].forEach((x) => {
            [bounds.min.y, bounds.max.y].forEach((y) => {
                [bounds.min.z, bounds.max.z].forEach((z) => {
                    const wx = m[0] * x + m[4] * y + m[8] * z + m[12];
                    const wy = m[1] * x + m[5] * y + m[9] * z + m[13];
                    const wz = m[2] * x + m[6] * y + m[10] * z + m[14];
                    minX = Math.min(minX, wx);
                    minY = Math.min(minY, wy);
                    minZ = Math.min(minZ, wz);
                    maxX = Math.max(maxX, wx);
                    maxY = Math.max(maxY, wy);
                    maxZ = Math.max(maxZ, wz);
                });
            });
        });

        if ((maxX - minX) ** 2 + (maxY - minY) ** 2 + (maxZ - minZ) ** 2 === 0) {
            return;
        }

        boxes.push({
            minX, minY, minZ, maxX, maxY, maxZ,
            cy: (minY + maxY) / 2,
        });
    });

    if (boxes.length === 0) {
        return null;
    }

    const heights = boxes.map((box) => box.cy).sort((a, b) => a - b);
    const low = heights[Math.floor(heights.length * 0.04)];
    const high = heights[Math.floor(heights.length * 0.9)];
    let minX = Infinity;
    let minY = Infinity;
    let minZ = Infinity;
    let maxX = -Infinity;
    let maxY = -Infinity;
    let maxZ = -Infinity;

    boxes.forEach((box) => {
        if (box.cy < low || box.cy > high) {
            return;
        }

        minX = Math.min(minX, box.minX);
        minY = Math.min(minY, box.minY);
        minZ = Math.min(minZ, box.minZ);
        maxX = Math.max(maxX, box.maxX);
        maxY = Math.max(maxY, box.maxY);
        maxZ = Math.max(maxZ, box.maxZ);
    });

    if (!Number.isFinite(minX)) {
        return null;
    }

    return {
        center: {
            x: (minX + maxX) / 2,
            y: (minY + maxY) / 2,
            z: (minZ + maxZ) / 2,
        },
        size: {
            x: maxX - minX,
            y: maxY - minY,
            z: maxZ - minZ,
        },
    };
}
