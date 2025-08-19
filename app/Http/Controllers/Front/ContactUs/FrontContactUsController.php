<?php

namespace App\Http\Controllers\Front\ContactUs;

use Illuminate\Http\Request;
use App\Models\ContactUsEnqury;
use App\Models\GeneralSettings;
use App\Http\Controllers\Controller;

class FrontContactUsController extends Controller
{ 
    public function index(Request $request){
        $data = GeneralSettings::where('status','active')
                            ->select([
                                'banner_heading',
                                'banner_image_path',
                                'banner_image_name',

                                'contact_heading',
                                'contact_sub_heading',
                                'contact_description',
                                'opening_hr',
                                'closing_time',
                                'email',
                                'mobile',
                                'address',
                                'map_link',

                                'facebook_url',
                                'linkedin_url',
                                'instagram_url',
                                'twitter_url',

                                'support_heading',
                                'support_helpline_no',
                                'support_button_name',
                                'support_button_url',
                                'support_image_path',
                                'support_image_name',

                            ])
                            ->first();
        return view('Front.contact-us',compact('data'));
    }

    public function ContactUsAction(Request $request){
        
         $request->validate([
            'name'    => 'required|string|min:2|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'required|digits_between:10,15',
            'subject' => 'required|string|min:3|max:255',
            'message' => 'required',
            //'captcha' => 'required'
        ]);
        
        $input = $request->all();
        ContactUsEnqury::create($input);
        return back()->with('success', 'Your message has been sent successfully.');

    }
}
