<?php

namespace App\Http\Controllers\Admin\CareerApplicant;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class CareerApplicantController extends Controller
{
    public function index()
    {
        return view('Admin.Careers.career-applicant');
    }

    public function data_table(Request $request)
    {
        // Optional: Use these values for additional logic
        $selectAll = $request->input('select_all');
        $selectedIds = $request->input('selected_ids', []);
        
        $CareerApplication = CareerApplication::with('jobinfo')
            ->where('status', '!=', 'delete')
            ->orderBy('id', 'desc');
            // ->get();
        if($selectAll){
             if ($request->ajax()) {
                    return DataTables::of($CareerApplication)

                         ->addColumn('check', function ($row) {
                            $actionBtn = '<input class="contact_enq_id" type="checkbox" checked value="' . $row->id . '">';
                            return $actionBtn;
                        })
                        ->addIndexColumn()
                        ->addColumn('date', fn($row) => !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d-m-Y') : '')
                        ->addColumn('job_title', fn($row) => !empty($row->jobinfo) ? $row->jobinfo->job_title : '')
                        ->addColumn('name', fn($row) => $row->name ?? '')
                        ->addColumn('email', fn($row) => $row->email ?? '')
                        ->addColumn('mobile', fn($row) => $row->mobile ?? '')
                        ->addColumn('message', fn($row) => strip_tags($row->message ?? ''))
                        ->addColumn('resume', function ($row) {
                            return !empty($row->resume)
                                ? '<a href="' . url('/') . Storage::url($row->resume) . '" download>Resume Download</a>'
                                : '-';
                        })
                        ->addColumn('action', function ($row) {
                            return '<a href="javascript:void;" data-id="' . $row->id . '" data-table="career_applications" data-flash="Career Applicant Deleted Successfully!" class="btn btn-danger btn-xs delete" title="Delete"><i class="mdi mdi-trash-can"></i></a>';
                        })
                        ->rawColumns(['check', 'resume', 'action'])
                        ->make(true);
                }
        }else{
             if ($request->ajax()) {
                return DataTables::of($CareerApplication)

                    ->addColumn('check', function ($row) use ($selectedIds) {
                        $isChecked = in_array($row->id, $selectedIds) ? 'checked' : '';
                        return '<input class="contact_enq_id" type="checkbox" value="' . $row->id . '" ' . $isChecked . '>';
                    })
                    ->addIndexColumn()
                    ->addColumn('date', fn($row) => !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d-m-Y') : '')
                    ->addColumn('job_title', fn($row) => !empty($row->jobinfo) ? $row->jobinfo->job_title : '')
                    ->addColumn('name', fn($row) => $row->name ?? '')
                    ->addColumn('email', fn($row) => $row->email ?? '')
                    ->addColumn('mobile', fn($row) => $row->mobile ?? '')
                    ->addColumn('message', fn($row) => strip_tags($row->message ?? ''))
                    ->addColumn('resume', function ($row) {
                        return !empty($row->resume)
                            ? '<a href="' . url('/') . Storage::url($row->resume) . '" download>Resume Download</a>'
                            : '-';
                    })
                    ->addColumn('action', function ($row) {
                        return '<a href="javascript:void;" data-id="' . $row->id . '" data-table="career_applications" data-flash="Career Applicant Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete" title="Delete"><i class="mdi mdi-trash-can"></i></a>';
                    })
                    ->rawColumns(['check', 'resume', 'action'])
                    ->make(true);
            }

        }
       
    }


    public function delete(Request $request){
        $ids_str = $request->ids;
        $all = $request->all;

        if($all=='all'){
             $set = [
                'status' => 'delete',
                'modified_by' => 1
            ];
            $deleted = CareerApplication::where('status','!=', 'delete')->update($set);

            if ($deleted) {
                return response()->json(['status' => true, 'message' => 'Records deleted successfully.']);
            } else {
                return response()->json(['status' => false, 'message' => 'No records were updated.'], 404);
            }
        }else{
            if (empty($ids_str)) {
                return response()->json(['success' => false, 'message' => 'No IDs provided.'], 400);
            }
            $ids = explode(',',$ids_str);
            $set = [
                'status' => 'delete',
                'modified_by' => 1
            ];

            $deleted = CareerApplication::whereIn('id', $ids)->where('status','!=', 'delete')->update($set);

            if ($deleted) {
                return response()->json(['status' => true, 'message' => 'Records deleted successfully.']);
            } else {
                return response()->json(['status' => false, 'message' => 'No records were updated.'], 404);
            }
        }
    }
}
