document.querySelectorAll('.img-input').forEach(input => {
    input.addEventListener('change', function () {
        const group = this.closest('.img-group');

        if (!group) {
            return;
        }

        const preview = group.querySelector('.img-preview');

        if (!preview) {
            return;
        }

        preview.innerHTML = '';

        Array.from(this.files).forEach(file => {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.width = 150;
            img.style.margin = '5px';
            preview.appendChild(img);
        });
    });
});