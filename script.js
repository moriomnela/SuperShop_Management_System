function showForm(formId){
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}


let quantity = 1;
const quantitySpan = document.getElementById('quantity');
const quantityInput = document.getElementById('quantityInput');

document.getElementById('increase').addEventListener('click', () => {
    quantity++;
    quantitySpan.textContent = quantity;
    quantityInput.value = quantity;
});

document.getElementById('decrease').addEventListener('click', () => {
    if (quantity > 1) {
        quantity--;
        quantitySpan.textContent = quantity;
        quantityInput.value = quantity;
    }
});

let buttons = document.querySelectorAll('.addToCart');

buttons.forEach(btn => {
    btn.addEventListener('click', function(){
        let productId = this.dataset.id;

        fetch('add_to_cart.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'product_id=' + productId
        })
        .then(res => res.text())
        .then(count => {
            document.querySelector('#cart-count').innerText = count; // cart icon update
        });
    });
});
