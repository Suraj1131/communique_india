<?php

namespace App\Http\Controllers\Admin\Career;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerList;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;

class CareerController extends Controller
{
    use MediaTrait;
    public function index()
    {
        $Career=Career::where('status','active')->first();
        return view('Admin.Careers.careers',compact('Career'));
    }
    public function create()
    {
        return view('Admin.Careers.add');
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
                $input['banner_image_path'] = $this->verifyAndUpload($request, 'banner_image_path', 'admin/career');
                $input['banner_image_name'] = $request->file('banner_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Career::find($id)->update($input);
                return redirect('admin/careers')->with('success', 'Career Banner Section Data Updated Successfully!');
            } else {
                // If no record exists, create a new careersPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Career::create($input);
                return redirect('admin/careers')->with('success', 'Career Banner Section Data Added Successfully!');
            }
        }
        if ($request->has('form2')) {
            // dd($request);
            $request->validate([
                'section_1_heading' => 'required',
                'section_1_sub_heading' => 'required',
                'section_1_description' => 'required',
                'alt_text' => 'required',
                'section_1_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'section_1_image_path' => 'Please upload an image smaller than 4 MB',
                ],

            ]);

            $input['section_1_heading'] = $request->section_1_heading;
            $input['section_1_sub_heading'] = $request->section_1_sub_heading;
            $input['section_1_description'] = $request->section_1_description;
            $input['alt_text'] = $request->alt_text;
          
            if ($request->hasFile('section_1_image_path')) {
                $input['section_1_image_path'] = $this->verifyAndUpload($request, 'section_1_image_path', 'admin/career');
                $input['section_1_image_name'] = $request->file('section_1_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Career::find($id)->update($input);
                return redirect('admin/careers#form2')->with('success', 'Career Section 1 Data Updated Successfully!');
            } else {
                // If no record exists, create a new careersPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Career::create($input);
                return redirect('admin/careers#form2')->with('success', 'Career Section 1 Data Added Successfully!');
            }
        }
        if ($request->has('form3')) {
            // dd($request);
            $request->validate([
                'section_2_heading' => 'required',
                'section_2_sub_heading' => 'required',

            ]);

            $input['section_2_heading'] = $request->section_2_heading;
            $input['section_2_sub_heading'] = $request->section_2_sub_heading;
           
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Career::find($id)->update($input);
                return redirect('admin/careers#form3')->with('success', 'Career Section 2 Data Updated Successfully!');
            } else {
                // If no record exists, create a new careersPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Career::create($input);
                return redirect('admin/careers#form3')->with('success', 'Career Section 2 Data Added Successfully!');
            }
        }
       
    }

    public function career_store(Request $request){
        $id = $request->id;

        $validated = $request->validate([
            'job_title' => 'required',
            'experience' => 'required',
            'slug_url' => 'required',
            'job_type' => 'required', 
            'short_description' => 'required', 
            'long_description' => 'required', 
            'key_responsibilities' => 'required', 
            'requirements' => 'required', 
            'perks_benefits' => 'required', 
            
        ]);
        

        $input['job_title'] = $request->job_title;
        $input['experience'] = $request->experience;
        $input['slug_url'] = $request->slug_url;
        $input['job_type'] = $request->job_type;
        $input['short_description'] = $request->short_description;
        $input['long_description'] = $request->long_description;
        $input['key_responsibilities'] = $request->key_responsibilities;
        $input['requirements'] = $request->requirements;
        $input['perks_benefits'] = $request->perks_benefits;

        $input['meta_title'] = $request->meta_title;
        $input['meta_keyword'] = $request->meta_keyword;
        $input['meta_description'] = $request->meta_description;

        if (!empty($id)) {

            if(CareerList::where('id', '!=', $request->id)
            ->where('status', '!=', 'delete')
            ->where('slug_url', $request->slug_url)
            ->exists()){
                return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
            }
            $input['modified_by'] = auth()->guard('master_admins')->user()->id;
            $input['modified_ip_address'] = $request->ip();
            CareerList::find($id)->update($input);
            return redirect('admin/careers')->with('success', 'Career List Updated Successfully!');
        } else {
            if(  CareerList::where('status', '!=', 'delete')
            ->where('slug_url', $request->slug_url)
            ->exists()){
                return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
            }
            $input['created_by'] = auth()->guard('master_admins')->user()->id;
            $input['created_ip_address'] = $request->ip();
            CareerList::create($input);

            return redirect('admin/careers')->with('success', 'Career List Added Successfully!');
        }


    }


    public function data_table(Request $request)
    {
        $CareerList = CareerList::where('status', '!=', 'delete')->orderBy('id', 'DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($CareerList)
                ->addIndexColumn()

                ->addColumn('job_title', function ($row) {
                    return !empty($row->job_title) ? $row->job_title : '';
                })

                ->addColumn('job_type', function ($row) {
                    return !empty($row->job_type) ? ucwords($row->job_type) : 'N/A';
                })

                
                ->addColumn('short_description', function ($row) {
                    return !empty($row->short_description) ? strip_tags(htmlspecialchars_decode($row->short_description)) : '';
                })
                ->addColumn('experience', function ($row) {
                    return !empty($row->experience) ? $row->experience : '';
                })


                ->addColumn('status', function ($row) {
                    if ($row->status == 'active') {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="career_lists" data-flash="Career List Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a>';
                    } else {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="career_lists" data-flash="Career List Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-off tgle-off status_button" aria-hidden="true" title=""></i></a>';
                    }
                })

                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="' . url('admin/career/edit/' . Crypt::encrypt($row->id)) . '"> <button type="button" data-id="' . $row->id . '" class="btn btn-warning btn-table-edit btn-xs" title="Edit"><i class="mdi mdi-pencil"></i></i></button></a>';
                    $actionBtn .= ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="career_lists" data-flash="Career List Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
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
            $CareerList = CareerList::find($teammemberid);

            return view('Admin.Careers.add', [
                'CareerList' => $CareerList,
            ]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('Admin.Careers.add')->with('error', 'Access Denied !');
        }
    }

    public function check_career_url_exist(Request $request) {
       
        $CareerList = CareerList::where('slug_url', $request->slug_url)->where('status','!=','delete')->first();
       
        // If no CareerList is found, it means the name is unique
        if (!$CareerList) {
            return response()->json(true);
        }

        // If a CareerList is found, check if it's the same as the one being edited
        if ($request->id == $CareerList->id) {
            return response()->json(true);
        }

        // Otherwise, the name is taken by another CareerList
        return response()->json(false);
    }

}
