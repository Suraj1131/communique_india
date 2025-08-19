<?php

namespace App\Http\Controllers\Front\Careers;

use App\Models\Career;
use App\Models\CareerList;
use Illuminate\Http\Request;
use App\Models\CareerApplication;
use App\Http\Controllers\Controller;
use App\Traits\MediaTrait;
use Illuminate\Support\Facades\Crypt;

class FrontCareersController extends Controller
{
    use MediaTrait;
    public function index(Request $request){
        $data = Career::where('status','active')
                        ->select([
                            'banner_heading',
                            'banner_image_path',
                            'banner_image_name',

                            'section_1_heading',
                            'section_1_sub_heading',
                            'section_1_description',
                            'section_1_image_path',
                            'section_1_image_name',

                            'section_2_heading',
                            'section_2_sub_heading',
                        ])
                        ->first();
        $career_data = CareerList::where('status','active')
                                ->select([
                                    'job_title',
                                    'slug_url',
                                    'experience',
                                    'job_type',
                                    'short_description',
                                    'long_description',
                                    'key_responsibilities',
                                    'requirements',
                                    'perks_benefits',

                                    'meta_title',
                                    'meta_keyword',
                                    'meta_description'
                                ])
                                ->orderBy('id','desc')
                                ->get();
        return view('Front.careers',compact('data','career_data'));   
    }

    public function CareerDetails($slug){

        $data = Career::where('status','active')
                        ->select([
                            'banner_heading',
                            'banner_image_path',
                            'banner_image_name',

                        ])
                        ->first();

        $career_data = CareerList::where('status','active')
                                ->select([
                                    'id',
                                    'job_title',
                                    'slug_url',
                                    'experience',
                                    'job_type',
                                    'short_description',
                                    'long_description',
                                    'key_responsibilities',
                                    'requirements',
                                    'perks_benefits',

                                    'meta_title',
                                    'meta_keyword',
                                    'meta_description'
                                ])
                                ->where('slug_url',$slug)
                                ->orderBy('id','desc')
                                ->first();
        if(empty($career_data->id)){
            return redirect()->back()->with('error','Sorry! No data found');
        }
        return view('Front.career-details',compact('data','career_data'));   
    }

    public function CareerApplyAction(Request $request){
        // Validate input
        $request->validate([
            'name'     => 'required',
            'email'    => 'required',
            'mobile'   => 'required',
            'message'  => 'required',
            'resume'   => 'required', // max:2048 = 2MB
            //'captcha'  => 'required' // add captcha validation if applicable
        ]);
            $job_id = !empty($request->job_id)?Crypt::decrypt($request->job_id):'';
            // Store resume
            $resumePath = null;
            
            if ($request->hasFile('resume')) {
                $resumePath = $this->verifyAndUpload($request, 'resume', 'career_application_resume/'.$job_id);
                //$input['blog_image_name'] = $request->file('blog_image_path')->getClientOriginalName();
            }
        
            // Save to database
            $application = new CareerApplication();
            $application->name    = $request->name;
            $application->job_id    = $job_id;
            $application->email   = $request->email;
            $application->mobile  = $request->mobile;
            $application->message = $request->message;
            $application->resume  = $resumePath;
            $application->save();

            return redirect()->back()->with('success', 'Application submitted successfully!');
        
    }
}
