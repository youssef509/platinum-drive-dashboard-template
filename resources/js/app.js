/**
 * Platinum Drive — app.js
 * Alpine.js (npm) stores + data functions
 */
import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

/* ─── Stores (registered before Alpine.start()) ───────────────── */

Alpine.store('theme', {
    current: localStorage.getItem('pd_theme') || 'system',

    init() {
        this.apply();
        window.matchMedia('(prefers-color-scheme: dark)')
            .addEventListener('change', () => {
                if (this.current === 'system') this.apply();
            });
    },

    set(value) {
        this.current = value;
        localStorage.setItem('pd_theme', value);
        this.apply();
    },

    apply() {
        const isDark =
            this.current === 'dark' ||
            (this.current === 'system' &&
                window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', isDark);
    },

    isDark() {
        return document.documentElement.classList.contains('dark');
    }
});

Alpine.store('toast', {
    items: [],

    show(message, type = 'success', duration = 4500) {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, type });
        setTimeout(() => this.dismiss(id), duration);
    },

    success(message) { this.show(message, 'success'); },
    error(message)   { this.show(message, 'error'); },
    warning(message) { this.show(message, 'warning'); },
    info(message)    { this.show(message, 'info'); },

    dismiss(id) {
        this.items = this.items.filter(t => t.id !== id);
    }
});

Alpine.store('sidebar', {
    open: false,
    toggle() { this.open = !this.open; },
    close()  { this.open = false; }
});

/* ─── Data functions (exposed on window for x-data="fn(args)") ── */

window.liveClock = function liveClock() {
    return {
        time: '--:--',
        date: '--/--/----',

        init() {
            this.update();
            setInterval(() => this.update(), 1000);
        },

        update() {
            const now = new Date();
            this.time = now.toLocaleTimeString('ar-SA', {
                hour:   '2-digit',
                minute: '2-digit',
                hour12: true,
            });
            this.date = now.toLocaleDateString('ar-SA', {
                day:   '2-digit',
                month: '2-digit',
                year:  'numeric',
            });
        }
    };
};

window.uploadZone = function uploadZone(uploadUrl, csrfToken) {
    return {
        dragging: false,
        files: [],

        handleDrop(e) {
            this.dragging = false;
            [...e.dataTransfer.files].forEach(f => this.addFile(f));
        },

        handleFileInput(e) {
            [...e.target.files].forEach(f => this.addFile(f));
            e.target.value = '';
        },

        addFile(file) {
            this.files.push({
                id:       Date.now() + Math.random(),
                file,
                name:     file.name,
                size:     this.formatSize(file.size),
                status:   'queued',
                progress: 0,
                error:    null,
            });
            this.processQueue();
        },

        processQueue() {
            const queued    = this.files.filter(f => f.status === 'queued');
            const uploading = this.files.filter(f => f.status === 'uploading');
            if (uploading.length >= 2 || queued.length === 0) return;
            this.uploadFile(queued[0]);
        },

        uploadFile(fileObj) {
            fileObj.status = 'uploading';
            const formData = new FormData();
            formData.append('file', fileObj.file);
            const xhr = new XMLHttpRequest();

            xhr.upload.addEventListener('progress', (e) => {
                if (e.lengthComputable) {
                    fileObj.progress = Math.round((e.loaded / e.total) * 100);
                    this.files = [...this.files];
                }
            });

            xhr.addEventListener('load', () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    fileObj.status   = 'done';
                    fileObj.progress = 100;
                    Alpine.store('toast').success(`تم رفع "${fileObj.name}" بنجاح`);
                } else {
                    fileObj.status = 'error';
                    try { fileObj.error = JSON.parse(xhr.responseText).message || 'فشل الرفع'; }
                    catch { fileObj.error = 'فشل الرفع'; }
                    Alpine.store('toast').error(fileObj.error);
                }
                this.files = [...this.files];
                this.processQueue();
            });

            xhr.addEventListener('error', () => {
                fileObj.status = 'error';
                fileObj.error  = 'خطأ في الشبكة';
                this.files = [...this.files];
                Alpine.store('toast').error('خطأ في الشبكة');
                this.processQueue();
            });

            xhr.open('POST', uploadUrl);
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
            xhr.send(formData);
        },

        retryFile(fileObj) {
            fileObj.status   = 'queued';
            fileObj.progress = 0;
            fileObj.error    = null;
            this.processQueue();
        },

        removeFile(id)  { this.files = this.files.filter(f => f.id !== id); },
        clearDone()     { this.files = this.files.filter(f => f.status !== 'done'); },

        formatSize(bytes) {
            if (bytes < 1024)       return bytes + ' B';
            if (bytes < 1048576)    return (bytes / 1024).toFixed(1) + ' KB';
            if (bytes < 1073741824) return (bytes / 1048576).toFixed(1) + ' MB';
            return (bytes / 1073741824).toFixed(2) + ' GB';
        },

        get hasFiles()     { return this.files.length > 0; },
        get allDone()      { return this.files.every(f => f.status === 'done' || f.status === 'error'); },
        get pendingCount() { return this.files.filter(f => f.status !== 'done').length; },
    };
};

