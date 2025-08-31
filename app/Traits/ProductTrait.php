<?php

namespace App\Traits;

use Image;
use Carbon\Carbon;

use App\Models\Product;
use App\Models\MultiImg;
use Illuminate\Support\Str;

trait ProductTrait
{


    /**
     * This function is used to store product details
     * @param Request $request
     * @return Render 
     */

    public function storeProduct($request)
    {


        $image = $request->file('product_thambnail');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        $path = public_path('upload/products/thambnail/' . $name_gen);
        Image::make($image)->resize(110, 110)->save($path);
        $save_url = 'upload/products/thambnail/' . $name_gen;

        $product_id = Product::insertGetId([

            'restaurant_id' => $request->restaurant_id,
            'restaurant_name' => $request->restaurant_name,
            'category_id' => $request->category_id,
            'category_name' => $request->category_name,
            'subcategory_id' => $request->subcategory_id,
            'model_nr' => $request->model_nr,
            'product_name_en' => $request->product_name_en,
            'product_name_nl' => $request->product_name_nl,
            'product_name_fr' => $request->product_name_fr,
            'product_name_ru' => $request->product_name_ru,
            'product_code' => $request->product_code,
            'ingredient_saus' => $request->ingredient_saus,
            'product_size_en' => $request->product_size_en,
            'product_size_nl' => $request->product_size_nl,
            'product_size_fr' => $request->product_size_fr,
            'product_size_ru' => $request->product_size_ru,
            'selling_price' => $request->selling_price,
            'discount_price' => $request->discount_price,
            'product_slug' => Str::slug($request->product_name_en, '-'),
            'product_tags' => $request->product_tags,
            'long_descp_en' => $request->long_descp_en,
            'long_descp_nl' => $request->long_descp_nl,
            'long_descp_fr' => $request->long_descp_fr,
            'long_descp_ru' => $request->long_descp_ru,
            'product_thambnail' => $save_url,
            'hot_deals' => $request->hot_deals,
            'featured' => $request->featured,
            'special_offer' => $request->special_offer,
            'special_deals' => $request->special_deals,
            'tax' => $request->tax ?? 0,
            'status' => 1,

        ]);

        /////////////////////// Multiple Ima Upload //////////////////////////////////////////////////////

        $image = $request->file('product_thambnail');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        $path = public_path('upload/products/thambnail/' . $name_gen);
        Image::make($image)->resize(110, 110)->save($path);
        $save_url = 'upload/products/thambnail/' . $name_gen;



        $images = $request->file('multi_img');
        foreach ($images as $img) {
            $make_name = hexdec(uniqid()) . '.' . $img->getClientOriginalExtension();
            $path = public_path('upload/products/multi-image/' . $make_name);
            Image::make($img)->resize(35, 43)->save($path);
            $uploadPath = 'upload/products/multi-image/' . $make_name;

            MultiImg::insert([
                'product_id' => $product_id,
                'photo_name' => $uploadPath,

            ]);
        }
    }

    /**
     * This function is used to update product details
     * @param Request $request
     * @return Render 
     */

