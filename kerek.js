const COOLDOWN_MS = 24 * 60 * 60 * 1000; // 24 óra
const SPIN_DURATION_MS = 5000;          // Egyezzen a CSS .container transition idejével
const STORAGE_KEY = "paprika_pizza_spin_state";
const SLICE_ANGLES = [0, 60, 120, 180, 240, 300];

const wheel = document.querySelector(".container");
const spinBtn = document.getElementById("spin");
const ctaBtn = document.querySelector(".cta-btn");
const infoText = document.querySelector(".info-text");
const slices = document.querySelectorAll(".container > div[data-prize]");
const badges = document.querySelectorAll(".prize-badge");

let currentDeg = 0;
let isSpinning = false;

function getState() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) {
            return { spins: 1, lastSpinAt: null, lastPrize: null };
        }
        const parsed = JSON.parse(raw);
        return {
            spins: parsed.spins === 1 ? 1 : 0,
            lastSpinAt: typeof parsed.lastSpinAt === "number" ? parsed.lastSpinAt : null,
            lastPrize: typeof parsed.lastPrize === "string" ? parsed.lastPrize : null
        };
    } catch {
        return { spins: 1, lastSpinAt: null, lastPrize: null };
    }
}

function saveState(nextState) {
    // Soha nem lehet 1-nél több pörgetés (nem halmozható)
    const normalized = {
        spins: nextState.spins >= 1 ? 1 : 0,
        lastSpinAt: nextState.lastSpinAt ?? null,
        lastPrize: nextState.lastPrize ?? null
    };
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(normalized));
    } catch {
        // Ha tiltva a localStorage, csendesen tovább fut
    }
}

function formatRemaining(ms) {
    const totalSeconds = Math.max(0, Math.ceil(ms / 1000));
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    return `${String(hours).padStart(2, "0")}:${String(minutes).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
}

function highlightWonPrize(winningPrize) {
    badges.forEach((badge) => {
        badge.classList.toggle("won", Boolean(winningPrize) && badge.dataset.prize === winningPrize);
    });
}

function getWinningSliceIndex(totalRotation) {
    const normalizedWheelDeg = ((totalRotation % 360) + 360) % 360;
    const pointerAngle = (360 - normalizedWheelDeg) % 360;

    let closestIndex = 0;
    let smallestDiff = Infinity;

    SLICE_ANGLES.forEach((angle, index) => {
        const diff = Math.abs(((pointerAngle - angle + 540) % 360) - 180);
        if (diff < smallestDiff) {
            smallestDiff = diff;
            closestIndex = index;
        }
    });

    return closestIndex;
}

function updateUI(state, now = Date.now()) {
    const canSpin = state.spins >= 1 && !isSpinning;

    if (spinBtn) spinBtn.disabled = !canSpin;
    if (ctaBtn) ctaBtn.disabled = !canSpin;

    highlightWonPrize(state.lastPrize);

    if (!infoText) return;

    if (isSpinning) {
        infoText.textContent = "A kerék pörög...";
    } else if (state.spins >= 1) {
        infoText.textContent = "Ma még 1 pörgetésed van";
    } else if (state.lastSpinAt !== null) {
        const remaining = COOLDOWN_MS - (now - state.lastSpinAt);
        const prizePart = state.lastPrize ? `Nyeremény: ${state.lastPrize} • ` : "";
        infoText.textContent = `${prizePart}Következő pörgetés ${formatRemaining(remaining)} múlva`;
    } else {
        infoText.textContent = "Jelenleg nincs elérhető pörgetésed";
    }
}

// Ciklus: 1 másodpercenként ellenőrzi, eltelt-e a 24 óra pörgetés után
function syncSpinState() {
    const now = Date.now();
    const state = getState();

    if (state.spins < 1 && state.lastSpinAt !== null) {
        if (now - state.lastSpinAt >= COOLDOWN_MS) {
            saveState({
                spins: 1,
                lastSpinAt: null,
                lastPrize: state.lastPrize
            });
        }
    }

    updateUI(getState(), now);
}

function handleSpin() {
    if (!wheel || isSpinning) return;

    const state = getState();
    if (state.spins < 1) {
        updateUI(state);
        return;
    }

    isSpinning = true;
    const now = Date.now();

    // Pörgetés elhasználása és a 24 órás visszaszámláló indítása
    saveState({
        spins: 0,
        lastSpinAt: now,
        lastPrize: null
    });
    updateUI(getState(), now);

    const extraDeg = Math.floor(Math.random() * 360);
    currentDeg += 1800 + extraDeg;

    wheel.style.transition = `transform ${SPIN_DURATION_MS}ms cubic-bezier(0.17, 0.67, 0.12, 0.99)`;
    wheel.style.transform = `rotate(${currentDeg}deg)`;

    setTimeout(() => {
        const wonIndex = getWinningSliceIndex(currentDeg);
        const wonSlice = slices[wonIndex];
        const wonPrize = wonSlice ? wonSlice.dataset.prize : null;

        const latest = getState();
        saveState({
            spins: latest.spins,
            lastSpinAt: latest.lastSpinAt,
            lastPrize: wonPrize
        });

        isSpinning = false;
        updateUI(getState());
    }, SPIN_DURATION_MS);
}

if (spinBtn) spinBtn.addEventListener("click", handleSpin);
if (ctaBtn) ctaBtn.addEventListener("click", handleSpin);

syncSpinState();15%
setInterval(syncSpinState, 1000);