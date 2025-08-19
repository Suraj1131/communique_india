<?php

namespace App\Http\Controllers\Admin\Portfolio;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioBanner;
use App\Models\PortfolioCategory;
use App\Models\PortfolioImages;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Str;
use Yajra\DataTables\DataTables;

class PortfolioController extends Controller
{
    use MediaTrait;
    public function index()
    {
        $PortfolioBanner = PortfolioBanner::where('status', 'active')->first();
        return view('Admin.Portfolio.portfolio', compact('PortfolioBanner'));
    }
    public function create()
    {
        $PortfolioCategories = PortfolioCategory::where('status', 'active')->get();
        return view('Admin.Portfolio.add', compact('PortfolioCategories'));
    }


    public function banner_store(Request $request)
    {
        // dd($request);
        $id = $request->id;
        $input = [];
        if ($request->has('form1')) {
            // dd($request);
            $request->validate([
                'banner_heading' => 'required',
                'banner_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'banner_image_path' => 'Please upload an image smaller than 4 MB',
                ],
            ]);

            $input['banner_heading'] = $request->banner_heading;
            $input['alt_text_banner'] = $request->alt_text_banner;

            if ($request->hasFile('banner_image_path')) {
                $input['banner_image_path'] = $this->verifyAndUpload($request, 'banner_image_path', 'admin/portfolio');
                $input['banner_image_name'] = $request->file('banner_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                PortfolioBanner::find($id)->update($input);
                return redirect('admin/portfolio')->with('success', 'Portfolio Banner Section Data Updated Successfully!');
            } else {
                // If no record exists, create a new portfolioPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                PortfolioBanner::create($input);
                return redirect('admin/portfolio')->with('success', 'Portfolio Banner Section Data Added Successfully!');
            }
        }
    }


    public function store(Request $request)
    {
        // dd($request);
        $id = $request->id;
        $input = [];
        if ($request->has('form1')) {
            // dd($request);
            $request->validate([
                'category' => 'required',
                'portfolio_heading' => 'required',
                'overview_heading' => 'required',
                'slug_url' => 'required',
                'description_1' => 'required',
                'description_2' => 'required',
                //'architect' => 'required',
                'client' => 'required',
                'terms' => 'required',
                'project_type' => 'required',
                'strategy' => 'required',
                'date' => 'required',

                'alt_text_banner'=> 'required',
                'alt_text_portfolio_image'=> 'required',
             
                'banner_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'banner_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                'portfolio_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'portfolio_image_path' => 'Please upload an image smaller than 4 MB',
                ],
            ]);

            $input['category'] = $request->category;
            $input['portfolio_heading'] = $request->portfolio_heading;
            $input['overview_heading'] = $request->overview_heading;
            $input['slug_url'] = $request->slug_url;
            $input['description_1'] = $request->description_1;
            $input['description_2'] = $request->description_2;
            $input['architect'] = $request->architect;
            $input['client'] = $request->client;
            $input['terms'] = $request->terms;
            $input['project_type'] = $request->project_type;
            $input['strategy'] = $request->strategy;
            $input['date'] = $request->date;
            $input['alt_text_banner'] = $request->alt_text_banner;
            $input['alt_text_portfolio_image'] = $request->alt_text_portfolio_image;
            
            //$input['alt_text_section3_video_image'] = $request->alt_text_section_3_video_image;

            if ($request->hasFile('banner_image_path')) {
                $input['banner_image_path'] = $this->verifyAndUpload($request, 'banner_image_path', 'admin/portfolio');
                $input['banner_image_name'] = $request->file('banner_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('portfolio_image_path')) {
                $input['portfolio_image_path'] = $this->verifyAndUpload($request, 'portfolio_image_path', 'admin/portfolio');
                $input['portfolio_image_name'] = $request->file('portfolio_image_path')->getClientOriginalName();
            }

            if ($id) {
                if (Portfolio::where('id', '!=', $request->id)
                    ->where('status', '!=', 'delete')
                    ->where('slug_url', $request->slug_url)
                    ->exists()
                ) {
                    return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
                }
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Portfolio::find($id)->update($input);
                return redirect('admin/portfolio-edit/' . Crypt::encrypt($id))->with('success', 'Portfolio Section Data Updated Successfully!');
            } else {
                if (Portfolio::where('status', '!=', 'delete')
                    ->where('slug_url', $request->slug_url)
                    ->exists()
                ) {
                    return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
                }
                // If no record exists, create a new PortfolioPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $data = Portfolio::create($input);
                return redirect('admin/portfolio-edit/' . Crypt::encrypt($data->id))->with('success', 'Portfolio Section Data Added Successfully!');
            }
        }
        if ($request->has('form2')) {
            // dd($request);
            $request->validate([
                'portfolio_s2_image_path.*' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
            ], [
                'portfolio_s2_image_path.*.max' => 'Please upload images smaller than 4 MB',
            ]);

            // Check if ID exists or not
            if (!$id) {
                // Create a new portfolio entry if ID is missing
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $newPortfolio = Portfolio::create($input);
                $id = $newPortfolio->id; // Now we have a valid ID
            }
            $alt_text_arr = $request->alt_texts;

            // Process and store uploaded images
            if ($files = $request->file('portfolio_s2_image_path')) {
                foreach ($files as $k => $file) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = time() . Str::random(5) . '.' . $extension;
                    $originalName = $file->getClientOriginalName();
                    $filePath = $file->storeAs('public/admin/portfolio_images', $filename);

                    PortfolioImages::create([
                        'portfolio_id' => $id,
                        'portfolio_s2_image_path' => $filePath,
                        'portfolio_s2_image_name' => $originalName,
                        'alt_text' => !empty($alt_text_arr[$k-1])?$alt_text_arr[$k-1]:'',
                        'created_by' => auth()->guard('master_admins')->user()->id,
                        'created_ip_address' => $request->ip(),
                    ]);
                }
            }

            return redirect('admin/portfolio-edit/' . Crypt::encrypt($id) . '#form2')->with('success', 'Portfolio Images uploaded successfully!');
        }

