<?php $page = 'catalog_items'; ?>
<?php //require APPROOT . '/views/inc/header.php'; ?>
<link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/fontawesome/css/all.min.css">
<link rel="stylesheet" type="text/css" href="<?php echo URLROOT; ?>/template/vendor/bootstrap/css/bootstrap.css">
<?php echo card_div(); ?>

<style>
        .cart-btn {
            display: flex;
            align-items: center;
        }
        .cart-btn span {
            margin: 0 8px;
        }
        .cart-container {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        .cart-count {
            background-color: red;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            margin-left: 5px;
        }
        .back-arrow {
            cursor: pointer;
        }
        .category-view, #cart-view, #item-view {
            display: none;
        }
    </style>

		<div id="cart-icon-view">
	        <div class="d-flex justify-content-between align-items-center mb-3">
	            <h5>Catalog</h5>
	            <div class="cart-container" onclick="viewCart()">
	                <i class="fas fa-shopping-cart fa-lg"></i>
	                <span id="cart-count" class="cart-count d-none">0</span>
	            </div>
	        </div>
        </div>
        
    <div class="container mt-4" id="main-view">
        
<?php if (!empty($data['citems'])) { ?>
<?php foreach (collections() as $collection) { ?>
<div class="mb-4">
        <h5><?php echo $collection->collection_name; ?> <a href="#" class="text-success float-end" onclick="seeAll(event, '<?php echo $collection->collection_name; ?>', '<?php echo $collection->collection_id; ?>')"><?php echo label('see_all'); ?></a></h5>
<?php foreach (array_slice(collection_items($collection->collection_id), 0, 2) as $item) { ?>
        <div class="list-group" id="<?php echo $collection->collection_slug; ?>-list">
            <div class="list-group-item d-flex justify-content-between align-items-center custom-item-container">
            <div class="product-item" onclick="viewItem('<?php echo $item->citem_id; ?>')">
                <div class="d-flex align-items-center">
                    <img src="<?php echo URLROOT . DIRECTORY_SEPARATOR . 'app' . MEDIA_FOLDER . $item->citem_image; ?>" alt="<?php echo $item->citem_name; ?>" width="50">
                    <div class="p-2">
	                    <span class="item-name"><?php echo $item->citem_name; ?></span>
	                    <div><?php echo currency_format($item->citem_cost); ?></div>
	                </div>
                </div>
            </div>
                <div class="cart-btn">
                    <button class="btn border-0 bg-transparent btn-lg d-none btn-decrease" onclick="decreaseCount(this, '<?php echo $item->citem_id; ?>', '<?php echo $item->citem_name; ?>')"><i class="fa-solid fa-minus"></i></button>
                    <span class="count d-none">0</span>
                    <button class="btn border-0 bg-transparent btn-lg" onclick="increaseCount(this, '<?php echo $item->citem_id; ?>', '<?php echo $item->citem_name; ?>', <?php echo $item->citem_cost; ?>, '<?php echo $item->citem_image; ?>')"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>
        </div>
<?php } ?>
</div>
<?php } ?>
<?php } ?>
    </div>
    
    <div class="container mt-4 category-view" id="category-view">
        <div class="d-flex align-items-center mb-3">
            <i class="fas fa-arrow-left back-arrow me-2 pb-2" onclick="goBack()"></i>
            <h5 id="category-title"></h5>
        </div>
        <div class="list-group" id="category-list"></div>
    </div>
    
    <div id="item-view">
    <div class="d-flex align-items-center mb-3 custom-item-container">
            <i class="fas fa-arrow-left back-arrow me-2 pb-2" onclick="goBack()"></i>
            <h5 id="item-name" class="item-name"></h5>
        </div>
    <div class="card">
    <div class="card-body">
        <img id="item-image" class="product-image" alt="Product Image">
        <div class="product-details p-3">
            <div id="item-price" class="product-price"></div>
            <div id="item-description" class="product-description"></div>
        </div>
        <div id="cart-buttons"></div>
    </div>
    </div>
    </div>

    <div class="container mt-4 category-view" id="cart-view">
        <div class="d-flex align-items-center mb-3">
            <i class="fas fa-arrow-left back-arrow me-2 pb-2" onclick="goBackFromCart()"></i>
            <h5><?php echo label('shopping_cart'); ?></h5>
        </div>
        <div class="list-group" id="cart-list"></div>
        <div class="mt-3">
            <h5><?php echo label('total'); ?>: <span id="cart-total">0.00</span></h5>
		        <button class="btn btn-primary w-100 mt-2" onclick="openCheckout()">Proceed to Checkout</button>
        </div>
    </div>
        
    <!--Start checkout view -->
    <div class="container mt-4 category-view" id="checkout-view" style="display: none;">
	    <div class="d-flex align-items-center mb-3">
	        <i class="fas fa-arrow-left back-arrow me-2 pb-2" onclick="goBackFromCheckout()"></i>
	        <h5><?php echo label('checkout'); ?></h5>
	    </div>

	    <div class="list-group" id="checkout-list"></div>

	    <div class="mt-3">
	        <h5>Total: <span id="checkout-total">0.00</span></h5>
	    </div>

	    <form id="checkout-form">
			<div class="row">
				<div class="col mb-3">
					<div class="card">
						<div class="card-header"><?php echo label('customer_details'); ?></div>
						<div class="card-body">
							<div class="mb-3">
								<label for="firstname"><?php echo label('firstname'); ?></label>
								<input type="text" class="form-control" id="firstname" name="firstname" required>
							</div>
							<div class="mb-3">
								<label for="lastname"><?php echo label('lastname'); ?></label>
								<input type="text" class="form-control" id="lastname" name="lastname" required>
							</div>
							<div class="mb-3">
								<label for="email"><?php echo label('email'); ?></label>
								<input type="text" class="form-control" id="o_email" name="email" required>
							</div>
							<div class="mb-3">
								<label for="phone"><?php echo label('phone'); ?></label>
								<input type="text" class="form-control" id="phone" name="phone" required>
							</div>
							<div class="mb-3">
								<label for="address"><?php echo label('address'); ?></label>
								<textarea class="form-control" id="address" name="address" required></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="col mb-3">
					<div class="card">
						<div class="card-header"><?php echo label('payment'); ?></div>
						<div class="card-body">
			                <form name="payment_method" id="payment_method"
			                      action="<?php echo URLROOT; ?>/catalogs/choosen"
			                      method="post"
			                      autocomplete="off"
			                      enctype="multipart/form-data">
			                    <div class="card-body">
			                        <?php foreach (cpayment_options() as $payment_option) { ?>
									    <div class="form-check form-check-inline mb-3">
									        <input class="form-check-input package_gateway"
									               id="<?php echo $payment_option->cpayment_option; ?>"
									               name="payment_option"
									               value="<?php echo $payment_option->cpayment_option; ?>" 
									               type="radio" onclick="loadPackageGatewayButton()" required>
									        <label for="<?php echo $payment_option->cpayment_option; ?>"><?php echo $payment_option->cpayment_option_name; ?></label>
									    </div>
									<?php } ?>

			                        <input type="hidden" class="form-control" id="package_id" name="package_id"
			                               value="<?php //echo $data['package_id']; ?>">
			                    </div>
			                    
			                    <span class="payment_details"></span>
			                    <span id="payment-url" class="w-100"></span>
			                    <span id="payment-url-status"></span>
			                </form>
						</div>
					</div>
				</div>
			</div>
	    </form>
	    </div>
	<!--End checkout view -->
	
	<!--Start return view -->
    <div class="container mt-4 return-view" id="return-view">
			<input type="hidden" class="form-control" id="temp_order_no" name="temp_order_no">
			<input type="hidden" class="form-control" id="order_no" name="order_no">
			<button type="submit" class="btn btn-danger w-100 mt-2" id="return_to_chat"><?php echo label('return_to_chat'); ?></button>
	    </div>
	<!--End return view -->

