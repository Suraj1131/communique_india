<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\LegalPages;
use App\Models\WebSectionPermission;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LegalPagesController extends Controller
{
    use MediaTrait;
    public function index()
    {

        return view('Admin.CMS.legal');
    }



    public function store(Request $request)
    {
        if (!empty($request->page_name)) {
            $LegalPages = LegalPages::where('page_name', $request->page_name)->first();
            $input["alt_text_banner"] = $request->alt_text_banner;
            if (!empty($LegalPages)) {
                $input["description"] = $request->description;
                if ($request->hasFile('banner_image')) {
                    $input['banner_image'] = $this->verifyAndUpload($request, 'banner_image', 'images');
                    $input['banner_image_name'] = $request->file('banner_image')->getClientOriginalName();
                }
                $LegalPages = LegalPages::where('page_name', $request->page_name)->update($input);
                return redirect()->back()->with('success', "Page updated");
            } else {

                
                $input["page_name"] = $request->page_name;
                $input["description"] = $request->description;
                if ($request->hasFile('banner_image')) {
                    $input['banner_image'] = $this->verifyAndUpload($request, 'banner_image', 'images');
                    $input['banner_image_name'] = $request->file('banner_image')->getClientOriginalName();
                }
                $LegalPages = LegalPages::create($input);
                return redirect()->back()->with('success', "Page created");
            }
        }
    }

    public function legal_content(Request $request)
    {
        $description = '';

        if (!empty($request->page)) {
            $LegalPages = LegalPages::where('page_name', $request->page)->first();

            if ($LegalPages) {
                $description = $LegalPages->description;
                $alt_text_banner = $LegalPages->alt_text_banner;
                $banner_image = url('/') . Storage::url($LegalPages->banner_image);
            }
        }

        return response()->json(['description' => $description, 'banner_image' => $banner_image, 'foundData' => !empty($description),'alt_text_banner' => $alt_text_banner]);
    }

    public function ChangeWebSectionStatus(Request $request){
        $section = $request->section;
        $section_status = $request->section_status;
        $data = WebSectionPermission::where('status','active')
                    ->select([
                        'id',
                        'permissions',
                    ])
                    ->first();
        if(!empty($data->permissions) && !empty($data->id)){
            $permissions = explode(',',$data->permissions);
            if($section_status=='on'){
                if(!in_array($section,$permissions)){
                        array_push($permissions,$section); 
                } 
                WebSectionPermission::where('status','active')->update(['permissions'=>implode(',',$permissions)]);
                return response()->json(['status' => true, 'message' => 'Status updated successfully']);
            }else if($section_status=='off'){
                $remove = $section;
                $key = array_search($remove, $permissions);
                if ($key !== false) {
                    unset($permissions[$key]);
                }
                $permissions = array_values($permissions);
                WebSectionPermission::where('status','active')->update(['permissions'=>implode(',',$permissions)]);
                return response()->json(['status' => true, 'message' => 'Status updated successfully']);

            }else{
                return response()->json(['status' => false, 'message' => 'Something went wrong.']);
            }
        }else{
            
            WebSectionPermission::create(['permissions'=>$section]);
            return response()->json(['status' => true, 'message' => 'Status updated']);
        }
    }
}
