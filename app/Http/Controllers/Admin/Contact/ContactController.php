<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\Controller;
use App\Models\ContactUsEnqury;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ContactController extends Controller
{
    public function index()
    {
        return view('Admin.Contact.contact');
    }

    public function data_table(Request $request)
    {
        $ContactUsEnqury = ContactUsEnqury::where('status', '!=', 'delete')->orderBy('id', 'DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($ContactUsEnqury)
                ->addColumn('check', function ($row) {
                    $actionBtn = '<input class="contact_enq_id" type="checkbox" value="' . $row->id . '">';
                    return $actionBtn;
                })
                ->addIndexColumn()
                ->addColumn('date', function ($row) {
                    return !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d-m-Y') : '';
                })

                ->addColumn('name', function ($row) {
                    return !empty($row->name) ? $row->name : '';
                })
                ->addColumn('email', function ($row) {
                    return !empty($row->email) ? $row->email : '';
                })
                ->addColumn('mobile', function ($row) {
                    return !empty($row->phone) ? $row->phone : '';
                })
                ->addColumn('subject', function ($row) {
                    return !empty($row->subject) ? $row->subject : '';
                })
                ->addColumn('message', function ($row) {
                    return !empty($row->message) ? $row->message : '';
                })
                

                ->addColumn('action', function ($row) {
                    $actionBtn = ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="contact_us_enquries" data-flash="Contact Enquiry Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
                    return $actionBtn;
                })

                ->rawColumns(['check','action', 'status'])
                ->make(true);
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
            $deleted = ContactUsEnqury::where('status','!=', 'delete')->update($set);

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

            $deleted = ContactUsEnqury::whereIn('id', $ids)->where('status','!=', 'delete')->update($set);

            if ($deleted) {
                return response()->json(['status' => true, 'message' => 'Records deleted successfully.']);
            } else {
                return response()->json(['status' => false, 'message' => 'No records were updated.'], 404);
            }
        }
    }
}
