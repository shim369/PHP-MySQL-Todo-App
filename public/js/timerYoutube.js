'use strict';

(() => {
  if (!document.getElementById('timer')) return;
  let duration = 1500 * 1000;
  const timer = document.getElementById('timer');
  const reset = document.getElementById('reset');
  const start = document.getElementById('start');
  const stop = document.getElementById('stop');
  let startTime;
  let timeToCountDown = duration;
  let timerId = null;
  let isRunning = false;

  function sound(type, seconds) {
    const context = new AudioContext();
    const oscillator = context.createOscillator();
    oscillator.type = type;
    oscillator.connect(context.destination);
    oscillator.addEventListener('ended', () => context.close(), { once: true });
    oscillator.start();
    oscillator.stop(context.currentTime + seconds);
  }

  function updateTimer(t) {
    const totalSeconds = Math.ceil(Math.max(0, t) / 1000);
    const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
    const seconds = String(totalSeconds % 60).padStart(2, '0');
    timer.textContent = `${minutes}:${seconds}`;
  }

  function countDown() {
    timerId = setTimeout(() => {
      if (!isRunning) return;
      const timeLeft = timeToCountDown - (Date.now() - startTime);
      if (timeLeft <= 0) {
        timerId = null;
        isRunning = false;
        timeToCountDown = duration;
        updateTimer(duration);
        sound("sine", 0.3);
        modalOpen();
        return;
      }
      updateTimer(timeLeft);
      countDown();
    }, 250);
  }

  start.addEventListener('click', () => {
    if (isRunning) return;
    isRunning = true;
    startTime = Date.now();
    countDown();
  });
  stop.addEventListener('click', () => {
    if (!isRunning) return;
    timeToCountDown = Math.max(0, timeToCountDown - (Date.now() - startTime));
    clearTimeout(timerId);
    timerId = null;
    isRunning = false;
    updateTimer(timeToCountDown);
  });
  reset.addEventListener('click', () => {
    clearTimeout(timerId);
    timerId = null;
    isRunning = false;
    timeToCountDown = duration;
    updateTimer(timeToCountDown);
  });
  document.addEventListener('timer-duration-change', event => {
    const newDuration = event.detail * 60 * 1000;
    if (newDuration === duration) return;
    duration = newDuration;
    reset.click();
  });

  // modal & YouTube
  const open = document.getElementById('open');
  const close = document.getElementById('close');
  const modal = document.getElementById('modal');
  const mask = document.getElementById('mask');
  const youtube_box = document.getElementById('youtube_box');

  function modalOpen() {
    modal.classList.remove('hidden');
    mask.classList.remove('hidden');
    selectYoutube();
  }

  open.addEventListener('click', () => {
    modalOpen();
  });
  
  close.addEventListener('click', () => {
    modal.classList.add('hidden');
    mask.classList.add('hidden');
    youtube_box.replaceChildren();
  }); 

  mask.addEventListener('click', event => {
    if (event.target === mask) close.click();
  });
})();