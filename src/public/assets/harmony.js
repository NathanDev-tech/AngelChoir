// Một câu nhạc tám nhịp. Mỗi hàng ghi cao độ MIDI của một bè.
(() => {
  const parts = {
    soprano: [72, 74, 76, 77, 76, 74, 71, 72],
    alto:    [67, 67, 67, 69, 67, 65, 65, 64],
    tenor:   [64, 62, 60, 60, 60, 57, 62, 60],
    bass:    [48, 47, 45, 41, 48, 50, 43, 48],
  };
  const buttons = document.querySelectorAll('[data-voice]');
  const beat = 0.8;
  let context;
  let active;

  function render() {
    for (const button of buttons) {
      const playing = active?.voice === button.dataset.voice;
      button.setAttribute('aria-pressed', String(playing));
      const label = button.querySelector('.listen-label');
      if (label) {
        label.dataset.idle ??= label.textContent;
        label.textContent = playing ? 'Dừng nghe' : label.dataset.idle;
      } else {
        button.setAttribute('aria-label', (playing ? 'Dừng bè ' : 'Nghe bè ') + button.dataset.voice);
      }
      const icon = button.querySelector('[data-lucide]');
      icon?.setAttribute('data-lucide', playing ? 'square' : 'play');
    }
    for (const name of Object.keys(parts)) {
      document.getElementById('vc-' + name).classList.toggle('playing',
        active?.voice === 'all' || active?.voice === name);
    }
    window.lucide?.createIcons();
  }

  function stop() {
    if (!active) return;
    const previous = active;
    active = null;
    previous.output.disconnect();
    for (const note of previous.notes) note.stop();
    render();
  }

  function schedulePart(track, melody, start) {
    melody.forEach((pitch, index) => {
      const time = start + index * beat;
      const end = time + (index === melody.length - 1 ? 1.8 : beat + .15);
      const note = context.createOscillator();
      const envelope = context.createGain();
      note.type = 'triangle';
      note.frequency.value = 440 * 2 ** ((pitch - 69) / 12);
      envelope.gain.setValueAtTime(0, time);
      envelope.gain.linearRampToValueAtTime(.12, time + .1);
      envelope.gain.exponentialRampToValueAtTime(.065, end - .24);
      envelope.gain.linearRampToValueAtTime(0, end);
      note.connect(envelope).connect(track.output);
      note.start(time);
      note.stop(end);
      track.notes.push(note);
    });
  }

  async function play(button) {
    const voice = button.dataset.voice;
    const toggleOff = active?.voice === voice;
    stop();
    if (toggleOff) return;
    const status = button.closest('section').querySelector('.audio-message');
    status.textContent = '';
    let track;
    try {
      context ??= new (window.AudioContext || window.webkitAudioContext)();
      track = { voice, output: context.createGain(), notes: [] };
      active = track;
      render();
      await context.resume();
      if (active !== track) return;
      track.output.connect(context.destination);
      const start = context.currentTime + .04;
      const melodies = voice === 'all' ? Object.values(parts) : [parts[voice]];
      for (const melody of melodies) schedulePart(track, melody, start);
      track.notes.at(-1).onended = () => {
        if (active === track) {
          active = null;
          track.output.disconnect();
          render();
        }
      };
    } catch {
      if (active === track) stop();
      status.textContent = 'Chưa phát được âm thanh. Hãy kiểm tra quyền âm thanh của trình duyệt.';
    }
  }

  for (const button of buttons) button.addEventListener('click', () => play(button));
  window.addEventListener('pagehide', stop);
})();
