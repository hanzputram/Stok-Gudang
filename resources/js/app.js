import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Image preview component
Alpine.data('imagePreview', () => ({
    imageUrl: null,
    handleFileSelect(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                this.imageUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    },
    removeImage() {
        this.imageUrl = null;
        this.$refs.fileInput.value = '';
    }
}));

// Toast notification component
Alpine.data('toast', () => ({
    show: false,
    message: '',
    type: 'success',
    init() {
        const flash = document.querySelector('meta[name="flash-message"]');
        if (flash) {
            this.showToast(flash.content, flash.dataset.type || 'success');
        }
    },
    showToast(message, type = 'success') {
        this.message = message;
        this.type = type;
        this.show = true;
        setTimeout(() => this.show = false, 4000);
    }
}));

// Confirm delete component
Alpine.data('confirmDelete', () => ({
    showModal: false,
    formAction: '',
    itemName: '',
    openModal(action, name) {
        this.formAction = action;
        this.itemName = name;
        this.showModal = true;
    },
    closeModal() {
        this.showModal = false;
    }
}));

Alpine.start();
