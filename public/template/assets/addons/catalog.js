
    let cart = [];
    let phpPath = "<?php echo URLROOT; ?>/app/uploads/media/";
    let mediaPath = phpPath.replace(/\\/g, '/');
    
    window.onload = function () {
	        if (cartItems.length > 0) {
	            localStorage.setItem('cart', JSON.stringify(cartItems)); // Save the generated cart to localStorage
	            cart = cartItems; // Use the generated cart
	            updateCart(); // Update UI to show the cart
	        }
	};

  
    function updateCart() {
        localStorage.setItem('cart', JSON.stringify(cart)); // Save to LocalStorage

        /*const cartBadge = document.getElementById('cart-count');
        cartBadge.textContent = cart.length;
        cartBadge.classList.toggle('d-none', cart.length === 0);*/
    }

    function increaseCount(button, id, name, price, imgSrc) {
        let itemIndex = cart.findIndex(i => i.name === name);
        
        if (itemIndex !== -1) {
            cart[itemIndex].quantity++;
        } else {
            cart.push({ id, name, price, imgSrc, quantity: 1 });
        }
        //addToCart(name, price, imgSrc);
        updateCart();
        refreshCartUI(); // ���� Update cart UI
        updateAllItemCounts(name, cart[itemIndex]?.quantity || 1);
    }

    function decreaseCount(button, id, name) {
        let itemIndex = cart.findIndex(i => i.name === name);

        if (itemIndex !== -1) {
            let newQuantity = cart[itemIndex].quantity - 1;

            if (newQuantity > 0) {
                cart[itemIndex].quantity = newQuantity;
            } else {
                cart.splice(itemIndex, 1); // Remove item completely
            }

            updateCart(); // Refresh cart UI
            refreshCartUI(); // ���� Update cart UI
            updateAllItemCounts(name, newQuantity); // Ensure count updates everywhere
        }
    }

    function updateAllItemCounts(name, quantity) {
        // Update all elements where the item appears
        document.querySelectorAll('.custom-item-container').forEach(item => {
            let itemNameElement = item.querySelector('.item-name');
            if (itemNameElement && itemNameElement.textContent.trim() === name) {
                let countElement = item.querySelector('.count');
                let decreaseBtn = item.querySelector('.btn-decrease');

                if (countElement) {
                    countElement.textContent = quantity;
                    countElement.classList.toggle('d-none', quantity === 0);
                }
                if (decreaseBtn) {
                    decreaseBtn.classList.toggle('d-none', quantity === 0);
                }
            }
        });
        
        // Update item details view
        if (document.getElementById('item-name')?.textContent.trim() === name) {
            let countElement = document.getElementById('count-span');
            let decreaseBtn = document.getElementById('decrease-btn');

            if (countElement) {
                countElement.textContent = quantity;
                countElement.classList.toggle('d-none', quantity === 0);
            }
            if (decreaseBtn) {
                decreaseBtn.classList.toggle('d-none', quantity === 0);
            }
        }
    }
    
    function refreshCartUI() {
        const cartList = document.getElementById('cart-list');
        cartList.innerHTML = ''; // Clear old list
        let total = 0;

        if (cart.length === 0) {
            cartList.innerHTML = `<p class="text-center">Your cart is empty.</p>`;
        }

        cart.forEach(item => {
            total += item.price * item.quantity;
            let mediaLink = `${mediaPath}${item.imgSrc}`;
            cartList.innerHTML += `
                <div class="list-group-item d-flex justify-content-between align-items-center custom-item-container">
                    <div class="d-flex align-items-center">
                        <img src="${mediaLink}" alt="${item.name}" width="50">
                        <div class="p-2">
                            <span>${item.name}</span>
                            <div>${item.price.toFixed(2)}</div>
                        </div>
                    </div>
                    <div class="cart-btn">
                        <button class="btn border-0 bg-transparent btn-lg btn-decrease" onclick="decreaseCount(this, '${item.id}', '${item.name}')"><i class="fa-solid fa-minus"></i></button>
                        <span class="count">${item.quantity}</span>
                        <button class="btn border-0 bg-transparent btn-lg" onclick="increaseCount(this, '${item.id}', '${item.name}', ${item.price}, '${item.imgSrc}')"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
            `;
        });

        document.getElementById('cart-total').textContent = `${total.toFixed(2)}`;
        document.getElementById('checkout-total').textContent = `${total.toFixed(2)}`;
    }
    
    function updateButtonUI(name) {
        let itemIndex = cart.findIndex(i => i.name === name);
        let countSpan = document.getElementById('count-span');
        let minusButton = document.getElementById('decrease-btn');

        if (itemIndex !== -1) {
            countSpan.textContent = cart[itemIndex].quantity;
            countSpan.classList.remove('d-none');
            minusButton.classList.remove('d-none');
        } else {
            countSpan.classList.add('d-none');
            minusButton.classList.add('d-none');
        }
    }

    function viewCart() {
        document.getElementById('main-view').style.display = 'none';
        document.getElementById('category-view').style.display = 'none';
        document.getElementById('item-view').style.display = 'none';
        document.getElementById('cart-icon-view').style.display = 'none';
        document.getElementById('cart-view').style.display = 'block';

        const cartList = document.getElementById('cart-list');
        cartList.innerHTML = '';
        let total = 0;

        cart.forEach(item => {
            let mediaLink = `${mediaPath}${item.imgSrc}`;
            total += item.price * item.quantity;
            cartList.innerHTML += `
                <div class="list-group-item d-flex justify-content-between align-items-center custom-item-container">
                    <div class="d-flex align-items-center">
                        <img src="${mediaLink}" alt="${item.name}" width="50">
                        <div class="p-2">
                            <span>${item.name}</span>
                            <div>${item.price.toFixed(2)}</div>
                        </div>
                    </div>
                    <div class="cart-btn">
                        <button class="btn border-0 bg-transparent btn-lg btn-decrease" onclick="decreaseCount(this, '${item.id}', '${item.name}')"><i class="fa-solid fa-minus"></i></button>
                        <span class="count">${item.quantity}</span>
                        <button class="btn border-0 bg-transparent btn-lg" onclick="increaseCount(this, '${item.id}', '${item.name}', ${item.price}, '${item.imgSrc}')"><i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
            `;
        });

        document.getElementById('cart-total').textContent = `${total.toFixed(2)}`;
        document.getElementById('checkout-total').textContent = `${total.toFixed(2)}`;
    }
    
    function openCheckout() {
        document.getElementById('cart-view').style.display = 'none';
        document.getElementById('checkout-view').style.display = 'block';

        let checkoutList = document.getElementById('checkout-list');
        let total = 0;

        checkoutList.innerHTML = '';

        cart.forEach(item => {
            let subtotal = item.quantity * item.price;
            total += subtotal;

            checkoutList.innerHTML += `
                <div class="list-group-item d-flex justify-content-between">
                    <span>${item.name} (x${item.quantity})</span>
                    <strong>${subtotal.toFixed(2)}</strong>
                </div>`;
        });

        document.getElementById('cart-total').textContent = `${total.toFixed(2)}`;
        document.getElementById('checkout-total').textContent = `${total.toFixed(2)}`;
    }


    function seeAll(event, category, category_id) {
        event.preventDefault();

        document.getElementById('main-view').style.display = 'none';
        document.getElementById('cart-icon-view').style.display = 'block';
        document.getElementById('category-view').style.display = 'block';
        document.getElementById('item-view').style.display = 'none';

        document.getElementById('category-title').textContent = category;
        const categoryList = document.getElementById('category-list');
        categoryList.innerHTML = ''; // Clear list before fetching items

        let currentCart = cart;
        
        console.log("Loaded Cart Data:", currentCart);

        // ���� Fetch items from the database
        fetch('<?php echo URLROOT; ?>/catalogs/collection_items/' + encodeURIComponent(category_id))
            .then(response => response.json())
            .then(data => {
                categoryList.innerHTML = ''; // Ensure fresh list

                data.forEach(item => {
                    let mediaLink = `${mediaPath}${item.citem_image}`;

                    // ���� Get the cart item if it exists
                    let cartItem = currentCart.find(cartItem => cartItem.name === item.citem_name);
                    let quantity = cartItem ? cartItem.quantity : 0;
                    let decreaseButtonClass = quantity > 0 ? '' : 'd-none';
                    let countClass = quantity > 0 ? '' : 'd-none';

                    // Append items dynamically
                    categoryList.innerHTML += `
                        <div class="list-group-item d-flex justify-content-between align-items-center custom-item-container">
                            <div class="d-flex align-items-center">
                                <img src="${mediaLink}" alt="${item.citem_name}" width="50">
                                <div class="p-2">
                                    <span class="item-name">${item.citem_name}</span>
                                    <div>${item.citem_cost}</div>
                                </div>
                            </div>
                            <div class="cart-btn">
                                <button class="btn border-0 bg-transparent btn-lg ${decreaseButtonClass} btn-decrease" 
                                    onclick="decreaseCount(this, '${item.citem_id}', '${item.citem_name}')">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <span class="count ${countClass}">${quantity}</span>
                                <button class="btn border-0 bg-transparent btn-lg" 
                                    onclick="increaseCount(this, '${item.citem_id}', '${item.citem_name}', ${item.citem_cost}, '${item.citem_image}')">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>`;
                });

                // Infinite scrolling for more items
                let offset = data.length;
                window.onscroll = function () {
                    if (window.innerHeight + window.scrollY >= document.body.offsetHeight) {
                        loadMoreItems(category, category_id, offset);
                        offset += 10; // Load in batches of 10
                    }
                };
            })
            .catch(error => console.error('Error fetching data:', error));
    }

            
    function viewItem(itemId) {
        fetch('<?php echo URLROOT; ?>/catalogs/item_in_json/' + encodeURIComponent(itemId))
        .then(response => response.json())
        .then(item => {
            document.getElementById('main-view').style.display = 'none';
            document.getElementById('category-view').style.display = 'none';
            document.getElementById('item-view').style.display = 'block';

            document.getElementById('item-image').src = item.citem_image_link;
            document.getElementById('item-name').textContent = item.citem_name;
            document.getElementById('item-price').textContent = `${item.citem_cost}`;
            document.getElementById('item-description').innerHTML = `${item.citem_description}`;

            //document.getElementById('whatsapp-link').href = `https://wa.me/?text=I'm%20interested%20in%20${item.citem_name}`;
            
            // Populate Add to Cart Buttons
            document.getElementById('cart-buttons').innerHTML = `
                <button class="btn border-0 bg-transparent btn-lg d-none" id="decrease-btn" onclick="decreaseCount(this, '${item.citem_id}', '${item.citem_name}')"><i class="fa-solid fa-minus"></i></button>
                <span class="count d-none" id="count-span">0</span>
                <button class="btn border-0 bg-transparent btn-lg" onclick="increaseCount(this, '${item.citem_id}', '${item.citem_name}', ${item.citem_cost}, '${item.citem_image}')">
                    <i class="fa-solid fa-plus"></i>
                </button>
            `;

            updateButtonUI(item.citem_name); // Call this to update UI if item is in cart
        })
        .catch(error => console.error('Error fetching item:', error));
    }
            
    function loadMoreItems(category, category_id, offset) {
        fetch('<?php echo URLROOT; ?>/catalogs/collection_items/' + encodeURIComponent(category_id) + '&offset=' + offset)
            .then(response => response.json())
            .then(data => {
                const categoryList = document.getElementById('category-list');

                data.forEach(item => {
                    // Check if the item is in the cart
                    let cartItem = cart.find(cartItem => cartItem.name === item.citem_name);
                    let quantity = cartItem ? cartItem.quantity : 0;
                    let decreaseButtonClass = quantity > 0 ? '' : 'd-none';
                    let countClass = quantity > 0 ? '' : 'd-none';

                    categoryList.innerHTML += `
                        <div class="list-group-item d-flex justify-content-between align-items-center custom-item-container">
                            <div class="d-flex align-items-center">
                                <img src="${item.image}" alt="${item.citem_name}" width="50" class="me-3">
                                <div>
                                    <strong class="item-name">${item.citem_name}</strong>
                                    <div>${item.citem_cost}</div>
                                </div>
                            </div>
                            <div class="cart-btn">
                                <button class="btn border-0 bg-transparent btn-lg ${decreaseButtonClass} btn-decrease" 
                                    onclick="decreaseCount(this, '${item.citem_id}', '${item.citem_name}')">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <span class="count ${countClass}">${quantity}</span>
                                <button class="btn btn-outline-primary btn-sm" 
                                    onclick="increaseCount(this, '${item.citem_id}', '${item.citem_name}', ${item.citem_cost}, '${item.image}')">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>`;
                });
            })
            .catch(error => console.error('Error loading more items:', error));
    }

    function goBack() {
        document.getElementById('main-view').style.display = 'block';
        document.getElementById('category-view').style.display = 'none';
        document.getElementById('item-view').style.display = 'none';
        window.onscroll = null; // Disable infinite scrolling when returning
    }

    function goBackFromCart() {
        document.getElementById('main-view').style.display = 'block';
        document.getElementById('cart-view').style.display = 'none';
        document.getElementById('cart-icon-view').style.display = 'block';
        window.onscroll = null; // Disable infinite scrolling when returning
    }

    function goBackFromCheckout() {
        document.getElementById('main-view').style.display = 'none';
        document.getElementById('cart-view').style.display = 'block';
        document.getElementById('checkout-view').style.display = 'none';
        document.getElementById('cart-icon-view').style.display = 'block';
        window.onscroll = null; // Disable infinite scrolling when returning
    }
    
    function toggleVisibility(elementClass) {
      var elements = document.querySelectorAll('.'+elementClass);
      
      elements.forEach(function(element) {
        if (element.style.display === "none") {
          element.style.display = "block"; // Show the element
        } else {
          element.style.display = "none"; // Hide the element
        }
      });
    }

    document.getElementById('checkout-form').addEventListener('submit', function(event) {
        event.preventDefault();
        
        let user_uid = document.getElementById('user_uid') ? document.getElementById('user_uid').value : null;
        let firstname = document.getElementById('firstname') ? document.getElementById('firstname').value : document.getElementById('firstname').textContent;
        let lastname = document.getElementById('lastname') ? document.getElementById('lastname').value : document.getElementById('lastname').textContent;
        let phone = document.getElementById('phone') ? document.getElementById('phone').value : document.getElementById('phone').textContent;
        let email = document.getElementById('o_email') ? document.getElementById('o_email').value : document.getElementById('o_email').textContent;
        let address = document.getElementById('address') ? document.getElementById('address').value : document.getElementById('address').textContent;
        
        let credit_card = document.getElementById('credit_card') ? document.getElementById('credit_card').value : null;
        let cvv = document.getElementById('cvv') ? document.getElementById('cvv').value : null;
        let expiration_month = document.getElementById('expiration_month') ? document.getElementById('expiration_month').value : null;
        let expiration_year = document.getElementById('expiration_year') ? document.getElementById('expiration_year').value : null;
        
        var activePaymentOption = document.querySelector('.payment-option.active');
		// Get the id of the active payment option
		var cpayment_option = activePaymentOption ? activePaymentOption.id : null;
		        
        if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        let orderData = {
            user_id: user_id,
            firstname: firstname,
            lastname: lastname,
            phone: phone,
            email: email,
            address: address,
            cpayment_option: cpayment_option,
            
            credit_card: credit_card,
            cvv: cvv,
            expiration_month: expiration_month,
            expiration_year: expiration_year,
            cpayment_link_uid: cpayment_link_uid,
            
            items: cart
        };
        
        var place_order = "../../catalogs/place_order";

        fetch(place_order, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(orderData)
        })
        .then(response => response.json())
        .then(data => {
            //if (data.success && data.transaction_id) {
            if (data.success && data.transaction_id) {
                //alert("Order placed successfully!");
                localStorage.removeItem("cart");
                document.getElementById('order_no').value = data.transaction_id;
                //window.location.href = '<?php echo URLROOT; ?>/catalogs/order_success';
                
                successfulPaymentNotification(data);
            
            } else if (!data.success && data.payment_url) {
                document.getElementById('temp_order_no').value = data.transaction_reference;
                toggleVisibility('payment-button');
                
                var span = document.getElementById('payment-url');
                span.innerHTML = '<a href="'+data.payment_url+'" class="fw-bold payment-link" target="_blank">Click here to complete payment</a>';
                
                checkAndRetry();
                
                //window.location.href = data.payment_url;
                //window.open(data.payment_url, '_blank');
            } else {
                var span = document.getElementById('payment-url');
                span.innerHTML = '<p class="fw-bold payment-link text-danger">'+data.message+'</a>';
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Function to check the payment status using fetch
function checkPaymentStatus(paymentReference) {
return fetch(URLROOT+'/catalogs/check_payment_status', {
    method: 'POST', 
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({ transaction_reference: paymentReference, ccart_id: ccart_id }) // Send payment reference in the body
})
.then(response => response.json()) 
.then(data => {
    if (data.status) {
        document.getElementById('order_no').value = data.transaction_id;
        document.getElementById('temp_order_no').value = "";
        return true;
    } else {
        return false;
    }
     //return data.status === 'success';
})
.catch(error => {
    console.error('Error checking payment status:', error);
    return false; // In case of error, assume the payment check failed
});
}

// Function to handle payment status and toggle visibility
function handlePaymentStatus(data) {
checkPaymentStatus(data.transaction_reference)
    .then(isPaymentSuccessful => {
        if (isPaymentSuccessful) {
            successfulPaymentNotification(data)
        }
    });
}

function successfulPaymentNotification(data){
var transaction_reference = data.transaction_reference;

// Toggle visibility of the payment button
toggleVisibility('payment-button');

// Toggle visibility of the payment link
toggleVisibility('payment-link');

// Get the element to display the payment status message
var span = document.getElementById('payment-url-status');

// Update the innerHTML to show a success message
span.innerHTML = '<div class="alert alert-success fw-bold">Payment completed successfully. Further instructions sent to your account.</span>';
}

// Function to check the temp_order_no and retry if empty
function checkAndRetry() {
var temp_order_no = document.getElementById('temp_order_no').value;

// If temp_order_no is not empty, proceed with the payment status check
if (temp_order_no.trim() !== '') {
    var data = { transaction_reference: temp_order_no };
    handlePaymentStatus(data);
// Continuously check the payment status and retry if payment is not successful
    checkPaymentStatus(temp_order_no).then(isPaymentSuccessful => {
        if (isPaymentSuccessful) {
            console.log('Payment successful!');
            // Stop retrying once the payment is successful
        } else {
            console.log('Payment not successful, retrying...');
            setTimeout(checkAndRetry, 2000);  // Retry after 2 seconds
        }
    });
} else {
    // Retry after 2 seconds if temp_order_no is empty
    console.log('Waiting for valid temp_order_no...');
    setTimeout(checkAndRetry, 2000);  // Retry after 2 seconds
}
}
/*
function loadPackageGatewayButton(element, paymentOption) {
    var delay = 1;

    // Deselect all payment options and activate the clicked one
    const options = document.querySelectorAll('.payment-option');
    options.forEach(opt => opt.classList.remove('active'));
    element.classList.add('active');

    // Ensure only one event listener is attached to the payment option element
    if (element.hasListener) {
        return;  // If already attached, don't add again
    }

    element.hasListener = true; // Mark that the event listener has been added

    // Prepare the payment form to prevent double submission
    var paymentDetails = document.querySelector('.payment_details');
    var formData = new FormData();
    formData.append('subscription_uid', '<?php echo uid(); ?>');
    formData.append('payment_option', paymentOption);
    formData.append('corder_cost', "<?php echo $data['ccart']['cart_total']; ?>");
    formData.append('package_id', document.getElementById('package_id').value);


        // Show loading spinner before sending the request
        paymentDetails.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <span class="fs-5 ps-2"><?php echo label("processing"); ?>...</span>';

        var choosen = "../../catalogs/choosen";
        
        // Send the first AJAX request
        var xhr = new XMLHttpRequest();
        xhr.open('POST', choosen, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        xhr.onload = function () {
            if (xhr.status === 200) {
                setTimeout(function () {
                    var newRequest = new XMLHttpRequest();
                    newRequest.open('POST', choosen, true);
                    newRequest.onload = function () {
                        paymentDetails.innerHTML = newRequest.responseText;
                    };
                    newRequest.send(formData);
                }, delay);

                // Optionally handle the payment option check state
                var paymentOptionElement = document.getElementById(paymentOption);
                if (paymentOptionElement) {
                    paymentOptionElement.checked = true;
                }
            }
        };

        // Send the request
        xhr.send();
        
}
*/

function loadPackageGatewayButton(element, paymentOption) {
    var delay = 1;

    // Deselect all payment options and activate the clicked one
    const options = document.querySelectorAll('.payment-option');
    options.forEach(opt => opt.classList.remove('active'));
    element.classList.add('active');

    // Ensure only one event listener is attached to the payment option element
    if (element.hasListener) {
        return;  // If already attached, don't add again
    }

    element.hasListener = true; // Mark that the event listener has been added

    // Prepare the payment form to prevent double submission
    var paymentDetails = document.querySelector('.payment_details');
    var formData = new FormData();
    formData.append('subscription_uid', '<?php echo uid(); ?>');
    formData.append('payment_option', paymentOption);
    formData.append('corder_cost', "<?php echo $data['ccart']['cart_total']; ?>");
    formData.append('package_id', document.getElementById('package_id').value);

    // Show loading spinner before sending the request
    paymentDetails.innerHTML = `
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> 
        <span class="fs-5 ps-2"><?php echo label("processing"); ?>...</span>
    `;

    var choosen = "../../catalogs/choosen";
    
    // Send the first AJAX request
    var xhr = new XMLHttpRequest();
    xhr.open('POST', choosen, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        if (xhr.status === 200) {
            setTimeout(function () {
                var newRequest = new XMLHttpRequest();
                newRequest.open('POST', choosen, true);
                newRequest.onload = function () {
                    if (newRequest.status === 200) {
                        paymentDetails.innerHTML = newRequest.responseText;
                        executeScripts(paymentDetails);
                        checkAndRetry();
                    }
                };
                newRequest.send(formData);
            }, delay);

            // Optionally handle the payment option check state
            var paymentOptionElement = document.getElementById(paymentOption);
            if (paymentOptionElement) {
                paymentOptionElement.checked = true;
            }
        }
    };

    // Send the request
    xhr.send();
}

/**
 * Extracts and executes <script> tags within the provided element.
 * @param {HTMLElement} container - The container element with potential <script> tags.
 */
function executeScripts(container) {
    const scripts = container.querySelectorAll('script');

    scripts.forEach(script => {
        const newScript = document.createElement('script');

        if (script.src) {
            newScript.src = script.src;
            newScript.async = false; // Ensures execution order
        } else {
            newScript.textContent = script.textContent;
        }

        document.body.appendChild(newScript);
        document.body.removeChild(newScript); // Clean up after execution
    });
}


// Function to toggle visibility of an element by ID
/*function toggleVisibility(elementId) {
var element = document.getElementById(elementId);
if (element) {
    element.style.display = (element.style.display === 'none' || element.style.display === '') ? 'block' : 'none';
}
}*/



function makePayment() {
    
    let firstname = document.getElementById('firstname').value;
    let lastname = document.getElementById('lastname').value;
    let phone = document.getElementById('phone').value;
    let email = document.getElementById('o_email').value;
    let address = document.getElementById('address').value;
    let corder_cost = document.getElementById('checkout-total').textContent
    
    if (!firstname || !lastname || !phone || !email || !address) {
        alert('Please fill out all fields.');
        return;
    }
    
    FlutterwaveCheckout({
        public_key: "<?php echo $flutterwave_public_key; ?>",
        tx_ref: "<?php echo uid(); ?>",
        amount: corder_cost,
        currency: '<?php echo getOption("default_currency"); ?>',
        redirect_url: '<?php echo URLROOT . "/catalogs/cflutterwave_success/".$user_id; ?>',
        meta: {
            consumer_id: "",
            consumer_mac: "",
        },
        customer: {
            email: email,
            phone_number: phone,
            name: firstname+" "+lastname,
        },
        customizations: {
            title: "<?php echo company(1)->company_name; ?>",
            description: "Payment for <?php echo company(1)->company_name; ?> Order",
            logo: '<?php echo systemPath(getOption("default_system_logo")); ?>',
        },
    });
}
