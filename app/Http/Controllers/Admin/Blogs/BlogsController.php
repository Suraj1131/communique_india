<?php

namespace App\Http\Controllers\Admin\Blogs;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogBanner;
use App\Traits\MediaTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class BlogsController extends Controller
{
    use MediaTrait;
    public function index() {
        $blog=BlogBanner::where('status','active')->first();
        return view('Admin.Blogs.blogs',compact('blog'));
    }

    public function create(){
        return view('Admin.Blogs.add-blogs');
    }

    public function store(Request $request){
        $id = $request->id;

        $validated = $request->validate([
            'heading' => 'required',
            'added_by' => 'required',
            'slug_url' => 'required',
            'short_description' => 'required', 
            'long_description' => 'required',
            'alt_text' => 'required', 
            'blog_image_path' => 'image|mimes:jpg,jpeg,png,gif,svg|max:4096',
            [
                'blog_image_path' => "Please upload an image smaller than 4 MB",
            ],
        ]);

        $input['heading'] = $request->heading;
        $input['added_by'] = $request->added_by;
        $input['date'] = $request->date;
        $input['slug_url'] = $request->slug_url;
        $input['short_description'] = $request->short_description;
        $input['long_description'] = $request->long_description;

        $input['meta_title'] = $request->meta_title;
        $input['meta_keyword'] = $request->meta_keyword;
        $input['meta_description'] = $request->meta_description;
        $input['alt_text'] = $request->alt_text;
        if ($request->hasFile('blog_image_path')) {
            $input['blog_image_path'] = $this->verifyAndUpload($request, 'blog_image_path', 'images');
            $input['blog_image_name'] = $request->file('blog_image_path')->getClientOriginalName();
        }

        if (!empty($id)) {

            if(Blog::where('id', '!=', $request->id)
            ->where('status', '!=', 'delete')
            ->where('slug_url', $request->slug_url)
            ->exists()){
                return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
            }
            $input['modified_by'] = auth()->guard('master_admins')->user()->id;
            $input['modified_ip_address'] = $request->ip();
            Blog::find($id)->update($input);
            return redirect('admin/blogs')->with('success', 'Blog Updated Successfully!');
        } else {
            if(  Blog::where('status', '!=', 'delete')
            ->where('slug_url', $request->slug_url)
            ->exists()){
                return redirect()->back()->withInput()->with('error', 'Sorry, This slug URL has already been taken !');
            }
            $input['created_by'] = auth()->guard('master_admins')->user()->id;
            $input['created_ip_address'] = $request->ip();
            Blog::create($input);

            return redirect('admin/blogs')->with('success', 'Blog Added Successfully!');
        }


    }

    public function data_table(Request $request){
        $blogs = Blog::where('status', '!=', 'delete')->orderBy('id','DESC')->get();

        if ($request->ajax()) {
            return DataTables::of($blogs)
                ->addIndexColumn()
              
                ->addColumn('date', function ($row) {
                    $date='-';
                    if(!empty($row->date)){
                       $date= Carbon::parse($row->date)->format('d-m-Y');
                    } 
                    return $date;
                })

                ->addColumn('added_by', function ($row) {
                    return !empty($row->added_by) ? ucwords($row->added_by) : 'N/A' ;
                })

                ->addColumn('heading', function ($row) {
                    return !empty($row->heading) ? $row->heading : '' ;
                })
                
              
                ->addColumn('status', function ($row) {
                    if ($row->status == 'active') {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="blogs" data-flash="Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-on tgle-on status_button" aria-hidden="true" title=""></i></a>';
                    } else {
                        return '<a href="javascript:void(0)" data-id="' . $row->id . '" data-table="blogs" data-flash="Status Changed Successfully!" class="change-status fs-3"><i class="fa fa-toggle-off tgle-off status_button" aria-hidden="true" title=""></i></a>';
                    }
                })

                ->addColumn('action', function ($row) {
                    $actionBtn = '<a href="' . url('admin/blogs/edit/' . Crypt::encrypt($row->id)) . '"> <button type="button" data-id="' . $row->id . '" class="btn btn-warning btn-table-edit btn-xs" title="Edit"><i class="mdi mdi-pencil"></i></i></button></a>';
                    $actionBtn .= ' <a href="javascript:void;" data-id="' . $row->id . '" data-table="blogs" data-flash="Blog Deleted Successfully!" class="btn btn-danger btn-table-delete btn-xs delete btn-xs" title="Delete"><i class="mdi mdi-trash-can"></a>';
                    return $actionBtn;
                    
                })

                ->rawColumns(['action', 'status', 'blog_image_path'])
                ->make(true);
        }
    }


    public function edit($id){
        try {
            $blogid=Crypt::decrypt($id);
            $Blogs = Blog::find($blogid);

            return view('Admin.Blogs.add-blogs', compact('Blogs'));
        } 
        catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return redirect('Admin.Blogs.add-blogs')->with('error', 'Access Denied !');
        }
    }

    public function check_url_exist(Request $request) {
       
        $Blog = Blog::where('slug_url', $request->slug_url)->where('status','!=','delete')->first();
       
        // If no Blog is found, it means the name is unique
        if (!$Blog) {
            return response()->json(true);
        }

        // If a Blog is found, check if it's the same as the one being edited
        if ($request->id == $Blog->id) {
            return response()->json(true);
        }

        // Otherwise, the name is taken by another Blog
        return response()->json(false);
    }

    public function blog_info(Request $request) 
    {
        // dd($request);
        $id = $request->id;
        $input['blog_banner_heading'] = $request->blog_banner_heading;
        if($request->hasFile('blog_banner_image_path')){
            $input['blog_banner_image_path'] = $this->verifyAndUpload($request,'blog_banner_image_path','admin/Blogpage');
            $input['blog_banner_image_name'] = $request->file('blog_banner_image_path')->getClientOriginalName();
            
        }
            $input['alt_text'] = $request->alt_text;
        
        if ($id) {
            $input['modified_by'] = auth()->guard('master_admins')->user()->id;
            $input['modified_ip_address'] = $request->ip();
            BlogBanner::find($id)->update($input);
            return redirect('admin/blogs')->with('success', 'Blog Banner Data Updated Successfully!');
        } else {
            // If no record exists, create a new HomePage
            $input['created_by'] = auth()->guard('master_admins')->user()->id;
            $input['created_ip_address'] = $request->ip();
            BlogBanner::create($input);
            return redirect('admin/blogs')->with('success', 'Blog Banner Data Added Successfully!');
        }
        
        
    }

}