        if ($request->has('form3')) {
            // dd($request);
            $request->validate([
                'section_3_heading' => 'required',
                'section_3_description' => 'required',
                'section_3_quote' => 'required',
                'section_3_name' => 'required',
                'section_3_video_yt_path' => 'required',

                'section_3_video_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'section_3_video_path' => 'Please upload an image smaller than 4 MB',
                ],
                'alt_text_section3_video_image' => 'required'

            ]);

            $input['section_3_heading'] = $request->section_3_heading;
            $input['section_3_description'] = $request->section_3_description;
            $input['section_3_quote'] = $request->section_3_quote;
            $input['section_3_name'] = $request->section_3_name;
            $input['section_3_video_yt_path'] = $request->section_3_video_yt_path;
            $input['alt_text_section3_video_image'] = $request->alt_text_section3_video_image;

            if ($request->hasFile('section_3_video_path')) {
                $input['section_3_video_path'] = $this->verifyAndUpload($request, 'section_3_video_path', 'admin/portfolio');
                $input['section_3_video_name'] = $request->file('section_3_video_path')->getClientOriginalName();
            }

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Portfolio::find($id)->update($input);
                return redirect('admin/portfolio-edit/' . Crypt::encrypt($id) . '#form3')->with('success', 'Portfolio Section 3 Data Updated Successfully!');
            } else {
                // If no record exists, create a new portfolioPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $data = Portfolio::create($input);
                return redirect('admin/portfolio-edit/' . Crypt::encrypt($data->id) . '#form3')->with('success', 'Portfolio Section 3 Data Added Successfully!');
            }
        }
        if ($request->has('form4')) {
            // dd($request);

            $input['meta_title'] = $request->meta_title;
            $input['meta_keyword'] = $request->meta_keyword;
            $input['meta_description'] = $request->meta_description;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Portfolio::find($id)->update($input);
                return redirect('admin/portfolio-edit/' . Crypt::encrypt($id) . '#form4')->with('success', 'Portfolio SEO Content Data Updated Successfully!');
            } else {
                // If no record exists, create a new PortfolioPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $data = Portfolio::create($input);
                return redirect('admin/portfolio-edit/' . Crypt::encrypt($data->id) . '#form4')->with('success', 'Portfolio SEO Content Data Added Successfully!');
            }
        }
    }


    public function data_table(Request $request)
    {
        $Portfolios = Portfolio::with('categories')->where('status', '!=', 'delete')->orderBy('id', 'DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($Portfolios)
                ->addIndexColumn()

                ->addColumn('category', function ($row) {
                    return !empty($row->categories->category) ? ucwords($row->categories->category) : 'N/A';
                })

                ->addColumn('portfolio_heading', function ($row) {
                    return !empty($row->portfolio_heading) ? $row->portfolio_heading : '';
                })


                ->addColumn('status', function ($row) {
                    if ($row->status == 'active') {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="portfolios" data-flash="Portfolio Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a>';
                    } else {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="portfolios" data-flash="Portfolio Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-off tgle-off status_button" aria-hidden="true" title=""></i></a>';
                    }
                })

                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="' . url('admin/portfolio-edit/' . Crypt::encrypt($row->id)) . '"> <button type="button" data-id="' . $row->id . '" class="btn btn-warning btn-table-edit btn-xs" title="Edit"><i class="mdi mdi-pencil"></i></i></button></a>';
                    $actionBtn .= ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="portfolios" data-flash="Portfolio Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
                    return $actionBtn;
                })

                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }


    public function edit($id)
    {
        try {
            $portfolioid = Crypt::decrypt($id);
            $Portfolio = Portfolio::find($portfolioid);
            $PortfolioImagesLogo = PortfolioImages::where('status', 'active')->where('portfolio_id', $portfolioid)->get();
            $PortfolioCategories = PortfolioCategory::where('status', 'active')->get();

            return view('Admin.Portfolio.add', compact('Portfolio', 'PortfolioCategories', 'PortfolioImagesLogo'));
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('Admin.Portfolio.add')->with('error', 'Access Denied !');
        }
    }
 

    public function portfolio_delete(Request $request)
    {
        $delete_id['status'] = 'delete';
        $delete_id['modified_by'] = auth()->guard('master_admins')->user()->id;
        $delete_id['modified_ip_address'] = $request->ip();

        $delete_ImagesVideos = PortfolioImages::where('id', $request->id)
            ->update($delete_id);

        if (!empty($delete_ImagesVideos)) {
            return response()->json([
                'status' => 200,
                'message' => 'Portfolio Section 2 Image Deleted Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'We are unable to delete your data at this time'

            ]);
        }
    }


    public function check_portfolio_url_exist(Request $request) {
       
        $Portfolio = Portfolio::where('slug_url', $request->slug_url)->where('status','!=','delete')->first();
       
        // If no Portfolio is found, it means the name is unique
        if (!$Portfolio) {
            return response()->json(true);
        }

        // If a Portfolio is found, check if it's the same as the one being edited
        if ($request->id == $Portfolio->id) {
            return response()->json(true);
        }

        // Otherwise, the name is taken by another Portfolio
        return response()->json(false);
    }

    
}
