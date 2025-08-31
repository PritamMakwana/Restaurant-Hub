$.ajaxSetup({
  headers: {
    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
  },
});
function productView(id) {
  $.ajax({
    type: "GET",
    url: "/product/view/modal/" + id,
    dataType: "json",
    success: function (data) {
      if (
        (Array.isArray(data.size) &&
          (data.size.length === 1 ||
            data.size[0] === "")) &&
        (Array.isArray(data.saus) &&
          (data.saus.length === 1 ||
            data.saus[0] === ""))
      ) {
        $("#pname").text(data.product.product_name_en);
        $("#price").text(data.product.selling_price);
        $("#pcode").text(data.product.product_code);
        $("#pimage").attr("src", "/" + data.product.product_thambnail);
        $("#product_id").val(id);
        $("#qty").val(1);
        $("#pprice").text(data.product.selling_price);
        addToCart();
      } else {
        $("#exampleModal").modal("show");

        $("#pname").text(data.product.product_name_en);
        $("#price").text(data.product.selling_price);
        $("#pcode").text(data.product.product_code);
        $("#pimage").attr("src", "/" + data.product.product_thambnail);
        $("#product_id").val(id);
        $("#qty").val(1);
        $("#pprice").text(data.product.selling_price);
        if (data.product.discount_price != null) {
          $(".selling-price").css("color", "red");
          $(".selling-price").css("text-decoration", "line-through");
          $(".spl-price").show();
          $("#sprice").text(data.product.discount_price);
        }
        if (data.product.status > 0) {
          $("#available").text("");
          $("#stockout").text("");
          $("#available").text("available");
        } else {
          $("#available").text("");
          $("#stockout").text("");
          $("#stockout").text("stockout");
        }
        $('select[name="size"]').empty();
        $.each(data.size, function (key, value) {
          $('select[name="size"]').append(
            '<option value=" ' + value + ' ">' + value + "</option>"
          );
        });
        $('select[name="saus"]').empty();
        $.each(data.saus, function (key, value) {
          $('select[name="saus"]').append(
            '<option value=" ' + value + ' ">' + value + "</option>"
          );
          if (data.saus == "") {
            $("#sausArea").hide();
          } else {
            $("#sausArea").show();
          }
        });
      }
    },
  });
}
function addToCart() {
  var id = $("#product_id").val();
  var product_name = $("#pname").text();
  var quantity = $("#qty").val();
  var size = $("#size option:selected").text() || 'none';
  var saus = $("#saus option:selected").text() || 'none';
  var cartToken = localStorage.getItem('cart_token');
  $.ajax({
    type: "POST",
    dataType: "json",
    data: {
      product_name: product_name,
      quantity: quantity,
      size: size,
      saus: saus,
      cart_token: cartToken
    },
    url: "/cart/data/store/" + id,
    success: function (data) {
      if (data.status == "success") {
        $("#exampleModal").modal("hide");
        $(".cart-subtotal-amount").html(data.subtotal);
        $(".cart-discount").html(data.discountApplied);
        $(".cart-sub-total-price").text("€ " + (data.cartSubtotal !== undefined ? data.cartSubtotal : "00.00"));
        $(".cart-grand-total-price").text("€ " + (data.cartTotal !== undefined ? data.cartTotal : "00.00"));
        $(".cart-total-tax-price").text("€ " + (data.cartTax !== undefined ? data.cartTax : "00.00"));
        localStorage.setItem("cart_token", data.token);
        cart();
        miniCart();
        Swal.fire("Product Added", translations.productAdded, "success");
      } else if (data.already == true) {
        Swal.fire("OOP's", data.message, "error");
      }
      else {
        Swal.fire("OOP's", translations.errorAddingProduct, "error");
      }
    },
  });
}
function miniCart() {
  $.ajax({
    type: "GET",
    url: "/product/mini/cart",
    dataType: "json",
    success: function (response) {
      $(".cart-subtotal-amount").html(response.cartSubtotal);
      if (response.cartTotal == undefined) {
        $(".miniCartTotal").text("EUR  0.00");
      } else {
        $(".miniCartTotal").text("EUR " + response.cartTotal);
      }
      $("#cartQty").text(response.cartQty);
      $(".cart-discount").html(response.discountApplied);
      if (response.orderTypeDiscount) {
        $(".ordertype-discount").html(response.orderTypeDiscount.title);
        $(".order-type-discount-amount").html(response.orderTypeDiscount.value);
      }
      var miniCart = "";
      $.each(response.carts, function (key, value) {
        miniCart += `
					<tr>
					<td class="name">${value.product_name}</td>
					<td class="price">${value.quantity}</td>
					<td class="price">${value.options.price}</td>	
					<td><div class="col-xs-1 action"> 
						<button class="btn btn-danger" type="submit" id="${value.rowId}" onclick="miniCartRemove(${value.product_id
          })">
						<i class="icon_minus_alt"></i></button> </div>
						</div>
					</td>
					</tr>`;
      });
      $("#miniCartProductsList").html(miniCart);
    },
  });
}
miniCart();
function miniCartRemove(productId) {
  $.ajax({
    type: "GET",
    url: "/minicart/product-remove/" + productId,
    dataType: "json",
    success: function (data) {
      miniCart();
      cart();
    },
  });
}

