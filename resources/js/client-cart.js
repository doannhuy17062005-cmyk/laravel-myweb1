document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const url = this.getAttribute('action');
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');

            if (!tokenMeta) {
                return;
            }

            const token = tokenMeta.getAttribute('content');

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
                        const cartCount = document.getElementById('cart-count');
                        const cartMessage = document.getElementById('cart-message');

                        if (cartCount) {
                            cartCount.innerText = data.cart_count;
                        }

                        if (cartMessage) {
                            cartMessage.innerHTML = `
                                <div class="alert alert-success">
                                    ${data.message}
                                </div>
                            `;
                        }
                    }
                });
        });
    });
});