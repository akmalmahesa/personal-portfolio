/* ═══════════════════════════════════════════
   Interactive Fish Mascot
   ═══════════════════════════════════════════ */
(function () {
  'use strict';

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var container = document.querySelector('.fish-wrap');
  var fish = document.querySelector('.fish');
  if (!container || !fish) return;

  var PHRASES = ['blub blub', 'hi there', 'hey!', 'nice site huh?', 'swim swim'];
  var speechEl = fish.querySelector('.fish-speech');

  // ── State ──
  var state = {
    x: 0, y: 0,
    vx: 0.6, vy: 0.3,
    targetX: 0, targetY: 0,
    dragging: false,
    following: false,
    mouseX: 0, mouseY: 0,
    angle: 0,
    facingLeft: false,
    speechTimer: null,
    lastBubble: 0,
    bounds: { w: 0, h: 0 },
    fishW: 96, fishH: 58
  };

  function updateBounds() {
    var rect = container.getBoundingClientRect();
    state.bounds.w = rect.width;
    state.bounds.h = rect.height;
    state.fishW = fish.offsetWidth;
    state.fishH = fish.offsetHeight;
  }

  function init() {
    updateBounds();
    state.x = state.bounds.w * 0.7;
    state.y = state.bounds.h * 0.3;
    pickNewTarget();
    requestAnimationFrame(loop);
  }

  function pickNewTarget() {
    var pad = state.fishW;
    state.targetX = pad + Math.random() * (state.bounds.w - pad * 2);
    state.targetY = pad + Math.random() * (state.bounds.h - pad * 2);
  }

  // ── Main loop ──
  function loop() {
    if (!state.dragging) {
      var tx, ty;

      if (state.following) {
        var cr = container.getBoundingClientRect();
        tx = state.mouseX - cr.left;
        ty = state.mouseY - cr.top;
      } else {
        tx = state.targetX;
        ty = state.targetY;
      }

      var dx = tx - state.x;
      var dy = ty - state.y;
      var dist = Math.sqrt(dx * dx + dy * dy);

      if (!state.following && dist < 20) {
        pickNewTarget();
      }

      var speed = state.following ? 0.035 : 0.012;
      state.vx += dx * speed;
      state.vy += dy * speed;

      state.vx *= 0.92;
      state.vy *= 0.92;

      var maxSpeed = state.following ? 5 : 2;
      var v = Math.sqrt(state.vx * state.vx + state.vy * state.vy);
      if (v > maxSpeed) {
        state.vx = (state.vx / v) * maxSpeed;
        state.vy = (state.vy / v) * maxSpeed;
      }

      state.x += state.vx;
      state.y += state.vy;

      // Boundary
      var pad = 10;
      if (state.x < pad) { state.x = pad; state.vx = Math.abs(state.vx) * 0.5; }
      if (state.x > state.bounds.w - state.fishW - pad) { state.x = state.bounds.w - state.fishW - pad; state.vx = -Math.abs(state.vx) * 0.5; }
      if (state.y < pad) { state.y = pad; state.vy = Math.abs(state.vy) * 0.5; }
      if (state.y > state.bounds.h - state.fishH - pad) { state.y = state.bounds.h - state.fishH - pad; state.vy = -Math.abs(state.vy) * 0.5; }

      // Direction
      if (Math.abs(state.vx) > 0.15) {
        state.facingLeft = state.vx < 0;
      }

      state.angle = Math.atan2(state.vy, state.vx) * (180 / Math.PI);
      var clampedAngle = Math.max(-20, Math.min(20, state.angle));
      if (state.facingLeft) clampedAngle = -clampedAngle;

      var scaleX = state.facingLeft ? -1 : 1;
      fish.style.transform = 'translate(' + state.x + 'px,' + state.y + 'px) scaleX(' + scaleX + ') rotate(' + clampedAngle + 'deg)';
    }

    // Bubbles
    var now = Date.now();
    if (now - state.lastBubble > 1800 + Math.random() * 2000) {
      spawnBubble();
      state.lastBubble = now;
    }

    requestAnimationFrame(loop);
  }

  // ── Bubbles ──
  function spawnBubble() {
    var b = document.createElement('div');
    b.className = 'fish-bubble';
    var size = 4 + Math.random() * 6;
    b.style.width = size + 'px';
    b.style.height = size + 'px';
    var bx = state.x + (state.facingLeft ? state.fishW + 4 : -4);
    var by = state.y + state.fishH * 0.3 + (Math.random() - 0.5) * 10;
    b.style.left = bx + 'px';
    b.style.top = by + 'px';
    container.appendChild(b);
    setTimeout(function () { b.remove(); }, 2600);
  }

  // ── Speech ──
  function showSpeech() {
    if (!speechEl) return;
    speechEl.textContent = PHRASES[Math.floor(Math.random() * PHRASES.length)];
    fish.classList.add('show-speech');
    clearTimeout(state.speechTimer);
    state.speechTimer = setTimeout(function () {
      fish.classList.remove('show-speech');
    }, 2200);
  }

  // ── Mouse proximity detection ──
  function onMouseMove(e) {
    state.mouseX = e.clientX;
    state.mouseY = e.clientY;

    if (state.dragging) return;

    var cr = container.getBoundingClientRect();
    var fx = cr.left + state.x + state.fishW / 2;
    var fy = cr.top + state.y + state.fishH / 2;
    var dx = e.clientX - fx;
    var dy = e.clientY - fy;
    var dist = Math.sqrt(dx * dx + dy * dy);

    state.following = dist < 180;
  }

  // ── Drag ──
  var dragOffset = { x: 0, y: 0 };

  function startDrag(e) {
    e.preventDefault();
    state.dragging = true;
    fish.style.cursor = 'grabbing';
    showSpeech();

    var clientX = e.touches ? e.touches[0].clientX : e.clientX;
    var clientY = e.touches ? e.touches[0].clientY : e.clientY;
    var cr = container.getBoundingClientRect();
    dragOffset.x = clientX - cr.left - state.x;
    dragOffset.y = clientY - cr.top - state.y;
  }

  function onDrag(e) {
    if (!state.dragging) return;
    var clientX = e.touches ? e.touches[0].clientX : e.clientX;
    var clientY = e.touches ? e.touches[0].clientY : e.clientY;
    var cr = container.getBoundingClientRect();

    var newX = clientX - cr.left - dragOffset.x;
    var newY = clientY - cr.top - dragOffset.y;

    var dx = newX - state.x;
    if (Math.abs(dx) > 1) state.facingLeft = dx < 0;

    state.x = Math.max(0, Math.min(state.bounds.w - state.fishW, newX));
    state.y = Math.max(0, Math.min(state.bounds.h - state.fishH, newY));

    var scaleX = state.facingLeft ? -1 : 1;
    fish.style.transform = 'translate(' + state.x + 'px,' + state.y + 'px) scaleX(' + scaleX + ') rotate(0deg)';
  }

  function endDrag() {
    if (!state.dragging) return;
    state.dragging = false;
    fish.style.cursor = 'grab';
    state.vx = 0;
    state.vy = 0;
    pickNewTarget();
  }

  // ── Hover speech ──
  fish.addEventListener('mouseenter', showSpeech);

  // ── Bind events ──
  fish.addEventListener('mousedown', startDrag);
  fish.addEventListener('touchstart', startDrag, { passive: false });
  window.addEventListener('mousemove', function (e) {
    onMouseMove(e);
    onDrag(e);
  }, { passive: true });
  window.addEventListener('touchmove', onDrag, { passive: false });
  window.addEventListener('mouseup', endDrag);
  window.addEventListener('touchend', endDrag);
  window.addEventListener('resize', function () {
    updateBounds();
    state.x = Math.min(state.x, state.bounds.w - state.fishW);
    state.y = Math.min(state.y, state.bounds.h - state.fishH);
  });

  init();
})();
