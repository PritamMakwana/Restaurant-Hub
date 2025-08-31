<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\SubSubCategory;
use App\Models\Product;
use App\Models\MultiImg;
use Carbon\Carbon;
use Image;
use App\Imports\ProductImport;
use App\Exports\ProductExport;
use App\Imports\MultiImgImport;
use App\Exports\MultiImgExport;

use App\Imports\ProductsImageImport;
use App\Exports\ProductsImageExport;

use Maatwebsite\Excel\Facades\Excel;
use App\Traits\ProductTrait;



class ProductController extends Controller
{

    use ProductTrait;

    /**
     * This function is used to show product add page
     * 
     * @method GET product/add
     * @return Render 
     */

    public function ProductAdd()
    {
        $categories = Category::Latest()->get();
        $restaurants = Restaurant::latest()->get();

        return view('backend.product.product_add', compact('categories', 'restaurants'));
    } //End Method



    public function getCategory()
    {

        $data['categories'] = Category::get(["category_name_en", "id"]);
        return view('category-subcategory', $data);
    }


    public function getSubCategory(Request $request)
    {

        $data['sub_categories'] = SubCategory::where("category_id", $request->category_id)
            ->get(["subcategory_name_en", "id"]);
        return response()->json($data);
    }


    /**
     * This function is used to store product details
     * 
     * @method POST product/store
     * @param Request $request
     * @return Render 
     */
    public function ProductStore(Request $request)
    {
        $request->validate([
            'model_nr' => 'required|numeric',
            'restaurant_name' => 'required|string',
            'restaurant_id' => 'required',
            'category_name' => 'required|string|max:255',
            'category_id' => 'required',
            'subcategory_id' => 'nullable',
            'product_name_en' => 'required|string|max:255',
            'product_name_nl' => 'nullable|string|max:255',
            'product_name_fr' => 'nullable|string|max:255',
            'product_name_ru' => 'nullable|string|max:255',
            'product_code' => 'required|string|max:255',
            'ingredient_saus' => 'nullable|string',
            'product_size_en' => 'nullable|string',
            'product_size_nl' => 'nullable|string',
            'product_size_fr' => 'nullable|string',
            'product_size_ru' => 'nullable|string',
            'selling_price' => 'nullable|numeric',
            'discount_price' => 'nullable|numeric',
            'product_slug' => 'nullable|string',
            'product_tags' => 'nullable|string',
            'long_descp_en' => 'nullable|string',
            'long_descp_nl' => 'nullable|string',
            'long_descp_fr' => 'nullable|string',
            'long_descp_ru' => 'nullable|string',
            'product_thambnail' => 'required|image|mimes:jpeg,png,jpg',
            'multi_img.*' => 'nullable|image|mimes:jpeg,png,jpg',
            'hot_deals' => 'nullable',
            'featured' => 'nullable',
            'special_offer' => 'nullable',
            'special_deals' => 'nullable',
            'tax' => 'nullable|numeric',
        ]);


        $this->storeProduct($request);
        return redirect()->route('viewproducts')->with('success', trans('msg.prod_added'));
    } // End Method



    public function ProductView()
    {

        $products = Product::latest()->paginate(20);

        return view('backend.product.product_view', compact('products'));
        return view('body.header', compact('products'));
    } // End Method


    public function ProductEdit($id)
    {
        $multiImgs = MultiImg::where('product_id', $id)->get();

        $categories = Category::latest()->get();
        $restaurants = Restaurant::latest()->get();
        $subcategory = SubCategory::latest()->get();

        $products = Product::findOrFail($id);
        $products->applyDiscountIfNull();

        return view('backend.product.product_edit', compact('categories', 'restaurants', 'subcategory', 'products', 'multiImgs'));
    } // End Method


    /**
     * This function is used to update product details
     * @method POST product/update
     * @param Request $request
     * @return Render 
     */

