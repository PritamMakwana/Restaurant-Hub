<?php

namespace App\Http\Controllers\Backend;

use Image;
use Carbon\Carbon;
use App\Models\Category;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Traits\CategoryTrait;

use App\Exports\CategoryExport;
use App\Imports\CategoryImport;

use App\Exports\CategoryImageExport;
use App\Imports\CategoryImageImport;

use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{

    use CategoryTrait;
    public function CategoryView()
    {

        $categories = Category::latest()->paginate(10);
        //$restaurants = Restaurant::latest()->get() - with out paginate
        //$restaurants = DB::table('restaurants')->latest()->paginate(3);
        return view('backend.category.category_view', compact('categories'));
    }     // End Method

    /**
     * This function is used to store category details
     * @param Request $request
     * @return Render 
     */

    public function CategoryStore(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'restaurant_id' => 'required|string',
            'restaurant_name' => 'required|string',
            'category_name_en' => 'required|string',
            'category_name_nl' => 'nullable|string',
            'category_name_fr' => 'nullable|string',
            'category_name_ru' => 'nullable|string',
            'category_icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->messages()
            ]);
        } else {
            $this->storeCategory($request);

            return response()->json([
                'status' => 200,
                'message' => 'Category Added Successfully.'
            ]);
        }

    }


    public function CategoryEdit($id)
    {

        $categories = Category::findOrFail($id);

        if ($categories) {
            return response()->json([
                'status' => 200,
                'categories' => $categories,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'No categories Found.'
            ]);
        }

    } // End Method



    /**
     * This function is used to update category details
     * @param Request $request
     * @return Render 
     */
    public function CategoryUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'restaurant_id' => 'required',
            'restaurant_name' => 'required',
            'category_name_en' => 'required|string',
            'category_name_nl' => 'nullable|string',
            'category_name_fr' => 'nullable|string',
            'category_name_ru' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->messages()
            ]);
        } else {

            $this->updateCategory($request);
            return response()->json([
                'status' => 200,
                'message' => 'Category Updated Successfully.'
            ]);
        }


    }

    public function CategoryDelete($id)
    {

        //$categories = Category::findOrFail($id);
        // for Image Delete
        //  $img = $restaurant->restaurant_image;
        // unlink($img);


        Category::findOrFail($id)->delete();


        return redirect()->route('view.category')->with('success', 'Categories is deleted');
    } // End Method

    //////////////////////// Import Category Functions /////////////////////////////////////

    public function importCategory()
    {
        return view('/backend.category.import-category');
    } // End Function

    // Product Import Export Begins

    public function Import(Request $request)
    {
        Excel::import(new CategoryImport, $request->file);

        return view('/backend.category.import-category');
        // return "Categories are imported successfully!";

    }

    public function exportCatIntoExcel()
    {
        return Excel::download(new CategoryExport, 'categorylist.xlsx');
    } // end function


    public function exportIntoCSV()
    {
        return Excel::download(new CategoryExport, 'productlist.csv');
    }

    //Category Impot Export Ends


    // Category image import / Export updated //

    public function importEditImageCategory(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new CategoryImageImport, $request->file('file'));

        return back()->with('success', 'Product images updated successfully.');
    }


    public function exportEditImageCategory()
    {
        return Excel::download(new CategoryImageExport, 'productsimage_export.xlsx');
    }

}