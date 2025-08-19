<?php

namespace App\Http\Controllers\Front\Blogs;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogBanner;
use App\Models\GeneralSettings;
use Illuminate\Http\Request;

class FrontBlogsController extends Controller
{
     public function index(Request $request){
        $data = BlogBanner::where('status','active')
                            ->select([
                                'blog_banner_heading',
                                'blog_banner_image_path',
                                'blog_banner_image_name',
                                'alt_text'
                            ])
                            ->first();
        $blog_data = Blog::where('status','active')
                                ->select([
                                'heading',
                                'date',
                                'added_by',
                                'slug_url',
                                'short_description',
                                'long_description',
                                 'blog_image_path',
                                'blog_image_name',
                                'alt_text'
                                ])
                            ->orderBy('id','desc')
                            ->paginate(6);
        return view('Front.blogs',compact('data','blog_data'));
    }

    public function BlogDetails($slug){
        $data = BlogBanner::where('status','active')
                            ->select([
                                'blog_banner_heading',
                                'blog_banner_image_path',
                                'blog_banner_image_name',
                                'alt_text'
                            ])
                            ->first();
        $blog_details = Blog::where('status','active')
                            ->select([
                            'id',
                            'heading',
                            'date',
                            'added_by',
                            'slug_url',
                            'short_description',
                            'long_description',
                            'alt_text',

                            'meta_title',
                            'meta_keyword',
                            'meta_description',

                            'blog_image_path',
                            'blog_image_name',
                            ])
                        ->where('slug_url',$slug)
                        ->first();
        
        $metadata = Blog::where('status','active')->select('meta_title','meta_description','meta_keyword')->where('slug_url',$slug)->first();
        
        if(empty($blog_details->id)){
            return redirect('/')->with('error','Sorry, No data found.');
        }
        
        $recent_blogs = Blog::where('status','active')
                                ->where('id','!=',$blog_details->id)
                                ->select(['heading',
                                        'date',
                                        'added_by',
                                        'slug_url',
                                        'short_description',
                                        'long_description',
                                        'alt_text',

                                        'meta_title',
                                        'meta_keyword',
                                        'meta_description',

                                        'blog_image_path',
                                        'blog_image_name',
                                        ])
                                ->orderBy('id','desc')
                                ->limit(3)
                                ->get();
        $current_id = $blog_details->id;
        $next_url_data = Blog::select([
                                        'id',
                                        'heading',
                                        'date',
                                        'added_by',
                                        'slug_url',
                                ])
                                ->where('status','active')
                                ->where('id','<',$current_id)
                                ->first();
        $prev_url_data = Blog::select([
                                    'id',
                                    'heading',
                                    'date',
                                    'added_by',
                                    'slug_url',
                                ])
                                ->where('status','active')
                                ->where('id','>',$current_id)
                                ->first();
        $general_setting_data = GeneralSettings::select([
                                    'support_heading',
                                    'support_helpline_no',
                                    'support_button_name',
                                    'support_button_url',
                                    'support_image_path',
                                    'alt_text_banner',
                                    'alt_text_support_image',
                                ])
                                ->where('status','active')
                                ->first();
        return view('Front.blog-details',compact('data','metadata','blog_details','recent_blogs','prev_url_data','next_url_data','general_setting_data'));
    }
}