window.otpInput = function otpInput(length = 6) {
    return {
        digits: Array(length).fill(''),
        seconds: 120,
        timer: null,
        canResend: false,

        init() {
            this.startTimer();
        },

        startTimer() {
            this.seconds   = 120;
            this.canResend = false;
            clearInterval(this.timer);
            this.timer = setInterval(() => {
                this.seconds--;
                if (this.seconds <= 0) {
                    clearInterval(this.timer);
                    this.canResend = true;
                }
            }, 1000);
        },

        formattedTime() {
            const m = String(Math.floor(this.seconds / 60)).padStart(2, '0');
            const s = String(this.seconds % 60).padStart(2, '0');
            return `${m}:${s}`;
        },

        onInput(index, e) {
            const val = e.target.value.replace(/\D/g, '').slice(-1);
            this.digits[index] = val;
            this.digits = [...this.digits];
            if (val && index < length - 1) {
                this.$refs[`otp_${index + 1}`]?.focus();
            }
        },

        onKeydown(index, e) {
            if (e.key === 'Backspace' && !this.digits[index] && index > 0) {
                this.$refs[`otp_${index - 1}`]?.focus();
            }
        },

        onPaste(e) {
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text').replace(/\D/g, '').slice(0, length);
            pasted.split('').forEach((ch, i) => { this.digits[i] = ch; });
            this.digits = [...this.digits];
            const focusIdx = Math.min(pasted.length, length - 1);
            this.$refs[`otp_${focusIdx}`]?.focus();
            e.preventDefault();
        },

        get value()      { return this.digits.join(''); },
        get isComplete() { return this.digits.every(d => d !== ''); }
    };
};

window.searchBar = function searchBar() {
    return {
        query: new URLSearchParams(window.location.search).get('q') || '',
        timer: null,

        onInput() {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => {
                if (this.query.trim()) {
                    window.location.href = `/search?q=${encodeURIComponent(this.query.trim())}`;
                }
            }, 300);
        },

        clear() {
            this.query = '';
            clearTimeout(this.timer);
        }
    };
};

window.notificationMenu = function notificationMenu() {
    return {
        open: false,

        markRead(id) {
            fetch(`/notifications/${id}/read`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Content-Type': 'application/json',
                },
            });
        },

        close() { this.open = false; }
    };
};

window.fileView = function fileView() {
    return {
        view: localStorage.getItem('pd_file_view') || 'grid',

        setView(v) {
            this.view = v;
            localStorage.setItem('pd_file_view', v);
        }
    };
};

/* ─── Start Alpine ───────────────────────────────────────────── */
window.Alpine = Alpine;
Alpine.start();

/* ─── Lucide icons (bundled, no CDN) ────────────────────────── */
const lucideRefresh = () => createIcons({ icons });
window.lucideRefresh = lucideRefresh;

document.addEventListener('DOMContentLoaded', lucideRefresh);
document.addEventListener('alpine:initialized', lucideRefresh);
window.addEventListener('lucide:refresh', lucideRefresh);
