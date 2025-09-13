<?php

namespace App\Http\Controllers\Front\Home;

use App\Models\Blog;
use App\Models\Home;
use App\Models\Services;
use App\Models\HomeAbout;
use App\Models\Portfolio;
use App\Models\LegalPages;
use App\Models\HomeChooseUs;
use Illuminate\Http\Request;
use App\Mail\BookConsultMail;
use App\Models\TestimonialList;
use App\Models\PortfolioCategory;
use App\Models\TestimonialClient;
use App\Http\Controllers\Controller;
use App\Mail\BookConsultUserMail;
use App\Models\Master\General_setting;
use Illuminate\Support\Facades\Mail;
use DB;
class FrontHomeController extends Controller
{
    public function index(){
       $data = Home::where('status', 'active')
                ->select([
                    's1_banner_heading',
                    's1_banner_sub_heading',
                    's1_banner_button_name',
                    's1_banner_button_url',
                    's1_banner_media_path',
                    's1_banner_media_name',
                    's2_banner_heading',
                    's2_banner_sub_heading',
                    's2_banner_button_name',
                    's2_banner_button_url',
                    's2_banner_media_path',
                    's2_banner_media_name',
                    's3_banner_heading',
                    's3_banner_sub_heading',
                    's3_banner_button_name',
                    's3_banner_button_url',
                    's3_banner_media_path',
                    's3_banner_media_name',
                    's5_process_heading',
                    's5_process_sub_heading',
                    's6_feedback_heading',
                    's6_feedback_sub_heading',
                    's7_call_heading',
                    's7_call_sub_heading',
                    's7_button_name',
                    's7_button_url',
                    's7_call_image_path',
                    's7_call_image_name',
                    's8_blog_heading',
                    's8_blog_sub_heading',
                    'meta_title',
                    'meta_keyword',
                    'meta_description',
                    'status',

                    'alt_text_s1_banner',
                    'alt_text_s2_banner',
                    'alt_text_s3_banner',
                    'alt_text_s7_call_image_path',
                ])
                ->first();

                $about_us = HomeAbout::where('status', 'active')
                                ->select([
                                    'id',
                                    's2_aboutus_top_heading',
                                    's2_aboutus_heading',
                                    's2_aboutus_description',
                                    's2_aboutus_card_name',
                                    's2_aboutus_main_path',
                                    's2_aboutus_main_name',
                                    's2_aboutus_card_image_path',
                                    's2_aboutus_card_image_name',
                                    's2_aboutus_category_c1_heading',
                                    's2_aboutus_category_c1_image_path',
                                    's2_aboutus_category_c1_image_name',
                                    's2_aboutus_category_c2_heading',
                                    's2_aboutus_category_c2_image_path',
                                    's2_aboutus_category_c2_image_name',
                                    's2_aboutus_category_c3_heading',
                                    's2_aboutus_category_c3_image_path',
                                    's2_aboutus_category_c3_image_name',
                                    's2_aboutus_category_c4_heading',
                                    's2_aboutus_category_c4_image_path',
                                    's2_aboutus_category_c4_image_name',
                                    's2_aboutus_counter_c1_name',
                                    's2_aboutus_counter_c1_count',
                                    's2_aboutus_counter_c1_image_path',
                                    's2_aboutus_counter_c1_image_name',
                                    's2_aboutus_counter_c2_name',
                                    's2_aboutus_counter_c2_count',
                                    's2_aboutus_counter_c2_image_path',
                                    's2_aboutus_counter_c2_image_name',
                                    's2_aboutus_counter_c3_name',
                                    's2_aboutus_counter_c3_count',
                                    's2_aboutus_counter_c3_image_path',
                                    's2_aboutus_counter_c3_image_name',
                                    's2_aboutus_counter_c4_name',
                                    's2_aboutus_counter_c4_count',
                                    's2_aboutus_counter_c4_image_path',
                                    's2_aboutus_counter_c4_image_name',
                                    's3_service_heading',
                                    's3_service_sub_heading',
                                    'status',

                                    'alt_text_s2_aboutus_main',
                                    'alt_text_s2_aboutus_card',
                                    'alt_text_s2_aboutus_category_c1_image',
                                    'alt_text_s2_aboutus_category_c2_image',
                                    'alt_text_s2_aboutus_category_c3_image',
                                    'alt_text_s2_aboutus_category_c4_image',

                                    'alt_text_s2_aboutus_counter_c1_image',
                                    'alt_text_s2_aboutus_counter_c2_image',
                                    'alt_text_s2_aboutus_counter_c3_image',
                                    'alt_text_s2_aboutus_counter_c4_image',

                                ])
                                ->first();

        $what_we_do = HomeChooseUs::where('status','active')
                                    ->select([
                                                'id',
                                                's4_chooseus_top_heading',
                                                's4_chooseus_heading',
                                                's4_chooseus_description',
                                                's4_chooseus_button_name',
                                                's4_chooseus_button_url',
                                                's4_chooseus_center_image_path',
                                                's4_chooseus_center_image_name',
                                                's4_chooseus_c1_heading',
                                                's4_chooseus_c1_description',
                                                's4_chooseus_c1_image_path',
                                                's4_chooseus_c1_image_name',
                                                's4_chooseus_c2_heading',
                                                's4_chooseus_c2_description',
                                                's4_chooseus_c2_image_path',
                                                's4_chooseus_c2_image_name',
                                                's4_chooseus_c3_heading',
                                                's4_chooseus_c3_description',
                                                's4_chooseus_c3_image_path',
                                                's4_chooseus_c3_image_name',
                                                's4_chooseus_c4_heading',
                                                's4_chooseus_c4_description',
                                                's4_chooseus_c4_image_path',
                                                's4_chooseus_c4_image_name',
                                                's4_chooseus_c5_heading',
                                                's4_chooseus_c5_description',
                                                's4_chooseus_c5_image_path',
                                                's4_chooseus_c5_image_name',
                                                's4_chooseus_c6_heading',
                                                's4_chooseus_c6_description',
                                                's4_chooseus_c6_image_path',
                                                's4_chooseus_c6_image_name',
                                                'status',


                                                'alt_text_s4_chooseus_center_image',
                                                'alt_text_s4_chooseus_c1_image',
                                                'alt_text_s4_chooseus_c2_image',
                                                'alt_text_s4_chooseus_c3_image',
                                                'alt_text_s4_chooseus_c4_image',
                                                'alt_text_s4_chooseus_c5_image',
                                                'alt_text_s4_chooseus_c6_image',
                                            ])
                                    ->first();
        // $portfolio_categories = PortfolioCategory::where('status','active')
        //                             ->select(
        //                                 'id','category'
        //                             )
        //                             ->orderBy('id','desc')
        //                             ->limit(4)
        //                             ->get();

        $portfolio_categories = DB::table('portfolio_categories')
                ->join('portfolios', 'portfolio_categories.id', '=', 'portfolios.category')
                ->where('portfolio_categories.status', 'active')
                ->where('portfolios.status', 'active')
                ->select(
                    'portfolio_categories.id',
                    'portfolio_categories.category',
                    'portfolios.category as cat_id'

                )
                ->groupBy('portfolio_categories.id',)
                ->groupBy('portfolio_categories.category')
                ->groupBy('cat_id')
                ->orderBy('portfolio_categories.id', 'desc')
                ->limit(4) // Limits to 4 joined rows, not 4 categories
                ->get();

        $testimonials = TestimonialList::where('status','active')
                                    ->select([
                                                'id',
                                                'testimonial_name',
                                                'testimonial_location',
                                                'testimonial_description',
                                                'testimonial_rating',
                                                'testimonial_profile_image_path',
                                                'testimonial_profile_image_name',
                                                'created_ip_address',
                                                'modified_ip_address',
                                                 'alt_text_profile_image',
                                            ])
                                    ->orderBy('id','desc')
                                    ->limit(8)
                                    ->get();
        $testimonial_clients = TestimonialClient::where('status','active')
                                            ->select('id','testimonial_client_image_path')
                                            ->orderBy('id','desc')
                                            ->get();
        $portfolios = Portfolio::join('portfolio_categories', 'portfolios.category', '=', 'portfolio_categories.id')
                            ->where('portfolios.status', 'active')
                            ->where('portfolio_categories.status', 'active')
                            ->select([
                                'alt_text_portfolio_image',
                                'portfolios.portfolio_heading',
                                'portfolios.overview_heading',
                                'portfolios.slug_url',
                                'portfolios.portfolio_image_path',
                                'portfolio_categories.category as category_name', // Add category name from joined table
                            ])
                            ->orderBy('portfolios.id', 'desc')
                            ->limit(6)
                            ->get();

                            
        $blogs = Blog::where('status','active')
                    ->select([
                                'id',
                                'heading',
                                'date',
                                'added_by',
                                'slug_url',
                                'short_description',
                                'blog_image_path',
                                'blog_image_name',
                                'alt_text',
                            ])
                    ->orderBy('id','desc')
                    ->limit(4)
                    ->get();
        $service_list = Services::where('status','active')
                                ->select([
                                    'id',
                                    'service_name',
                                    'slug_url',
                                    'service_image_path',
                                    'description_1',
                                    'alt_text',
                                    'alt_text_banner',
                                ])
                                ->orderBy('id','desc')
                                ->limit(6)
                                ->get();
        return view('Front.index',compact('data','about_us','what_we_do','portfolio_categories','testimonials','blogs','testimonial_clients','portfolios','service_list'));
    }

