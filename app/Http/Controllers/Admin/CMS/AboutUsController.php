<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\TeamMember;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;
 
class AboutUsController extends Controller
{
    use MediaTrait;
    public function index()
    {
        $About = About::where('status', 'active')->first();
        return view('Admin.CMS.about', compact('About'));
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
                'banner_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'banner_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                'alt_text_banner' => 'required'
            ]);

            $input['banner_heading'] = $request->banner_heading;
            $input['alt_text_banner'] = $request->alt_text_banner;

            if ($request->hasFile('banner_image_path')) {
                $input['banner_image_path'] = $this->verifyAndUpload($request, 'banner_image_path', 'admin/about');
                $input['banner_image_name'] = $request->file('banner_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                About::find($id)->update($input);
                return redirect('admin/about')->with('success', 'About Us Banner Section Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                About::create($input);
                return redirect('admin/about')->with('success', 'About Us Banner Section Data Added Successfully!');
            }
        }
        if ($request->has('form2')) {
            // dd($request);
            $request->validate([
                'section_1_heading' => 'required',
                'section_1_sub_heading' => 'required',
                'section_1_description' => 'required',
                's1_c1_heading' => 'required',
                's1_c1_description' => 'required',
                's1_c2_heading' => 'required',
                's1_c2_description' => 'required',
                's1_c3_heading' => 'required',
                's1_c3_description' => 'required',
                'section_1_center_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'section_1_center_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                'alt_text_s1_center_image' => 'required'

            ]);

            $input['section_1_heading'] = $request->section_1_heading;
            $input['section_1_sub_heading'] = $request->section_1_sub_heading;
            $input['section_1_description'] = $request->section_1_description;
            $input['s1_c1_heading'] = $request->s1_c1_heading;
            $input['s1_c1_description'] = $request->s1_c1_description;
            $input['s1_c2_heading'] = $request->s1_c2_heading;
            $input['s1_c2_description'] = $request->s1_c2_description;
            $input['s1_c3_heading'] = $request->s1_c3_heading;
            $input['s1_c3_description'] = $request->s1_c3_description;
            $input['alt_text_s1_center_image'] = $request->alt_text_s1_center_image;

            if ($request->hasFile('section_1_center_image_path')) {
                $input['section_1_center_image_path'] = $this->verifyAndUpload($request, 'section_1_center_image_path', 'admin/about');
                $input['section_1_center_image_name'] = $request->file('section_1_center_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                About::find($id)->update($input);
                return redirect('admin/about#form2')->with('success', 'About Us Section 1 Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                About::create($input);
                return redirect('admin/about#form2')->with('success', 'About Us Section 1 Data Added Successfully!');
            }
        }
        if ($request->has('form3')) {
            // dd($request);
            $request->validate([
                'section_2_top_heading' => 'required',
                'section_2_heading' => 'required',
                'section_2_description' => 'required',

                'alt_text_s2_before_image' => 'required',
                'alt_text_s2_after_image' => 'required',
                
                's2_before_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's2_before_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_after_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's2_after_image_path' => 'Please upload an image smaller than 4 MB',
                ],

            ]);

            $input['section_2_top_heading'] = $request->section_2_top_heading;
            $input['section_2_heading'] = $request->section_2_heading;
            $input['section_2_description'] = $request->section_2_description;

            $input['alt_text_s2_before_image'] = $request->alt_text_s2_before_image;
            $input['alt_text_s2_after_image'] = $request->alt_text_s2_after_image;

            if ($request->hasFile('s2_before_image_path')) {
                $input['s2_before_image_path'] = $this->verifyAndUpload($request, 's2_before_image_path', 'admin/about');
                $input['s2_before_image_name'] = $request->file('s2_before_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_after_image_path')) {
                $input['s2_after_image_path'] = $this->verifyAndUpload($request, 's2_after_image_path', 'admin/about');
                $input['s2_after_image_name'] = $request->file('s2_after_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                About::find($id)->update($input);
                return redirect('admin/about#form3')->with('success', 'About Us Section 2 Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                About::create($input);
                return redirect('admin/about#form3')->with('success', 'About Us Section 2 Data Added Successfully!');
            }
        }
        if ($request->has('form4')) {
            // dd($request);
            $request->validate([
                's3_portfolio_heading' => 'required',
                's3_portfolio_sub_heading' => 'required',

            ]);

            $input['s3_portfolio_heading'] = $request->s3_portfolio_heading;
            $input['s3_portfolio_sub_heading'] = $request->s3_portfolio_sub_heading;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                About::find($id)->update($input);
                return redirect('admin/about#form4')->with('success', 'About Us Section 3 Portfolio Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                About::create($input);
                return redirect('admin/about#form4')->with('success', 'About Us Section 3 Portfolio Data Added Successfully!');
            }
        }
        if ($request->has('form5')) {
            // dd($request);
            $request->validate([
                's4_process_heading' => 'required',
                's4_process_sub_heading' => 'required',
                's4_process_c1_heading' => 'required',
                's4_process_c1_description' => 'required',
                's4_process_c2_heading' => 'required',
                's4_process_c2_description' => 'required',
                's4_process_c3_heading' => 'required',
                's4_process_c3_description' => 'required',
                's4_process_c4_heading' => 'required',
                's4_process_c4_description' => 'required',
                'alt_text_process_c1_image' => 'required',
                'alt_text_process_c2_image' => 'required',
                'alt_text_process_c3_image' => 'required',
                'alt_text_process_c4_image' => 'required',
                's4_process_c1_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_process_c1_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_process_c2_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_process_c2_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_process_c3_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_process_c3_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_process_c4_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_process_c4_image_path' => 'Please upload an image smaller than 4 MB',
                ],


            ]);

            $input['s4_process_heading'] = $request->s4_process_heading;
            $input['s4_process_sub_heading'] = $request->s4_process_sub_heading;
            $input['s4_process_c1_heading'] = $request->s4_process_c1_heading;
            $input['s4_process_c1_description'] = $request->s4_process_c1_description;
            $input['s4_process_c2_heading'] = $request->s4_process_c2_heading;
            $input['s4_process_c2_description'] = $request->s4_process_c2_description;
            $input['s4_process_c3_heading'] = $request->s4_process_c3_heading;
            $input['s4_process_c3_description'] = $request->s4_process_c3_description;
            $input['s4_process_c4_heading'] = $request->s4_process_c4_heading;
            $input['s4_process_c4_description'] = $request->s4_process_c4_description;

            $input['alt_text_process_c1_image'] = $request->alt_text_process_c1_image;
            $input['alt_text_process_c2_image'] = $request->alt_text_process_c2_image;
            $input['alt_text_process_c3_image'] = $request->alt_text_process_c3_image;
            $input['alt_text_process_c4_image'] = $request->alt_text_process_c4_image;

            if ($request->hasFile('s4_process_c1_image_path')) {
                $input['s4_process_c1_image_path'] = $this->verifyAndUpload($request, 's4_process_c1_image_path', 'admin/about');
                $input['s4_process_c1_image_name'] = $request->file('s4_process_c1_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_process_c2_image_path')) {
                $input['s4_process_c2_image_path'] = $this->verifyAndUpload($request, 's4_process_c2_image_path', 'admin/about');
                $input['s4_process_c2_image_name'] = $request->file('s4_process_c2_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_process_c3_image_path')) {
                $input['s4_process_c3_image_path'] = $this->verifyAndUpload($request, 's4_process_c3_image_path', 'admin/about');
                $input['s4_process_c3_image_name'] = $request->file('s4_process_c3_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_process_c4_image_path')) {
                $input['s4_process_c4_image_path'] = $this->verifyAndUpload($request, 's4_process_c4_image_path', 'admin/about');
                $input['s4_process_c4_image_name'] = $request->file('s4_process_c4_image_path')->getClientOriginalName();
            }


            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                About::find($id)->update($input);
                return redirect('admin/about#form5')->with('success', 'About Us Section 4 Process Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                About::create($input);
                return redirect('admin/about#form5')->with('success', 'About Us Section 4 Process Data Added Successfully!');
            }
        }
        if ($request->has('form6')) {
            // dd($request);
            $request->validate([
                's5_our_team_heading' => 'required',
                's5_our_team_sub_heading' => 'required',
            ]);

            $input['s5_our_team_heading'] = $request->s5_our_team_heading;
            $input['s5_our_team_sub_heading'] = $request->s5_our_team_sub_heading;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                About::find($id)->update($input);
                return redirect('admin/about#form6')->with('success', 'About Us Section 5 Our Team Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                About::create($input);
                return redirect('admin/about#form6')->with('success', 'About Us Section 5 Our Team Data Added Successfully!');
            }
        }
        if ($request->has('form7')) {
            // dd($request);
            $request->validate([
                'name' => 'required',
                'designation' => 'required',
                'facebook_url' => 'required',
                'instagram_url' => 'required',
                'twitter_url' => 'required',
                'linkedin_url' => 'required',
                'profile_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'profile_image_path' => 'Please upload an image smaller than 4 MB',
                ],
            ]);

            $input['name'] = $request->name;
            $input['designation'] = $request->designation;
            $input['facebook_url'] = $request->facebook_url;
            $input['instagram_url'] = $request->instagram_url;
            $input['twitter_url'] = $request->twitter_url;
            $input['linkedin_url'] = $request->linkedin_url;
            $input['alt_text_profile_image'] = $request->alt_text_profile_image;

            if ($request->hasFile('profile_image_path')) {
                $input['profile_image_path'] = $this->verifyAndUpload($request, 'profile_image_path', 'admin/team_member');
                $input['profile_image_name'] = $request->file('profile_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                TeamMember::find($id)->update($input);
                return redirect('admin/about#form7')->with('success', 'About Us Team Member Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                TeamMember::create($input);
                return redirect('admin/about#form7')->with('success', 'About Us Team Member Data Added Successfully!');
            }
        }
        if ($request->has('form8')) {
            // dd($request);

            $input['meta_title'] = $request->meta_title;
            $input['meta_keyword'] = $request->meta_keyword;
            $input['meta_description'] = $request->meta_description;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                About::find($id)->update($input);
                return redirect('admin/about#form8')->with('success', 'About Us SEO Content Data Updated Successfully!');
            } else {
                // If no record exists, create a new AboutPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                About::create($input);
                return redirect('admin/about#form8')->with('success', 'About Us SEO Content Data Added Successfully!');
            }
        }
    }


    public function data_table(Request $request)
    {
        $TeamMember = TeamMember::where('status', '!=', 'delete')->orderBy('id', 'DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($TeamMember)
                ->addIndexColumn()

                ->addColumn('name', function ($row) {
                    return !empty($row->name) ? ucwords($row->name) : 'N/A';
                })

                ->addColumn('designation', function ($row) {
                    return !empty($row->designation) ? $row->designation : '';
                })


                ->addColumn('status', function ($row) {
                    if ($row->status == 'active') {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="team_members" data-flash="Team Member Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a>';
                    } else {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="team_members" data-flash="Team Member Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-off tgle-off status_button" aria-hidden="true" title=""></i></a>';
                    }
                })

                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="' . url('admin/team-member/edit/' . Crypt::encrypt($row->id)) . '"> <button type="button" data-id="' . $row->id . '" class="btn btn-warning btn-table-edit btn-xs" title="Edit"><i class="mdi mdi-pencil"></i></i></button></a>';
                    $actionBtn .= ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="team_members" data-flash="Team Member Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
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
            $TeamMember = TeamMember::find($teammemberid);
            $About = About::where('status', 'active')->first();

            return view('Admin.CMS.about', [
                'TeamMember' => $TeamMember,
                'About' => $About,
                'scrollToForm' => 'form7',
            ]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('Admin.CMS.about')->with('error', 'Access Denied !');
        }
    }
}