    public function updateProduct($request)
    {


        $product_id = $request->id;
        $old_img = $request->old_image;

        if ($request->file('product_thambnail')) {
            $image = $request->file('product_thambnail');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/products/thambnail/' . $name_gen);
            Image::make($image)->resize(110, 110)->save($path);
            $save_url = 'upload/products/thambnail/' . $name_gen;

            if (file_exists($old_img)) {
                unlink($old_img);
            }

            Product::findOrFail($product_id)->update([

                'restaurant_id' => $request->restaurant_id,
                'restaurant_name' => $request->restaurant_name,
                'category_id' => $request->category_id,
                'category_name' => $request->category_name,
                'subcategory_id' => $request->subcategory_id,
                'model_nr' => $request->model_nr,
                'product_name_en' => $request->product_name_en,
                'product_name_nl' => $request->product_name_nl,
                'product_name_fr' => $request->product_name_fr,
                'product_name_ru' => $request->product_name_ru,
                'product_code' => $request->product_code,
                'ingredient_saus' => $request->ingredient_saus,
                'product_size_en' => $request->product_size_en,
                'product_size_nl' => $request->product_size_nl,
                'product_size_fr' => $request->product_size_fr,
                'product_size_ru' => $request->product_size_ru,
                'selling_price' => $request->selling_price,
                'discount_price' => $request->discount_price,
                'product_slug' => Str::slug($request->product_name_en, '-'),
                'product_tags' => $request->product_tags,
                'long_descp_en' => $request->long_descp_en,
                'long_descp_nl' => $request->long_descp_nl,
                'long_descp_fr' => $request->long_descp_fr,
                'long_descp_ru' => $request->long_descp_ru,
                'product_thambnail' => $save_url,
                'hot_deals' => $request->hot_deals,
                'featured' => $request->featured,
                'special_offer' => $request->special_offer,
                'special_deals' => $request->special_deals,
                'tax' => $request->tax ?? 0,
                'status' => 1,

            ]);
        } else {

            Product::findOrFail($product_id)->update([

                'restaurant_id' => $request->restaurant_id,
                'restaurant_name' => $request->restaurant_name,
                'category_id' => $request->category_id,
                'category_name' => $request->category_name,
                'subcategory_id' => $request->subcategory_id,
                'model_nr' => $request->model_nr,
                'product_name_en' => $request->product_name_en,
                'product_name_nl' => $request->product_name_nl,
                'product_name_fr' => $request->product_name_fr,
                'product_name_ru' => $request->product_name_ru,
                'product_code' => $request->product_code,
                'ingredient_saus' => $request->ingredient_saus,
                'product_size_en' => $request->product_size_en,
                'product_size_nl' => $request->product_size_nl,
                'product_size_fr' => $request->product_size_fr,
                'product_size_ru' => $request->product_size_ru,
                'selling_price' => $request->selling_price,
                'discount_price' => $request->discount_price,
                'product_slug' => Str::slug($request->product_name_en, '-'),
                'product_tags' => $request->product_tags,
                'long_descp_en' => $request->long_descp_en,
                'long_descp_nl' => $request->long_descp_nl,
                'long_descp_fr' => $request->long_descp_fr,
                'long_descp_ru' => $request->long_descp_ru,
                'hot_deals' => $request->hot_deals,
                'featured' => $request->featured,
                'special_offer' => $request->special_offer,
                'special_deals' => $request->special_deals,
                'tax' => $request->tax ?? 0,
                'status' => 1,

            ]);
        }
    }



    /**
     * This function is used to delete product details
     * @param String $id
     * @return Render 
     */
    public function deleteProduct($id)
    {

        Product::findOrFail($id)->delete();

        $images = MultiImg::where('product_id', $id)->get();
        foreach ($images as $image) {
            if (is_file($image->photo_name)) {
                unlink($image->photo_name);
            }
            MultiImg::where('product_id', $id)->delete();
        }
    }



    /**
     * This function is used to change status product details
     * @param String $id
     * @return Array 
     */
    public function inactiveProduct($id)
    {
        Product::findOrFail($id)->update(['status' => 0]);


        $notification = array(
            'message' => 'Product Inactive',
            'alert-type' => 'info'
        );

        return $notification;
    }

    /**
     * This function is used to change status product details
     * @param String $id
     * @return Array 
     */
    public function activeProduct($id)
    {
        Product::findOrFail($id)->update(['status' => 1]);

        $notification = array(
            'message' => 'Product Activated',
            'alert-type' => 'info'
        );

        return $notification;
    }

    /**
     * This function is used to update multiple images to product details
     * @param Request $request
     * @return Array 
     */

    public function updateMultiImage($request)
    {
        $imgs = $request->multi_img;

        foreach ($imgs as $id => $img) {
            $imgDel = MultiImg::findOrFail($id);
            unlink($imgDel->photo_name);

            $make_name = hexdec(uniqid()) . '.' . $img->getClientOriginalExtension();
            Image::make($img)->resize(35, 47)->save('upload/products/multi-image/' . $make_name);
            $uploadPath = 'upload/products/multi-image/' . $make_name;

            MultiImg::where('id', $id)->update([
                'photo_name' => $uploadPath,
                'updated_at' => Carbon::now(),

            ]);
        } // end foreach

        $notification = array(
            'message' => 'Product Image Updated Successfully',
            'alert-type' => 'info'
        );

        return $notification;
    } // end mehtod 
}