    public function TermsCondition(){
        $data = LegalPages::where('status','active')->where('page_name','terms_and_conditions')->first();
        return view('Front.terms-condition',compact('data'));
        
    }

    public function privacyPolicy(){
        $data = LegalPages::where('status','active')->where('page_name','privacy_policy')->first();
        return view('Front.privacy-policy',compact('data'));
        
    }

    public function BookConsultMailAction(Request $request){

        $input = $request->all();
        unset($input['captcha']);
        unset($input['_token']);
        $setting = General_setting::where('status', 'active')->orderBy('id', 'desc')->first();
        $details = [
            'title' => 'Book A Consult - COMMUNIQUE INDIA',
            'body' => 'New Book Consult mail  received',
            'table_data' => $input,
            'service_type' => $input['service_type'],
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $input['phone'],
            'society_name' => $input['society_name'],
            'address' => $input['address'],

            'area' => $input['area'],
            'flat_size' => $input['flat_size'],
            'flat_size_other' => $input['flat_size_other'],
            
            'date_time' => date('d M Y h:i A'),
            'foot_mail' => !empty($setting->email)?$setting->email:''
        ];
        
        
        if(!empty($setting->email)){
            Mail::to($setting->email)->send(new BookConsultMail($details));
        }
        Mail::to($request->email)->send(new BookConsultUserMail($details));

        return redirect()->back()->with('success','Enquiry sent successfully. We will get back to you soon.');
    }

