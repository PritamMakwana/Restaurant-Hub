<?php

namespace App\Traits;

use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Product;
use App\Models\MultiImg;
use App\Models\ResturantGiftCard;
use Illuminate\Support\Facades\Session;
use Exception;
trait RestaurantDataTrait
{


    /**
     * This function is used to return all products details data 
     * category wise based on restaurant Id 
     * for Web
     * @param $restaurantId
     * @return Array
     */

    public function getRestaurantData($restaurantId)
    {
        try {

            $restaurant = Restaurant::where('id', $restaurantId)->with([
                'review' => function ($query) {
                    $query->where('status', 'published');
                    $query->withCount([
                        'reviewReaction as like_count' => function ($likes) {
                            $likes->where('reaction', 'like');
                        },
                        'reviewReaction as dislike_count' => function ($dislikes) {
                            $dislikes->where('reaction', 'dislike');
                        }
                    ])->with(['user'])->with([
                                'reviewReply' => function ($reply) {
                                    $reply->where('status', 'published');
                                }
                            ]);
                }
            ])->first();
            $minimumOrder = $restaurant->minimumorder ?? 0;
            $categories = Category::where('restaurant_id', $restaurantId)->orderBy('id', 'ASC')->get();
            $products = Product::where('restaurant_id', $restaurantId)->where('status', '1')->orderBy('id', 'ASC')->get();
            foreach ($products as $product) {
                if ($product->discount_price === null) {
                    $product->setAttribute('discount_price', optional($restaurant)->discount);
                }
            }
            $multi_img = MultiImg::orderBy('id', 'ASC')->get();
            Session::put('resturant_id', $restaurantId);

            $isResturantExist = ResturantGiftCard::where('restaurant_id', $restaurantId)->first();

            // dd($restaurant->resturantGiftCard);
            return [
                'products' => $products,
                'categories' => $categories,
                'restaurant' => $restaurant,
                'multi_img' => $multi_img,
                'minimumOrder' => $minimumOrder,
            ];


        } catch (Exception $e) {
            return [
                'error' => $e->getMessage(),
            ];
        }
    }


    /**
     * This function is used to return all products details data 
     * category wise based on restaurant Id 
     * for API
     * @param $restaurantId
     * @return Array
     */

    public function getAPiRestaurantData($restaurantId)
    {
        try {

            // Fetch restaurant with reviews, seller, and review counts (likes/dislikes)
            $restaurant = Restaurant::where('id', $restaurantId)
                ->with([
                    'sellers', // Include seller details
                    'review' => function ($query) {
                        $query->where('status', 'published')
                            ->withCount([
                                'reviewReaction as like_count' => function ($likes) {
                                    $likes->where('reaction', 'like');
                                },
                                'reviewReaction as dislike_count' => function ($dislikes) {
                                    $dislikes->where('reaction', 'dislike');
                                }
                            ])
                            ->with(['user'])
                            ->with([
                                'reviewReply' => function ($reply) {
                                    $reply->where('status', 'published');
                                }
                            ]);
                    }
                ])
                ->first();

            $categories = Category::where('restaurant_id', $restaurantId)->orderBy('id', 'ASC')->get();
            $restaurantData = [];
            foreach ($categories as $category) {
                $categoryData = [

                    'category_name' => $category->category_name_en,
                    'product' => [],

                ];

                $products = Product::with('restaurants')->where('category_id', $category->id)->where('status', '1')->get();

                foreach ($products as $product) {
                    if ($product->discount_price === null) {
                        $product->setAttribute('discount_price', optional($product->restaurants)->discount);
                    }

                    // Add the product to the category data
                    $categoryData['product'][] = $product;
                }
                $restaurantData['category'][] = $categoryData;
            }


            $restaurantData['restaurant'][] = $restaurant;
            $restaurantData['seller'] = $restaurant->sellers;
            return $restaurantData;

        } catch (Exception $e) {
            return redirect()->back()->with('error', errorMessageDetail($e));
        }
    }

}