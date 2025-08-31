<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\SubSubCategory;


class SubCategoryController extends Controller
{
    public function SubCategoryView(){

        //To get from another data table we use following command 
        //$categories = Category::orderBy('category_name_en','ASC')->get();
        $categories = Category::orderBy('category_name_en','ASC')->get();

        $subcategory = SubCategory::latest()->get();
        
        //$categories = Category::latest()->get(); - with out paginate
        //$categories = DB::table('categories')->latest()->paginate(3);
        
        
        return view('backend.category.subcategory_view', compact('subcategory','categories'));

    }  // End Method


    public function SubCategoryStore(Request $request){

        $request->validate([
            'category_id' => 'required',
            'subcategory_name_en' => 'required',
            'subcategory_name_nl' => 'required',
        ],[
            'category_id.required' => 'Please Select Any Option',
            'subcategory_name_en.required' => 'Enter Subcategory in English Name',
        ]);

        SubCategory::insert([
            'category_id' => $request->category_id,
            'subcategory_name_en' => $request->subcategory_name_en,
            'subcategory_name_nl' => $request->subcategory_name_nl,
            'subcategory_slug_en' => strtolower(str_replace(' ','-',$request->subcategory_name_en)),
            'subcategory_slug_nl' => strtolower(str_replace(' ','-',$request->subcategory_name_nl)),
            
            
        ]);
                  
        return redirect()->route('view.subcategory')->with('success','Sub Categories is added');

       // return redirect()->back()->with('success', 'Category is added successfully');

    } // End Method


    public function SubCategoryEdit($id){
        $categories = Category::orderBy('category_name_en','ASC')->get();
        $subcategory = SubCategory::findOrFail($id);
    
        return view('backend.category.subcategory_edit',compact('subcategory','categories'));
    } // End Method


    public function SubCategoryUpdate(Request $request){
        $subcat_id = $request->id;
        // $old_img = $request->old_image;
        
        SubCategory::findOrFail($subcat_id)->update([
            'category_id' => $request->category_id,
            'subcategory_name_en' => $request->subcategory_name_en,
            'subcategory_name_nl' => $request->subcategory_name_nl,
            'subcategory_slug_en' => strtolower(str_replace(' ','-',$request->subcategory_name_en)),
            'subcategory_slug_nl' => strtolower(str_replace(' ','-',$request->subcategory_name_nl)),
                        
        ]);
                  
        return redirect()->route('view.subcategory')->with('success','Sub Category is updated successfully');

       } // End Method            



    public function SubCategoryDelete($id){

        SubCategory::findOrFail($id)->delete();
        return redirect()->route('view.subcategory')->with('success','Sub Category is deleted');
    }

    //////////////////////////////////// That is for SUB -> SUBCATEGORY

    public function SubSubCategoryView(){


//To get from another data table we use following command 


    $categories = Category::orderBy('category_name_en','ASC')->get();
    $sub_sub_categories = SubSubCategory::latest()->paginate(5);

    return view('backend.category.sub_subcategory_view', compact('sub_sub_categories','categories'));

}  // End Method


public function GetSubCategory($category_id){

    return "ok";
    $subcat = SubCategory::where('category_id',$category_id)->orderBy('subcategory_name_en','ASC')->get();
    return json_encode($subcat);
} //End Method


public function SubSubCategoryStore(Request $request){

    SubSubCategory::insert([
        'category_id' => $request->category_id,
        'subcategory_id' => $request->subcategory_id,
        'subsubcategory_name_en' => $request->subsubcategory_name_en,
        'subsubcategory_name_nl' => $request->subsubcategory_name_nl,
        'subsubcategory_slug_en' => strtolower(str_replace(' ','-',$request->subsubcategory_slug_en)),
        'subsubcategory_slug_nl' => strtolower(str_replace(' ','-',$request->subsubcategory_slug_nl)),
        'subsubcategory_des_en' =>$request->subsubcategory_des_en,
        'subsubcategory_des_nl' =>$request->subsubcategory_des_nl,
        
    ]);
              
    return redirect()->back()->with('success','Sub SubCategory is inserted');

   // return redirect()->back()->with('success', 'Category is added successfully');

} // End Method

public function SubSubCategoryEdit($id) {
    $categories = Category::orderBy('category_name_en','ASC')->get();
    $subcategories = SubCategory::orderBy('subcategory_name_en','ASC')->get();
    $subsubcategories = SubSubCategory::findOrFail($id);
    
    return view('backend.category.sub_subcategory_edit',compact('categories','subcategories','subsubcategories'));
} // End function


public function SubSubCategoryUpdate(Request $request){

    $subsubcat_id = $request->id;
    // $old_img = $request->old_image;
    
    SubSubCategory::findOrFail($subsubcat_id)->update([
        'category_id' => $request->category_id,
        'subcategory_id' => $request->subcategory_id,
        'subsubcategory_name_en' => $request->subsubcategory_name_en,
        'subsubcategory_name_nl' => $request->subsubcategory_name_nl,
        'subcategory_slug_en' => strtolower(str_replace(' ','-',$request->subsubcategory_name_en)),
        'subsubcategory_slug_nl' => strtolower(str_replace(' ','-',$request->subsubcategory_name_nl)),
        'subsubcategory_des_en' =>$request->subsubcategory_des_en,
        'subsubcategory_des_nl' =>$request->subsubcategory_des_nl,

                   
    ]);
              
    return redirect()->route('all.subsubcategory')->with('success','Sub SubCategory is updated successfully');


} // End method

public function SubSubCategoryDelete($id){

    SubSubCategory::findOrFail($id)->delete();
    return redirect()->bac()->with('success','Sub Category is deleted');
}


  /**
     * This function is used to fetch subcategory
     * 
     * @method GET subsubcategory/subcategory/ajax
     * @param String $categoryId
     * @return Json 
     */

public function SubSubCategoryAjax($categoryId)
{

    $subCategory = SubCategory::where("category_id", $categoryId)->get();

    return response()->json(['subCategory' => $subCategory]);
}



}
