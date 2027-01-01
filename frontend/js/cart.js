let cart = JSON.parse(localStorage.getItem("cart")) || [];


/* ADD TO CART FUNCTION */

function addToCart(name, price, image){

    let existingItem = cart.find(item => item.name === name);

    if(existingItem){

        existingItem.quantity += 1;

    } else {

        cart.push({
            name: name,
            price: price,
            image: image,
            quantity: 1
        });

    }

    localStorage.setItem("cart", JSON.stringify(cart));

    updateCartCount();

    alert("Product Added To Cart!");

}



/* UPDATE CART COUNT */

function updateCartCount(){

    const cartCount =
    document.getElementById("cart-count");

    if(cartCount){

        let totalItems = 0;

        cart.forEach(item => {
            totalItems += item.quantity;
        });

        cartCount.innerText = totalItems;
    }
}



/* DISPLAY CART ITEMS */

function displayCart(){

    const cartContainer =
    document.getElementById("cartContainer");

    const totalDiv =
    document.getElementById("total");

    if(!cartContainer) return;

    cartContainer.innerHTML = "";

    let total = 0;

    if(cart.length === 0){

        cartContainer.innerHTML = `
        <div class="empty-cart">
            Your Cart Is Empty
        </div>
        `;

        totalDiv.innerHTML = "Total: PKR 0";

        return;
    }

    cart.forEach((item,index)=>{

        let itemTotal =
        item.price * item.quantity;

        total += itemTotal;

        cartContainer.innerHTML += `

        <div class="cart-item">

            <img src="${item.image}">

            <div class="item-details">

                <h2>${item.name}</h2>

                <p>Price: PKR ${item.price}</p>

                <p>Quantity: ${item.quantity}</p>

                <p>
                    <strong>
                    Total: PKR ${itemTotal}
                    </strong>
                </p>

            </div>

            <button
            class="remove-btn"
            onclick="removeItem(${index})">

            Remove

            </button>

        </div>

        `;
    });

    totalDiv.innerHTML =
    `Grand Total: PKR ${total}`;
}



/* REMOVE ITEM */

function removeItem(index){

    cart.splice(index,1);

    localStorage.setItem(
        "cart",
        JSON.stringify(cart)
    );

    displayCart();

    updateCartCount();
}



/* RUN FUNCTIONS */

updateCartCount();

displayCart();