function addToWishList(product_id) {
  $.ajax({
    type: "POST",
    dataType: "json",
    url: "/add-to-wishlist/" + product_id,
    success: function (data) {
      const Toast = Swal.mixin({
        toast: true,
        position: "top-end",

        showConfirmButton: false,
        timer: 3000,
      });
      if ($.isEmptyObject(data.error)) {
        Toast.fire({
          type: "success",
          icon: "success",
          title: data.success,
        });
      } else {
        Toast.fire({
          type: "error",
          icon: "error",
          title: data.error,
        });
      }
    },
  });
}
function cart() {
  $.ajax({
    type: "GET",
    url: "/user/get-cart-product",
    dataType: "json",
    success: function (response) {
      var rows = "";
      if (response.carts == 0) {
        localStorage.removeItem("cart_token");
      }
      $.each(response.carts, function (key, value) {
        rows += `<tr>
				<td class="col-md-9">
					<div class="product-name"><a href="#"><strong>${value.product_name}</strong></a></div>
					<div class="product-name"><a href="#"><em>Size:</a> ${value.options.size
          }</a></em></div>
				
					<div class="product-name"><a href="#"> ${value.options.saus == null
            ? `<span></span>`
            : `<em>Saus:${value.options.saus}</em>`
          }</a></div
					<div>
						<button type="button" class="btn_1 small" id="${value.product_id
          }" onclick="cartDecrement(this.id)">-</button>
						<input type="text" value="${value.quantity
          }" min="1" max="100" disabled="" style="width:25px;" >
						<button type="button" class="btn_1 small" id="${value.product_id
          }" onclick="cartIncrement(${value.product_id})">+</input>
					</div>
				</td>
				<td class="col-md-1">
					<div class="price">€ ${value.options.price}</div>
				</td>
				<td class="col-md-2">
				<div class="close-btn">
					<button type="button" class="btn_1 small" id="${value.product_id
          }" onclick="cartRemove(this.id)"><i class=" icon_close_alt2"></i></button>
				</div>
				<div>
				<p></p>
				</div>
				<div class="total">€ ${value.sub_total}</div>
				</td>
			</tr>`;
      });
      $("#cartPage").html(rows);

      $(".cart-sub-total-price").text("€ " + (response.cartSubtotal !== undefined ? response.cartSubtotal : "00.00"));
      $(".cart-grand-total-price").text("€ " + (response.cartTotal !== undefined ? response.cartTotal : "00.00"));
      $(".cart-total-tax-price").text("€ " + (response.cartTax !== undefined ? response.cartTax : "00.00"));

      if (response.orderTypeDiscount) {
        $(".ordertype-discount").html(response.orderTypeDiscount.title);
        $(".order-type-discount-amount").html(response.orderTypeDiscount.value);
      }
      var checkoutViewPage = $(".checkout-view-amount");
      if (checkoutViewPage) {
        $(".checkout-subtotal").text("€ " + response.cartSubtotal);
        $(".checkout-tax").text("€ " + response.cartTax);
        const deliveryCharge = parseFloat($('.delivery-charge-amount').html()) || 0;
        const addingGrandtotalandDelhiveryAmount = deliveryCharge + parseFloat(response.cartTotal);
        $(".checkout-total").text("€ " + addingGrandtotalandDelhiveryAmount.toFixed(2));
        if (!isNaN(addingGrandtotalandDelhiveryAmount)) {
          $('.miniCartTotal').html(`€ ${addingGrandtotalandDelhiveryAmount.toFixed(2)}`);
        }
      }

      if ($('.cart-total').length && $('.miniCartTotal').length) {
        let totalValue = $('.cart-total').text().replace('€', '').trim();
        $('.miniCartTotal').text(`€ ${totalValue}`);
      }

      let footerCartElement = $(".mobile-footer .footer-item:nth-child(3)");
      footerCartElement.attr("data-content", response.totalCart);
    },
  });
}
cart();
function cartRemove(id) {
  $.ajax({
    type: "GET",
    url: "/user/cart-remove/" + id,
    dataType: "json",
    success: function (data) {
      cart();
      miniCart();
    },
  });
}
function wishlist() {
  $.ajax({
    type: "GET",
    url: "/user/get-wishlist-product",
    dataType: "json",
    success: function (response) {
      var rows = "";
      $.each(response, function (key, value) {
        rows += `<tr>
			<td class="col-md-2"><img src="/${value.product.product_thambnail
          }" width="80px" height="70px" alt="imga"></td>
			<td class="col-md-3">
				<div class="product-name"><a href="#">${value.product.product_name_en}</a></div>
			</td>
			<td class="col-md-3">
				<div class="price">
					${value.product.discount_price == null
            ? `${value.product.selling_price}`
            : `${value.product.discount_price}
					<span>${value.product.selling_price}</span>`
          }
				</div>
			</td>
			<td class="col-md-2"> 
				<div class="qty">
				   <span>1</span>
				</div>
			</td>
			<td class="col-md-2">
			<button type="button" class="btn_1 small" data-bs-toggle="modal" data-bs-target="#exampleModal" title="Add to Cart" 
			id="${value.product_id}" onclick="productView(this.id)">Add to Cart	</button>			
			</td>
			<td class="col-md-1 close-btn">
				<button type="submit" class="btn_1 small" id="${value.id
          }" onclick="wishListRemove(this.id)"><i class="bi bi-bag-x-fill"></i></button>
			</td>
		</tr>`;
      });
      $("#wishlist").html(rows);
    },
  });
}
wishlist();
function wishListRemove(id) {
  $.ajax({
    type: "GET",
    url: "/user/wishlist-remove/" + id,
    dataType: "json",
    success: function (data) {
      wishlist();
    },
  });
}
function cartIncrement(productId) {
  $.ajax({
    type: "GET",
    url: "/cart-increment/" + productId,
    dataType: "json",
    success: function (data) {
      cart();
      miniCart();
    },
  });
}
function cartDecrement(rowId) {
  $.ajax({
    type: "GET",
    url: "/cart-decrement/" + rowId,
    dataType: "json",
    success: function (data) {
      cart();
      miniCart();
    },
  });
}
$(".apply-cart-coupon").on("click", function () {
  $.ajax({
    url: applyCouponUrl,
    type: "POST",
    data: {
      _token: $('meta[name="csrf-token"]').attr("content"),
      coupon_code: $("#coupon_name").val(),
      restaurant_id: restaurantID,
    },
    success: function (data) {
      // miniCart();
      Swal.fire({
        icon: "success",
        title: data.message,
      });
      const amount = parseFloat(data.amount);
      const distance = parseFloat(data.distance);
      const title = data.discountTitle;
      const discount = parseFloat(data.discount);
      const discountCoupon = parseFloat(data.discountCoupon);
      const giftCardAmount = parseFloat(data.gift_card_amount);


      $('#discount-row').html(
        `<td class="">${title} :</td><td>€ <span class="">${discount}</span></td>`
      );
      $('#cart-discount-row').html(
        `<td class="">Coupon Discount :</td><td>€ <span class="">${discountCoupon}</span></td>`
      );
      if (data.type == "delivery") {
        $('#delivery-charge-table-row').html(
          `<td class="">Delivery Charges :</td><td>€ <span class="">${distance}</span></td>`
        );
      }
      if (data.gift_card_amount != null && data.gift_card_amount != 0) {
        $('#cart-gift-discount-row').html(
          `<td class="">Gift Card Discount :</td><td>€ <span class="">${giftCardAmount}</span></td>`
        );
      }

      $('#totalValue').html(``);
      $('#totalValue').html(`€ <span class="checkout-total cart-total">${amount}</span>`);

      let totalValue = $('.cart-total').text().replace('€', '').trim();
      $('.miniCartTotal').text(`€ ${totalValue}`);

    },
    error: function (error) {
      Swal.fire({
        icon: "error",
        title: error.responseJSON.message,
      });
    },
  });
});

