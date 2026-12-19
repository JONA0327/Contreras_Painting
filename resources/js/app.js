import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Interactive Express Quote Photo Uploader (up to 5 images, max 5MB each)
 */
Alpine.data('quoteFormComponent', (initialService = '') => ({
    serviceType: initialService,
    files: [],
    fileError: '',
    submitting: false,
    successMessage: '',
    errorMessage: '',
    fieldErrors: {},

    handleFiles(event) {
        this.fileError = '';
        const selected = Array.from(event.target.files || []);
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        const maxSize = 5 * 1024 * 1024;

        if (selected.length > 5) {
            this.fileError = 'Please select up to 5 photos maximum.';
            event.target.value = '';
            this.files = [];
            return;
        }

        const valid = [];
        for (const file of selected) {
            if (!allowedTypes.includes(file.type)) {
                this.fileError = `"${file.name}" is not supported. Use JPG, PNG, or WebP.`;
                event.target.value = '';
                this.files = [];
                return;
            }
            if (file.size > maxSize) {
                this.fileError = `"${file.name}" exceeds the 5MB limit.`;
                event.target.value = '';
                this.files = [];
                return;
            }
            valid.push({
                name: file.name,
                size: (file.size / 1024 / 1024).toFixed(2) + ' MB',
                preview: URL.createObjectURL(file),
            });
        }
        this.files = valid;
    },

    clearFiles() {
        this.files.forEach((f) => URL.revokeObjectURL(f.preview));
        this.files = [];
        this.fileError = '';
        if (this.$refs.photoInput) {
            this.$refs.photoInput.value = '';
        }
    },

    async submitAjax(event) {
        this.submitting = true;
        this.errorMessage = '';
        this.successMessage = '';
        this.fieldErrors = {};

        const form = event.target;
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            const data = await response.json();

            if (response.ok) {
                this.successMessage = data.message || 'Thank you! Your estimate request has been received.';
                form.reset();
                this.clearFiles();
            } else if (response.status === 422 && data.errors) {
                this.fieldErrors = data.errors;
                this.errorMessage = 'Please check the highlighted fields below.';
            } else {
                this.errorMessage = data.message || 'Something went wrong. Please call or text (210) 980-8638.';
            }
        } catch (err) {
            this.errorMessage = 'Network error. Please try again or call (210) 980-8638.';
        } finally {
            this.submitting = false;
        }
    },
}));

/**
 * Interactive Before / After Comparison Slider
 */
Alpine.data('beforeAfterSlider', () => ({
    position: 50,
    dragging: false,

    updatePosition(clientX) {
        const rect = this.$refs.container.getBoundingClientRect();
        const raw = ((clientX - rect.left) / rect.width) * 100;
        this.position = Math.min(96, Math.max(4, raw));
    },

    startDrag(event) {
        this.dragging = true;
        const clientX = event.touches ? event.touches[0].clientX : event.clientX;
        this.updatePosition(clientX);
    },

    onMove(event) {
        if (!this.dragging) return;
        const clientX = event.touches ? event.touches[0].clientX : event.clientX;
        this.updatePosition(clientX);
    },

    stopDrag() {
        this.dragging = false;
    },
}));

Alpine.start();
