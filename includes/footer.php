<?php
/**
 * includes/footer.php
 *
 * Template footer HTML5:
 * - Memuat Bootstrap 5 JS Bundle & SweetAlert2 11 JS
 * - Menangani dialog konfirmasi hapus interaktif SweetAlert2 (FR-C.2)
 * - Menangani UX form (fokus field error pertama, status loading tombol simpan, peringatan perubahan belum tersimpan)
 * - Menampilkan flash notification & alert validasi secara valid sebelum </body>
 */
?>
    </main>

    <footer class="simaset-footer py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span><strong translate="no">SIMASET</strong> — Sistem Manajemen Multi-Tabel Sederhana</span>
            <span>Skema Pemrogram Muda LSP Universitas IPWIJA</span>
        </div>
    </footer>

    <!-- Bootstrap 5.3.2 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 11 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        (function () {
            /**
             * Menampilkan SweetAlert2 secara stabil tanpa memicu lonjakan layout (`heightAuto: false`,
             * `scrollbarPadding: false`) dan menunggu transisi halaman selesai bila aktif.
             *
             * @param {Object} options Opsi konfigurasi Swal.fire
             * @param {boolean} waitTransition Tunggu cross-document view transition selesai
             */
            function showStableSwal(options, waitTransition) {
                const mergedOptions = Object.assign({
                    heightAuto: false,
                    scrollbarPadding: false
                }, options);

                if (!waitTransition) {
                    Swal.fire(mergedOptions);
                    return;
                }

                let fired = false;
                function runOnce() {
                    if (fired) {
                        return;
                    }
                    fired = true;
                    window.requestAnimationFrame(function () {
                        Swal.fire(mergedOptions);
                    });
                }

                if ('onpagereveal' in window) {
                    window.addEventListener('pagereveal', function (event) {
                        if (event.viewTransition && event.viewTransition.finished) {
                            event.viewTransition.finished.finally(runOnce);
                        } else {
                            runOnce();
                        }
                    }, { once: true });

                    // Fallback bila event pagereveal sudah lewat sebelum skrip terpasang
                    window.setTimeout(runOnce, 260);
                } else {
                    runOnce();
                }
            }

            window.simasetShowSwal = showStableSwal;

            /**
             * Handler konfirmasi hapus interaktif dengan SweetAlert2 (FR-C.2).
             * Dipicu oleh setiap tombol dengan class `.btn-hapus`.
             */
            document.querySelectorAll('.btn-hapus').forEach(function (button) {
                button.addEventListener('click', function () {
                    const deleteUrl = this.getAttribute('data-url');
                    const itemLabel = this.getAttribute('data-label') || 'data ini';

                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: 'Yakin ingin menghapus ' + itemLabel + '? Tindakan ini tidak dapat dibatalkan.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#9E2A3B',
                        cancelButtonColor: '#A65F70',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        heightAuto: false,
                        scrollbarPadding: false
                    }).then(function (result) {
                        if (result.isConfirmed && deleteUrl) {
                            window.location.href = deleteUrl;
                        }
                    });
                });
            });

            /**
             * Peningkatan UX formulir:
             * 1. Fokus otomatis ke field pertama yang tidak valid saat validasi gagal.
             * 2. Status loading "Menyimpan…" saat tombol submit ditekan agar tidak dobel kirim.
             * 3. Peringatan perubahan belum tersimpan saat meninggalkan halaman secara tidak sengaja.
             */
            const trackedForm = document.querySelector('form[data-track-dirty="true"]');
            if (trackedForm) {
                let isDirty = false;
                let isSubmitting = false;

                const firstInvalid = trackedForm.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }

                trackedForm.addEventListener('input', function () {
                    isDirty = true;
                });

                trackedForm.addEventListener('submit', function () {
                    isSubmitting = true;
                    isDirty = false;
                    const submitBtn = trackedForm.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menyimpan\u2026';
                    }
                });

                trackedForm.querySelectorAll('[data-cancel-action="true"]').forEach(function (cancelLink) {
                    cancelLink.addEventListener('click', function () {
                        isDirty = false;
                    });
                });

                window.addEventListener('beforeunload', function (event) {
                    if (isDirty && !isSubmitting) {
                        event.preventDefault();
                        event.returnValue = '';
                    }
                });
            }
        })();
    </script>

    <?php
    // Tampilkan notifikasi SweetAlert2 jika terdapat flash message pada session
    $flashMessage = getFlash();
    if ($flashMessage !== null):
    ?>
    <script>
        window.simasetShowSwal({
            icon: <?= json_encode($flashMessage['icon']) ?>,
            title: <?= json_encode($flashMessage['title']) ?>,
            text: <?= json_encode($flashMessage['text']) ?>,
            confirmButtonColor: '#713B4B'
        }, true);
    </script>
    <?php endif; ?>

    <?php
    // Tampilkan notifikasi SweetAlert2 untuk validasi error di halaman yang sama (valid HTML5 sebelum </body>)
    if (isset($pageAlert) && is_array($pageAlert)):
    ?>
    <script>
        window.simasetShowSwal({
            icon: <?= json_encode($pageAlert['icon'] ?? 'error') ?>,
            title: <?= json_encode($pageAlert['title'] ?? 'Validasi Gagal') ?>,
            text: <?= json_encode($pageAlert['text'] ?? '') ?>,
            confirmButtonColor: '#9E2A3B'
        }, false);
    </script>
    <?php endif; ?>
</body>
</html>
