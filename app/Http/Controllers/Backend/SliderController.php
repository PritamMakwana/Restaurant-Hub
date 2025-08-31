<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Carbon\Carbon;
use Image;


class SliderController extends Controller
{

    public function MainSliderView()
    {
        $sliders = Slider::latest()->get();
        return view('backend.slider.slidermain_view', compact('sliders'));
    } // End Method



    public function MainSliderStore(Request $request)
    {

        $request->validate([

            'slider' => 'required',
        ], [
            'slider.required' => 'Plz Select One Image',

        ]);
        // $save_url = saveImage($request->file('slider'), '/upload/slider');

        $image = $request->file('slider');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        $path = public_path('upload/slider/' . $name_gen);
        Image::make($image)->resize(1920, 1260)->save($path);
        $save_url = 'upload/slider/' . $name_gen;

       Slider::insert([
            'title' => $request->title,
            'slider_des' => $request->slider_des,
            'slider' => $save_url,

        ]);

        $notification = array(
            'message' => 'Slider Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
        //return view('backend.slider.slidermain_view');

    } // end method 


    public function MainSlideEdit($id)
    {
        $sliders = Slider::findOrFail($id);
        return View('backend.slider.slider_edit', compact('sliders'));
    } // End Method


    public function MainSlideUpdate(Request $request)
    {

        $slider_id = $request->id;
        $old_img = $request->old_image;

        if ($request->file('slider')) {

            $image = $request->file('slider');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/slider/' . $name_gen);
            Image::make($image)->resize(1920, 1260)->save($path);
            $save_url = 'upload/slider/' . $name_gen;

            if(file_exists($old_img)){
                unlink($old_img);
            }

            Slider::findOrFail($slider_id)->update([
                'title' => $request->title,
                'slider_des' => $request->slider_des,
                'slider' => $save_url,

            ]);

            $notification = array(
                'message' => 'Slider Updated Successfully',
                'alert-type' => 'info'
            );

            return redirect()->route('view-mainslider')->with($notification);
        } else {

            Slider::findOrFail($slider_id)->update([
                'title' => $request->title,
                'slider_des' => $request->slider_des,


            ]);

            $notification = array(
                'message' => 'Slider Updated Without Image Successfully',
                'alert-type' => 'info'
            );

            return redirect()->route('view-mainslider')->with($notification);
        } // end else 
    } // end method 



    public function MainSlideDelete($id)
    {

        $slider = Slider::findOrFail($id);
        @unlink($slider->slider);

        Slider::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Product is deleted successfully',
            'alert-type' => 'info'
        );

        return redirect()->route('view-mainslider')->with($notification);
    }


    public function SliderInActive($id)
    {

        Slider::findOrFail($id)->update(['status' => 0]);


        $notification = array(
            'message' => 'Slider Inactive Successful.',
            'alert-type' => 'info'
        );

        return redirect()->route('view-mainslider')->with($notification);
    } // End method



    public function SliderActive($id)
    {

        Slider::findOrFail($id)->update(['status' => 1]);


        $notification = array(
            'message' => 'Slider is activated Successful.',
            'alert-type' => 'info'
        );

        return redirect()->route('view-mainslider')->with($notification);
    } // End method

    public function ViewSliderDetails(Request $request)
    {

        Slider::findOrFail()->view([
            'slider' => $request->slider,
            'title' => $request->title,
            'slider_des' => $request->slider_des,
            'status' => $request->status,
        ]);


        return view('backend.slider.slider_details');
    } // End Method

}
