<?php

namespace App\Http\Controllers\Admin\CMS;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Traits\MediaTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Yajra\DataTables\DataTables;

class CategoryController extends Controller
{
     use MediaTrait;
    public function index()
    {
        return view('Admin.CMS.category');
    }
   
     public function store(Request $request)
    {
        $id = $request->id;
        $input = [];
        // if ($request->has('home_section_1')) {
            $request->validate([
                'category' => 'required',
            ]);
           
            $input['category'] = $request->category;
           
            if ($id) {
                $input['modified_by'] = auth()->guard('master_admins')->user()->id;
                $input['modified_ip_address'] = $request->ip();
                PortfolioCategory::find($id)->update($input);
                return redirect('admin/category')->with('success', 'Portfolio Category Data Updated Successfully!');
            } else {
                // If no record exists, create a new categoryPage
                $input['created_by'] = auth()->guard('master_admins')->user()->id;
                $input['created_ip_address'] = $request->ip();
                PortfolioCategory::create($input);
                return redirect('admin/category')->with('success', 'Portfolio Category Data Added Successfully!');
            }
        // }
         
    }  
    

    public function data_table(Request $request){
        $PortfolioCategory = PortfolioCategory::where('status', '!=', 'delete')->orderBy('id','DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($PortfolioCategory)
                ->addIndexColumn()
              

                ->addColumn('category', function ($row) {
                    return !empty($row->category) ? ucwords($row->category) : 'N/A' ;
                })

              
                ->addColumn('status', function ($row) {
                    if ($row->status == 'active') {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="portfolio_categories" data-flash="Portfolio Category Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a>';
                    } else {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="portfolio_categories" data-flash="Portfolio Category Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-off tgle-off status_button" aria-hidden="true" title=""></i></a>';
                    }
                })

                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="' . url('admin/portfolio-categories/edit/' . Crypt::encrypt($row->id)) . '"> <button type="button" data-id="' . $row->id . '" class="btn btn-warning btn-table-edit btn-xs" title="Edit"><i class="mdi mdi-pencil"></i></i></button></a>';
                    $actionBtn .= ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="portfolio_categories" data-flash="Portfolio Category Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
                    return $actionBtn;
                    
                })

                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }


    public function edit($id){
        try {
            $categoryid=Crypt::decrypt($id);
            $category = PortfolioCategory::find($categoryid);

            return view('Admin.CMS.category', compact('category'));
        } 
        catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('Admin.CMS.category')->with('error', 'Access Denied !');
        }
    }

    public function check_category_exist(Request $request) {
       
        $PortfolioCategory = PortfolioCategory::where('category', $request->category)->where('status','!=','delete')->first();
       
        // If no PortfolioCategory is found, it means the name is unique
        if (!$PortfolioCategory) {
            return response()->json(true);
        }

        // If a PortfolioCategory is found, check if it's the same as the one being edited
        if ($request->id == $PortfolioCategory->id) {
            return response()->json(true);
        }

        // Otherwise, the name is taken by another PortfolioCategory
        return response()->json(false);
    }

   
}
