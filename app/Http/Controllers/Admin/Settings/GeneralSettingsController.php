<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralSettings;
use App\Traits\MediaTrait;

class GeneralSettingsController extends Controller
{
    use MediaTrait;
    public function index()
    {
            $general_settings = GeneralSettings::where('status', '=', 'active')->first();
            return view('Admin.Settings.general-setting', compact('general_settings'));
        
    }


    public function store(Request $request)
    { 
       $id = $request->id;
        if ($request->has('form1')){
            $request->validate([
                'banner_heading' => 'required',
                'banner_image_path' => 'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    'banner_image_path' => "Please upload an image smaller than 4 MB",
                ],
            ]);
            $input['banner_heading'] = $request->banner_heading;
            $input['alt_text_banner'] = $request->alt_text_banner;
            
            if ($request->hasFile('banner_image_path')) {
                $input['banner_image_path'] = $this->verifyAndUpload($request, 'banner_image_path', 'general_setting');
                $input['banner_image_name'] = $request->file('banner_image_path')->getClientOriginalName();
            }
            if (!empty($id)) {
                    $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                    $input['modified_ip_address'] = $request->ip();
                    GeneralSettings::where('id', '=', $id)->update($input);
                    return redirect('admin/general-setting')->with('success', 'General settings banner updated successfully!');
            } else {
                    $input['created_by'] = auth()->guard('master_admins')->user()->id;
                    $input['created_ip_address'] = $request->ip();
                    GeneralSettings::create($input);
                    return redirect('admin/general-setting')->with('success', 'General settings banner added successfully!');
            }
        }

        if ($request->has('form2')){
            $request->validate([ 
                'contact_heading' => 'required',
                'contact_sub_heading' => 'required',
                'contact_description' => 'required',
                'opening_hr' => 'required',
                //'closing_time' => 'required',
                'email' => 'required',
                'mobile' => 'required',
                'address' => 'required',
                'map_link' => 'required',
              
            ]);
            $input['contact_heading'] = $request->contact_heading;
            $input['contact_sub_heading'] = $request->contact_sub_heading;
            $input['contact_description'] = $request->contact_description;
            $input['opening_hr'] = $request->opening_hr;
            $input['closing_time'] = $request->closing_time;
            $input['email'] = $request->email;
            $input['mobile'] = $request->mobile;
            $input['address'] = $request->address;
            $input['map_link'] = $request->map_link;
           
            if (!empty($id)) {
                    $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                    $input['modified_ip_address'] = $request->ip();
                    GeneralSettings::where('id', '=', $id)->update($input);
                    return redirect('admin/general-setting#form2')->with('success', 'General settings contact details updated successfully!');
            } else {
                    $input['created_by'] = auth()->guard('master_admins')->user()->id;
                    $input['created_ip_address'] = $request->ip();
                    GeneralSettings::create($input);
                    return redirect('admin/general-setting#form2')->with('success', 'General settings contact details added successfully!');
            }
        }

        if ($request->has('form3')){
            
            $input['facebook_url'] = $request->facebook_url;
            $input['linkedin_url'] = $request->linkedin_url;
            $input['instagram_url'] = $request->instagram_url;
            $input['twitter_url'] = $request->twitter_url;
            if (!empty($id)) {
                    $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                    $input['modified_ip_address'] = $request->ip();
                    GeneralSettings::where('id', '=', $id)->update($input);
                    return redirect('admin/general-setting#form3')->with('success', 'General settings social media details updated successfully!');
            } else {
                    $input['created_by'] = auth()->guard('master_admins')->user()->id;
                    $input['created_ip_address'] = $request->ip();
                    GeneralSettings::create($input);
                    return redirect('admin/general-setting#form3')->with('success', 'General settings social media details added successfully!');
            }
        }


        if ($request->has('form4')){
            $request->validate([
                'support_heading' => 'required',
                'support_helpline_no' => 'required',
                'support_button_name' => 'required',
                'support_button_url' => 'required',
                'support_image_path' => 'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
                [
                    'support_image_path' => "Please upload an image smaller than 4 MB",
                ],
            ]);
            $input['support_heading'] = $request->support_heading;
            $input['support_helpline_no'] = $request->support_helpline_no;
            $input['support_button_name'] = $request->support_button_name;
            $input['support_button_url'] = $request->support_button_url;
             $input['alt_text_support_image'] = $request->alt_text_support_image;
           
            if ($request->hasFile('support_image_path')) {
                $input['support_image_path'] = $this->verifyAndUpload($request, 'support_image_path', 'general_setting');
                $input['support_image_name'] = $request->file('support_image_path')->getClientOriginalName();
            }
            if (!empty($id)) {
                    $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                    $input['modified_ip_address'] = $request->ip();
                    GeneralSettings::where('id', '=', $id)->update($input);
                    return redirect('admin/general-setting#form4')->with('success', 'General settings support area updated successfully!');
            } else {
                    $input['created_by'] = auth()->guard('master_admins')->user()->id;
                    $input['created_ip_address'] = $request->ip();
                    GeneralSettings::create($input);
                    return redirect('admin/general-setting#form4')->with('success', 'General settings support area added successfully!');
            }
        }

        
    }
}
