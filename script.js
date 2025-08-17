document.addEventListener("DOMContentLoaded", () => {
  const productsList = document.querySelector(".products-list");
  const cartItemsContainer = document.querySelector(".cart-items");
  const cartTotalElement = document.getElementById("cart-total");
  let cart = [];

  // Adicionar produto ao carrinho
  productsList.addEventListener("click", (e) => {
    if (e.target.classList.contains("add-to-cart")) {
      const productElement = e.target.closest(".product");
      const productId = productElement.getAttribute("data-id");
      const productName = productElement.querySelector("h3").textContent;
      const productPrice = parseFloat(
        productElement.getAttribute("data-price")
      );

      addToCart(productId, productName, productPrice);
    }
  });

  // Manipular ações do carrinho (remover, aumentar/diminuir quantidade)
  cartItemsContainer.addEventListener("click", (e) => {
    const cartItemElement = e.target.closest(".cart-item");
    if (!cartItemElement) return;

    const productId = cartItemElement.getAttribute("data-id");

    if (e.target.classList.contains("remove-btn")) {
      removeFromCart(productId);
    } else if (e.target.classList.contains("quantity-btn")) {
      const action = e.target.textContent;
      updateQuantity(productId, action);
    }
  });

  // Função para adicionar um item ao carrinho
  function addToCart(id, name, price) {
    const existingItem = cart.find((item) => item.id === id);

    if (existingItem) {
      existingItem.quantity++;
    } else {
      cart.push({ id, name, price, quantity: 1 });
    }

    renderCart();
  }

  // Função para remover um item do carrinho
  function removeFromCart(id) {
    cart = cart.filter((item) => item.id !== id);
    renderCart();
  }

  // Função para atualizar a quantidade de um item
  function updateQuantity(id, action) {
    const item = cart.find((item) => item.id === id);

    if (item) {
      if (action === "+") {
        item.quantity++;
      } else if (action === "-" && item.quantity > 1) {
        item.quantity--;
      }
    }

    renderCart();
  }

  // Renderizar o carrinho na página
  function renderCart() {
    cartItemsContainer.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
      cartItemsContainer.innerHTML = "<p>Nenhum item no carrinho.</p>";
      cartTotalElement.textContent = `R$ 0,00`;
      return;
    }

    cart.forEach((item) => {
      const itemTotal = item.price * item.quantity;
      total += itemTotal;

      const cartItemHTML = `
                <div class="cart-item" data-id="${item.id}">
                    <div class="cart-item-info">
                        <h3>${item.name}</h3>
                        <span>R$ ${item.price.toFixed(2)} x ${
        item.quantity
      }</span>
                    </div>
                    <div class="cart-item-actions">
                        <button class="quantity-btn">-</button>
                        <span>${item.quantity}</span>
                        <button class="quantity-btn">+</button>
                        <button class="remove-btn">Remover</button>
                    </div>
                </div>
            `;
      cartItemsContainer.innerHTML += cartItemHTML;
    });

    cartTotalElement.textContent = `R$ ${total.toFixed(2)}`;
  }
});