$(".apply-gift-card").on("click", function () {
  $('.gift-card-number-value').val($("#gift-card-number").val());
  $.ajax({
    url: applyGiftCardUrl,
    type: "POST",
    data: {
      _token: $('meta[name="csrf-token"]').attr("content"),
      gift_card_number: $("#gift-card-number").val(),
      restaurant_id: restaurantID,
    },
    success: function (data) {
      Swal.fire({
        icon: "success",
        title: data.message,
      });
      const amount = parseFloat(data.amount);
      const distance = parseFloat(data.distance);
      const title = data.discountTitle;
      const discount = parseFloat(data.discount);
      const giftCardAmount = parseFloat(data.gift_card_amount);
      const discountCoupon = parseFloat(data.discountCoupon);

      $('#discount-row').html(
        `<td class="">${title} :</td><td>€ <span class="">${discount}</span></td>`
      );
      $('#cart-gift-discount-row').html(
        `<td class="">Gift Card Discount :</td><td>€ <span class="">${giftCardAmount}</span></td>`
      );
      if (data.type == "delivery") {
        $('#delivery-charge-table-row').html(
          `<td class="">Delivery Charges :</td><td>€ <span class="">${distance}</span></td>`
        );
      }
      if (data.discountCoupon != null && data.discountCoupon != 0) {
        $('#cart-discount-row').html(
          `<td class="">Coupon Discount :</td><td>€ <span class="">${discountCoupon}</span></td>`
        );
      }
      $('#totalValue').html(``);
      $('#totalValue').html(`€ <span class="checkout-total cart-total">${amount}</span>`);

      let totalValue = $('.cart-total').text().replace('€', '').trim();
      $('.miniCartTotal').text(`€ ${totalValue}`);

    },
    error: function (error) {
      Swal.fire({
        icon: "error",
        title: error.responseJSON.message,
      });
    },
  });
});


$(".apply-referral-card").on("click", function () {
  $.ajax({
    url: applyReferralCodeUrl,
    type: "POST",
    data: {
      _token: $('meta[name="csrf-token"]').attr("content"),
      gift_card_number: $("#referral-card-number").val(),
      restaurant_id: restaurantID,
    },
    success: function (data) {
      miniCart();
      Swal.fire({
        icon: "success",
        title: data.message,
      });
      $(".cart-subtotal-amount").html(data.cartSubtotal);
      $(".cart-discount-row").show();
      $(".cart-total").html("€ " + data.newPrice);
    },
    error: function (error) {
      Swal.fire({
        icon: "error",
        title: error.responseJSON.message,
      });
    },
  });
});