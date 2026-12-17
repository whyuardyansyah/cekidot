<style>
    .chunk-progress-box {
        display: none;
        margin-top: 10px;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }
    .chunk-progress-box.show {
        display: block;
    }
    .chunk-progress-box.is-done {
        background: #f0fdf4;
        border-color: #86efac;
    }
    .chunk-progress-box.is-error {
        background: #fef2f2;
        border-color: #fca5a5;
    }
    .chunk-progress-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 6px;
        font-size: 12.5px;
    }
    .chunk-progress-status {
        color: #0f3b5e;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .chunk-progress-box.is-done .chunk-progress-status {
        color: #15803d;
    }
    .chunk-progress-box.is-error .chunk-progress-status {
        color: #b91c1c;
    }
    .chunk-progress-pct {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        color: #0f3b5e;
        font-size: 12.5px;
    }
    .chunk-progress-box.is-done .chunk-progress-pct {
        color: #15803d;
    }
    .chunk-progress-box.is-error .chunk-progress-pct {
        color: #b91c1c;
    }
    .chunk-progress-track {
        width: 100%;
        height: 8px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .chunk-progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, #0f3b5e, #eab308);
        transition: width 0.16s ease;
    }
    .chunk-progress-box.is-done .chunk-progress-fill {
        background: #16a34a;
    }
    .chunk-progress-box.is-error .chunk-progress-fill {
        background: #dc2626;
    }
    .chunk-progress-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 6px;
        font-size: 11.5px;
        color: #64748b;
        font-variant-numeric: tabular-nums;
    }
    .chunk-retry-btn {
        display: none;
        padding: 4px 10px;
        border: 1px solid #dc2626;
        border-radius: 6px;
        background: #ffffff;
        color: #b91c1c;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        align-items: center;
        gap: 5px;
    }
    .chunk-retry-btn:hover {
        background: #fee2e2;
    }
</style>

<script>
window.DokumenChunkUploaders = window.DokumenChunkUploaders || {};

