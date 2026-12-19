</main>
</div>
<script>
// Konfirmasi sebelum form dengan atribut data-confirm dikirim
document.addEventListener('submit', function (ev) {
  var msg = ev.target.getAttribute('data-confirm');
  if (msg && !window.confirm(msg)) ev.preventDefault();
});
// Pratinjau foto di form produk
document.addEventListener('change', function (ev) {
  var inp = ev.target;
  if (inp.name !== 'foto' || !inp.files || !inp.files[0]) return;
  var box = document.getElementById('foto-preview');
  if (!box) return;
  box.src = URL.createObjectURL(inp.files[0]);
  box.style.display = 'block';
});
// Toggle lihat/sembunyikan input password & hash password di admin_user
document.addEventListener('click', function (ev) {
  var btnPw = ev.target.closest('.toggle-pw');
  if (btnPw) {
    var inp = btnPw.parentElement.querySelector('input');
    var icon = btnPw.querySelector('i');
    if (inp.type === 'password') {
      inp.type = 'text';
      icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
      inp.type = 'password';
      icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
    return;
  }
  var btnHash = ev.target.closest('.toggle-hash');
  if (btnHash) {
    var span = btnHash.parentElement.querySelector('.pw-mask');
    var icon = btnHash.querySelector('i');
    if (span.textContent === '••••••••') {
      span.textContent = span.getAttribute('data-hash');
      span.style.wordBreak = 'break-all';
      icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
      span.textContent = '••••••••';
      span.style.wordBreak = '';
      icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
  }
});
</script>
</body>
</html>