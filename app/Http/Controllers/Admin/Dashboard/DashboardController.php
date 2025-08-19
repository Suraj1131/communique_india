<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\CareerList;
use App\Models\ContactUsEnqury;
use App\Models\Portfolio;
use App\Models\Services;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $contact_count=ContactUsEnqury::where('status','!=','delete')->count();
        $portfolio_count=Portfolio::where('status','!=','delete')->count();
        $career_count=CareerList::where('status','!=','delete')->count();
        $careerEq_count=CareerApplication::where('status','!=','delete')->count();
        $service_count=Services::where('status','!=','delete')->count();
        $blog_count=Blog::where('status','!=','delete')->count();
        return view('Admin.Dashboard.index',compact('contact_count','portfolio_count','career_count','careerEq_count','service_count','blog_count'));
    }
}