    public function get_port_f(Request $request){

          $category_id = $request->category_id;
        $data_id = $request->data_id;
        $data_sortby = $request->data_sortby;

        $port_data = Portfolio::join('portfolio_categories', 'portfolios.category', '=', 'portfolio_categories.id')
        ->where('portfolios.status', 'active')
        ->where('portfolio_categories.status', 'active')
        ->when(!empty($category_id), function ($query) use ($category_id) {
            return $query->where('portfolios.category', $category_id);
        })
        ->orderBy('portfolios.id', 'desc')
        ->select([
            'portfolios.category',
            'portfolio_categories.category as category_name',
            'portfolios.portfolio_heading',
            'portfolios.overview_heading',
            'portfolios.slug_url',
            'portfolios.banner_image_path',
            'portfolios.portfolio_image_path',
            'alt_text_portfolio_image',
        ])
        ->get();

        $html = '';

        if (!$port_data->isEmpty()) {
            foreach ($port_data as $value) {

                $portfolio_image_path = !empty($value->portfolio_image_path) ? url('/') . Storage::url($value->portfolio_image_path) : '';
                $portfolio_heading = !empty($value->portfolio_heading) ? $value->portfolio_heading : '';
                $overview_heading = !empty($value->overview_heading) ? $value->overview_heading : '';
                $details_url = url('portfolio-details/' . $value->slug_url);
                $category_name = !empty($value->category_name) ? $value->category_name : '';
                $alt_text_portfolio_image = !empty($value->alt_text_portfolio_image) ?$value->alt_text_portfolio_image:'';
                

                $html .= '
                
                     <article class="pbmit-portfolio-style-3 col-md-4 bedroom" style="position: absolute; left: 0px; top: 0px;">
                            <div class="pbminfotech-post-content" bis_skin_checked="1">
                                <div class="pbmit-featured-img-wrapper" bis_skin_checked="1">
                                    <div class="pbmit-featured-wrapper" bis_skin_checked="1">
                                        <img src="' . $portfolio_image_path . '" class="img-fluid" alt="portfolio-01">
                                    </div>
                                </div>
                                <div class="pbminfotech-box-content" bis_skin_checked="1">
                                    <div class="pbminfotech-titlebox" bis_skin_checked="1">
                                        <div class="pbmit-port-cat" bis_skin_checked="1">
                                            <a href="' . $details_url . '" rel="tag">' . $category_name . '</a>
                                        </div>
                                        <h3 class="pbmit-portfolio-title">
                                            <a href="' . $details_url . '">' . $portfolio_heading . '</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="pbmit-portfolio-btn" bis_skin_checked="1">
                                    <a href="' . $details_url . '">
                                        <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                    </a>
                                </div>
                                <a class="pbmit-link" href="' . $details_url . '"></a>
                            </div>
                        </article>

                ';
            }
        }

       
    }
}
