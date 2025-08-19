<?php

namespace App\Http\Controllers\Admin\Service;

use App\Http\Controllers\Controller;
use App\Models\ServiceFAQs;
use App\Models\ServiceImages;
use App\Models\Services;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;
use Str; 

class ServiceController extends Controller
{
    use MediaTrait;
    public function index()
    {
        return view('Admin.Services.services');
    }
    public function create()
    {
        return view('Admin.Services.add');
    }



    public function store(Request $request)
    {
        // dd($request);
        $id = $request->id;
        $input = [];
        if ($request->has('form1')) {
            // dd($request);
            $request->validate([
                'service_name' => 'required',
                'slug_url' => 'required',
                'description_1' => 'required',
                'description_2' => 'required',
                'key_point' => 'required',
                'banner_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'banner_image_path' => 'Please upload an image smaller than 4 MB',
                ],
                'service_image_path' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
                [
                    'service_image_path' => 'Please upload an image smaller than 4 MB',
                ],
            ]);

            $input['service_name'] = $request->service_name;
            $input['slug_url'] = $request->slug_url;
            $input['description_1'] = $request->description_1;
            $input['description_2'] = $request->description_2;
            $input['key_point'] = json_encode($request->key_point);

            $input['alt_text'] = $request->alt_text;
            $input['alt_text_banner'] = $request->alt_text_banner;

            if ($request->hasFile('banner_image_path')) {
                $input['banner_image_path'] = $this->verifyAndUpload($request, 'banner_image_path', 'admin/services');
                $input['banner_image_name'] = $request->file('banner_image_path')->getClientOriginalName();
            }
            if ($request->hasFile('service_image_path')) {
                $input['service_image_path'] = $this->verifyAndUpload($request, 'service_image_path', 'admin/portfolio');
                $input['service_image_name'] = $request->file('service_image_path')->getClientOriginalName();
            }

            if ($id) {
                if (Services::where('id', '!=', $request->id)
                    ->where('status', '!=', 'delete')
                    ->where('slug_url', $request->slug_url)
                    ->exists()
                ) {
                    return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
                }
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Services::find($id)->update($input);
                return redirect('admin/service-edit/' . Crypt::encrypt($id))->with('success', 'Service Section 1 Data Updated Successfully!');
            } else {
                if (Services::where('status', '!=', 'delete')
                    ->where('slug_url', $request->slug_url)
                    ->exists()
                ) {
                    return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
                }
                // If no record exists, create a new servicePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $data = Services::create($input);
                return redirect('admin/service-edit/' . Crypt::encrypt($data->id))->with('success', 'Service Section 1 Data Added Successfully!');
            }
        }
        if ($request->has('form2')) {
            // dd($request);
            $request->validate([
                'service_s2_image_path.*' => 'image|mimes:jpg,jpeg,png,svg|max:4096',
            ], [
                'service_s2_image_path.*.max' => 'Please upload images smaller than 4 MB',
            ]);

            // Check if ID exists or not
            if (!$id) {
                // Create a new portfolio entry if ID is missing
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $newPortfolio = Services::create($input);
                $id = $newPortfolio->id; // Now we have a valid ID
            }
            $alt_text_arr = $request->alt_texts;
           
            // Process and store uploaded images
            if ($files = $request->file('service_s2_image_path')) {
                foreach ($files as $k => $file) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = time() . Str::random(5) . '.' . $extension;
                    $originalName = $file->getClientOriginalName();
                    $filePath = $file->storeAs('public/admin/service_images', $filename);
                   
                    ServiceImages::create([
                        'service_id' => $id,
                        'service_s2_image_path' => $filePath,
                        'service_s2_image_name' => $originalName,
                        'alt_text' => !empty($alt_text_arr[$k-1])?$alt_text_arr[$k-1]:'',
                        'created_by' => auth()->guard('master_admins')->user()->id,
                        'created_ip_address' => $request->ip(),
                    ]);
                }
            }

