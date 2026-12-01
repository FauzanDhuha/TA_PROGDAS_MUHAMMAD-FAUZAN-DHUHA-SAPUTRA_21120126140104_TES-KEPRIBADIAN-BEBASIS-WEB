(function () {
    var salin = document.querySelector('[data-salin-hasil]');
    if (salin) {
        salin.addEventListener('click', function () {
            var teks = salin.getAttribute('data-salin-hasil');
            var status = document.getElementById('status-salin');
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).then(function () {
                    status.textContent = 'Hasil berhasil disalin.';
                }).catch(function () {
                    status.textContent = 'Hasil tidak dapat disalin. Silakan salin teks hasil secara manual.';
                });
                return;
            }

            var salinan = document.createElement('textarea');
            salinan.value = teks;
            salinan.setAttribute('readonly', '');
            salinan.style.position = 'absolute';
            salinan.style.left = '-9999px';
            document.body.appendChild(salinan);
            salinan.select();
            var berhasil = document.execCommand('copy');
            document.body.removeChild(salinan);
            status.textContent = berhasil
                ? 'Hasil berhasil disalin.'
                : 'Hasil tidak dapat disalin. Silakan salin teks hasil secara manual.';
        });
    }

    var formTes = document.querySelector('[data-form-tes]');
    if (formTes) {
        document.addEventListener('keydown', function (event) {
            if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
                return;
            }
            if (/^[1-5]$/.test(event.key)) {
                var tombol = formTes.querySelector('[name="nilai"][value="' + event.key + '"]');
                if (tombol) {
                    tombol.click();
                }
            }
        });
    }
}());
