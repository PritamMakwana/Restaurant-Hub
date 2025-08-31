<?php

namespace App\Http\Controllers\Backend;

use Image;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\Category;
use App\Models\MultiImg;
use App\Models\Restaurant;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use App\Models\FoodCategory;
use Illuminate\Http\Request;
use App\Models\SubSubCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class FoodCategoryController extends Controller
{

    public function FoodCategoryView()
    {

        $food_categories = FoodCategory::latest()->paginate(20);
        //$restaurants = Restaurant::latest()->get() - with out paginate
        //$restaurants = DB::table('restaurants')->latest()->paginate(3);
        return view('backend.city-postcode.foodcategory_add_view', compact('food_categories'));

    } // End methods

    public function FoodCategoryStore(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'foodcategory' => 'required|unique:food_categories',
            // 'food_category_name_nl' => 'required|unique:food_categories',
            // 'food_category_name_fr' => 'required|unique:food_categories',
            // 'food_category_name_ru' => 'required|unique:food_categories',
            'fc_averageprice' => 'required|string',
            'fc_features' => 'required|string',
            'fc_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ], [
            'foodcategory.required' => 'The food category is required.',
            'foodcategory.unique' => 'The food category must be unique.',
            // 'food_category_name_nl.required' => 'The Dutch name of the food category is required.',
            // 'food_category_name_nl.unique' => 'The Dutch name of the food category must be unique.',
            // 'food_category_name_fr.required' => 'The French name of the food category is required.',
            // 'food_category_name_fr.unique' => 'The French name of the food category must be unique.',
            // 'food_category_name_ru.required' => 'The Russian name of the food category is required.',
            // 'food_category_name_ru.unique' => 'The Russian name of the food category must be unique.',
            'fc_averageprice.required' => 'The average price is required.',
            'fc_averageprice.string' => 'The average price must be a string.',
            'fc_features.required' => 'The features of the food category are required.',
            'fc_features.string' => 'The features must be a string.',
            'fc_image.required' => 'An image of the food category is required.',
            'fc_image.image' => 'The uploaded file must be an image.',
            'fc_image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->messages()
            ]);
        } else {

            $image = $request->file('fc_image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/foodcategory/' . $name_gen);
            Image::make($image)->resize(420, 380)->save($path);
            $save_url = 'upload/foodcategory/' . $name_gen;

            FoodCategory::insert([
                'foodcategory' => $request->foodcategory,
                'food_category_name_nl' => $request->food_category_name_nl,
                'food_category_name_fr' => $request->food_category_name_fr,
                'food_category_name_ru' => $request->food_category_name_ru,
                'food_category_slug' => Str::slug($request->foodcategory, '-'),
                'fc_image' => $save_url,
                'fc_features' => $request->fc_features,
                'fc_averageprice' => $request->fc_averageprice,
                'created_at' => now(),
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Food Category Added Successfully.'
            ]);
        }

    } // End Method



    public function FoodCategoryEdit($id)
    {

        $food_categories = FoodCategory::findOrFail($id);

        if ($food_categories) {
            return response()->json([
                'status' => 200,
                'food_categories' => $food_categories,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'No food categories Found.'
            ]);
        }

    } // End Method




    public function FoodCategoryUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'foodcategory' => 'required',
            // 'food_category_name_nl' => 'required',
            // 'food_category_name_fr' => 'required',
            // 'food_category_name_ru' => 'required',
            'fc_averageprice' => 'required|string',
            'fc_features' => 'required|string',
        ], [
            'foodcategory.required' => 'The food category is required.',
            // 'food_category_name_nl.required' => 'The Dutch name of the food category is required.',
            // 'food_category_name_fr.required' => 'The French name of the food category is required.',
            // 'food_category_name_ru.required' => 'The Russian name of the food category is required.',
            'fc_averageprice.required' => 'The average price is required.',
            'fc_averageprice.string' => 'The average price must be a string.',
            'fc_features.required' => 'The features of the food category are required.',
            'fc_features.string' => 'The features must be a string.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->messages()
            ]);
        } else {

            $food_categories = $request->id;
            $old_img = $request->old_image;

            if ($request->file('fc_image')) {

                $image = $request->file('fc_image');
                $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $path = public_path('upload/foodcategory/' . $name_gen);
                Image::make($image)->resize(420, 380)->save($path);
                $save_url = 'upload/foodcategory/' . $name_gen;

                if (file_exists($old_img)) {
                    unlink($old_img);
                }

                FoodCategory::findOrFail($food_categories)->update([
                    'foodcategory' => $request->foodcategory,
                    'food_category_name_nl' => $request->food_category_name_nl,
                    'food_category_name_fr' => $request->food_category_name_fr,
                    'food_category_name_ru' => $request->food_category_name_ru,
                    'food_category_slug' => Str::slug($request->foodcategory, '-'),
                    'fc_image' => $save_url,
                    'fc_features' => $request->fc_features,
                    'fc_averageprice' => $request->fc_averageprice,
                    'updated_at' => now(),
                ]);

            } else {

                FoodCategory::findOrFail($food_categories)->update([
                    'foodcategory' => $request->foodcategory,
                    'food_category_name_nl' => $request->food_category_name_nl,
                    'food_category_name_fr' => $request->food_category_name_fr,
                    'food_category_name_ru' => $request->food_category_name_ru,
                    'food_category_slug' => Str::slug($request->foodcategory, '-'),
                    'fc_features' => $request->fc_features,
                    'fc_averageprice' => $request->fc_averageprice,
                    'updated_at' => now(),
                ]);

            }

            return response()->json([
                'status' => 200,
                'message' => 'Category Food Updated Successfully.'
            ]);
        }

    }


    public function FoodCategoryDelete($id)
    {

        $food_categories = FoodCategory::findOrFail($id);


        FoodCategory::findOrFail($id)->delete();

        $notification = array(
            'message' => 'City & Postcode is deleted successfully',
            'alert-type' => 'info'
        );

        return redirect()->route('view-foodcategory')->with($notification);


    }


    public function FoodCategoryInActive($id)
    {
        FoodCategory::findOrFail($id)->update(['fc_features' => 0]);


        $notification = array(
            'message' => 'Food Category Inactive',
            'alert-type' => 'info'
        );

        return redirect()->route('view-foodcategory')->with($notification);

    }// End method


    public function FoodCategoryActive($id)
    {

        FoodCategory::findOrFail($id)->update(['fc_features' => 1]);


        $notification = array(
            'message' => 'Food Category Actived',
            'alert-type' => 'info'
        );

        return redirect()->route('view-foodcategory')->with($notification);

    }// End method




}



