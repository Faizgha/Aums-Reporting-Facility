// CR-03: browser checks that HTML5 attributes cannot do alone.
// The server repeats every check in lib/validation.php.
document.querySelectorAll('form').forEach(function (form) {
  // the two password boxes must match
  var password = form.querySelector('[data-password]');
  var confirm = form.querySelector('[data-confirm]');
  if (password && confirm) {
    var compare = function () {
      confirm.setCustomValidity(
        confirm.value !== '' && confirm.value !== password.value ? 'The passwords do not match.' : ''
      );
    };
    password.addEventListener('input', compare);
    confirm.addEventListener('input', compare);
  }

  // photo type and size
  var image = form.querySelector('input[type="file"]');
  if (image) {
    image.addEventListener('change', function () {
      var file = image.files[0];
      var message = '';
      if (file && ['image/jpeg', 'image/png'].indexOf(file.type) === -1) {
        message = 'Only JPG and PNG images are allowed.';
      } else if (file && file.size > 5 * 1024 * 1024) {
        message = 'The image must be 5 MB or smaller.';
      }
      image.setCustomValidity(message);
      image.reportValidity();
    });
  }
});
