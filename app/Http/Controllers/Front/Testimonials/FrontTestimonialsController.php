<?php

namespace App\Http\Controllers\Front\Testimonials;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use GuzzleHttp\Psr7\Response;
use App\Models\TestimonialList;
use App\Models\TestimonialClient;
use App\Http\Controllers\Controller;

class FrontTestimonialsController extends Controller
{
    public function index(Request $request){
        $data = Testimonial::where('status','active')
                                ->select([
                                        'banner_heading',
                                        'banner_image_path',
                                        'section_1_heading',
                                        'section_1_sub_heading',
                                        'section_1_yt_url',
                                        'section_1_image_path',
                                        'section_1_image_name',
                                        'status',

                                        'meta_title',
                                        'meta_keyword',
                                        'meta_description',
                                ])
                                ->first();
       $testimonial_list = TestimonialList::where('status','active')
                                    ->select([
                                                'id',
                                                'testimonial_name',
                                                'testimonial_location',
                                                'testimonial_description',
                                                'testimonial_rating',
                                                'testimonial_profile_image_path',
                                                'alt_text_profile_image'
                                            ])
                                    ->orderBy('id','desc')
                                    ->get();
         $testimonial_clients = TestimonialClient::where('status','active')
                                            ->select('id','testimonial_client_image_path','alt_text',)
                                            ->orderBy('id','desc')
                                            ->get();

        return view('Front.testimonials',compact('data','testimonial_list','testimonial_clients'));    
    }
}
