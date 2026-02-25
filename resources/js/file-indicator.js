// resources/js/file-indicator.js
export function initFileIndicator() {
    const fileInput = document.getElementById('imageInput');
    const fileIndicator = document.getElementById('fileIndicator');
    const errorContainer = document.querySelector('.error')?.closest('div');

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (fileIndicator) {
                if (this.files.length > 0) {
                    fileIndicator.classList.remove('hidden');
                    if (errorContainer) {
                        errorContainer.style.display = 'none';
                    }
                } else {
                    fileIndicator.classList.add('hidden');
                }
            }
    });

        fileInput.addEventListener('click', function() {
            setTimeout(() => {
                if (!this.files.length) {
                    fileIndicator.classList.add('hidden');
                }
            }, 100);
        });
    }
}

// Auto-initialize if script is loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFileIndicator);
} else {
    initFileIndicator();
}