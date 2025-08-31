<?php

namespace App\Traits;

use Image;
use App\Models\Category;

trait CategoryTrait
{


    /**
     * This function is used to store category details
     * @param Request $request
     * @return Render 
     */
    public function storeCategory($request)
    {
        $image = $request->file('category_icon');

        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        $path = public_path('upload/category/' . $name_gen);
        Image::make($image)->resize(920, 320)->save($path);
        $save_url = 'upload/category/' . $name_gen;


        Category::insert([
            'restaurant_id' => $request->restaurant_id,
            'restaurant_name' => $request->restaurant_name,
            'category_name_en' => $request->category_name_en,
            'category_name_nl' => $request->category_name_nl,
            'category_name_fr' => $request->category_name_fr,
            'category_name_ru' => $request->category_name_ru,
            'category_icon' => $save_url,
        ]);

    }


    /**
     * This function is used to update category details
     * @param Request $request
     * @return Render 
     */
    public function updateCategory($request)
    {
        $categories_id = $request->id;
        $old_img = $request->old_image;

        if ($request->file('category_icon')) {

            $image = $request->file('category_icon');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/category/' . $name_gen);
            Image::make($image)->resize(920, 320)->save($path);
            $save_url = 'upload/category/' . $name_gen;

            if (file_exists($old_img)) {
                unlink($old_img);
            }

            Category::findOrFail($categories_id)->update([
                'restaurant_id' => $request->restaurant_id,
                'restaurant_name' => $request->restaurant_name,
                'category_name_en' => $request->category_name_en,
                'category_name_nl' => $request->category_name_nl,
                'category_name_fr' => $request->category_name_fr,
                'category_name_ru' => $request->category_name_ru,
                'category_icon' => $save_url,
            ]);

        } else {

            Category::findOrFail($categories_id)->update([
                'restaurant_id' => $request->restaurant_id,
                'restaurant_name' => $request->restaurant_name,
                'category_name_en' => $request->category_name_en,
                'category_name_nl' => $request->category_name_nl,
                'category_name_fr' => $request->category_name_fr,
                'category_name_ru' => $request->category_name_ru,
            ]);

        }
    }
}