window.DokumenChunkUploader = (function() {
    var CHUNK_SIZE = 1024 * 1024; // 1 MB per chunk agar aman terhadap limit upload & timeout 503 shared hosting
    var MAX_FILE_BYTES = 25 * 1024 * 1024;
    var ALLOWED_EXTS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        'zip', 'rar', '7z', 'txt', 'csv'
    ];
    var MAX_RETRIES = 2;
    var CHUNK_URL = @json(route('admin.dokumen.chunk', [], false));
    var CANCEL_URL = @json(route('admin.dokumen.chunk.cancel', [], false));

    function makeUploadId() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID().replace(/[^a-zA-Z0-9-]/g, '');
        }
        return 'up' + Date.now().toString(16) + Math.random().toString(16).slice(2, 12);
    }

    function formatMb(bytes) {
        return (bytes / 1024 / 1024).toFixed(2) + ' MB';
    }

    function getFileIcon(ext) {
        var iconMap = {
            'pdf': 'fa-file-pdf', 'doc': 'fa-file-word', 'docx': 'fa-file-word',
            'xls': 'fa-file-excel', 'xlsx': 'fa-file-excel',
            'ppt': 'fa-file-powerpoint', 'pptx': 'fa-file-powerpoint',
            'zip': 'fa-file-archive', 'rar': 'fa-file-archive', '7z': 'fa-file-archive',
            'jpg': 'fa-file-image', 'jpeg': 'fa-file-image', 'png': 'fa-file-image',
            'gif': 'fa-file-image', 'webp': 'fa-file-image',
            'txt': 'fa-file-alt', 'csv': 'fa-file-csv'
        };
        return iconMap[ext] || 'fa-file';
    }

    function init(cfg) {
        var form = document.getElementById(cfg.formId);
        var input = document.getElementById(cfg.inputId);
        var tokenInput = document.getElementById(cfg.tokenInputId);
        var preview = document.getElementById(cfg.previewId);
        var nameEl = document.getElementById(cfg.nameId);
        var sizeEl = document.getElementById(cfg.sizeId);
        var removeBtn = document.getElementById(cfg.removeBtnId);
        var progressBox = document.getElementById(cfg.progressBoxId);
        var submitBtn = document.getElementById(cfg.submitBtnId);
        var tipeInput = cfg.tipeInputId ? document.getElementById(cfg.tipeInputId) : null;

        if (!form || !input || !tokenInput || !progressBox) {
            return { reset: function() {} };
        }

        var statusEl = progressBox.querySelector('.chunk-progress-status');
        var pctEl = progressBox.querySelector('.chunk-progress-pct');
        var fillEl = progressBox.querySelector('.chunk-progress-fill');
        var bytesEl = progressBox.querySelector('.chunk-progress-bytes');
        var retryBtn = progressBox.querySelector('.chunk-retry-btn');

        var state = {
            generation: 0,
            uploading: false,
            error: false,
            pendingSubmit: false,
            activeXhr: null,
            activeUploadId: '',
            selectedFile: null,
            defaultBtnHtml: submitBtn ? submitBtn.innerHTML : ''
        };

        function getCsrfToken() {
            var field = form.querySelector('input[name="_token"]');
            if (field && field.value) return field.value;
            var meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : '';
        }

        function setSubmitBtnWaiting(pct) {
            if (!submitBtn) return;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menunggu upload (' + pct + '%)...';
        }

        function restoreSubmitBtn() {
            if (!submitBtn) return;
            submitBtn.disabled = false;
            submitBtn.innerHTML = state.defaultBtnHtml;
        }

        function setProgressUI(mode, pct, iconClass, statusText, bytesText) {
            progressBox.classList.add('show');
            progressBox.classList.remove('is-done', 'is-error');
            if (mode === 'done') progressBox.classList.add('is-done');
            if (mode === 'error') progressBox.classList.add('is-error');

            var clamped = Math.max(0, Math.min(100, Math.round(pct)));
            pctEl.textContent = clamped + '%';
            fillEl.style.width = clamped + '%';
            statusEl.textContent = '';
            var stIcon = document.createElement('i');
            stIcon.className = iconClass;
            statusEl.appendChild(stIcon);
            statusEl.appendChild(document.createTextNode(' ' + statusText));
            bytesEl.textContent = bytesText;
            if (retryBtn) {
                retryBtn.style.display = mode === 'error' ? 'inline-flex' : 'none';
            }

            if (state.pendingSubmit && mode === 'uploading') {
                setSubmitBtnWaiting(clamped);
            }
        }

        function cancelRemoteTemp(uploadId, token) {
            if (!uploadId && !token) return;
            var fd = new FormData();
            fd.append('_token', getCsrfToken());
            if (uploadId) fd.append('upload_id', uploadId);
            if (token) fd.append('token', token);
            if (window.fetch) {
                window.fetch(CANCEL_URL, {
                    method: 'POST',
                    body: fd,
                    keepalive: true,
                    credentials: 'same-origin'
                }).catch(function() {});
            }
        }

        function reset(cancelRemote) {
            state.generation += 1;
            if (state.activeXhr) {
                try { state.activeXhr.abort(); } catch (err) {}
                state.activeXhr = null;
            }
            var oldUploadId = state.activeUploadId;
            var oldToken = tokenInput.value;

            state.uploading = false;
            state.error = false;
            state.pendingSubmit = false;
            state.activeUploadId = '';
            state.selectedFile = null;

            input.value = '';
            tokenInput.value = '';

            if (cfg.requireFileWhenFileType && (!tipeInput || tipeInput.value === 'file')) {
                input.required = true;
            } else {
                input.required = false;
            }

            if (preview) preview.classList.remove('show');
            if (nameEl) nameEl.textContent = '';
            if (sizeEl) sizeEl.textContent = '';
            progressBox.classList.remove('show', 'is-done', 'is-error');
            fillEl.style.width = '0%';
            pctEl.textContent = '0%';
            restoreSubmitBtn();

            if (cancelRemote && (oldUploadId || oldToken)) {
                cancelRemoteTemp(oldUploadId, oldToken);
            }
        }

        function uploadFileInChunks(file) {
            state.generation += 1;
            var myGen = state.generation;
            var uploadId = makeUploadId();
            state.activeUploadId = uploadId;
            state.uploading = true;
            state.error = false;
            tokenInput.value = '';

            var totalSize = file.size;
            var totalChunks = Math.max(1, Math.ceil(totalSize / CHUNK_SIZE));
            var chunkIndex = 0;

            setProgressUI(
                'uploading',
                0,
                'fas fa-circle-notch fa-spin',
                'Mengunggah dokumen ke server...',
                '0.00 MB / ' + formatMb(totalSize)
            );

            function sendChunk(attempt) {
                if (myGen !== state.generation) return;

                var start = chunkIndex * CHUNK_SIZE;
                var end = Math.min(totalSize, start + CHUNK_SIZE);
                var blob = file.slice(start, end);

                var fd = new FormData();
                fd.append('_token', getCsrfToken());
                fd.append('upload_id', uploadId);
                fd.append('chunk_index', String(chunkIndex));
                fd.append('total_chunks', String(totalChunks));
                fd.append('total_size', String(totalSize));
                fd.append('original_name', file.name);
                fd.append('chunk', blob, file.name + '.part');

                var xhr = new XMLHttpRequest();
                state.activeXhr = xhr;
                xhr.open('POST', CHUNK_URL, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');

                xhr.upload.onprogress = function(ev) {
                    if (myGen !== state.generation || !ev.lengthComputable) return;
                    var chunkLoaded = (ev.loaded / ev.total) * (end - start);
                    var uploaded = Math.min(totalSize, start + chunkLoaded);
                    var pct = (uploaded / totalSize) * 100;
                    // Tahan di 99% hingga server memvalidasi & mengembalikan token 100%
                    if (pct >= 100) pct = 99;
                    setProgressUI(
                        'uploading',
                        pct,
                        'fas fa-circle-notch fa-spin',
                        'Mengunggah dokumen (' + (chunkIndex + 1) + '/' + totalChunks + ')...',
                        formatMb(uploaded) + ' / ' + formatMb(totalSize)
                    );
                };

                xhr.onload = function() {
                    if (myGen !== state.generation) return;
                    state.activeXhr = null;

                    var data = null;
                    try {
                        data = JSON.parse(xhr.responseText || '{}');
                    } catch (err) {
                        data = null;
                    }

                    if (xhr.status >= 200 && xhr.status < 300 && data) {
                        if (data.completed && data.token) {
                            state.uploading = false;
                            state.error = false;
                            state.activeUploadId = '';
                            tokenInput.value = data.token;
                            // Kosongkan input file mentah agar submit final ringan & tidak kirim ulang file besar
                            input.value = '';
                            input.required = false;

                            setProgressUI(
                                'done',
                                100,
                                'fas fa-check-circle',
                                'File terunggah 100% — siap disimpan seketika',
                                formatMb(totalSize) + ' / ' + formatMb(totalSize)
                            );

                            if (state.pendingSubmit) {
                                state.pendingSubmit = false;
                                if (submitBtn) {
                                    submitBtn.disabled = true;
                                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + (cfg.submitSavingText || 'Menyimpan...');
                                }
                                HTMLFormElement.prototype.submit.call(form);
                            }
                            return;
                        }

                        chunkIndex += 1;
                        if (chunkIndex < totalChunks) {
                            sendChunk(0);
                        }
                        return;
                    }

                    // Retry otomatis jika error server/jaringan sementara (misal 502/503/504)
                    if ((xhr.status === 0 || xhr.status >= 500) && attempt < MAX_RETRIES) {
                        var waitMs = (attempt + 1) * 750;
                        setProgressUI(
                            'uploading',
                            (start / totalSize) * 100,
                            'fas fa-sync-alt fa-spin',
                            'Koneksi tersendat, mencoba ulang bagian ' + (chunkIndex + 1) + '...',
                            formatMb(start) + ' / ' + formatMb(totalSize)
                        );
                        setTimeout(function() { sendChunk(attempt + 1); }, waitMs);
                        return;
                    }

                    var errMsg = (data && data.message)
                        ? data.message
                        : 'Gagal mengunggah file (HTTP ' + xhr.status + '). Silakan coba lagi.';
                    if (xhr.status === 419) {
                        errMsg = 'Sesi halaman berakhir. Muat ulang halaman lalu unggah kembali.';
                    }

                    state.uploading = false;
                    state.error = true;
                    state.pendingSubmit = false;
                    restoreSubmitBtn();
                    setProgressUI(
                        'error',
                        (start / totalSize) * 100,
                        'fas fa-exclamation-triangle',
                        errMsg,
                        formatMb(start) + ' / ' + formatMb(totalSize)
                    );
                };

                xhr.onerror = function() {
                    if (myGen !== state.generation) return;
                    state.activeXhr = null;
                    if (attempt < MAX_RETRIES) {
                        setTimeout(function() { sendChunk(attempt + 1); }, (attempt + 1) * 750);
                        return;
                    }
                    state.uploading = false;
                    state.error = true;
                    state.pendingSubmit = false;
                    restoreSubmitBtn();
                    setProgressUI(
                        'error',
                        (start / totalSize) * 100,
                        'fas fa-exclamation-triangle',
                        'Koneksi terputus saat mengunggah. Klik Coba Lagi.',
                        formatMb(start) + ' / ' + formatMb(totalSize)
                    );
                };

                xhr.send(fd);
            }

            sendChunk(0);
        }

        input.addEventListener('change', function() {
            var file = this.files && this.files[0];
            if (!file) {
                return;
            }

            var ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!ALLOWED_EXTS.includes(ext)) {
                alert('Format file "' + file.name + '" tidak didukung.');
                reset(true);
                return;
            }
            if (file.size <= 0) {
                alert('File "' + file.name + '" kosong (0 byte). Pilih file dokumen yang valid.');
                reset(true);
                return;
            }
            if (file.size > MAX_FILE_BYTES) {
                alert('Ukuran file "' + file.name + '" melebihi batas maksimal 25 MB.');
                reset(true);
                return;
            }

            // Batalkan unggahan/token sebelumnya jika user mengganti file
            if (state.activeUploadId || tokenInput.value || state.activeXhr) {
                var prevUploadId = state.activeUploadId;
                var prevToken = tokenInput.value;
                if (state.activeXhr) {
                    try { state.activeXhr.abort(); } catch (err) {}
                    state.activeXhr = null;
                }
                tokenInput.value = '';
                state.activeUploadId = '';
                cancelRemoteTemp(prevUploadId, prevToken);
            }

            state.selectedFile = file;
            if (preview) {
                var iconEl = preview.querySelector('.file-icon i');
                if (iconEl) iconEl.className = 'fas ' + getFileIcon(ext);
                if (nameEl) nameEl.textContent = file.name;
                if (sizeEl) sizeEl.textContent = '(' + formatMb(file.size) + ')';
                preview.classList.add('show');
            }

            uploadFileInChunks(file);
        });

        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                reset(true);
            });
        }

        if (retryBtn) {
            retryBtn.addEventListener('click', function() {
                if (state.selectedFile) {
                    uploadFileInChunks(state.selectedFile);
                }
            });
        }

        form.addEventListener('submit', function(e) {
            if (state.uploading) {
                e.preventDefault();
                state.pendingSubmit = true;
                var currentPct = parseInt(pctEl.textContent || '0', 10) || 0;
                setSubmitBtnWaiting(currentPct);
                return;
            }

            if (state.error) {
                e.preventDefault();
                alert('Unggahan file gagal diselesaikan. Klik "Coba Lagi" atau hapus file terlebih dahulu.');
                restoreSubmitBtn();
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + (cfg.submitSavingText || 'Menyimpan...');
            }
        });

        var controller = { reset: reset };
        if (cfg.key) {
            window.DokumenChunkUploaders[cfg.key] = controller;
        }
        return controller;
    }

    return { init: init };
})();
</script>
