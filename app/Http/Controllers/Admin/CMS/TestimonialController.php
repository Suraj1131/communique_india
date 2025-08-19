<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\TestimonialClient;
use App\Models\TestimonialList;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;
use Str;

class TestimonialController extends Controller
{
     use MediaTrait;
    public function index()
    {
        $Testimonial = Testimonial::where('status', 'active')->first();
        $TestimonialClientLogo = TestimonialClient::where('status', 'active')->get();
        return view('Admin.CMS.testimonials',compact('Testimonial','TestimonialClientLogo'));
    }
  
    public function store(Request $request)
    {
        // dd($request);
        $id = $request->id;
        $input = [];
        if ($request->has('form1')) {
            // dd($request);
            $request->validate([
                'banner_heading' => 'required',
                'alt_text_banner' => 'required',
                'banner_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'banner_image_path' => 'Please upload an image smaller than 4 MB',
                ],
            ]);

            $input['banner_heading'] = $request->banner_heading;
            $input['alt_text_banner'] = $request->alt_text_banner;
          
            if ($request->hasFile('banner_image_path')) {
                $input['banner_image_path'] = $this->verifyAndUpload($request, 'banner_image_path', 'admin/testimonial');
                $input['banner_image_name'] = $request->file('banner_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Testimonial::find($id)->update($input);
                return redirect('admin/testimonials')->with('success', 'Testimonial Banner Section Data Updated Successfully!');
            } else {
                // If no record exists, create a new testimonialsPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Testimonial::create($input);
                return redirect('admin/testimonials')->with('success', 'Testimonial Banner Section Data Added Successfully!');
            }
        }
        if ($request->has('form2')) {
            // dd($request);
            $request->validate([
                'section_1_heading' => 'required',
                'section_1_sub_heading' => 'required',
                'section_1_yt_url' => 'required',
                'alt_text_section1_image' => 'required',
                'section_1_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'section_1_image_path' => 'Please upload an image smaller than 4 MB',
                ],

            ]);

            $input['section_1_heading'] = $request->section_1_heading;
            $input['section_1_sub_heading'] = $request->section_1_sub_heading;
            $input['section_1_yt_url'] = $request->section_1_yt_url;
            $input['alt_text_section1_image'] = $request->alt_text_section1_image;

            if ($request->hasFile('section_1_image_path')) {
                $input['section_1_image_path'] = $this->verifyAndUpload($request, 'section_1_image_path', 'admin/testimonial');
                $input['section_1_image_name'] = $request->file('section_1_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Testimonial::find($id)->update($input);
                return redirect('admin/testimonials#form2')->with('success', 'Testimonial Section 1 Data Updated Successfully!');
            } else {
                // If no record exists, create a new testimonialsPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Testimonial::create($input);
                return redirect('admin/testimonials#form2')->with('success', 'Testimonial Section 1 Data Added Successfully!');
            }
        }
        if ($request->has('form3')) {
            // dd($request);
            $request->validate([
                'testimonial_name' => 'required',
                'testimonial_location' => 'required',
                'testimonial_description' => 'required',
                'testimonial_rating' => 'required',
                'alt_text_profile_image' => 'required',
                'testimonial_profile_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'testimonial_profile_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                
            ]);

            $input['testimonial_name'] = $request->testimonial_name;
            $input['testimonial_location'] = $request->testimonial_location;
            $input['testimonial_description'] = $request->testimonial_description;
            $input['testimonial_rating'] = $request->testimonial_rating;
            $input['alt_text_profile_image'] = $request->alt_text_profile_image;

            if ($request->hasFile('testimonial_profile_image_path')) {
                $input['testimonial_profile_image_path'] = $this->verifyAndUpload($request, 'testimonial_profile_image_path', 'admin/testimonial_list');
                $input['testimonial_profile_image_name'] = $request->file('testimonial_profile_image_path')->getClientOriginalName();
            }
            
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                TestimonialList::find($id)->update($input);
                return redirect('admin/testimonials#form3')->with('success', 'Testimonial List Data Updated Successfully!');
            } else {
                // If no record exists, create a new testimonialsPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                TestimonialList::create($input);
                return redirect('admin/testimonials#form3')->with('success', 'Testimonial List Data Added Successfully!');
            }
        }
        if ($request->has('form4')) {
             // dd($request);
            $request->validate([
                'testimonial_client_image_path.*' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
            ], [
                'testimonial_client_image_path.*.max' => 'Please upload images smaller than 4 MB',
            ]);
        
            $alt_text_arr = $request->alt_texts;

            if ($files = $request->file('testimonial_client_image_path')) {
                
                foreach ($files as $k => $file) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = time() . Str::random(5) . '.' . $extension;
                    $original_name = $file->getClientOriginalName();
                    $filePath = $file->storeAs('public/admin/testimonial_client', $filename);
                    $accout_images['testimonial_client_image_path'] = $filePath;
                    $accout_images['testimonial_client_image_name'] = $original_name;
                    $accout_images['testimonial_client_image_alt_text'] = $request->alt_texts;
                    $accout_images['alt_text'] = !empty($alt_text_arr[$k-1])?$alt_text_arr[$k-1]:'';
                    $accout_images['created_by'] = auth()->guard('master_admins')->user()->id;
                    $accout_images['created_ip_address'] = $request->ip();
                    
                     TestimonialClient::create($accout_images);
                }
            }

           
            return redirect('admin/testimonials#form4')->with('success', 'Testimonial Client Logo Data Added Successfully!');
        }
        if ($request->has('form5')) {
            // dd($request);
            $input['meta_title'] = $request->meta_title;
            $input['meta_keyword'] = $request->meta_keyword;
            $input['meta_description'] = $request->meta_description;
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Testimonial::find($id)->update($input);
                return redirect('admin/testimonials#form5')->with('success', 'Testimonial SEO Content Data Updated Successfully!');
            } else {
                // If no record exists, create a new testimonialsPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Testimonial::create($input);
                return redirect('admin/testimonials#form5')->with('success', 'Testimonial SEO Content Data Added Successfully!');
            }
        }
        
       
    }


    public function data_table(Request $request)
    {
        $TestimonialList = TestimonialList::where('status', '!=', 'delete')->orderBy('id', 'DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($TestimonialList)
                ->addIndexColumn()

                ->addColumn('testimonial_name', function ($row) {
                    return !empty($row->testimonial_name) ? ucwords($row->testimonial_name) : 'N/A';
                })

                ->addColumn('testimonial_location', function ($row) {
                    return !empty($row->testimonial_location) ? $row->testimonial_location : 'N/A';
                })

                ->addColumn('testimonial_description', function ($row) {
                    return !empty($row->testimonial_description) ? $row->testimonial_description : 'N/A';
                })


                ->addColumn('status', function ($row) {
                    if ($row->status == 'active') {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="testimonial_lists" data-flash="Testimonial List Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a>';
                    } else {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="testimonial_lists" data-flash="Testimonial List Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-off tgle-off status_button" aria-hidden="true" title=""></i></a>';
                    }
                })

                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="' . url('admin/testimonial-list/edit/' . Crypt::encrypt($row->id)) . '"> <button type="button" data-id="' . $row->id . '" class="btn btn-warning btn-table-edit btn-xs" title="Edit"><i class="mdi mdi-pencil"></i></i></button></a>';
                    $actionBtn .= ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="testimonial_lists" data-flash="Testimonial List Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
                    return $actionBtn;
                })

                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }


    public function edit($id)
    {
        try {
            $teammemberid = Crypt::decrypt($id);
            $TestimonialList = TestimonialList::find($teammemberid);
            $Testimonial = Testimonial::where('status', 'active')->first();
            $TestimonialClientLogo = TestimonialClient::where('status', 'active')->get();

            return view('Admin.CMS.testimonials', [
                'TestimonialList' => $TestimonialList,
                'Testimonial' => $Testimonial,
                'TestimonialClientLogo' => $TestimonialClientLogo,
                'scrollToForm' => 'form3',
            ]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('Admin.CMS.testimonials')->with('error', 'Access Denied !');
        }
    }


    
    public function client_delete(Request $request){
        $delete_id['status'] = 'delete';
        $delete_id['modified_by'] = auth()->guard('master_admins')->user()->id;
        $delete_id['modified_ip_address'] = $request->ip();

        $delete_ImagesVideos = TestimonialClient::where('id', $request->id)
            ->update($delete_id);

        if (!empty($delete_ImagesVideos)) {
            return response()->json([
                'status' => 200,
                'message' => 'Testimonial Client Logo Deleted Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'We are unable to delete your data at this time'

            ]);
        }
    }
}
