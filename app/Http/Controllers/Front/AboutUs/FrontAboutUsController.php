<?php

namespace App\Http\Controllers\Front\AboutUs;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Portfolio;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class FrontAboutUsController extends Controller
{
    public function index(Request $request){
        $data = About::where('status','active')
                    ->select([
                                'banner_heading',
                                'banner_image_path',
                                'banner_image_name',
                                'section_1_heading',
                                'section_1_sub_heading',
                                'section_1_description',
                                'section_1_center_image_path',
                                'section_1_center_image_name',
                                's1_c1_heading',
                                's1_c1_description',
                                's1_c2_heading',
                                's1_c2_description',
                                's1_c3_heading',
                                's1_c3_description',
                                'section_2_top_heading',
                                'section_2_heading',
                                'section_2_description',
                                's2_before_image_path',
                                's2_before_image_name',
                                's2_after_image_path',
                                's2_after_image_name',
                                's3_portfolio_heading',
                                's3_portfolio_sub_heading',
                                's4_process_heading',
                                's4_process_sub_heading',
                                's4_process_c1_heading',
                                's4_process_c1_description',
                                's4_process_c1_image_path',
                                's4_process_c1_image_name',
                                's4_process_c2_heading',
                                's4_process_c2_description',
                                's4_process_c2_image_path',
                                's4_process_c2_image_name',
                                's4_process_c3_heading',
                                's4_process_c3_description',
                                's4_process_c3_image_path',
                                's4_process_c3_image_name',
                                's4_process_c4_heading',
                                's4_process_c4_description',
                                's4_process_c4_image_path',
                                's4_process_c4_image_name',
                                's5_our_team_heading',
                                's5_our_team_sub_heading',
                                'meta_title',
                                'meta_keyword',
                                'meta_description',
                                 'alt_text_banner',
                                'alt_text_s1_center_image',
                                'alt_text_s2_before_image',
                                'alt_text_s2_after_image',
                                'alt_text_process_c1_image',
                                'alt_text_process_c2_image',
                                'alt_text_process_c3_image',
                                'alt_text_process_c4_image',
                ])->first();
        $portfolios = Portfolio::join('portfolio_categories', 'portfolios.category', '=', 'portfolio_categories.id')
                    ->where('portfolios.status', 'active')
                    ->where('portfolio_categories.status', 'active')
                    ->select([
                        'portfolios.portfolio_heading',
                        'portfolios.overview_heading',
                        'alt_text_portfolio_image',
                        'portfolios.slug_url',
                        'portfolios.portfolio_image_path',
                        'portfolio_categories.category as category_name', // Include readable category name
                    ])
                    ->orderBy('portfolios.id', 'desc')
                    ->limit(10)
                    ->get()
                    ->toArray();

        $team_members = TeamMember::where('status','active')
                            ->select([
                                'name',
                                'designation',
                                'facebook_url',
                                'instagram_url',
                                'twitter_url',
                                'linkedin_url',
                                'profile_image_path',
                                'alt_text_profile_image',
                                
                            ])
                            ->orderBy('id','desc')
                            ->limit(10)
                            ->get();
        return view('Front.about-us',compact('data','portfolios','team_members'));
    }
}
