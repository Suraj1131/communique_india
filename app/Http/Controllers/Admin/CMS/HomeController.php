<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\Home;
use App\Models\HomeAbout;
use App\Models\HomeChooseUs;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use MediaTrait;
    public function index()
    {
        $Home = Home::where('status', 'active')->first();
        $HomeAbout = HomeAbout::where('status', 'active')->first();
        $HomeChooseUs = HomeChooseUs::where('status', 'active')->first();
        return view('Admin.CMS.home', compact('Home', 'HomeAbout', 'HomeChooseUs'));
    }



    public function store(Request $request)
    {
        // dd($request);
        $id = $request->id;
        $input = [];
        if ($request->has('form1')) {
            // dd($request);
            $request->validate([
                's1_banner_heading' => 'required',
                's1_banner_sub_heading' => 'required',
                's1_banner_button_name' => 'required',
                's1_banner_button_url' => 'required',
                's1_banner_media_path' => 'nullable|mimes:mp4,mov,avi,jpg,jpeg,png,gif,svg|max:6144',
            ], [
                's1_banner_media_path.max' => 'Please upload a media file smaller than 6 MB',
                's1_banner_media_path.mimes' => 'Only MP4, MOV, AVI, JPG, JPEG, PNG, GIF, and SVG formats are allowed.',
            ]);

            $input['alt_text_s1_banner'] = $request->alt_text_s1_banner;

            $input['s1_banner_heading'] = $request->s1_banner_heading;
            $input['s1_banner_sub_heading'] = $request->s1_banner_sub_heading;
            $input['s1_banner_button_name'] = $request->s1_banner_button_name;
            $input['s1_banner_button_url'] = $request->s1_banner_button_url;
            if ($request->hasFile('s1_banner_media_path')) {
                $input['s1_banner_media_path'] = $this->verifyAndUpload($request, 's1_banner_media_path', 'admin/home');
                $input['s1_banner_media_name'] = $request->file('s1_banner_media_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home')->with('success', 'Home Section 1 Card 1 Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home')->with('success', 'Home Section 1 Card 1 Data Added Successfully!');
            }
        }
        if ($request->has('form2')) {
            // dd($request);
            $request->validate([
                's2_banner_heading' => 'required',
                's2_banner_sub_heading' => 'required',
                's2_banner_button_name' => 'required',
                's2_banner_button_url' => 'required',
                // 's2_banner_media_path' => 'nullable|mimes:mp4,mov,avi,jpg,jpeg,png,gif,svg|max:6144',
                // [
                //     's2_banner_media_path' => 'Please upload an media smaller than 6 MB',
                // ],
                's2_banner_media_path' => 'nullable|mimes:mp4,mov,avi,jpg,jpeg,png,gif,svg|max:6144',
            ], [
                's2_banner_media_path.max' => 'Please upload a media file smaller than 6 MB',
                's2_banner_media_path.mimes' => 'Only MP4, MOV, AVI, JPG, JPEG, PNG, GIF, and SVG formats are allowed.',
            ]);
            $input['alt_text_s2_banner'] = $request->alt_text_s2_banner;
            $input['s2_banner_heading'] = $request->s2_banner_heading;
            $input['s2_banner_sub_heading'] = $request->s2_banner_sub_heading;
            $input['s2_banner_button_name'] = $request->s2_banner_button_name;
            $input['s2_banner_button_url'] = $request->s2_banner_button_url;
            if ($request->hasFile('s2_banner_media_path')) {
                $input['s2_banner_media_path'] = $this->verifyAndUpload($request, 's2_banner_media_path', 'admin/home');
                $input['s2_banner_media_name'] = $request->file('s2_banner_media_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home')->with('success', 'Home Section 1 Card 2 Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home')->with('success', 'Home Section 1 Card 2 Data Added Successfully!');
            }
        }
        if ($request->has('form3')) {
            // dd($request);
            $request->validate([
                's3_banner_heading' => 'required',
                's3_banner_sub_heading' => 'required',
                's3_banner_button_name' => 'required',
                's3_banner_button_url' => 'required',
                's3_banner_media_path' => 'nullable|mimes:mp4,mov,avi,jpg,jpeg,png,gif,svg|max:6144',
            ], [
                's3_banner_media_path.max' => 'Please upload a media file smaller than 6 MB',
                's3_banner_media_path.mimes' => 'Only MP4, MOV, AVI, JPG, JPEG, PNG, GIF, and SVG formats are allowed.',
            ]);
            $input['alt_text_s3_banner'] = $request->alt_text_s3_banner;
            $input['s3_banner_heading'] = $request->s3_banner_heading;
            $input['s3_banner_sub_heading'] = $request->s3_banner_sub_heading;
            $input['s3_banner_button_name'] = $request->s3_banner_button_name;
            $input['s3_banner_button_url'] = $request->s3_banner_button_url;
            if ($request->hasFile('s3_banner_media_path')) {
                $input['s3_banner_media_path'] = $this->verifyAndUpload($request, 's3_banner_media_path', 'admin/home');
                $input['s3_banner_media_name'] = $request->file('s3_banner_media_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home')->with('success', 'Home Section 1 Card 3 Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home')->with('success', 'Home Section 1 Card 3 Data Added Successfully!');
            }
        }
        if ($request->has('form4')) {
            // dd($request);
            $request->validate([
                's2_aboutus_top_heading' => 'required',
                's2_aboutus_heading' => 'required',
                's2_aboutus_description' => 'required',
                's2_aboutus_card_name' => 'required',
                's2_aboutus_category_c1_heading' => 'required',
                's2_aboutus_category_c2_heading' => 'required',
                's2_aboutus_category_c3_heading' => 'required',
                's2_aboutus_category_c4_heading' => 'required',
                's2_aboutus_counter_c1_name' => 'required',
                's2_aboutus_counter_c1_count' => 'required',
                's2_aboutus_counter_c2_name' => 'required',
                's2_aboutus_counter_c2_count' => 'required',
                's2_aboutus_counter_c3_name' => 'required',
                's2_aboutus_counter_c3_count' => 'required',
                's2_aboutus_counter_c4_name' => 'required',
                's2_aboutus_counter_c4_count' => 'required',
                's2_aboutus_main_path' => 'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_main_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_card_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_card_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_category_c1_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_category_c1_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_category_c2_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_category_c2_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_category_c3_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_category_c3_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_category_c4_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_category_c4_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_counter_c1_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_counter_c1_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_counter_c2_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_counter_c2_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_counter_c3_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_counter_c3_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's2_aboutus_counter_c4_image_path' =>  'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    's2_aboutus_counter_c4_image_path' => 'Please upload an image smaller than 4 MB',
                ],

            ]);

            $input['s2_aboutus_top_heading'] = $request->s2_aboutus_top_heading;
            $input['s2_aboutus_heading'] = $request->s2_aboutus_heading;
            $input['s2_aboutus_description'] = $request->s2_aboutus_description;
            $input['s2_aboutus_card_name'] = $request->s2_aboutus_card_name;
            $input['s2_aboutus_category_c1_heading'] = $request->s2_aboutus_category_c1_heading;
            $input['s2_aboutus_category_c2_heading'] = $request->s2_aboutus_category_c2_heading;
            $input['s2_aboutus_category_c3_heading'] = $request->s2_aboutus_category_c3_heading;
            $input['s2_aboutus_category_c4_heading'] = $request->s2_aboutus_category_c4_heading;
            $input['s2_aboutus_counter_c1_name'] = $request->s2_aboutus_counter_c1_name;
            $input['s2_aboutus_counter_c1_count'] = $request->s2_aboutus_counter_c1_count;
            $input['s2_aboutus_counter_c2_name'] = $request->s2_aboutus_counter_c2_name;
            $input['s2_aboutus_counter_c2_count'] = $request->s2_aboutus_counter_c2_count;
            $input['s2_aboutus_counter_c3_name'] = $request->s2_aboutus_counter_c3_name;
            $input['s2_aboutus_counter_c3_count'] = $request->s2_aboutus_counter_c3_count;
            $input['s2_aboutus_counter_c4_name'] = $request->s2_aboutus_counter_c4_name;
            $input['s2_aboutus_counter_c4_count'] = $request->s2_aboutus_counter_c4_count;
            
            $input['alt_text_s2_aboutus_main'] = $request->alt_text_s2_aboutus_main;
            $input['alt_text_s2_aboutus_card'] = $request->alt_text_s2_aboutus_card;

            $input['alt_text_s2_aboutus_category_c1_image'] = $request->alt_text_s2_aboutus_category_c1_image;
            $input['alt_text_s2_aboutus_category_c2_image'] = $request->alt_text_s2_aboutus_category_c2_image;
            $input['alt_text_s2_aboutus_category_c3_image'] = $request->alt_text_s2_aboutus_category_c3_image;
            $input['alt_text_s2_aboutus_category_c4_image'] = $request->alt_text_s2_aboutus_category_c4_image;

            $input['alt_text_s2_aboutus_counter_c1_image'] = $request->alt_text_s2_aboutus_counter_c1_image;
            $input['alt_text_s2_aboutus_counter_c2_image'] = $request->alt_text_s2_aboutus_counter_c2_image;
            $input['alt_text_s2_aboutus_counter_c3_image'] = $request->alt_text_s2_aboutus_counter_c3_image;
            $input['alt_text_s2_aboutus_counter_c4_image'] = $request->alt_text_s2_aboutus_counter_c4_image;


            if ($request->hasFile('s2_aboutus_main_path')) {
                $input['s2_aboutus_main_path'] = $this->verifyAndUpload($request, 's2_aboutus_main_path', 'admin/home');
                $input['s2_aboutus_main_name'] = $request->file('s2_aboutus_main_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_card_image_path')) {
                $input['s2_aboutus_card_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_card_image_path', 'admin/home');
                $input['s2_aboutus_card_image_name'] = $request->file('s2_aboutus_card_image_path')->getClientOriginalName();
            }

            if ($request->hasFile('s2_aboutus_category_c1_image_path')) {
                $input['s2_aboutus_category_c1_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_category_c1_image_path', 'admin/home');
                $input['s2_aboutus_category_c1_image_name'] = $request->file('s2_aboutus_category_c1_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_category_c2_image_path')) {
                $input['s2_aboutus_category_c2_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_category_c2_image_path', 'admin/home');
                $input['s2_aboutus_category_c2_image_name'] = $request->file('s2_aboutus_category_c2_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_category_c3_image_path')) {
                $input['s2_aboutus_category_c3_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_category_c3_image_path', 'admin/home');
                $input['s2_aboutus_category_c3_image_name'] = $request->file('s2_aboutus_category_c3_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_category_c4_image_path')) {
                $input['s2_aboutus_category_c4_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_category_c4_image_path', 'admin/home');
                $input['s2_aboutus_category_c4_image_name'] = $request->file('s2_aboutus_category_c4_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_counter_c1_image_path')) {
                $input['s2_aboutus_counter_c1_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_counter_c1_image_path', 'admin/home');
                $input['s2_aboutus_counter_c1_image_name'] = $request->file('s2_aboutus_counter_c1_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_counter_c2_image_path')) {
                $input['s2_aboutus_counter_c2_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_counter_c2_image_path', 'admin/home');
                $input['s2_aboutus_counter_c2_image_name'] = $request->file('s2_aboutus_counter_c2_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_counter_c3_image_path')) {
                $input['s2_aboutus_counter_c3_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_counter_c3_image_path', 'admin/home');
                $input['s2_aboutus_counter_c3_image_name'] = $request->file('s2_aboutus_counter_c3_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s2_aboutus_counter_c4_image_path')) {
                $input['s2_aboutus_counter_c4_image_path'] = $this->verifyAndUpload($request, 's2_aboutus_counter_c4_image_path', 'admin/home');
                $input['s2_aboutus_counter_c4_image_name'] = $request->file('s2_aboutus_counter_c4_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                HomeAbout::find($id)->update($input);
                return redirect('admin/home#form4')->with('success', 'Home Section 2 About Us Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                HomeAbout::create($input);
                return redirect('admin/home#form4')->with('success', 'Home Section 2 About Us Data Added Successfully!');
            }
        }
        if ($request->has('form5')) {
            // dd($request);
            $request->validate([
                's3_service_heading' => 'required',
                's3_service_sub_heading' => 'required',


            ]);

            $input['s3_service_heading'] = $request->s3_service_heading;
            $input['s3_service_sub_heading'] = $request->s3_service_sub_heading;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                HomeAbout::find($id)->update($input);
                return redirect('admin/home#form5')->with('success', 'Home Section 3 Services Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                HomeAbout::create($input);
                return redirect('admin/home#form5')->with('success', 'Home Section 3 Services Data Added Successfully!');
            }
        }
        if ($request->has('form6')) {
            // dd($request);
            $request->validate([
                's4_chooseus_top_heading' => 'required',
                's4_chooseus_heading' => 'required',
                's4_chooseus_description' => 'required',
                's4_chooseus_button_name' => 'required',
                's4_chooseus_button_url' => 'required',
                's4_chooseus_c1_heading' => 'required',
                's4_chooseus_c1_description' => 'required',
                's4_chooseus_c2_heading' => 'required',
                's4_chooseus_c2_description' => 'required',
                's4_chooseus_c3_heading' => 'required',
                's4_chooseus_c3_description' => 'required',
                's4_chooseus_c4_heading' => 'required',
                's4_chooseus_c4_description' => 'required',
                's4_chooseus_c5_heading' => 'required',
                's4_chooseus_c5_description' => 'required',
                's4_chooseus_c6_heading' => 'required',
                's4_chooseus_c6_description' => 'required',
                's4_chooseus_center_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_chooseus_center_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_chooseus_c1_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_chooseus_c1_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_chooseus_c2_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_chooseus_c2_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_chooseus_c3_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_chooseus_c3_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_chooseus_c4_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_chooseus_c4_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_chooseus_c5_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_chooseus_c5_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                's4_chooseus_c6_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's4_chooseus_c6_image_path' => 'Please upload an image smaller than 4 MB',
                ],
            ]);

            $input['s4_chooseus_top_heading'] = $request->s4_chooseus_top_heading;
            $input['s4_chooseus_heading'] = $request->s4_chooseus_heading;
            $input['s4_chooseus_description'] = $request->s4_chooseus_description;
            $input['s4_chooseus_button_name'] = $request->s4_chooseus_button_name;
            $input['s4_chooseus_button_url'] = $request->s4_chooseus_button_url;
            $input['s4_chooseus_c1_heading'] = $request->s4_chooseus_c1_heading;
            $input['s4_chooseus_c1_description'] = $request->s4_chooseus_c1_description;
            $input['s4_chooseus_c2_heading'] = $request->s4_chooseus_c2_heading;
            $input['s4_chooseus_c2_description'] = $request->s4_chooseus_c2_description;
            $input['s4_chooseus_c3_heading'] = $request->s4_chooseus_c3_heading;
            $input['s4_chooseus_c3_description'] = $request->s4_chooseus_c3_description;
            $input['s4_chooseus_c4_heading'] = $request->s4_chooseus_c4_heading;
            $input['s4_chooseus_c4_description'] = $request->s4_chooseus_c4_description;
            $input['s4_chooseus_c5_heading'] = $request->s4_chooseus_c5_heading;
            $input['s4_chooseus_c5_description'] = $request->s4_chooseus_c5_description;
            $input['s4_chooseus_c6_heading'] = $request->s4_chooseus_c6_heading;
            $input['s4_chooseus_c6_description'] = $request->s4_chooseus_c6_description;
            
            $input['alt_text_s4_chooseus_center_image'] = $request->alt_text_s4_chooseus_center_image;
            $input['alt_text_s4_chooseus_c1_image'] = $request->alt_text_s4_chooseus_c1_image;
            $input['alt_text_s4_chooseus_c2_image'] = $request->alt_text_s4_chooseus_c2_image;
            $input['alt_text_s4_chooseus_c3_image'] = $request->alt_text_s4_chooseus_c3_image;
            $input['alt_text_s4_chooseus_c4_image'] = $request->alt_text_s4_chooseus_c4_image;
            $input['alt_text_s4_chooseus_c5_image'] = $request->alt_text_s4_chooseus_c5_image;
            $input['alt_text_s4_chooseus_c6_image'] = $request->alt_text_s4_chooseus_c6_image;


            if ($request->hasFile('s4_chooseus_center_image_path')) {
                $input['s4_chooseus_center_image_path'] = $this->verifyAndUpload($request, 's4_chooseus_center_image_path', 'admin/home');
                $input['s4_chooseus_center_image_name'] = $request->file('s4_chooseus_center_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_chooseus_c1_image_path')) {
                $input['s4_chooseus_c1_image_path'] = $this->verifyAndUpload($request, 's4_chooseus_c1_image_path', 'admin/home');
                $input['s4_chooseus_c1_image_name'] = $request->file('s4_chooseus_c1_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_chooseus_c2_image_path')) {
                $input['s4_chooseus_c2_image_path'] = $this->verifyAndUpload($request, 's4_chooseus_c2_image_path', 'admin/home');
                $input['s4_chooseus_c2_image_name'] = $request->file('s4_chooseus_c2_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_chooseus_c3_image_path')) {
                $input['s4_chooseus_c3_image_path'] = $this->verifyAndUpload($request, 's4_chooseus_c3_image_path', 'admin/home');
                $input['s4_chooseus_c3_image_name'] = $request->file('s4_chooseus_c3_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_chooseus_c4_image_path')) {
                $input['s4_chooseus_c4_image_path'] = $this->verifyAndUpload($request, 's4_chooseus_c4_image_path', 'admin/home');
                $input['s4_chooseus_c4_image_name'] = $request->file('s4_chooseus_c4_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_chooseus_c5_image_path')) {
                $input['s4_chooseus_c5_image_path'] = $this->verifyAndUpload($request, 's4_chooseus_c5_image_path', 'admin/home');
                $input['s4_chooseus_c5_image_name'] = $request->file('s4_chooseus_c5_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('s4_chooseus_c6_image_path')) {
                $input['s4_chooseus_c6_image_path'] = $this->verifyAndUpload($request, 's4_chooseus_c6_image_path', 'admin/home');
                $input['s4_chooseus_c6_image_name'] = $request->file('s4_chooseus_c6_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                HomeChooseUs::find($id)->update($input);
                return redirect('admin/home#form6')->with('success', 'Home Section 4 Why Choose Us Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                HomeChooseUs::create($input);
                return redirect('admin/home#form6')->with('success', 'Home Section 4 Why Choose Us Data Added Successfully!');
            }
        }
        if ($request->has('form7')) {
            // dd($request);
            $request->validate([
                's5_process_heading' => 'required',
                's5_process_sub_heading' => 'required',


            ]);

            $input['s5_process_heading'] = $request->s5_process_heading;
            $input['s5_process_sub_heading'] = $request->s5_process_sub_heading;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home#form7')->with('success', 'Home Section 5 Process Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home#form7')->with('success', 'Home Section 5 Process Data Added Successfully!');
            }
        }
        if ($request->has('form8')) {
            // dd($request);
            $request->validate([
                's6_feedback_heading' => 'required',
                's6_feedback_sub_heading' => 'required',

            ]);

            $input['s6_feedback_heading'] = $request->s6_feedback_heading;
            $input['s6_feedback_sub_heading'] = $request->s6_feedback_sub_heading;


            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home#form8')->with('success', 'Home Section 6 Client Feedback Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home#form8')->with('success', 'Home Section 6 Client Feedback Data Added Successfully!');
            }
        }
        if ($request->has('form9')) {
            // dd($request);
            $request->validate([
                's7_call_heading' => 'required',
                's7_call_sub_heading' => 'required',
                's7_button_name' => 'required',
                's7_button_url' => 'required',
                's7_call_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    's7_call_image_path' => 'Please upload an image smaller than 4 MB',
                ],

            ]);

            $input['s7_call_heading'] = $request->s7_call_heading;
            $input['s7_call_sub_heading'] = $request->s7_call_sub_heading;
            $input['s7_call_sub_heading'] = $request->s7_call_sub_heading;
            $input['s7_button_name'] = $request->s7_button_name;
            $input['s7_button_name'] = $request->s7_button_name;
            $input['s7_button_url'] = $request->s7_button_url;
            $input['alt_text_s7_call_image_path'] = $request->alt_text_s7_call_image_path;
            
            if ($request->hasFile('s7_call_image_path')) {
                $input['s7_call_image_path'] = $this->verifyAndUpload($request, 's7_call_image_path', 'admin/home');
                $input['s7_call_image_name'] = $request->file('s7_call_image_path')->getClientOriginalName();
            }
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home#form9')->with('success', 'Home Section 7 Call To Action Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home#form9')->with('success', 'Home Section 7 Call To Action Data Added Successfully!');
            }
        }
        if ($request->has('form10')) {
            // dd($request);
            $request->validate([
                's8_blog_heading' => 'required',
                's8_blog_sub_heading' => 'required',


            ]);

            $input['s8_blog_heading'] = $request->s8_blog_heading;
            $input['s8_blog_sub_heading'] = $request->s8_blog_sub_heading;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home#form10')->with('success', 'Home Section 8 Blogs Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home#form10')->with('success', 'Home Section 8 Blogs Data Added Successfully!');
            }
        }
        if ($request->has('form11')) {
            // dd($request);

            $input['meta_title'] = $request->meta_title;
            $input['meta_keyword'] = $request->meta_keyword;
            $input['meta_description'] = $request->meta_description;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Home::find($id)->update($input);
                return redirect('admin/home#form11')->with('success', 'Home SEO Content Data Updated Successfully!');
            } else {
                // If no record exists, create a new HomePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                Home::create($input);
                return redirect('admin/home#form11')->with('success', 'Home SEO Content Data Added Successfully!');
            }
        }
    }
}
