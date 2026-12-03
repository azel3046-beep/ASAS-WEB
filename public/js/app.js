(function () {
    // Tampilkan / sembunyikan password
    document.querySelectorAll('[data-toggle-pass]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.querySelector(btn.dataset.togglePass);
            if (input) input.type = input.type === 'password' ? 'text' : 'password';
        });
    });

    // Konfirmasi sebelum hapus
    document.addEventListener('submit', function (e) {
        var msg = e.target.dataset ? e.target.dataset.confirm : null;
        if (msg && !confirm(msg)) e.preventDefault();
    });

    // Preview cover game
    var coverInput = document.getElementById('coverInput');
    var dropzone = document.getElementById('dropzone');
    if (coverInput && dropzone) {
        coverInput.addEventListener('change', function () {
            var file = coverInput.files[0];
            if (!file) return;
            dropzone.style.backgroundImage = "url('" + URL.createObjectURL(file) + "')";
            var label = dropzone.querySelector('.dz-label');
            if (label) label.style.display = 'none';
        });
    }

    // Preview avatar
    var avatarInput = document.getElementById('avatarInput');
    var avatarPreview = document.getElementById('avatarPreview');
    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function () {
            var file = avatarInput.files[0];
            if (!file) return;
            avatarPreview.innerHTML = '<img alt="" src="' + URL.createObjectURL(file) + '">';
        });
    }

    // Dialog tambah / ubah kategori (admin)
    var dialog = document.getElementById('catDialog');
    if (dialog) {
        var form = document.getElementById('catForm');
        document.querySelectorAll('[data-cat-open]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.action = btn.dataset.action;
                document.getElementById('catMethod').value = btn.dataset.method;
                document.getElementById('catName').value = btn.dataset.name || '';
                document.getElementById('catTitle').textContent = btn.dataset.method === 'PUT' ? 'Ubah Kategori' : 'Tambah Kategori';
                dialog.showModal();
            });
        });
        document.querySelectorAll('[data-cat-close]').forEach(function (btn) {
            btn.addEventListener('click', function () { dialog.close(); });
        });
    }

    // Tutup dropdown <details> saat klik di luar
    document.addEventListener('click', function (e) {
        document.querySelectorAll('details.menu[open]').forEach(function (d) {
            if (!d.contains(e.target)) d.removeAttribute('open');
        });
    });
})();
