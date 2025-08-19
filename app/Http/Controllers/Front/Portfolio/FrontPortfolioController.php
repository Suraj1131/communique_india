<?php

namespace App\Http\Controllers\Front\Portfolio;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use App\Models\PortfolioBanner;
use App\Models\PortfolioCategory;
use App\Http\Controllers\Controller;
use App\Models\PortfolioImages;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Calculation\Category;
use DB;
class FrontPortfolioController extends Controller
{
    public function index(Request $request){
        $data = PortfolioBanner::where('status','active')
                        ->select([
                            'banner_heading',
                            'banner_image_path',
                            'banner_image_name',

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

        $portfolios = Portfolio::join('portfolio_categories', 'portfolios.category', '=', 'portfolio_categories.id')
                        ->where('portfolios.status', 'active')
                        ->select([
                            
                            'alt_text_portfolio_image',
                            'portfolios.portfolio_heading',
                            'portfolios.overview_heading',
                            'portfolios.slug_url',
                            'portfolios.portfolio_image_path',
                            'portfolio_categories.category as category_name', // Category name from related table
                        ])
                         ->where('portfolio_categories.status', 'active')
                        ->orderBy('portfolios.id','desc')
                        ->get();

        return view('Front.portfolio',compact('data','portfolio_categories','portfolios'));                                
    }
 
    public function GetPortfoliosByCategoryId(Request $request)
    {
        $category_id = $request->category_id;
        $data_id = $request->data_id;
        $data_sortby = $request->data_sortby;
        $index_page = !empty($request->index_page)?$request->index_page:'no';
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
                if($index_page=='yes'){
                    $html .= '
                                <article class="dyn-artical pbmit-portfolio-style-3 col-md-4 pf_'.str_replace(' ','_',$category_name).' cat_wise_port dyn-all" >
                                        <div class="pbminfotech-post-content" bis_skin_checked="1">
                                            <div class="pbmit-featured-img-wrapper" bis_skin_checked="1">
                                                <div class="pbmit-featured-wrapper" bis_skin_checked="1">
                                                    <img src="' . $portfolio_image_path . '" class="img-fluid" alt="'.$alt_text_portfolio_image.'">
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
                }else{
                    $html .= '
                                <article class="dyn-artical pbmit-ele-portfolio pbmit-portfolio-style-2 col-md-4 pf_'.str_replace(' ','_',$category_name).' cat_wise_port dyn-all">
                            
                                <a href="' . $details_url . '" class="d-block text-decoration-none text-dark">
                                    <div class="pbminfotech-post-content">
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="' . $portfolio_image_path . '" class="img-fluid" alt="'.$alt_text_portfolio_image.'">
                                            </div>
                                        </div>
                                        <div class="pbminfotech-box-content">
                                            <div class="pbminfotech-titlebox">
                                                <div class="pbmit-port-cat">
                                                    <a href="' . $details_url . '" rel="tag">' . $category_name . '</a>
                                                </div>
                                                <h3 class="pbmit-portfolio-title">
                                                    <a href="' . $details_url . '">' . $portfolio_heading . '</a>
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                </article>
                            ';
                }
                
            }
        }
        
        $status = !empty($html)?true:false;
        return response()->json([
            'status' => $status,
            'html' => !empty($html)?$html:'<h3 class="text-info">No Data Available',
            'data_id' => $data_id,
            'data_sortby' => $data_sortby,
        ]);
    }

    public function PortfolioDetails($slug){
        if(!empty($slug)){
            
            $portfolio_details = Portfolio::select([
                            'portfolios.id',
                            'portfolios.category',
                            'portfolio_categories.category as category_name', // Get category name from related table
                            'portfolios.portfolio_heading',
                            'portfolios.overview_heading',
                            'portfolios.slug_url',
                            'portfolios.description_1',
                            'portfolios.description_2',
                            'portfolios.banner_image_path',
                            'portfolios.banner_image_name',
                            'portfolios.portfolio_image_path',
                            'portfolios.portfolio_image_name',

                            'portfolios.architect',
                            'portfolios.client',
                            'portfolios.terms',
                            'portfolios.project_type',
                            'portfolios.strategy',
                            'portfolios.date',

                            'portfolios.section_3_heading',
                            'portfolios.section_3_description',
                            'portfolios.section_3_quote',
                            'portfolios.section_3_name',
                            'portfolios.section_3_video_path',
                            'portfolios.section_3_video_name',
                            'portfolios.section_3_video_yt_path',

                            'alt_text_portfolio_image',

                            'portfolios.meta_title',
                            'portfolios.meta_keyword',
                            'portfolios.meta_description',
                        ])
                        ->join('portfolio_categories', 'portfolios.category', '=', 'portfolio_categories.id')
                        ->where('portfolios.status', 'active')
                        ->where('portfolio_categories.status', 'active')
                        ->where('portfolios.slug_url', $slug)
                        ->orderBy('portfolios.id','desc')
                        ->first();

            if(!empty($portfolio_details->category)){
                $check_cat_exists = PortfolioCategory::select('id')
                                            ->where('status','active')
                                            ->where('id',$portfolio_details->category)
                                            ->first();
            }
            if(empty($check_cat_exists)){
                return redirect('portfolio')->with('error','No data found');
            }
            
            $portfolio_images = PortfolioImages::select([
                                            'portfolio_id',
                                            'portfolio_s2_image_path',
                                            'portfolio_s2_image_name',
                                            'alt_text',
                                        ])
                                        ->where('status','active')
                                        ->where('portfolio_id',$portfolio_details->id)
                                        ->orderBy('id','desc')
                                        ->get();
            $data = PortfolioBanner::select([
                                        'banner_heading',
                                        'banner_image_path',
                                        'banner_image_name',
                                        ])
                                        ->where('status','active')
                                        ->orderBy('id','desc')
                                        ->first();
            $current_id = $portfolio_details->id;
            $next_url_data = Portfolio::select([
                                    'id',
                                    'portfolio_heading',
                                    'overview_heading',
                                    'slug_url',
                                ])
                                ->where('status','active')
                                ->where('id','<',$current_id)
                                ->first();
             $prev_url_data = Portfolio::select([
                                    'id',
                                    'portfolio_heading',
                                    'overview_heading',
                                    'slug_url',
                                ])
                                ->where('status','active')
                                ->where('id','>',$current_id)
                                ->first();

            return view('Front.portfolio-details',compact('data','portfolio_details','portfolio_images','prev_url_data','next_url_data'));                                
                       
        }

    }
}