<?php //require APPROOT . '/views/inc/footer.php'; ?>
    
    <script>
    /*function runMyJQueryCode() {
    	alert(1)
    $(document).ready(function () {
        var delay = 20;
        $('.package_gateway').click(function (e) {
            e.preventDefault();
            alert(2)

            var payment_option = $('input[name="payment_option"]:checked').val();
            var corder_cost = document.getElementById('cart-total').textContent;

                $.ajax
                ({
                    beforeSend: function () {
                        $('.payment_details').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <span class="fs-5 ps-2"><?php echo label('processing'); ?>...</span>');

                    },
                    success: function (data) {
                        setTimeout(function () {
                            $('.payment_details').load('<?php echo URLROOT . "/catalogs/choosen"; ?>', {
                                subscription_uid: "<?php echo uid(); ?>",
                                payment_option: payment_option,
                                corder_cost: corder_cost
                            });
                        }, delay);
                        $('#' + payment_option).prop("checked", true);
                    }
                });
        });
    });
//End of function runMyJQueryCode() {
}*/

</script>

<script>
/*if (typeof jQuery === 'undefined') {
    var script = document.createElement('script');
    script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
    script.onload = function() {
        console.log('jQuery loaded!');
        runMyJQueryCode();
    };
    document.head.appendChild(script);
} else {
    // jQuery already loaded, just use it
    runMyJQueryCode();
}*/


