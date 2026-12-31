// Konfirmasi untuk aksi destructive + auto-hide flash + modal sederhana.
document.addEventListener('submit', function (e) {
  var form = e.target.closest('form[data-confirm]');
  if (form && !window.confirm(form.getAttribute('data-confirm'))) {
    e.preventDefault();
  }
});

document.querySelectorAll('.alert[data-autohide]').forEach(function (el) {
  setTimeout(function () { el.remove(); }, 5000);
});

var photoInput = document.getElementById('photo');
var photoPreview = document.getElementById('photo-preview');
var photoObjectUrl = null;

if (photoInput && photoPreview) {
  photoInput.addEventListener('change', function () {
    var file = photoInput.files && photoInput.files[0];
    if (photoObjectUrl) {
      URL.revokeObjectURL(photoObjectUrl);
      photoObjectUrl = null;
    }
    if (!file || !file.type.startsWith('image/')) {
      photoPreview.classList.add('hidden');
      photoPreview.removeAttribute('src');
      return;
    }
    photoObjectUrl = URL.createObjectURL(file);
    photoPreview.src = photoObjectUrl;
    photoPreview.classList.remove('hidden');
  });
}

document.addEventListener('click', function (e) {
  var opener = e.target.closest('[data-modal-open]');
  if (opener) {
    var modal = document.getElementById(opener.getAttribute('data-modal-open'));
    if (modal) {
      modal._previousFocus = opener;
      modal.classList.add('open');
      modal.setAttribute('aria-hidden', 'false');

      modal.querySelectorAll('[data-fill]').forEach(function (target) {
        var source = opener.getAttribute('data-' + target.getAttribute('data-fill'));
        if (target.tagName === 'SELECT') {
          target.value = source;
        } else if (target.tagName === 'FORM') {
          target.action = source;
        } else {
          target.textContent = source;
        }
      });

      var focusTarget = modal.querySelector('select, input, textarea, button:not([disabled])');
      if (focusTarget) focusTarget.focus();
    }
  }

  var closer = e.target.closest('[data-modal-close]');
  if (closer) {
    closeModal(closer.closest('.modal-backdrop'));
  }

  var backdrop = e.target.closest('.modal-backdrop');
  if (backdrop && e.target === backdrop) {
    closeModal(backdrop);
  }
});

document.addEventListener('keydown', function (e) {
  var modal = document.querySelector('.modal-backdrop.open');
  if (!modal) return;

  if (e.key === 'Escape') {
    e.preventDefault();
    closeModal(modal);
    return;
  }

  if (e.key !== 'Tab') return;

  var focusable = Array.from(modal.querySelectorAll(
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
  )).filter(function (el) {
    return el.offsetParent !== null;
  });
  if (focusable.length === 0) return;

  var first = focusable[0];
  var last = focusable[focusable.length - 1];
  if (e.shiftKey && document.activeElement === first) {
    e.preventDefault();
    last.focus();
  } else if (!e.shiftKey && document.activeElement === last) {
    e.preventDefault();
    first.focus();
  }
});

function closeModal(modal) {
  if (!modal) return;
  modal.classList.remove('open');
  modal.setAttribute('aria-hidden', 'true');
  if (modal._previousFocus) modal._previousFocus.focus();
}
