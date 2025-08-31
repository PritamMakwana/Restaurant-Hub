<div id="menu" class="card tab-pane fade show active" role="tabpanel" aria-labelledby="tab-A">
    <div class="card-body info_content">
        @foreach ($categories as $category)
            <div id="category_{{ $category['id'] }}">
                <h2 id="{{ $category->category_name_en }}">
                    @php
                        $locale = Request::segment(1);
                        $categoryName = $category->{'category_name_' . $locale} ?? $category->category_name_en;
                        echo $categoryName;
                    @endphp
                </h2>
                <p>
                <figure><img src="{{ asset($category->category_icon) }}" width="100%" height="180" alt=""
                        class="lazy"></figure>
                </p>
                <table class="table table-striped cart-list">
                    <thead>
                        <tr>
                            <th>
                                {{ __('msg.item') }}
                            </th>
                            <th>
                                {{ __('msg.price') }}
                            </th>

                            <th>
                                {{ __('msg.order') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            @if ($product->category_id == $category->id)
                                <tr>
                                    <td class="d-md-flex align-items-center">
                                        <figure class="me-2">
                                            <img class="product-img-thumbnail"
                                                src="{{ asset($product->product_thambnail) }}"
                                                data-src="{{ asset($product->product_thambnail) }}" width="100"
                                                height="100" alt="{{ $product->product_name_en }}" class="lazy">
                                        </figure>
                                        @php
                                            $locale = Request::segment(1);
                                            $productName =
                                                $product->{'product_name_' . $locale} ?? $product->product_name_en;
                                            $productDescription =
                                                $product->{'long_descp_' . $locale} ?? $product->long_descp_en;
                                        @endphp
                                        <div>
                                            <h6>
                                                {{ $productName }}
                                            </h6>
                                            <p>
                                                {{ $productDescription }}
                                            </p>
                                            <p><i class="fas fa-allergies"></i>
                                                @foreach ($multi_img as $img)
                                                    @if ($img->product_id == $product->id)
                                                        <span><img src="{{ asset($img->photo_name) }}" width="25"
                                                                height="25"></span>
                                                    @endif
                                                @endforeach
                                            </p>
                                        </div>
                                    </td>
                                    @if ($product->discount_price == null)
                                        <td class="product-table-detail-info">
                                            <strong>€{{ $product->selling_price }}</strong>
                                        </td>
                                    @else
                                        <td class="product-table-detail-info">
                                            <strong>€{{ $product->discount_price }}</strong>
                                        </td>
                                        <td class="product-table-detail-info">
                                            <del style="color:red;"><strong>€{{ $product->selling_price }}</strong>
                                            </del>
                                        </td>
                                    @endif
                                    <td class="options product-table-detail-info">
                                        <button type="button" class="btn_1 small" title="Add to Cart"
                                            id="{{ $product->id }}" onclick="productView(this.id)"><i
                                                class="fa fa-cart-plus" aria-hidden="true"></i>
                                        </button>
                                    </td>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
</div>

<script>
    var translations = {
        productAdded: "{{ trans('msg.add_cart_success') }}",
        errorAddingProduct: "{{ trans('msg.add_cart_msg') }}"
    };
</script>
