@section('meta_title')
    Add Portfolio | COMMUNIQUE INDIA
@endsection
@extends('Admin.Layouts.layout')
@section('content')

    @php 
        $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
    @endphp
    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 1 - {{ !empty($Portfolio) ? 'Edit' : 'Add' }} Portfolio</h4>
                            <a href="{{ url('admin/portfolio') }}" class="btn btn-secondary waves-effect waves-light add-btn"><span
                                    class="btn-label"> <i class="fas fa-long-arrow-alt-left"></i></span>Back</a>
                        </div>
                        <div class="card department-card">
                            <div class="card-body">
                                <form action="{{ url('admin/portfolio-store') }}" method="post" enctype="multipart/form-data"
                                    id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Portfolio->id) ? $Portfolio->id : '' }}">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="row">
                                                <div class="col-4">
                                                    <label for="category" class="form-label">Category <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <select class="form-select" name="category" id="category">
                                                        <option value="">Select Category</option>
                                                        @if (!empty($PortfolioCategories) && $PortfolioCategories->count() > 0)
                                                            @foreach ($PortfolioCategories as $PortfolioCategory)
                                                                <option
                                                                    value="{{ !empty($PortfolioCategory->id) ? $PortfolioCategory->id : '' }}"
                                                                    {{ !empty($Portfolio->category) && !empty($PortfolioCategory->id) && $Portfolio->category == $PortfolioCategory->id ? 'selected' : '' }}>
                                                                    {{ !empty($PortfolioCategory->category) ? $PortfolioCategory->category : '' }}
                                                                </option>
                                                            @endforeach
                                                        @endif

                                                    </select>
                                                    @if ($errors->has('category'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('category') }}</b></span>
                                                    @endif
                                                </div>
                                                <div class="col-8">
                                                    <label for="portfolio_heading" class="form-label required-field">Portfolio
                                                        Heading</label>
                                                    <input type="text" class="form-control" id="portfolio_heading"
                                                        name="portfolio_heading"
                                                        value="{{ !empty($Portfolio->portfolio_heading) ? $Portfolio->portfolio_heading : '' }}">
                                                    @if ($errors->has('portfolio_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('portfolio_heading') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="my-2 col-6">
                                                    <label for="overview_heading" class="form-label required-field">Overview
                                                        Heading</label>
                                                    <input type="text" class="form-control" id="overview_heading"
                                                        name="overview_heading"
                                                        value="{{ !empty($Portfolio->overview_heading) ? $Portfolio->overview_heading : '' }}">
                                                    @if ($errors->has('overview_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('overview_heading') }}</b></span>
                                                    @endif
                                                </div>
                                                <div class="my-2 col-6">
                                                    <label for="slug_url" class="form-label required-field">Slug URL</label>
                                                    <input type="text" class="form-control" id="slug_url"
                                                        name="slug_url"
                                                        value="{{ !empty($Portfolio->slug_url) ? $Portfolio->slug_url : '' }}">
                                                    @if ($errors->has('slug_url'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('slug_url') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 description_1">
                                                    <label for="description_1" class="form-label required-field">Description 1</label>
                                                    <textarea type="text" rows="5" class="form-control summernote" id="description_1" name="description_1"
                                                        value="">{{ !empty($Portfolio->description_1) ? $Portfolio->description_1 : '' }}</textarea>
                                                    @if ($errors->has('description_1'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('description_1') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mt-3 col-12 description_2">
                                                    <label for="description_2" class="form-label required-field">Description 2</label>
                                                    <textarea type="text" rows="5" class="form-control summernote" id="description_2" name="description_2"
                                                        value="">{{ !empty($Portfolio->description_2) ? $Portfolio->description_2 : '' }}</textarea>
                                                    @if ($errors->has('description_2'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('description_2') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-4 add-ticket-image-upload mb-2">
                                            <div class="mt-0 banner_image_path">
                                                <p class="mb-1 required-field">Card/Banner Image </p>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(1900px)*H(578px) <br>
                                                    Upload only jpg, png & svg files.</p>
                                                <input type="file" data-plugins="dropify" name="banner_image_path"
                                                    id="banner_image_path" size="40" accept="image/*"
                                                    data-default-file="{{ !empty($Portfolio->banner_image_path) && Storage::exists($Portfolio->banner_image_path) ? url('/') . Storage::url($Portfolio->banner_image_path) : '' }}" />
                                                @if ($errors->has('banner_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('banner_image_path') }}</b></span>
                                                @endif

                                            </div>
                                            <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_banner" value="{{ !empty($Portfolio->alt_text_banner) ? $Portfolio->alt_text_banner : '' }}">
                                            </div>
                                            <div class="mt-2 portfolio_image_path">
                                                <p class="mb-1 required-field">Portfolio Image </p>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(1327px)*H(719px) <br>
                                                    Upload only jpg, png & svg files.</p>
                                                <input type="file" data-plugins="dropify" name="portfolio_image_path"
                                                    id="portfolio_image_path" size="40" accept="image/*"
                                                    data-default-file="{{ !empty($Portfolio->portfolio_image_path) && Storage::exists($Portfolio->portfolio_image_path) ? url('/') . Storage::url($Portfolio->portfolio_image_path) : '' }}" />
                                                @if ($errors->has('portfolio_image_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('portfolio_image_path') }}</b></span>
                                                @endif

                                            </div>
                                            <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_portfolio_image" value="{{ !empty($Portfolio->alt_text_portfolio_image) ? $Portfolio->alt_text_portfolio_image : '' }}">
                                            </div>
                                            <div class="mt-2">
                                                <label for="architect" class="form-label">Architect:</label>
                                                <input type="text" placeholder="David Oswald" class="form-control"
                                                    id="architect" name="architect"
                                                    value="{{ !empty($Portfolio->architect) ? $Portfolio->architect : '' }}">
                                                @if ($errors->has('architect'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('architect') }}</b></span>
                                                @endif

                                            </div>
                                            <div class="mt-2">
                                                <label for="client" class="form-label required-field">Client:</label>
                                                <input type="text" placeholder="Themestek" class="form-control"
                                                    id="client" name="client"
                                                    value="{{ !empty($Portfolio->client) ? $Portfolio->client : '' }}">
                                                @if ($errors->has('client'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('client') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <label for="terms" class="form-label required-field">Terms:</label>
                                                <input type="text" placeholder="6 Month" class="form-control"
                                                    id="terms" name="terms"
                                                    value="{{ !empty($Portfolio->terms) ? $Portfolio->terms : '' }}">
                                                @if ($errors->has('terms'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('terms') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <label for="project_type" class="form-label required-field">Project Type:</label>
                                                <input type="text" placeholder="Furniture" class="form-control"
                                                    id="project_type" name="project_type"
                                                    value="{{ !empty($Portfolio->project_type) ? $Portfolio->project_type : '' }}">
                                                @if ($errors->has('project_type'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('project_type') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <label for="strategy" class="form-label required-field">Strategy:</label>
                                                <input type="text" placeholder="Minimalistic" class="form-control"
                                                    id="strategy" name="strategy"
                                                    value="{{ !empty($Portfolio->strategy) ? $Portfolio->strategy : '' }}">
                                                @if ($errors->has('strategy'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('strategy') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <label for="date" class="form-label required-field">Date:</label>
                                                <input type="date" placeholder="November 22, 2020"
                                                    class="form-control" id="date" name="date"
                                                    value="{{ !empty($Portfolio->date) ? $Portfolio->date : '' }}">
                                                @if ($errors->has('date'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('date') }}</b></span>
                                                @endif
                                            </div>
                                        </div>

                                    </div>



                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            <input type="hidden" name="form1" value="1">
                                            <button class="btn btn-success" type="submit">{{ !empty($Portfolio) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Portfolio))<button type="reset" class="btn btn-danger rst1"> Cancel </button>@endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-1-portfolio-a" name="section-1-about-us" type="checkbox" id="flexSwitchCheckDefault"
                                            {{ in_array('section-1-portfolio-a',$WebPermissionArray) ? 'checked' : ''}}
                                            >
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-1-portfolio-a',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 2 - Images</h4>
                        </div>
                        <div class="card">
                            {{-- <div class="card-body">
                                <form action="{{ url('admin/portfolio-store') }}" method="post" enctype="multipart/form-data"
                                    id="form2">
                                    @csrf
                                    <input type="hidden" id="portfolio_id" name="portfolio_id" value="">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="image-uploader col-12">
                                                    <div class="image-uploader col-4">
                                                        <label for="portfolio_s2_image_path" class="form-label">Upload
                                                            Images <span class="text-danger fw-bold">*</span></label><br>
                                                        <p class="img-note text-gray mb-1">Note: Image
                                                            Size-W(636px)*H(460px) <br> Upload only jpg, png & svg files.
                                                        </p>
                                                        <input type="file" name="portfolio_s2_image_path[]"
                                                            id="portfolio_s2_image_path" multiple accept="image/*">
                                                        <span
                                                            class="text-danger"><b><!-- Error message here if needed --></b></span>
                                                    </div>

                                                    <div id="preview" class="preview-container"></div>
                                                    <div id="realFileInputs"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <button class="btn btn-success" name="form2" type="submit">Submit</button>
                                            <button type="reset" class="btn btn-danger"> Cancel </button>
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                             <input class="form-check-input web-section-switch" value="section-2-portfolio-a" name="section-2-about-us" type="checkbox" id="flexSwitchCheckDefault"
                                            {{ in_array('section-2-portfolio-a',$WebPermissionArray) ? 'checked' : ''}}
                                            >
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-2-portfolios-a',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            
                                            </label>
                                        </div>
                                    </div>
                                </form>

                                <!-- Static uploaded logos preview (example only, can be removed or replaced) -->
                                <div style="position: relative; display: inline-block; margin-right:10px" id="img_div_1">
                                    <img class="preview-box" src="{{ URL::asset('package_assets/images/login-bg.jpg') }}"
                                        alt="Client Logo">
                                    <span class="remove-icon" onclick="deleteClientLogo(1)">&times;</span>
                                </div>
                                <div style="position: relative; display: inline-block; margin-right:10px" id="img_div_2">
                                    <img class="preview-box"
                                        src="{{ URL::asset('package_assets/images/login-bg2.jpg') }}" alt="Client Logo">
                                    <span class="remove-icon" onclick="deleteClientLogo(2)">&times;</span>
                                </div>
                            </div> --}}

                            <div class="card-body">
                                <form action="{{ url('admin/portfolio-store') }}" method="post" id="form2" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id"
                                        name="id" value="{{ !empty($Portfolio->id) ? $Portfolio->id : '' }}">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="image-uploader col-12">
                                                <div class="image-uploader col-4">
                                                    <label for="imageInput" class="form-label">Upload Logo Images <span class="text-danger fw-bold">*</span></label><br>
                                                    <p class="img-note text-gray mb-1">Note: Image Size-W(150px)*H(150px)</p>
                                                    <input type="file" name="portfolio_s2_image_path[]"  id="imageInput" multiple accept="image/*">
                                                    @if($errors->has('portfolio_s2_image_path'))
                                                    <span class="text-danger"><b>{{ $errors->first('portfolio_s2_image_path') }}</b></span>
                                                    @endif
                                                </div>
                                                    <div id="preview" class="preview-container">    
                                                    </div>
                                                
                                                    <div id="realFileInputs"></div>
                                                    
                                                </div>
                                            </div>
                                        </div> 

                                        
                                    </div>
                                   <input type="hidden" name="form2" value="1">
                                    <button type="submit" id="submit_btn" class="btn btn-success mb-2"> {{ !empty($PortfolioImagesLogo)&&$PortfolioImagesLogo->count()>0  ? 'Update' : 'Submit' }} </button>
                                     <button type="reset" class="btn btn-danger mb-2" id="reset_button"> Cancel </button> 
                                </form>

                                    @if (!empty($PortfolioImagesLogo)&&$PortfolioImagesLogo->count()>0 )
                                        @foreach ($PortfolioImagesLogo as $PortfolioImages)
                                            <div style="position: relative; display: inline-block; margin-right:10px" id="img_div_{{$PortfolioImages->id}}">
                                                <img class="preview-box" src="{{ !empty($PortfolioImages->portfolio_s2_image_path)  ? url('/').Storage::url($PortfolioImages->portfolio_s2_image_path) : asset('/front/images/about-us-img-1.jpg') }}" alt="{{!empty($PortfolioImages->portfolio_s2_image_name)?$PortfolioImages->portfolio_s2_image_name:''}}">
                                                {{-- <span class="remove-icon" onclick="deleteClientLogo({{$PortfolioImages->id}})">&times;</span> --}}
                                                <i class="mdi mdi-close-circle remove-icon" onclick="deleteClientLogo({{$PortfolioImages->id}})"></i>
                                                <div class="mb-2">
                                                <p for="meta_title" class="form-label">Alt Text: <strong>{{!empty($PortfolioImages->alt_text)?$PortfolioImages->alt_text:'-'}}</strong></p>
                                            </div>
                                            </div>
                                        @endforeach
                                    @endif
                            </div>

                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Section 3</h4>
                        </div>
                        <div class="card department-card">
                            <div class="card-body">
                                <form action="{{ url('admin/portfolio-store') }}" method="post"
                                    enctype="multipart/form-data" id="form3">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($Portfolio->id) ? $Portfolio->id : '' }}">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <label for="section_3_heading" class="form-label required-field">Heading</label>
                                                    <input type="text" class="form-control" id="section_3_heading"
                                                        name="section_3_heading"
                                                        value="{{ !empty($Portfolio->section_3_heading) ? $Portfolio->section_3_heading : '' }}">
                                                    @if ($errors->has('section_3_heading'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('section_3_heading') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 section_3_description">
                                                    <label for="section_3_description"
                                                        class="form-label required-field">Description</label>
                                                    <textarea type="text" rows="10" class="form-control summernote" id="section_3_description"
                                                        name="section_3_description" value="">{{ !empty($Portfolio->section_3_description) ? $Portfolio->section_3_description : '' }}</textarea>
                                                    @if ($errors->has('section_3_description'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('section_3_description') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="my-3 col-12">
                                                    <label for="section_3_quote" class="form-label required-field">Quote</label>
                                                    <textarea type="text" rows="5" class="form-control" id="section_3_quote" name="section_3_quote"
                                                        value="">{{ !empty($Portfolio->section_3_quote) ? $Portfolio->section_3_quote : '' }}</textarea>
                                                    @if ($errors->has('section_3_quote'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('section_3_quote') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mb-3 col-12">
                                                    <label for="section_3_name" class="form-label required-field">Name</label>
                                                    <input type="text" class="form-control" id="section_3_name"
                                                        name="section_3_name"
                                                        value="{{ !empty($Portfolio->section_3_name) ? $Portfolio->section_3_name : '' }}">
                                                    @if ($errors->has('section_3_name'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('section_3_name') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-4 add-ticket-image-upload mb-2">
                                            <div class="mt-0 section_3_video_path">
                                                <p class="mb-1 required-field">Video Background Image </p>
                                                <p class="img-note text-gray mb-1">Note: Image Size-W(1400px)*H(682px) <br>
                                                    Upload only jpg, png & svg files.</p>
                                                <input type="file" data-plugins="dropify" name="section_3_video_path"
                                                    id="section_3_video_path" size="40" accept="image/*"
                                                    data-default-file="{{ !empty($Portfolio->section_3_video_path) && Storage::exists($Portfolio->section_3_video_path) ? url('/') . Storage::url($Portfolio->section_3_video_path) : '' }}" />
                                                @if ($errors->has('section_3_video_path'))
                                                    <span
                                                        class="text-danger"><b>{{ $errors->first('section_3_video_path') }}</b></span>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_section3_video_image" value="{{ !empty($Portfolio->alt_text_section3_video_image) ? $Portfolio->alt_text_section3_video_image : '' }}">
                                            </div>
                                            <div class="mt-2">
                                                <div class="mb-3 col-12">
                                                    <label for="section_3_video_yt_path" class="form-label required-field">Youtube
                                                        URL</label>
                                                    <input type="text" class="form-control"
                                                        id="section_3_video_yt_path" name="section_3_video_yt_path"
                                                        value="{{ !empty($Portfolio->section_3_video_yt_path) ? $Portfolio->section_3_video_yt_path : '' }}">
                                                    @if ($errors->has('banner_image_path'))
                                                        <span
                                                            class="text-danger"><b>{{ $errors->first('banner_image_path') }}</b></span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <input type="hidden" name="form3" value="1">
                                            <button class="btn btn-success" type="submit">{{ !empty($Portfolio) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Portfolio))<button type="reset" class="btn btn-danger rst2"> Cancel </button>@endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="section-3-portfolio-a" name="section-3-about-us" type="checkbox" id="flexSwitchCheckDefault"
                                            {{ in_array('section-3-portfolio-a',$WebPermissionArray) ? 'checked' : ''}}
                                            >
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('section-3-portfolio-a',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">SEO Content</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ url('admin/portfolio-store') }}" method="post" id="form4"
                                    enctype="multipart/form-data">
                                    @csrf
                                     <input type="hidden" class="form-control" id="id"
                                        name="id" value="{{ !empty($Portfolio->id) ? $Portfolio->id : '' }}">

                                    <div class="mb-2">
                                        <label for="meta_title" class="form-label">Meta Title</label>
                                        <input type="text" class="form-control" id="meta_title" name="meta_title"
                                            value="{{ !empty($Portfolio->meta_title) ? $Portfolio->meta_title : '' }}">
                                    </div>

                                    <div class="mb-2">
                                        <label for="meta_keyword" class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" id="meta_keyword" name="meta_keyword"
                                            value="{{ !empty($Portfolio->meta_keyword) ? $Portfolio->meta_keyword : '' }}">
                                    </div>

                                    <div class="mb-2">
                                        <label for="meta_description" class="form-label">Meta Description</label>
                                        <textarea class="form-control" rows="3" id="meta_description" name="meta_description">{{ !empty($Portfolio->meta_description) ? $Portfolio->meta_description : '' }}</textarea>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <input type="hidden" name="form4" value="1">
                                            <button class="btn btn-success" type="submit">{{ !empty($Portfolio) ? 'Update' : 'Submit' }}</button>
                                            @if (empty($Portfolio))<button type="reset" class="btn btn-danger"> Cancel </button>@endif
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<!-- <script>
  const imageInput = document.getElementById('imageInput');
  const previewContainer = document.getElementById('preview');

  imageInput.addEventListener('change', function () {
    const files = Array.from(this.files);

    files.forEach(file => {
      const reader = new FileReader();

      reader.onload = function (e) {
        // Create container div
        const previewBox = document.createElement('div');
        previewBox.className = 'preview-box';

        // Create image element
        const img = document.createElement('img');
        img.src = e.target.result;
        img.alt = 'preview';

        // Remove icon
        const removeIcon = document.createElement('i');
        removeIcon.className = 'mdi mdi-close-circle remove-icon';
        removeIcon.addEventListener('click', () => {
          previewBox.remove();
        });

        // Label for alt text
        const label = document.createElement('label');
        label.className = 'form-label required-field';
        label.textContent = `Alt Text for ${file.name}`;

        // Input field
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control';
        input.name = 'alt_texts[]';
        input.placeholder = 'Enter Alt Text';

        // Append all to preview box
        previewBox.appendChild(img);
        previewBox.appendChild(removeIcon);
        previewBox.appendChild(label);
        previewBox.appendChild(input);

        // Append preview box to main container
        previewContainer.appendChild(previewBox);
      };

      reader.readAsDataURL(file);
    });

    // Reset the input to allow re-selection of same file(s)
    this.value = '';
  });
</script> -->

    <script>
        $(".Portfolio").addClass("menuitem-active");
    </script>

    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 300
            });
        });
    </script>

    <script>
    document.getElementById('date').addEventListener('click', function () {
        this.showPicker?.(); // Opens native date picker (works in Chrome/Edge)
    });
</script>


    <script src="{{ URL::asset('admin_panel/controller_js/cn_add_portfolio.js') }}"></script>

    {{-- <script>
        $(document).ready(function() {
            $("#email").on("keyup", function() {
                $.ajax({
                    type: "get",
                    url: "{{ url('/admin/system-user/check-user-exist') }}",
                    data: {
                        email: $(this).val(),
                        user_id: $("#id").val()
                    },
                    success: function(response) {
                        if (response.trim() == "true") {
                            $("#submit-btn").attr("disabled", true);
                            $("#email_existence_message").removeClass("d-none");
                            $("#email_existence_message").html(
                                "<b>*</b> This Email has already been taken");
                        } else {
                            $("#email_existence_message").addClass("d-none");
                            $("#email_existence_message").html("");
                            $("#submit-btn").removeAttr("disabled");
                        }
                    }
                })
            })
        })
    </script>

    <script>
        const imageInput = document.getElementById('imageInput');
        const previewContainer = document.getElementById('preview');
        const form = document.getElementById('collaborationform');
        const realFileInputs = document.getElementById('realFileInputs');
        const resetBtn = document.getElementById('reset_button');

        let selectedFiles = [];

        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        const maxSize = 2 * 1024 * 1024; // 2MB
        // const maxFiles = 5;

        imageInput.addEventListener('change', function() {
            Array.from(this.files).forEach(file => {
                // Check total count
                // if (selectedFiles.length >= maxFiles) {
                //   alert(`You can only upload up to ${maxFiles} images.`);
                //   return;
                // }

                // Validate type
                if (!allowedTypes.includes(file.type)) {
                    alert(`File type ${file.type} is not allowed.`);
                    return;
                }

                // Validate size
                if (file.size > maxSize) {
                    alert(`File "${file.name}" exceeds 2MB limit.`);
                    return;
                }

                selectedFiles.push(file);

                const reader = new FileReader();
                reader.onload = function(e) {
                    const box = document.createElement('div');
                    box.className = 'preview-box';

                    box.innerHTML = `
            <img src="${e.target.result}" alt="preview">
            <i class="mdi mdi-close-circle remove-icon"></i>
          `;

                    box.querySelector('.remove-icon').addEventListener('click', () => {
                        const index = Array.from(previewContainer.children).indexOf(box);
                        selectedFiles.splice(index, 1);
                        box.remove();
                    });

                    previewContainer.appendChild(box);
                };
                reader.readAsDataURL(file);
            });

            this.value = '';
        });

        // Reset functionality
        resetBtn.addEventListener('click', function() {
            // Clear selected files and previews
            selectedFiles = [];
            previewContainer.innerHTML = '';
            realFileInputs.innerHTML = '';

            // Clear any validation errors
            form.reset();
            $(form).validate().resetForm(); // Reset validation states
        });




        form.addEventListener('submit', function(e) {
            // Clear old inputs
            realFileInputs.innerHTML = '';

            if (selectedFiles.length === 0) {
                alert("Please select at least one image.");
                e.preventDefault(); // prevent submission
                return;
            }

            selectedFiles.forEach((file, index) => {
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);

                const input = document.createElement('input');
                input.type = 'file';
                input.name = 'collaboration_logo_img_path[]';
                input.files = dataTransfer.files;
                input.style.display = 'none';

                realFileInputs.appendChild(input);
            });
        });
    </script> --}}
@endsection
