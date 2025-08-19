<?php

namespace App\Http\Controllers\Front\Services;

use App\Models\Services;
use App\Models\ServiceFAQs;
use Illuminate\Http\Request;
use App\Models\ServiceImages;
use App\Models\GeneralSettings;
use App\Http\Controllers\Controller;

class FrontServicesController extends Controller
{
    public function ServiceDetails($slug){
        $service_list = Services::where('status','active')
                                ->select([
                                    'id',
                                    'service_name',
                                    'slug_url',
                                ])
                                ->orderBy('service_name','asc')
                                ->get();
        $service_details = Services::where('status','active')
                        ->where('slug_url',$slug)
                        ->select([
                            'id',
                            'service_name',
                            'slug_url',
                            'description_1',
                            'description_2',
                            'key_point',
                            'banner_image_path',
                            'banner_image_name',
                            'service_image_path',
                            'service_image_name',

                            'faq_heading',
                            'faq_description',
                            
                            'alt_text',
                            'alt_text_banner',

                            'meta_title',
                            'meta_keyword',
                            'meta_description',
                        ])
                        ->first();
        if(empty($service_details->id)){
            return redirect('/')->with('error', 'This service does not exist');
        }
        $service_images = ServiceImages::where('status','active')
                        ->where('service_id',$service_details->id)
                        ->select([
                            'service_id',
                            'service_s2_image_path',
                            'service_s2_image_name',
                            'alt_text',
                        ])
                        ->orderBy('id','desc')
                        ->get();
        $service_faq = ServiceFAQs::where('status','active')
                        ->where('service_id',$service_details->id)
                        ->select([
                            'service_id',
                            'faq_question',
                            'faq_answer',
                        ])
                        ->orderBy('id','desc')
                        ->get();
        $general_setting_data = GeneralSettings::select([
                                    'support_heading',
                                    'support_helpline_no',
                                    'support_button_name',
                                    'support_button_url',
                                    'support_image_path',
                                ])
                                ->where('status','active')
                                ->first();
        $back_slug = $slug;
        return view('Front.services',compact('back_slug','service_details','service_images','service_faq','general_setting_data','service_list'));                                
        
    }
}
