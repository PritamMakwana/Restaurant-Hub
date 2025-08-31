<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FooterDetails;
use Illuminate\Support\Carbon;
use Intervention\Image\Facades\Image;

class FooterDetailsController extends Controller
{
    public function CompanyDetails()
    {
        $companydetail = FooterDetails::find(1);
        return view('backend.footerdetails.companydetails', compact('companydetail'));
    } // End Method


    public function AddHeaderFooter()
    {
        $companydetail = FooterDetails::find(1);


        return view('backend.footerdetails.addheaderfooter', compact('companydetail'));
    } //End 


    public function AddHeaderFooterStore(Request $request)
    {

        $image = $request->file('platform_logo');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        $path = public_path('upload/platformlogo/' . $name_gen);
        Image::make($image)->resize(320, 70)->save($path);
        $save_url = 'upload/platformlogo/' . $name_gen;


        FooterDetails::insert([

            'platform_logo' => $save_url,
            'company_name' => $request->company_name,
            'street_name' => $request->street_name,
            'postcode_city' => $request->postcode_city,
            'tel_number' => $request->tel_number,
            'email' => $request->email,
            'company_registernr' => $request->company_registernr,
            'vat_nr' => $request->vat_nr,
            'edition_year' => $request->edition_year,
            'terms_condition' => $request->terms_condition,
            'privacy_policy' => $request->privacy_policy,
            'takeaway_delivery_info' => $request->takeaway_delivery_info,
            'title' => $request->title,
            'meta_des' => $request->meta_des,
            'bannertext_header1' => $request->bannertext_header1,
            'bannertext_header2' => $request->bannertext_header2,
            'maindishes_courselText1' => $request->maindishes_courselText1,
            'maindishes_courselText2' => $request->maindishes_courselText2,
            'popular_restaurantText1' => $request->popular_restaurantText1,
            'popular_restaurantText2' => $request->popular_restaurantText2,
            'top_categories1' => $request->top_categories1,
            'top_categories2' => $request->top_categories2,
            'twitter' => $request->twitter,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'youtube' => $request->youtube,
            'tiktok' => $request->tiktok,
            'googlemap_link' => $request->googlemap_link,
            'powered_weblink' => $request->powered_weblink,
            'created_at' => Carbon::now(),

        ]);

        $notification = array(
            'message' => 'Header and Footer is isnserted successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    } // End Method


    public function ViewHeaderFooter()
    {
        $headerfooterdeatils = FooterDetails::get();

        return view('backend.footerdetails.headfooterview', compact('headerfooterdeatils'));
    }


    public function HeaderfooterEdit($id)
    {
        $headerfooter = FooterDetails::findOrFail($id);
        return view('backend.footerdetails.headerfooter_edit', compact('headerfooter'));
    } // End Method



    public function headerFooterUpdate(Request $request)
    {

        $headerfooterdetails_id = $request->id;
        $old_img = $request->old_image;

        if ($request->file('platform_logo')) {

            $image = $request->file('platform_logo');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $path = public_path('upload/platformlogo/' . $name_gen);
            Image::make($image)->resize(300, 90)->save($path);
            $save_url = 'upload/platformlogo/' . $name_gen;

            if (file_exists($old_img)) {
                unlink($old_img);
            }

            FooterDetails::findOrFail($headerfooterdetails_id)->update([

                'company_name' => $request->company_name,
                'street_name' => $request->street_name,
                'postcode_city' => $request->postcode_city,
                'tel_number' => $request->tel_number,
                'email' => $request->email,
                'company_registernr' => $request->company_registernr,
                'vat_nr' => $request->vat_nr,
                'edition_year' => $request->edition_year,
                'terms_condition' => $request->terms_condition,
                'privacy_policy' => $request->privacy_policy,
                'takeaway_delivery_info' => $request->takeaway_delivery_info,
                'title' => $request->title,
                'meta_des' => $request->meta_des,
                'bannertext_header1' => $request->bannertext_header1,
                'bannertext_header2' => $request->bannertext_header2,
                'maindishes_courselText1' => $request->maindishes_courselText1,
                'maindishes_courselText2' => $request->maindishes_courselText2,
                'popular_restaurantText1' => $request->popular_restaurantText1,
                'popular_restaurantText2' => $request->popular_restaurantText2,
                'top_categories1' => $request->top_categories1,
                'top_categories2' => $request->top_categories2,
                'twitter' => $request->twitter,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
                'tiktok' => $request->tiktok,
                'googlemap_link' => $request->googlemap_link,
                'powered_weblink' => $request->powered_weblink,
                'platform_logo' => $save_url,

            ]);
            $notification = array(
                'message' => 'Data is Updated Successfully',
                'alert-type' => 'info'
            );

            return redirect()->back()->with($notification);
        } else {

            FooterDetails::findOrFail($headerfooterdetails_id)->update([

                'company_name' => $request->company_name,
                'street_name' => $request->street_name,
                'postcode_city' => $request->postcode_city,
                'tel_number' => $request->tel_number,
                'email' => $request->email,
                'company_registernr' => $request->company_registernr,
                'vat_nr' => $request->vat_nr,
                'edition_year' => $request->edition_year,
                'terms_condition' => $request->terms_condition,
                'privacy_policy' => $request->privacy_policy,
                'takeaway_delivery_info' => $request->takeaway_delivery_info,
                'title' => $request->title,
                'meta_des' => $request->meta_des,
                'bannertext_header1' => $request->bannertext_header1,
                'bannertext_header2' => $request->bannertext_header2,
                'maindishes_courselText1' => $request->maindishes_courselText1,
                'maindishes_courselText2' => $request->maindishes_courselText2,
                'popular_restaurantText1' => $request->popular_restaurantText1,
                'popular_restaurantText2' => $request->popular_restaurantText2,
                'top_categories1' => $request->top_categories1,
                'top_categories2' => $request->top_categories2,
                'twitter' => $request->twitter,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
                'tiktok' => $request->tiktok,
                'googlemap_link' => $request->googlemap_link,
                'powered_weblink' => $request->powered_weblink,
            ]);
            $notification = array(
                'message' => 'Data is updated Without Image Successfully',
                'alert-type' => 'info'
            );

            return redirect()->back()->with($notification);
        } // end else 
    } // end method 





    public function TermsConditions()
    {
        $companydetail = FooterDetails::find(1);
        return view('frontend.body.termsandconditions', compact('companydetail'));
    }

    public function PrivacyPolicy()
    {
        $companydetail = FooterDetails::find(1);
        return view('frontend.body.privacypolicy', compact('companydetail'));
    }

    public function TakeAwayDeliveryInfo()
    {
        $companydetail = FooterDetails::find(1);
        return view('frontend.body.takeawaydeliveryinfo', compact('companydetail'));
    }
}