    public function ProductUpdate(Request $request)
    {

        $request->validate([
            'model_nr' => 'required|numeric',
            'restaurant_name' => 'required|string',
            'restaurant_id' => 'required',
            'category_name' => 'required|string|max:255',
            'category_id' => 'required',
            'subcategory_id' => 'nullable',
            'product_name_en' => 'required|string|max:255',
            'product_name_nl' => 'nullable|string|max:255',
            'product_name_fr' => 'nullable|string|max:255',
            'product_name_ru' => 'nullable|string|max:255',
            'product_code' => 'required|string|max:255',
            'ingredient_saus' => 'nullable|string',
            'product_size_en' => 'nullable|string',
            'product_size_nl' => 'nullable|string',
            'product_size_fr' => 'nullable|string',
            'product_size_ru' => 'nullable|string',
            'selling_price' => 'nullable|numeric',
            'discount_price' => 'nullable|numeric',
            'product_slug' => 'nullable|string',
            'product_tags' => 'nullable|string',
            'long_descp_en' => 'nullable|string',
            'long_descp_nl' => 'nullable|string',
            'long_descp_fr' => 'nullable|string',
            'long_descp_ru' => 'nullable|string',
            'product_thambnail' => 'nullable|image|mimes:jpeg,png,jpg',
            'multi_img.*' => 'nullable|image|mimes:jpeg,png,jpg',
            'hot_deals' => 'nullable',
            'featured' => 'nullable',
            'special_offer' => 'nullable',
            'special_deals' => 'nullable',
            'tax' => 'nullable|numeric',
        ]);


        $this->updateProduct($request);
        return redirect()->route('viewproducts')->with('success', trans('msg.prod_added'));
    }
    ////////////////////////////////////// MULTIPLE IMAGE UPLOAD UPDATAE ////////////////////////////////////////


    /**
     * This function is used to update multiple images to product details
     * 
     * @method POST product/image/update
     * @param Request $request
     * @return Array 
     */

    public function MultiImageUpdate(Request $request)
    {

        $notification = $this->updateMultiImage($request);

        return redirect()->route('viewproducts')->with($notification);
    } // end mehtod 



    /**
     * This function is used to change status product details
     * 
     * @method GET product/inactive
     * @param String $id
     * @return Array 
     */
    public function ProductInactive($id)
    {

        $notification = $this->inactiveProduct($id);
        return redirect()->route('viewproducts')->with($notification);
    } // End method


    /**
     * This function is used to change status product details
     * 
     * @method GET product/active
     * @param String $id
     * @return Array 
     */
    public function ProductActive($id)
    {

        $notification = $this->activeProduct($id);
        return redirect()->route('viewproducts')->with($notification);
    } // End method

    /**
     * This function is used to delete product details
     * 
     * @method GET product/delete
     * @param String $id
     * @return Render
     */

    public function ProductDelete($id)
    {

        $this->deleteProduct($id);
        return redirect()->route('viewproducts')->with('success', 'Product is deleted');
    }


    //////////////////////// Import Product Functions /////////////////////////////////////

    public function index()
    {
        $date1 = Carbon::createFromFormat('m/d/Y H:i:s', '12/01/2020 10:20:00');
        $date2 = Carbon::createFromFormat('m/d/Y H:i:s', '12/01/2020 10:20:00');

        $result = $date1->lte($date2);
        var_dump($result);
    }

    public function ImportForm()
    {
        return view('/import-form');
    } // End Function

    // Product Import Export Begins

    public function ImportProduct(Request $request)
    {
        Excel::import(new ProductImport, $request->file);

        return view('/import-form');
        // return "Products are imported successfully!";
    }


    public function exportProductIntoExcel()
    {
        return Excel::download(new ProductExport, 'product.xlsx');
    }



    public function MultiImgImport(Request $request)
    {
        Excel::import(new MultiImgImport, $request->file);
        return back()->with('success', 'Multi images imported successfully.');
    }


    public function exportMultiImg()
    {
        return Excel::download(new MultiImgExport, 'multi_img.xlsx');
    }



    // public function exportIntoCSV()
    // {
    //     return Excel::download(new ProductExport, 'productlist.csv');
    // }


     //PRODUCT IMAGE IMPORT / EXPORT FUNCTIONS

    public function importImageProducts(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new ProductsImageImport, $request->file('file'));

        return back()->with('success', 'Product images updated successfully.');
    }


    public function exportImageProducts()
    {
        return Excel::download(new ProductsImageExport, 'productsimage_export.xlsx');
    }

}