            return redirect('admin/service-edit/' . Crypt::encrypt($id) . '#form2')->with('success', 'Service Images uploaded successfully!');
        }
        if ($request->has('form3')) {
            // dd($request);
            $request->validate([
                'faq_heading' => 'required',
                'faq_description' => 'required',
            ]);

            $input['faq_heading'] = $request->faq_heading;
            $input['faq_description'] = $request->faq_description;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Services::find($id)->update($input);
                return redirect('admin/service-edit/' . Crypt::encrypt($id) . '#form3')->with('success', 'Service Section 3 FAQ Data Updated Successfully!');
            } else {
                // If no record exists, create a new ServicePage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $data = Services::create($input);
                return redirect('admin/service-edit/' . Crypt::encrypt($data->id) . '#form3')->with('success', 'Service Section 3 FAQ Data Added Successfully!');
            }
        }
        if ($request->has('form4')) {
            // dd($request);
            $request->validate([
                'faq_question' => 'required|string',
                'faq_answer' => 'required|string',
            ]);

            $id = $request->id; // This is the Services ID (parent)
            $faqId = $request->faq_id; // This should be passed via a hidden field if updating FAQ

            // If parent service does not exist yet, create one
            if (!$id) {
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $newService = Services::create($input);
                $id = $newService->id;
            }

            $faqInput = [
                'service_id' => $id,
                'faq_question' => $request->faq_question,
                'faq_answer' => $request->faq_answer,
            ];

            // Update or Create FAQ
            if ($faqId) {
                $faqInput['modified_by'] = auth()->guard('master_admins')->user()->id;
                $faqInput['modified_ip_address'] = $request->ip();

                ServiceFAQs::findOrFail($faqId)->update($faqInput);

                return redirect('admin/service-edit/' . Crypt::encrypt($id) . '#form4')
                    ->with('success', 'Service Section 4 FAQ updated successfully!');
            } else {
                $faqInput['created_by'] = auth()->guard('master_admins')->user()->id;
                $faqInput['created_ip_address'] = $request->ip();

                ServiceFAQs::create($faqInput);

                return redirect('admin/service-edit/' . Crypt::encrypt($id) . '#form4')
                    ->with('success', 'Service Section 4 FAQ added successfully!');
            }
        }

        if ($request->has('form5')) {
            // dd($request);

            $input['meta_title'] = $request->meta_title;
            $input['meta_keyword'] = $request->meta_keyword;
            $input['meta_description'] = $request->meta_description;

            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                Services::find($id)->update($input);
                return redirect('admin/service-edit/' . Crypt::encrypt($id) . '#form5')->with('success', 'Portfolio SEO Content Data Updated Successfully!');
            } else {
                // If no record exists, create a new PortfolioPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                $data = Services::create($input);
                return redirect('admin/service-edit/' . Crypt::encrypt($data->id) . '#form5')->with('success', 'Portfolio SEO Content Data Added Successfully!');
            }
        }
    }


    public function data_table(Request $request)
    {
        $Services = Services::where('status', '!=', 'delete')->orderBy('id', 'DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($Services)
                ->addIndexColumn()

                ->addColumn('service_name', function ($row) {
                    return !empty($row->service_name) ? $row->service_name : '';
                })

                ->addColumn('status', function ($row) {
                    if ($row->status == 'active') {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="services" data-flash="Service Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a>';
                    } else {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="services" data-flash="Service Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-off tgle-off status_button" aria-hidden="true" title=""></i></a>';
                    }
                })

                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="' . url('admin/service-edit/' . Crypt::encrypt($row->id)) . '"> <button type="button" data-id="' . $row->id . '" class="btn btn-warning btn-table-edit btn-xs" title="Edit"><i class="mdi mdi-pencil"></i></i></button></a>';
                    $actionBtn .= ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="services" data-flash="Service Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
                    return $actionBtn;
                })

                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }

    public function faq_data_table(Request $request)
    {
        $serviceId = $request->service_id;

        $ServiceFAQs = ServiceFAQs::where('status', '!=', 'delete')
            ->where('service_id', $serviceId)
            ->orderBy('id', 'DESC')
            ->get();

        if ($request->ajax()) {
            return DataTables::of($ServiceFAQs)
                ->addIndexColumn()

                ->addColumn('faq_question', function ($row) {
                    return e($row->faq_question); // escape HTML
                })

                ->addColumn('faq_answer', function ($row) {
                    return e($row->faq_answer); // escape HTML
                })

                ->addColumn('status', function ($row) {
                    $icon = $row->status === 'active'
                        ? 'fa-toggle-on tgle-on'
                        : 'fa-toggle-off tgle-off';
                    return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="service_f_a_qs" data-flash="Service FAQs Status Changed Successfully!" class="change-status fs-3"><i class="fa ' . $icon . ' status_button" aria-hidden="true" title=""></i></a>';
                })

                ->addColumn('action', function ($row) use ($serviceId) {
                    $editUrl = url('admin/service-edit/' . Crypt::encrypt($serviceId)) . '/' . $row->id . '#form4';

                    $actionBtn = '<a href="' . $editUrl . '">
                                <button type="button" class="btn btn-warning btn-table-edit btn-xs" title="Edit">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                              </a>';

                    $actionBtn .= ' <a href="javascript:void(0);" data-id="' . $row->id . '" data-table="service_f_a_qs" data-flash="Service FAQs Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete" title="Delete">
                                    <i class="mdi mdi-trash-can"></i>
                                </a>';

                    return $actionBtn;
                })

                ->rawColumns(['status', 'action']) // allow HTML only for these columns
                ->make(true);
        }
    }


    // public function edit($id,$faq_id=null)
    // {
    //     try {
    //         $serviceid = Crypt::decrypt($id);
    //         $Services = Services::find($serviceid);
    //         $ServiceImagesLogo = ServiceImages::where('status', 'active')->where('service_id', $serviceid)->get();
    //         if(!empty($faq_id)){
    //             $ServiceFAQs = ServiceFAQs::where('status', 'active')->where('service_id', $serviceid)->where('id', $faq_id)->first();
    //             return view('Admin.Services.add', compact('Services', 'ServiceFAQs', 'ServiceImagesLogo'));
    //         }
    //         return view('Admin.Services.add', compact('Services', 'ServiceImagesLogo'));
    //     } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
    //         return redirect('Admin.Services.add')->with('error', 'Access Denied !');
    //     }
    // }

    public function edit($id, $faq_id = null)
    {
        try {
            $serviceId = Crypt::decrypt($id);
            $Services = Services::findOrFail($serviceId);
            $ServiceImagesLogo = ServiceImages::where([
                ['status', 'active'],
                ['service_id', $serviceId]
            ])->get();

            $data = compact('Services', 'ServiceImagesLogo');

            if (!empty($faq_id)) {
                $ServiceFAQs = ServiceFAQs::where([
                    ['status', 'active'],
                    ['service_id', $serviceId],
                    ['id', $faq_id]
                ])->first();

                if ($ServiceFAQs) {
                    $data['ServiceFAQs'] = $ServiceFAQs;
                }
            }

            return view('Admin.Services.add', $data);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect()->route('admin.service.add')->with('error', 'Access Denied!');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.service.add')->with('error', 'Service not found!');
        }
    }


    public function service_delete(Request $request)
    {
        $delete_id['status'] = 'delete';
        $delete_id['modified_by'] = auth()->guard('master_admins')->user()->id;
        $delete_id['modified_ip_address'] = $request->ip();

        $delete_ImagesVideos = ServiceImages::where('id', $request->id)
            ->update($delete_id);

        if (!empty($delete_ImagesVideos)) {
            return response()->json([
                'status' => 200,
                'message' => 'Service Section 2 Image Deleted Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'We are unable to delete your data at this time'

            ]);
        }
    }

    public function check_service_url_exist(Request $request)
    {

        $Services = Services::where('slug_url', $request->slug_url)->where('status', '!=', 'delete')->first();

        // If no Services is found, it means the name is unique
        if (!$Services) {
            return response()->json(true);
        }

        // If a Services is found, check if it's the same as the one being edited
        if ($request->id == $Services->id) {
            return response()->json(true);
        }

        // Otherwise, the name is taken by another Services
        return response()->json(false);
    }
}
