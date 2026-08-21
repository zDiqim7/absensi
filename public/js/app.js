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

document.addEventListener('click', function (e) {
  var opener = e.target.closest('[data-modal-open]');
  if (opener) {
    var modal = document.getElementById(opener.getAttribute('data-modal-open'));
    if (modal) {
      modal.classList.add('open');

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
    }
  }

  var closer = e.target.closest('[data-modal-close]');
  if (closer) {
    closer.closest('.modal-backdrop').classList.remove('open');
  }
});