</script>
<?php
$flutterwave_public_key = json_decode(cpayment_settings('flutterwave', $data['user']->user_id)->cpayment_settings_data)->flutterwave_public_key;
$user_id = $data['user']->user_id;
?>
    <script>
        let cart = [];
        let phpPath = "<?php echo URLROOT; ?>/app/uploads/media/";
		let mediaPath = phpPath.replace(/\\/g, '/');
		
		window.onload = function () {
		    let savedCart = localStorage.getItem('cart');
		    if (savedCart) {
		        cart = JSON.parse(savedCart); // Restore the cart
		        updateCart(); // Update UI
		    }
		};
        
        /*function updateCart() {
            const cartBadge = document.getElementById('cart-count');
            cartBadge.textContent = cart.length;
            cartBadge.classList.toggle('d-none', cart.length === 0);
        }*/
        
        function updateCart() {
		    localStorage.setItem('cart', JSON.stringify(cart)); // Save to LocalStorage

		    const cartBadge = document.getElementById('cart-count');
		    cartBadge.textContent = cart.length;
		    cartBadge.classList.toggle('d-none', cart.length === 0);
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
		    
		    let user_uid = document.getElementById('user_uid').value;
		    let firstname = document.getElementById('firstname').value;
		    let lastname = document.getElementById('lastname').value;
		    let phone = document.getElementById('phone').value;
		    let email = document.getElementById('o_email').value;
		    let address = document.getElementById('address').value;
		    
		    let credit_card = document.getElementById('credit_card') ? document.getElementById('credit_card').value : null;
		    let cvv = document.getElementById('cvv') ? document.getElementById('cvv').value : null;
		    let expiration_month = document.getElementById('expiration_month') ? document.getElementById('expiration_month').value : null;
		    let expiration_year = document.getElementById('expiration_year') ? document.getElementById('expiration_year').value : null;
		    
		    // Get all radio buttons with the same name
			const radios = document.getElementsByName('payment_option');
			// Iterate through the radio buttons and check which one is selected
			let cpayment_option;
			for (let i = 0; i < radios.length; i++) {
			  if (radios[i].checked) {
			    cpayment_option = radios[i].value;
			    break;
			  }
			}
		    
		    if (cart.length === 0) {
		        alert("Your cart is empty!");
		        return;
		    }

		    let orderData = {
		    	user_id: "<?php echo $user_id; ?>",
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
		        
		        items: cart
		    };

		    fetch('<?php echo URLROOT; ?>/catalogs/place_order', {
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
		            
                	successfulPaymentNotification();
                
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
    return fetch('<?php echo URLROOT; ?>/catalogs/check_payment_status', {
        method: 'POST', 
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ transaction_reference: paymentReference }) // Send payment reference in the body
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
            	successfulPaymentNotification()
            }
        });
}

function successfulPaymentNotification(){
	// Toggle visibility of the payment button
	toggleVisibility('payment-button');
	
    // Toggle visibility of the payment link
    toggleVisibility('payment-link');
    
    // Get the element to display the payment status message
    var span = document.getElementById('payment-url-status');
    
    // Update the innerHTML to show a success message
    span.innerHTML = '<div class="alert alert-success fw-bold">Payment completed successfully</span>';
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

function loadPackageGatewayButton () {
    var delay = 20;
    
    // Select all elements with the class "package_gateway"
    var packageGateways = document.querySelectorAll('.package_gateway');
    
    packageGateways.forEach(function(packageGateway) {
        packageGateway.addEventListener('click', function (e) {
            e.preventDefault();            
            // Get the selected payment option
            var paymentOption = document.querySelector('input[name="payment_option"]:checked')?.value;
            var corderCost = document.getElementById('cart-total').textContent;
            
            // Create and configure the XMLHttpRequest (AJAX)
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '<?php echo URLROOT . "/catalogs/choosen"; ?>', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            // Show loading spinner before sending the request
            var paymentDetails = document.querySelector('.payment_details');
            paymentDetails.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> <span class="fs-5 ps-2"><?php echo label("processing"); ?>...</span>';
            
            // Set up the request's behavior on success
            xhr.onload = function () {
                if (xhr.status === 200) {
                    // Wait for the specified delay before updating the payment details
                    setTimeout(function () {
                        var formData = new FormData();
                        formData.append('subscription_uid', '<?php echo uid(); ?>');
                        formData.append('payment_option', paymentOption);
                        formData.append('corder_cost', corderCost);
                        
                        var newRequest = new XMLHttpRequest();
                        newRequest.open('POST', '<?php echo URLROOT . "/catalogs/choosen"; ?>', true);
                        newRequest.onload = function () {
                            paymentDetails.innerHTML = newRequest.responseText;
                        };
                        newRequest.send(formData);
                    }, delay);
                    
                    // Check the payment option after the AJAX request
                    if (paymentOption) {
                        var paymentOptionElement = document.getElementById(paymentOption);
                        if (paymentOptionElement) {
                            paymentOptionElement.checked = true;
                        }
                    }
                }
            };
            
            // Send the request
            xhr.send();
        });
    });
}

// Function to toggle visibility of an element by ID
/*function toggleVisibility(elementId) {
    var element = document.getElementById(elementId);
    if (element) {
        element.style.display = (element.style.display === 'none' || element.style.display === '') ? 'block' : 'none';
    }
}*/

    </script>

<script src="https://js.stripe.com/v3/"></script>

<script src="https://checkout.flutterwave.com/v3.js"></script>

<script>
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
</script>

