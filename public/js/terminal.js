// Terminal absensi: reader USB HID mengirim identifier sebagai keystroke
// diakhiri Enter. Tangkap keystroke global, POST ke /attendance/scan,
// tampilkan hasil 4 detik, lalu kembali siap scan.
(function () {
  'use strict';

  var READY = document.getElementById('state-ready');
  var READING = document.getElementById('state-reading');
  var RESULT = document.getElementById('state-result');

  var resultPhoto = document.getElementById('result-photo');
  var resultPhotoImg = document.getElementById('result-photo-img');
  var resultName = document.getElementById('result-name');
  var resultClass = document.getElementById('result-class');
  var resultMajor = document.getElementById('result-major');
  var resultTime = document.getElementById('result-time');
  var resultStatus = document.getElementById('result-status');
  var resultTitle = document.getElementById('result-status-title');
  var resultMessage = document.getElementById('result-status-message');
  var cameraStart = document.getElementById('camera-start');
  var cameraStop = document.getElementById('camera-stop');
  var cameraMessage = document.getElementById('camera-message');
  var cameraReader = document.getElementById('camera-reader');

  var clock = document.getElementById('clock');
  var deviceId = document.documentElement.getAttribute('data-device-id');
  var csrf = document.head.querySelector('meta[name="csrf-token"]').content;

  var buffer = '';
  var idleTimer = null;
  var busy = false;
  var resetTimer = null;
  var cameraScanner = null;
  var cameraActive = false;
  var cameraPaused = false;
  var IDLE_SUBMIT_MS = 400;
  var RESET_MS = 4000;

  var STATUS_CLASS = {
    success: 'status-green',
    present: 'status-green',
    late: 'status-red',
    duplicate: 'status-yellow',
    error: 'status-red'
  };

  var STATUS_ICON = {
    success: '<polyline points="20 6 9 17 4 12"/>',
    present: '<polyline points="20 6 9 17 4 12"/>',
    late: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
    duplicate: '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
    error: '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>'
  };

  function show(el) {
    [READY, READING, RESULT].forEach(function (s) {
      s.classList.add('hidden');
    });
    el.classList.remove('hidden');
  }

  function tickClock() {
    clock.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false });
  }

  function scheduleIdleSubmit() {
    clearTimeout(idleTimer);
    idleTimer = setTimeout(function () {
      if (buffer.length > 0) submit(buffer);
    }, IDLE_SUBMIT_MS);
  }

  function onKey(e) {
    if (busy) return;

    if (e.key === 'Enter') {
      clearTimeout(idleTimer);
      if (buffer.length > 0) {
        submit(buffer);
      }
      return;
    }

    if (e.key.length === 1 && /[a-zA-Z0-9\-]/.test(e.key)) {
      buffer += e.key;
      show(READING);
      scheduleIdleSubmit();
    }
  }

  function submit(identifier, source) {
    busy = true;
    buffer = '';
    if (source === 'camera') pauseCamera();

    fetch('/attendance/scan', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-Token': csrf,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify({ identifier: identifier, device_id: deviceId ? Number(deviceId) : null })
    })
      .then(function (res) {
        if (!res.ok) throw new Error('http ' + res.status);
        return res.json();
      })
      .then(render)
      .catch(function () {
        renderNetworkError();
      });
  }

  function render(result) {
    if (result.student) {
      if (result.student.photo_url) {
        resultPhotoImg.src = result.student.photo_url;
        resultPhotoImg.classList.remove('hidden');
        resultPhoto.classList.add('hidden');
      } else {
        resultPhotoImg.classList.add('hidden');
        resultPhoto.classList.remove('hidden');
      }

      resultName.textContent = result.student.name;
      resultClass.textContent = result.student.class ? 'Kelas ' + result.student.class : '';
      resultMajor.textContent = [result.student.major, result.student.student_number].filter(Boolean).join(' · ');
      resultTime.textContent = result.scanned_at || '';
    } else {
      resultPhotoImg.classList.add('hidden');
      resultPhoto.classList.add('hidden');
      resultName.textContent = result.title;
      resultClass.textContent = '';
      resultMajor.textContent = '';
      resultTime.textContent = '';
    }

    show(RESULT);

    var cls = STATUS_CLASS[result.kind] || 'status-red';
    var icon = STATUS_ICON[result.kind] || STATUS_ICON.error;

    resultStatus.className = 'terminal-status ' + cls;
    resultStatus.querySelector('svg')?.remove();
    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2');
    svg.setAttribute('stroke-linecap', 'round');
    svg.setAttribute('stroke-linejoin', 'round');
    svg.innerHTML = icon;
    resultStatus.insertBefore(svg, resultTitle);

    resultTitle.textContent = result.title;
    resultMessage.textContent = result.message;

    scheduleReset();
  }

  function renderNetworkError() {
    resultPhotoImg.classList.add('hidden');
    resultPhoto.classList.add('hidden');
    resultName.textContent = 'Server Tidak Terjangkau';
    resultClass.textContent = '';
    resultMajor.textContent = '';
    resultTime.textContent = '';
    resultStatus.className = 'terminal-status status-red';
    resultTitle.textContent = 'Kesalahan';
    resultMessage.textContent = 'Periksa koneksi server lalu coba lagi.';
    show(RESULT);
    scheduleReset();
  }

  function scheduleReset() {
    clearTimeout(resetTimer);
    resetTimer = setTimeout(function () {
      busy = false;
      buffer = '';
      show(READY);
      resumeCamera();
    }, RESET_MS);
  }

  function pauseCamera() {
    if (cameraActive && !cameraPaused) {
      cameraScanner.pause(true);
      cameraPaused = true;
    }
  }

  function resumeCamera() {
    if (cameraActive && cameraPaused) {
      cameraScanner.resume();
      cameraPaused = false;
    }
  }

  function startCamera() {
    if (!window.Html5Qrcode) {
      cameraMessage.textContent = 'Library pemindai kamera tidak dapat dimuat. Periksa koneksi internet.';
      return;
    }

    cameraMessage.textContent = 'Meminta izin kamera...';
    cameraStart.disabled = true;
    cameraScanner = new Html5Qrcode('camera-reader');
    cameraScanner.start(
      { facingMode: 'environment' },
      { fps: 10, qrbox: { width: 240, height: 240 }, aspectRatio: 1 },
      function (decodedText) {
        if (!busy) submit(decodedText, 'camera');
      },
      function () {}
    ).then(function () {
      cameraActive = true;
      cameraPaused = false;
      cameraReader.classList.remove('hidden');
      cameraStart.classList.add('hidden');
      cameraStop.classList.remove('hidden');
      cameraMessage.textContent = 'Arahkan kamera ke QR pada kartu.';
    }).catch(function () {
      cameraScanner = null;
      cameraStart.disabled = false;
      cameraMessage.textContent = 'Kamera tidak tersedia atau izinnya ditolak. Izinkan akses kamera lalu coba lagi.';
    });
  }

  function stopCamera() {
    if (!cameraScanner || !cameraActive) return;

    cameraScanner.stop().then(function () {
      cameraScanner.clear();
      cameraScanner = null;
      cameraActive = false;
      cameraPaused = false;
      cameraReader.classList.add('hidden');
      cameraStart.classList.remove('hidden');
      cameraStart.disabled = false;
      cameraStop.classList.add('hidden');
      cameraMessage.textContent = 'Kamera dimatikan.';
    }).catch(function () {
      cameraMessage.textContent = 'Kamera tidak dapat dimatikan. Muat ulang halaman untuk melepas kamera.';
    });
  }

  tickClock();
  setInterval(tickClock, 1000);
  document.addEventListener('keydown', onKey);
  cameraStart.addEventListener('click', startCamera);
  cameraStop.addEventListener('click', stopCamera);
})();
