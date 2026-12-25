/* ============================================================
   Forest Focus — living focus timer
   ============================================================ */

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

const $ = (id) => document.getElementById(id);
const icon = (name, cls = 'icon') => `<svg class="${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;

const el = {
  body: document.body,
  starfield: $('starfield'),
  fireflies: $('fireflies'),
  scene: $('scene'),
  sceneRing: $('sceneRing'),
  sceneCaption: $('sceneCaption'),
  timeDisplay: $('timeDisplay'),
  timerLabel: $('timerLabel'),
  progressRail: $('progressRail'),
  progressFill: $('progressFill'),
  phaseIcon: $('phaseIcon'),
  phaseLabel: $('phaseLabel'),
  statusText: $('statusText'),
  primaryBtn: $('primaryBtn'),
  primaryLabel: $('primaryLabel'),
  primaryIcon: $('primaryIcon'),
  resetBtn: $('resetBtn'),
  minutesInput: $('minutesInput'),
  chips: document.querySelectorAll('.chip'),
  focusGuard: $('focusGuard'),
  themeBtn: $('themeBtn'),
  themeIcon: $('themeIcon'),
  themeColorMeta: $('themeColorMeta'),
  soundBtn: $('soundBtn'),
  helpBtn: $('helpBtn'),
  closeHelpBtn: $('closeHelpBtn'),
  helpModal: $('helpModal'),
  todayTrees: $('todayTrees'),
  currentStreak: $('currentStreak'),
  weekTrees: $('weekTrees'),
  totalMinutes: $('totalMinutes'),
  miniForest: $('miniForest'),
  forestCount: $('forestCount'),
  weekBars: $('weekBars'),
  historyList: $('historyList'),
  periodTrees: $('periodTrees'),
  periodMinutes: $('periodMinutes'),
  tabs: document.querySelectorAll('.tab'),
  toastStack: $('toastStack'),
  confettiLayer: $('confettiLayer'),
};

const RING_LENGTH = 1131;
const DAY_NAMES = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

const store = {
  get(key, fallback) {
    try { return localStorage.getItem(key) ?? fallback; } catch { return fallback; }
  },
  set(key, value) {
    try { localStorage.setItem(key, String(value)); } catch { /* ignore */ }
  },
};

const state = {
  phase: 'idle', // idle | running | paused | completed | failed
  minutes: 25,
  totalSeconds: 25 * 60,
  remaining: 25 * 60,
  endAt: 0,
  tickId: null,
  period: 'day',
  soundOn: false,
  guardOn: true,
  audioCtx: null,
  soundNodes: null,
};

/* ---------- Ambient decoration ---------- */
function buildAmbient() {
  const starFrag = document.createDocumentFragment();
  for (let i = 0; i < 42; i++) {
    const s = document.createElement('span');
    s.className = 'star';
    s.style.left = `${Math.random() * 100}%`;
    s.style.top = `${Math.random() * 70}%`;
    s.style.setProperty('--dur', `${3 + Math.random() * 4}s`);
    s.style.setProperty('--delay', `${-Math.random() * 5}s`);
    starFrag.appendChild(s);
  }
  el.starfield.appendChild(starFrag);

  const flyFrag = document.createDocumentFragment();
  for (let i = 0; i < 16; i++) {
    const f = document.createElement('span');
    f.className = 'firefly';
    f.style.left = `${8 + Math.random() * 84}%`;
    f.style.top = `${25 + Math.random() * 62}%`;
    f.style.setProperty('--size', `${3 + Math.random() * 3}px`);
    f.style.setProperty('--dur', `${7 + Math.random() * 7}s`);
    f.style.setProperty('--delay', `${-Math.random() * 9}s`);
    f.style.setProperty('--dx', `${(Math.random() - 0.5) * 90}px`);
    flyFrag.appendChild(f);
  }
  el.fireflies.appendChild(flyFrag);
}

/* ---------- Sound (Web Audio, user initiated) ---------- */
function ensureAudio() {
  if (state.audioCtx) return state.audioCtx;
  const Ctx = window.AudioContext || window.webkitAudioContext;
  if (!Ctx) return null;
  try {
    state.audioCtx = new Ctx();
  } catch {
    return null;
  }
  return state.audioCtx;
}

function startAmbientSound() {
  const ctx = ensureAudio();
  if (!ctx || state.soundNodes) return;
  ctx.resume?.();

  const seconds = 3;
  const buffer = ctx.createBuffer(1, ctx.sampleRate * seconds, ctx.sampleRate);
  const data = buffer.getChannelData(0);
  let last = 0;
  for (let i = 0; i < data.length; i++) {
    const white = Math.random() * 2 - 1;
    last = (last + 0.02 * white) / 1.02;
    data[i] = last * 3.2;
  }

  const source = ctx.createBufferSource();
  source.buffer = buffer;
  source.loop = true;

  const filter = ctx.createBiquadFilter();
  filter.type = 'lowpass';
  filter.frequency.value = 520;

  const gain = ctx.createGain();
  gain.gain.setValueAtTime(0.0001, ctx.currentTime);
  gain.gain.exponentialRampToValueAtTime(0.06, ctx.currentTime + 1.2);

  // Slow breathing wind
  const lfo = ctx.createOscillator();
  const lfoGain = ctx.createGain();
  lfo.frequency.value = 0.09;
  lfoGain.gain.value = 180;
  lfo.connect(lfoGain).connect(filter.frequency);

  source.connect(filter).connect(gain).connect(ctx.destination);
  source.start();
  lfo.start();
  state.soundNodes = { source, gain, lfo };
}

function stopAmbientSound() {
  if (!state.soundNodes || !state.audioCtx) return;
  const { source, gain, lfo } = state.soundNodes;
  const now = state.audioCtx.currentTime;
  gain.gain.cancelScheduledValues(now);
  gain.gain.setValueAtTime(Math.max(gain.gain.value, 0.0001), now);
  gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.4);
  setTimeout(() => {
    try { source.stop(); lfo.stop(); } catch { /* already stopped */ }
  }, 450);
  state.soundNodes = null;
}

function playChime(success) {
  if (!state.soundOn) return;
  const ctx = ensureAudio();
  if (!ctx) return;
  ctx.resume?.();
  const notes = success ? [523.25, 659.25, 783.99, 1046.5] : [220, 174.61];
  notes.forEach((freq, i) => {
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = success ? 'sine' : 'triangle';
    osc.frequency.value = freq;
    const start = ctx.currentTime + i * (success ? 0.11 : 0.16);
    gain.gain.setValueAtTime(0.0001, start);
    gain.gain.exponentialRampToValueAtTime(success ? 0.09 : 0.05, start + 0.03);
    gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.65);
    osc.connect(gain).connect(ctx.destination);
    osc.start(start);
    osc.stop(start + 0.7);
  });
}

function applyTheme(theme, announce = false) {
  const mode = theme === 'light' ? 'light' : 'dark';
  document.documentElement.dataset.theme = mode;
  store.set('ff_theme', mode);
  el.themeIcon.setAttribute('href', mode === 'light' ? '#i-moon' : '#i-sun');
  el.themeBtn.setAttribute('aria-pressed', String(mode === 'light'));
  el.themeBtn.title = mode === 'light' ? 'Dark mode' : 'Light mode';
  el.themeColorMeta?.setAttribute('content', mode === 'light' ? '#f2f8f4' : '#06110e');
  if (announce) toast(mode === 'light' ? 'Light mode enabled' : 'Dark mode enabled', 'info', mode === 'light' ? 'sun' : 'moon');
}

function toggleSound() {
  state.soundOn = !state.soundOn;
  store.set('ff_sound', state.soundOn ? '1' : '0');
  el.soundBtn.classList.toggle('is-active', state.soundOn);
  el.soundBtn.setAttribute('aria-pressed', String(state.soundOn));
  if (state.soundOn) {
    startAmbientSound();
    toast('Forest ambience on', 'success', 'sound');
  } else {
    stopAmbientSound();
    toast('Forest ambience muted', 'info', 'mute');
  }
}

/* ---------- UI helpers ---------- */
function toast(message, type = 'info', iconName = '') {
  const node = document.createElement('div');
  node.className = `toast${type === 'success' ? ' toast--success' : type === 'error' ? ' toast--error' : ''}`;
  if (iconName) {
    const iconEl = document.createElement('span');
    iconEl.className = 'toast__icon';
    iconEl.innerHTML = icon(iconName);
    node.appendChild(iconEl);
  }
  const text = document.createElement('span');
  text.textContent = message;
  node.appendChild(text);
  el.toastStack.appendChild(node);
  setTimeout(() => {
    node.classList.add('is-out');
    setTimeout(() => node.remove(), 380);
  }, 3600);
}

function animateValue(node, target) {
  const to = Number(target) || 0;
  const from = Number(node.textContent) || 0;
  if (from === to) return;
  const start = performance.now();
  const duration = 550;
  function frame(now) {
    const t = Math.min(1, (now - start) / duration);
    const eased = 1 - Math.pow(1 - t, 3);
    node.textContent = String(Math.round(from + (to - from) * eased));
    if (t < 1) requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);
}

function setDisplay(seconds) {
  const s = Math.max(0, Math.ceil(seconds));
  const m = Math.floor(s / 60);
  const rem = s % 60;
  const text = `${String(m).padStart(2, '0')}:${String(rem).padStart(2, '0')}`;
  el.timeDisplay.textContent = text;
  if (state.phase === 'running') {
    document.title = `${text} · Forest Focus`;
  }
}

function setProgress(progress, isDead = false) {
  const p = Math.max(0, Math.min(100, progress));
  const ratio = p / 100;

  el.progressFill.style.width = `${p}%`;
  el.progressRail.setAttribute('aria-valuenow', String(Math.round(p)));
  el.sceneRing.style.strokeDashoffset = String(RING_LENGTH * (1 - ratio));
  el.scene.style.setProperty('--growth', isDead ? '0' : ratio.toFixed(4));
  el.scene.style.setProperty('--glow', isDead ? '0.05' : (0.18 + ratio * 0.82).toFixed(3));
  el.scene.classList.toggle('is-dead', isDead);

  el.scene.querySelectorAll('.scene__cluster').forEach((cluster) => {
    const threshold = Number(cluster.dataset.threshold || 0);
    cluster.classList.toggle('is-visible', !isDead && ratio >= threshold);
  });
  el.scene.querySelector('.scene__bloom')?.classList.toggle('is-visible', !isDead && ratio >= 0.94);

  if (isDead) return;
  if (p < 15)      setPhase('seed', 'Fresh seed');
  else if (p < 38) setPhase('sprout', 'Stem growing');
  else if (p < 65) setPhase('leaf', 'Leaves unfolding');
  else if (p < 94) setPhase('tree', 'Branches growing');
  else             setPhase('sparkles', 'Full tree');
}

function setPhase(iconName, label) {
  el.phaseIcon.innerHTML = icon(iconName);
  el.phaseLabel.textContent = label;
}

function setCaption(text, kind = '', iconName = '') {
  el.sceneCaption.className = `scene__caption${kind ? ` is-${kind}` : ''}`;
  el.sceneCaption.innerHTML = `${iconName ? icon(iconName) : ''}<span>${text}</span>`;
}

function applyPhaseClasses() {
  el.body.classList.remove('is-running', 'is-paused', 'is-failed', 'is-completed');
  if (state.phase !== 'idle') el.body.classList.add(`is-${state.phase}`);

  const playPath = 'M8 5.5v13l11-6.5-11-6.5Z';
  const pausePath = 'M7 5h3.5v14H7zM13.5 5H17v14h-3.5z';
  el.primaryIcon.innerHTML = `<path d="${state.phase === 'running' ? pausePath : playPath}"/>`;

  if (state.phase === 'running') {
    el.primaryLabel.textContent = 'Pause';
    el.statusText.textContent = 'Focus session active';
    el.timerLabel.textContent = 'Stay with it… your tree is growing every second';
    setCaption('Keep going, don’t leave the page', 'success', 'sparkles');
  } else if (state.phase === 'paused') {
    el.primaryLabel.textContent = 'Resume focus';
    el.statusText.textContent = 'Session paused';
    el.timerLabel.textContent = 'Your tree is waiting for you…';
    setCaption('Timer paused', '', 'pause');
  } else if (state.phase === 'completed') {
    el.primaryLabel.textContent = 'Plant another tree';
    el.statusText.textContent = 'A new tree in your forest!';
    el.timerLabel.textContent = 'Nicely done! You’ve added a new tree to your forest';
    setCaption('Your tree is complete!', 'success', 'check');
  } else if (state.phase === 'failed') {
    el.primaryLabel.textContent = 'Start again';
    el.statusText.textContent = 'Focus broken';
    el.timerLabel.textContent = 'Focus was lost… but every new start counts';
    setCaption('Your tree wilted after leaving the page', 'error', 'wilt');
  } else {
    el.primaryLabel.textContent = 'Start focusing';
    el.statusText.textContent = 'Forest is calm';
    el.timerLabel.textContent = 'Ready for a new session';
    setCaption('Choose a focus duration and start growing your tree', '', 'sprout');
    setPhase('seed', 'Fresh seed');
  }
}

/* ---------- Timer ---------- */
function setMinutes(minutes, syncInput = true) {
  const value = Math.max(1, Math.min(180, Number(minutes) || 25));
  state.minutes = value;
  if (syncInput) el.minutesInput.value = String(value);
  el.chips.forEach((chip) => chip.classList.toggle('is-active', Number(chip.dataset.minutes) === value));
  store.set('ff_minutes', value);
  if (state.phase !== 'running' && state.phase !== 'paused') {
    state.totalSeconds = value * 60;
    state.remaining = state.totalSeconds;
    setDisplay(state.remaining);
    setProgress(0);
  }
}

function startTimer() {
  if (state.phase === 'running') return;
  if (state.phase === 'paused') {
    resumeTimer();
    return;
  }
  setMinutes(el.minutesInput.value, true);
  state.totalSeconds = state.minutes * 60;
  state.remaining = state.totalSeconds;
  state.endAt = Date.now() + state.remaining * 1000;
  state.phase = 'running';
  applyPhaseClasses();
  setDisplay(state.remaining);
  setProgress(0);
  document.addEventListener('visibilitychange', onVisibilityChange);
  state.tickId = setInterval(tick, 200);
  tick();
}

function tick() {
  if (state.phase !== 'running') return;
  const left = Math.max(0, (state.endAt - Date.now()) / 1000);
  state.remaining = left;
  setDisplay(Math.ceil(left));
  const elapsed = state.totalSeconds - left;
  setProgress((elapsed / state.totalSeconds) * 100);
  if (left <= 0) completeTimer();
}

function pauseTimer() {
  if (state.phase !== 'running') return;
  clearInterval(state.tickId);
  state.remaining = Math.max(0, (state.endAt - Date.now()) / 1000);
  state.phase = 'paused';
  document.removeEventListener('visibilitychange', onVisibilityChange);
  applyPhaseClasses();
  setDisplay(Math.ceil(state.remaining));
  document.title = 'Forest Focus';
}

function resumeTimer() {
  if (state.phase !== 'paused') return;
  state.endAt = Date.now() + state.remaining * 1000;
  state.phase = 'running';
  applyPhaseClasses();
  document.addEventListener('visibilitychange', onVisibilityChange);
  state.tickId = setInterval(tick, 200);
}

function resetTimer() {
  clearInterval(state.tickId);
  document.removeEventListener('visibilitychange', onVisibilityChange);
  state.phase = 'idle';
  state.totalSeconds = state.minutes * 60;
  state.remaining = state.totalSeconds;
  applyPhaseClasses();
  setDisplay(state.remaining);
  setProgress(0);
  document.title = 'Forest Focus';
}

function completeTimer() {
  clearInterval(state.tickId);
  document.removeEventListener('visibilitychange', onVisibilityChange);
  state.phase = 'completed';
  state.remaining = 0;
  setDisplay(0);
  setProgress(100);
  applyPhaseClasses();
  document.title = 'Tree complete! · Forest Focus';
  playChime(true);
  celebrate();
  toast(`Well done! You planted a ${state.minutes}-minute tree`, 'success', 'tree');
  saveSession(state.minutes, true);
}

function failTimer() {
  clearInterval(state.tickId);
  document.removeEventListener('visibilitychange', onVisibilityChange);
  state.phase = 'failed';
  applyPhaseClasses();
  setProgress(0, true);
  document.title = 'Tree wilted · Forest Focus';
  playChime(false);
  toast('You left the page… your tree wilted', 'error', 'wilt');
  const elapsedMinutes = Math.max(1, Math.round((state.totalSeconds - Math.max(0, state.remaining)) / 60));
  saveSession(elapsedMinutes, false);
}

function onVisibilityChange() {
  if (document.hidden && state.phase === 'running' && state.guardOn) {
    failTimer();
  }
}

function togglePrimary() {
  if (state.phase === 'running') pauseTimer();
  else startTimer();
}

/* ---------- Celebration ---------- */
function celebrate() {
  const colors = ['#70f2ab', '#ffd27d', '#a1f9c7', '#f6a75b', '#ffffff'];
  const rect = el.scene.getBoundingClientRect();
  const originX = rect.left + rect.width / 2;
  const originY = rect.top + rect.height * 0.48;

  const frag = document.createDocumentFragment();
  for (let i = 0; i < 38; i++) {
    const p = document.createElement('span');
    p.className = 'confetti';
    p.style.left = `${originX + (Math.random() - 0.5) * 120}px`;
    p.style.top = `${originY + (Math.random() - 0.5) * 40}px`;
    p.style.background = colors[i % colors.length];
    p.style.setProperty('--dx', `${(Math.random() - 0.5) * 460}px`);
    p.style.setProperty('--dy', `${120 + Math.random() * 320}px`);
    p.style.setProperty('--rot', `${(Math.random() - 0.5) * 900}deg`);
    p.style.setProperty('--dur', `${1.7 + Math.random() * 1.3}s`);
    p.style.setProperty('--delay', `${Math.random() * 0.3}s`);
    frag.appendChild(p);
    setTimeout(() => p.remove(), 3400);
  }
  el.confettiLayer.appendChild(frag);
}

/* ---------- API ---------- */
async function api(url, options = {}) {
  const response = await fetch(url, {
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      Accept: 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  });
  if (!response.ok) throw new Error(`Request failed: ${response.status}`);
  return response.json();
}

async function saveSession(duration, success) {
  try {
    await api('/sessions', {
      method: 'POST',
      body: JSON.stringify({ duration: Math.max(1, Math.round(duration)), success }),
    });
    await refreshData();
  } catch (err) {
    console.error('Could not save session:', err);
    toast('Could not save the session. Check your database connection.', 'error', 'warning');
  }
}

async function loadStats() {
  const data = await api('/dashboard/stats');
  animateValue(el.todayTrees, data.trees?.today ?? 0);
  animateValue(el.currentStreak, data.streak?.current ?? 0);
  animateValue(el.weekTrees, data.trees?.week ?? 0);
  animateValue(el.totalMinutes, data.total_minutes ?? 0);
  const allTrees = data.trees?.all_time ?? 0;
  el.forestCount.textContent = `${allTrees} ${allTrees === 1 ? 'tree' : 'trees'}`;
}

async function loadHistory(period) {
  const data = await api(`/sessions?period=${encodeURIComponent(period)}`);
  const sessions = Array.isArray(data.sessions) ? data.sessions : [];
  el.periodTrees.textContent = String(data.total_trees ?? sessions.length);
  el.periodMinutes.textContent = String(data.total_minutes ?? 0);

  if (!sessions.length) {
    el.historyList.innerHTML = `<div class="history-empty"><span class="history-empty__icon">${icon('seed')}</span>No trees planted in this period yet</div>`;
    return;
  }

  const frag = document.createDocumentFragment();
  sessions.slice().reverse().forEach((session, idx) => {
    const item = document.createElement('div');
    item.className = 'history-item';
    item.style.animationDelay = `${Math.min(idx * 0.04, 0.35)}s`;
    const date = new Date(session.session_date);
    const dateText = Number.isNaN(date.getTime())
      ? ''
      : date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) +
        ' · ' + date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    item.innerHTML = `
      <div class="history-item__main">
        <div class="history-item__icon">${icon('tree')}</div>
        <div>
          <div class="history-item__title">Focus tree</div>
          <div class="history-item__date">${dateText}</div>
        </div>
      </div>
      <div class="history-item__badge">${session.duration}m</div>`;
    frag.appendChild(item);
  });
  el.historyList.replaceChildren(frag);
}

function localDayKey(date) {
  return `${date.getFullYear()}-${date.getMonth()}-${date.getDate()}`;
}

function renderWeekBars(sessions) {
  const counts = new Map();
  sessions.forEach((s) => {
    const d = new Date(s.session_date);
    if (!Number.isNaN(d.getTime())) {
      const key = localDayKey(d);
      counts.set(key, (counts.get(key) || 0) + 1);
    }
  });

  const days = [];
  const today = new Date();
  for (let i = 6; i >= 0; i--) {
    const d = new Date(today);
    d.setDate(today.getDate() - i);
    days.push(d);
  }
  const max = Math.max(1, ...days.map((d) => counts.get(localDayKey(d)) || 0));

  const frag = document.createDocumentFragment();
  days.forEach((d, idx) => {
    const count = counts.get(localDayKey(d)) || 0;
    const col = document.createElement('div');
    col.className = `bar-col${idx === 6 ? ' bar-col--today' : ''}`;
    const bar = document.createElement('div');
    bar.className = 'bar-col__bar';
    bar.style.height = `${Math.max(4, (count / max) * 82)}px`;
    bar.title = `${count} ${count === 1 ? 'tree' : 'trees'} · ${DAY_NAMES[d.getDay()]}`;
    const label = document.createElement('div');
    label.className = 'bar-col__day';
    label.textContent = DAY_NAMES[d.getDay()];
    col.append(bar, label);
    frag.appendChild(col);
  });
  el.weekBars.replaceChildren(frag);
}

const MINI_TREE_SVG = `
<svg class="mini-tree" viewBox="0 0 24 46" aria-hidden="true">
  <path d="M12 44V30" stroke="var(--trunk-2)" stroke-width="2.4" stroke-linecap="round"/>
  <path d="M12 33 5 26h14Z" fill="var(--leaf-mid-2)"/>
  <path d="M12 26 4 17h16Z" fill="var(--leaf-light-2)"/>
  <path d="M12 18 6 8h12Z" fill="var(--leaf-mid-1)"/>
  <circle cx="12" cy="7" r="1.4" fill="var(--gold)"/>
