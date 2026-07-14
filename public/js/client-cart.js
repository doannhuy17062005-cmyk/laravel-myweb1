document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const url = this.getAttribute('action');
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('cart-count').innerText = data.cart_count;

                    document.getElementById('cart-message').innerHTML = `
                        <div class="alert alert-success">
                            ${data.message}
                        </div>
                    `;
                }
            });
    });
});