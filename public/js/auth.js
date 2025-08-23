// Dynamic switching between login and registration
function showForm(form) {
  document.getElementById('login-form').style.display = form === 'login' ? 'block' : 'none';
  document.getElementById('register-form').style.display = form === 'register' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', function() {
  document.getElementById('to-register').onclick = function() { showForm('register'); };
  document.getElementById('to-login').onclick = function() { showForm('login'); };
});
