@include('eccom.layout.navbar')

<div class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Cart</h1>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <ul class="breadcrumb-nav">
                    <li><a href="{{ route('home') }}"><i class="lni lni-home"></i> Home</a></li>
                    <li><a href="{{ route('product-grids') }}">Shop</a></li>
                    <li>Cart</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="shopping-cart section">
    <div class="container">
        <div class="cart-list-head">

            <div class="cart-list-title">
                <div class="row">
                    <div class="col-lg-1 col-md-1 col-12">
                    </div>
                    <div class="col-lg-4 col-md-3 col-12">
                        <p>Product Name</p>
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <p>Quantity</p>
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <p>Subtotal</p>
                    </div>
                    <div class="col-lg-2 col-md-2 col-12">
                        <p>Price after sale</p>
                    </div>
                    <div class="col-lg-1 col-md-2 col-12">
                        <p>Remove</p>
                    </div>
                </div>
            </div>

            @foreach ($cart as $item)
                <div class="cart-single-list">
                    <div class="row align-items-center">
                        <div class="col-lg-1 col-md-1 col-12">
                            <a href="product-details.blade.php">
                                <img src="{{ $item->product->images->count() > 0 ? asset('storage/' . $item->product->images->first()->image_path) : asset('eccom/images/products/product-1.jpg') }}"
                                    alt="#">
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-3 col-12">
                            <h5 class="product-name"><a href="product-details.blade.php">
                                    {{ $item->product->name }}</a></h5>
                            <p class="product-des">
                                <span><em>Type:</em> {{ $item->product->category->name }}</span>
                            </p>
                        </div>
                        <div class="col-lg-2 col-md-2 col-12">
                            <div class="count-input">
                                <select class="form-control" value="{{ $item->count }}" disabled>
                                    <option>{{ $item->count }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-12">
                            <p>${{ number_format($item->product->price * $item->count, 2) }}</p>
                        </div>
                        <div class="col-lg-2 col-md-2 col-12">
                            <p>${{ number_format($item->product->sale * $item->count, 2) }}</p>
                        </div>
                        <div class="col-lg-1 col-md-2 col-12">
                            <a class="remove-item remove-cart-btn" href="javascript:void(0)"
                                data-id="{{ $item->id }}">
                                <i class="lni lni-close"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row">
            <div class="col-12">

                <div class="total-amount">
                    <div class="row">
                        <div class="col-lg-8 col-md-6 col-12">
                            <div class="left">
                                <div class="coupon">
                                    <form action="#" target="_blank">
                                        <input name="Coupon" placeholder="Enter Your Coupon">
                                        <div class="button">
                                            <button class="btn">Apply Coupon</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="right">
                                <ul>
                                    <li>Cart Subtotal<span>${{ number_format($total_amount, 2) }}</span></li>
                                    <li>Shipping<span>Free</span></li>
                                    <li class="last">You
                                        Pay<span>${{ number_format($total_amount, 2) }}</span></li>
                                </ul>
                                <div class="button">
                                    <a href="{{ route('checkout') }}" class="btn">Checkout</a>
                                    <a href="{{ route('product-grids') }}" class="btn btn-alt">Continue shopping</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@include('eccom.layout.footer');
<script>
    $(document).ready(function() {
        $(document).on('click', '.remove-cart-btn', function(e) {
            e.preventDefault();

            let btn = $(this);
            let itemId = btn.data('id');

            $.ajax({
                url: '/delete_cart_item/' + itemId,
                type: 'get',
                dataType: 'json',
                success: function(response) {
                    updateCartUi(response);

                    btn.closest('.cart-single-list').fadeOut(200, function() {
                        $(this).remove();
                    });
                    $('.right ul li:first-child span').text('$' + response.total_amount);
                    $('.right ul li.last span').text('$' + response.total_amount);
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });

        function updateCartUi(response) {
            console.log(response.message);
            $('#text_total_number').text(response.cart_count + ' Items');
            $('#badge_total_items').text(response.cart_count);
            $('#total-amount').text('$' + response.total_amount);

            let cartHtml = '';

            response.cart_items.forEach(function(item) {
                let imgPath = "";
                if (item.product.images && item.product.images.length > 0) {
                    imgPath = "{{ asset('storage') }}/" + item.product.images[0].image_path;
                } else {
                    imgPath = "{{ asset('eccom/images/products/product-1.jpg') }}";
                }

                cartHtml += `
                    <li>
                        <a href="javascript:void(0)" class="remove remove-cart-btn" data-id="${item.id}" title="Remove this item">
                            <i class="lni lni-close"></i>
                        </a>
                        <div class="cart-img-head">
                            <a class="cart-img" href="/product-details/${item.product.id}">
                                <img src="${imgPath}" alt="#">
                            </a>
                        </div>
                        <div class="content">
                            <h4><a href="/product-details/${item.product.id}">${item.product.name}</a></h4>
                            <p class="quantity">${item.count}x - <span class="amount">$${item.product.sale}</span></p>
                        </div>
                    </li>
                `;
            });

            $('.shopping-list').html(cartHtml);
        }

    });
</script>
