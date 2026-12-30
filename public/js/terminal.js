// Terminal absensi: USB HID global atau kamera, keduanya POST ke /attendance/scan.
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
  var cameraStatus = document.getElementById('camera-status');
  var cameraStatusText = document.getElementById('camera-status-text');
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
  var cameraManualStop = false;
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

  function isEditableTarget(target) {
    return target instanceof Element &&
      (target.isContentEditable || target.closest('input, textarea, select, [contenteditable="true"], [contenteditable=""]'));
  }

  function scheduleIdleSubmit() {
    clearTimeout(idleTimer);
    idleTimer = setTimeout(function () {
      idleTimer = null;
      if (buffer.length > 0) submitIdentifier(buffer);
    }, IDLE_SUBMIT_MS);
  }

  function onKey(e) {
    if (busy || isEditableTarget(e.target)) return;

    if (e.key === 'Enter' || e.key === '\r') {
      e.preventDefault();
      clearTimeout(idleTimer);
      idleTimer = null;
      if (buffer.length > 0) submitIdentifier(buffer);
      return;
    }

    if (e.key.length === 1 && /^[\x20-\x7E]$/.test(e.key)) {
      buffer += e.key;
      show(READING);
      scheduleIdleSubmit();
    }
  }

  async function submitIdentifier(identifier, source) {
    busy = true;
    buffer = '';
    clearTimeout(idleTimer);
    idleTimer = null;

    if (source === 'camera') await pauseCamera();

    var response;
    try {
      response = await fetch('/attendance/scan', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-Token': csrf,
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ identifier: identifier, device_id: deviceId ? Number(deviceId) : null })
      });
    } catch (error) {
      if (error instanceof TypeError) renderNetworkError();
      else renderServerError();
      return;
    }

    var data = null;
    try {
      var text = await response.text();
      data = JSON.parse(text);
    } catch (error) {
      data = null;
    }

    if (response.status === 200) {
      if (data && ['success', 'present', 'late', 'duplicate'].indexOf(data.kind) !== -1) render(data);
      else renderFallbackError();
      return;
    }
    if (response.status === 419) {
      renderError('Sesi Kedaluwarsa', 'Sesi/CSRF kedaluwarsa. Refresh halaman lalu coba lagi.', 'Sesi Kedaluwarsa');
      return;
    }
    if (response.status === 422) {
      if (data && data.kind === 'error') render(data);
      else renderValidationError(data);
      return;
    }
    if (response.status >= 500 && response.status <= 599) {
      renderServerError();
      return;
    }
    renderHttpError(response.status, data);
  }

  function render(result) {
    if (!result || typeof result !== 'object') {
      renderFallbackError();
      return;
    }
    if (['success', 'present', 'late', 'duplicate', 'error'].indexOf(result.kind) === -1) {
      renderFallbackError();
      return;
    }

    if (result.student) {
      if (result.student.photo_url) {
        resultPhotoImg.src = result.student.photo_url;
        resultPhotoImg.classList.remove('hidden');
        resultPhoto.classList.add('hidden');
      } else {
        resultPhotoImg.classList.add('hidden');
        resultPhoto.classList.remove('hidden');
      }
      resultName.textContent = result.student.name || '';
      resultClass.textContent = result.student.class ? 'Kelas ' + result.student.class : '';
      resultMajor.textContent = [result.student.major, result.student.student_number].filter(Boolean).join(' · ');
      resultTime.textContent = result.scanned_at || '';
    } else {
      resultPhotoImg.classList.add('hidden');
      resultPhoto.classList.add('hidden');
      resultName.textContent = result.title || 'Kesalahan';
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
    resultTitle.textContent = result.title || 'Kesalahan';
    resultMessage.textContent = result.message || 'Respons server tidak lengkap.';
    scheduleReset();
  }

  function renderError(title, message, statusTitle) {
    resultPhotoImg.classList.add('hidden');
    resultPhoto.classList.add('hidden');
    resultName.textContent = title;
    resultClass.textContent = '';
    resultMajor.textContent = '';
    resultTime.textContent = '';
    resultStatus.className = 'terminal-status status-red';
    resultStatus.querySelector('svg')?.remove();
    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('fill', 'none');
    svg.setAttribute('stroke', 'currentColor');
    svg.setAttribute('stroke-width', '2');
    svg.innerHTML = STATUS_ICON.error;
    resultStatus.insertBefore(svg, resultTitle);
    resultTitle.textContent = statusTitle || title;
    resultMessage.textContent = message;
    show(RESULT);
    scheduleReset();
  }

  function renderValidationError(data) {
    var messages = [];
    if (data && data.errors && typeof data.errors === 'object') {
      Object.keys(data.errors).forEach(function (key) {
        var value = data.errors[key];
        if (Array.isArray(value)) messages.push.apply(messages, value);
        else if (typeof value === 'string') messages.push(value);
      });
    }
    if (messages.length === 0 && data && typeof data.message === 'string') messages.push(data.message);
    if (messages.length === 0) messages.push('Permintaan pemindaian tidak valid. Coba pindai ulang kartu.');
    renderError('Validasi Gagal', messages.join(' '), 'Validasi');
  }

  function renderNetworkError() {
    renderError('Server Tidak Terjangkau', 'Periksa koneksi server atau jaringan lalu coba lagi.', 'Kesalahan');
  }

  function renderServerError() {
    renderError('Gangguan Server', 'Server mengalami gangguan. Coba lagi beberapa saat.', 'Kesalahan');
  }

  function renderFallbackError() {
    renderError('Respons Tidak Dikenal', 'Server mengirim respons tidak dikenali. Muat ulang halaman.', 'Kesalahan');
  }

  function renderHttpError(status, data) {
    var message = data && typeof data.message === 'string'
      ? data.message
      : 'Permintaan gagal dengan status HTTP ' + status + '.';
    renderError('Permintaan Gagal', message, 'Kesalahan');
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

  async function pauseCamera() {
    if (!cameraActive || cameraPaused || !cameraScanner) return;
    cameraPaused = true;
    try {
      await cameraScanner.pause(true);
    } catch (error) {
      cameraPaused = false;
      setCameraStatus('active', 'Aktif', 'Kamera tetap aktif; jeda pemindaian tidak dapat diterapkan.');
    }
  }

  async function resumeCamera() {
    if (!cameraActive || !cameraPaused || cameraManualStop || !cameraScanner) return;
    try {
      await cameraScanner.resume();
      cameraPaused = false;
      setCameraStatus('active', 'Aktif', 'Arahkan kamera ke QR pada kartu.');
    } catch (error) {
      cameraPaused = true;
      setCameraStatus('error', 'Error/Fallback', 'Kamera tidak dapat dilanjutkan. Matikan lalu aktifkan kamera lagi.');
    }
  }

  function setCameraStatus(state, label, message) {
    cameraStatus.dataset.state = state;
    cameraStatusText.textContent = label;
    cameraMessage.textContent = message || '';
  }

  function cleanupCameraUI() {
    cameraScanner = null;
    cameraActive = false;
    cameraPaused = false;
    cameraReader.classList.add('hidden');
    cameraReader.style.display = 'none';
    cameraStart.classList.remove('hidden');
    cameraStart.disabled = false;
    cameraStop.classList.add('hidden');
  }

  async function startCamera() {
    if (!window.isSecureContext) {
      setCameraStatus('error', 'Error/Fallback', 'Kamera web butuh localhost atau HTTPS. Bila dibuka lewat HTTP LAN, pakai USB HID.');
      return;
    }
    if (typeof window.Html5Qrcode !== 'function') {
      setCameraStatus('error', 'Error/Fallback', 'Library pemindai kamera gagal dimuat. Cek koneksi atau gunakan USB HID.');
      return;
    }

    cameraManualStop = false;
    cameraStart.disabled = true;
    setCameraStatus('requesting', 'Meminta Izin', 'Meminta izin kamera...');
    cameraReader.classList.remove('hidden');
    cameraReader.style.display = 'block';

    try {
      cameraScanner = new window.Html5Qrcode('camera-reader');
      await cameraScanner.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 240, height: 240 }, aspectRatio: 1 },
        function (decodedText) {
          if (!busy) submitIdentifier(decodedText, 'camera');
        },
        function () {}
      );
      cameraActive = true;
      cameraPaused = false;
      cameraStart.classList.add('hidden');
      cameraStop.classList.remove('hidden');
      setCameraStatus('active', 'Aktif', 'Arahkan kamera ke QR pada kartu.');
    } catch (error) {
      cleanupCameraUI();
      setCameraStatus('error', 'Error/Fallback', 'Kamera tidak tersedia atau izinnya ditolak. Izinkan akses lalu coba lagi, atau pakai USB HID.');
    }
  }

  async function stopCamera() {
    cameraManualStop = true;
    var scanner = cameraScanner;
    var stopped = false;
    if (!scanner) {
      cleanupCameraUI();
      setCameraStatus('idle', 'Idle', 'Kamera dimatikan.');
      return;
    }

    try {
      await scanner.stop();
      stopped = true;
    } catch (error) {
      stopped = false;
    }
    try {
      await scanner.clear();
    } catch (error) {}

    cleanupCameraUI();
    if (stopped) setCameraStatus('idle', 'Idle', 'Kamera dimatikan.');
    else setCameraStatus('error', 'Error/Fallback', 'Kamera tidak dapat dilepas. Muat ulang halaman untuk melepas kamera.');
  }

  tickClock();
  setInterval(tickClock, 1000);
  document.addEventListener('keydown', onKey);
  cameraStart.addEventListener('click', startCamera);
  cameraStop.addEventListener('click', stopCamera);
})();