</svg>`;

function renderMiniForest(sessions) {
  const recent = sessions.slice(-12).reverse();
  let html = '';
  for (let i = 0; i < 12; i++) {
    if (i < recent.length) {
      html += MINI_TREE_SVG.replace('<svg class="mini-tree"', `<svg class="mini-tree" style="--delay:${i * 0.045}s"`);
    } else {
      html += '<div class="mini-tree mini-tree--empty" aria-hidden="true"></div>';
    }
  }
  el.miniForest.innerHTML = html;
}

async function loadActivity() {
  const month = await api('/sessions?period=month');
  const sessions = month.sessions || [];
  renderWeekBars(sessions);
  renderMiniForest(sessions);
}

async function refreshData() {
  try {
    await Promise.all([loadStats(), loadHistory(state.period), loadActivity()]);
  } catch (err) {
    console.error('Error loading dashboard data:', err);
  }
}

/* ---------- Events ---------- */
function bindEvents() {
  el.primaryBtn.addEventListener('click', togglePrimary);
  el.resetBtn.addEventListener('click', () => {
    resetTimer();
    toast('Timer reset', 'info', 'reset');
  });

  el.chips.forEach((chip) => {
    chip.addEventListener('click', () => {
      if (state.phase === 'running' || state.phase === 'paused') {
        toast('Pause the session before changing the duration', 'info', 'pause');
        return;
      }
      setMinutes(chip.dataset.minutes);
    });
  });

  el.minutesInput.addEventListener('input', () => {
    if (state.phase === 'running' || state.phase === 'paused') return;
    const v = Number(el.minutesInput.value);
    if (v >= 1 && v <= 180) setMinutes(v, false);
  });
  el.minutesInput.addEventListener('blur', () => setMinutes(el.minutesInput.value, true));

  el.focusGuard.checked = store.get('ff_guard', '1') === '1';
  state.guardOn = el.focusGuard.checked;
  el.focusGuard.addEventListener('change', () => {
    state.guardOn = el.focusGuard.checked;
    store.set('ff_guard', state.guardOn ? '1' : '0');
  });

  el.themeBtn.addEventListener('click', () => {
    const next = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
    applyTheme(next, true);
  });

  el.soundBtn.addEventListener('click', toggleSound);

  el.tabs.forEach((tab) => {
    tab.addEventListener('click', async () => {
      state.period = tab.dataset.period;
      store.set('ff_period', state.period);
      el.tabs.forEach((t) => {
        const active = t === tab;
        t.classList.toggle('is-active', active);
        t.setAttribute('aria-selected', String(active));
      });
      try { await loadHistory(state.period); } catch (err) { console.error(err); }
    });
  });

  el.helpBtn.addEventListener('click', () => el.helpModal.classList.add('is-open'));
  el.closeHelpBtn.addEventListener('click', () => el.helpModal.classList.remove('is-open'));
  el.helpModal.addEventListener('click', (e) => {
    if (e.target === el.helpModal) el.helpModal.classList.remove('is-open');
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') el.helpModal.classList.remove('is-open');
    const tag = document.activeElement?.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'BUTTON' || el.helpModal.classList.contains('is-open')) return;
    if (e.code === 'Space') {
      e.preventDefault();
      togglePrimary();
    } else if (e.key.toLowerCase() === 'r') {
      resetTimer();
    }
  });
}

/* ---------- Init ---------- */
function init() {
  buildAmbient();
  bindEvents();
  applyTheme(document.documentElement.dataset.theme || 'dark');

  state.soundOn = store.get('ff_sound', '0') === '1';
  el.soundBtn.classList.toggle('is-active', state.soundOn);
  el.soundBtn.setAttribute('aria-pressed', String(state.soundOn));
  if (state.soundOn) startAmbientSound();

  const savedPeriod = store.get('ff_period', 'day');
  const savedTab = Array.from(el.tabs).find((t) => t.dataset.period === savedPeriod);
  if (savedTab) savedTab.click();

  setMinutes(store.get('ff_minutes', '25'), true);
  applyPhaseClasses();
  setDisplay(state.remaining);
  setProgress(0);
  refreshData();
}

init();
