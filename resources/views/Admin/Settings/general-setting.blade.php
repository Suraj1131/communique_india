@extends('Admin.Layouts.layout')
@section('content')
<style>
    .iti {
        width: 100%
    } 
</style>

  @php 
        $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
    @endphp
    <div class="content-page">
        <div class="content">
            <!-- Start Content-->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Banner Section</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('genaral.settings.store') }}" method="post" enctype="multipart/form-data" id="form1">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($general_settings->id) ? $general_settings->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="banner_heading" class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control" id="banner_heading" name="banner_heading" value="{{ !empty($general_settings->banner_heading) ? $general_settings->banner_heading : '' }}" />
                                                            @if ($errors->has('banner_heading'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('banner_heading') }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2 banner_image_path">
                                                            <label for="banner_image_path" class="form-label required-field">Banner Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image Size-W(1900px)*H(578px) <br> Upload only jpg, png & svg files.</p>
                                                            <input type="file" data-plugins="dropify" name="banner_image_path" id="banner_image_path"
                                                                size="40" accept="image/*" data-default-file="{{ !empty($general_settings->banner_image_path) && Storage::exists($general_settings->banner_image_path) ? url('/') . Storage::url($general_settings->banner_image_path) : '' }}" />
                                                                @if ($errors->has('banner_image_path'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('banner_image_path') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_banner" id="alt_text_banner" value="{{ !empty($general_settings->alt_text_banner) ? $general_settings->alt_text_banner : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form1" type="submit">{{ !empty($general_settings) ? 'Update' : 'Submit' }}</button>
                                            @if(empty($general_settings))<button type="reset" class="btn btn-danger rst1"> Cancel </button>@endif
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-2 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">General Settings</h4>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="card department-card">
                            <div class="card-body">
                                <div class="mb-3 justify-content-between d-flex align-items-center">
                                    <h4 class="header-title ">Add Contact Details</h4>
                                </div>
                                <form action="{{ route('genaral.settings.store') }}" method="post"id="form2" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ !empty($general_settings->id) ? $general_settings->id : '' }}">

                                    <div class="row">
                                        <div class="col-8">
                                            <div class="row">
                                                <div class="mb-2 col-12">
                                                    <label for="contact_heading" class="form-label">Heading <span class="text-danger fw-bold">*</span></label>
                                                    <input type="text" class="form-control" id="contact_heading" name="contact_heading" placeholder="Enter heading" value="{{ !empty($general_settings->contact_heading) ? $general_settings->contact_heading : '' }}">
                                                    @if ($errors->has('contact_heading'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('contact_heading') }}</span>
                                                            @endif
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mb-2 col-12">
                                                    <label for="contact_sub_heading" class="form-label">Sub Heading <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <input type="text" class="form-control" id="contact_sub_heading"
                                                        name="contact_sub_heading" placeholder="Enter heading" value="{{ !empty($general_settings->contact_sub_heading) ? $general_settings->contact_sub_heading : '' }}">
                                                        @if ($errors->has('contact_sub_heading'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('contact_sub_heading') }}</span>
                                                            @endif
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="mb-2 col-12 contact_description">
                                                    <label for="contact_description" class="form-label">Description <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <textarea rows="10" class="form-control summernote" id="contact_description" name="contact_description"
                                                        placeholder="Enter description">{{ !empty($general_settings->contact_description) ? $general_settings->contact_description : '' }}</textarea>
                                                        @if ($errors->has('contact_description'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('contact_description') }}</span>
                                                            @endif
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="mb-2 col-12">
                                                    <label for="opening_hr" class="form-label">Opening Hours <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <input type="text" class="form-control" name="opening_hr"
                                                            id="opening_hr" value="{{ !empty($general_settings->opening_hr) ? $general_settings->opening_hr : '' }}"
                                                            placeholder="Mon - Fri : 09:00 AM - 05:00 PM">
                                                            @if ($errors->has('opening_hr'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('opening_hr') }}</span>
                                                            @endif
                                                        {{-- <input type="text" class="form-control"
                                                            name="closing_time" id="closing_time" value="{{ !empty($general_settings->closing_time) ? $general_settings->closing_time : '' }}"
                                                            placeholder="Saturday & Sunday: Closed">
                                                            @if ($errors->has('closing_time'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('closing_time') }}</span>
                                                            @endif --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-4 add-ticket-image-upload">
                                            <div class="row">
                                                <div class="mb-2 col-12">
                                                    <label for="email" class="form-label">Email <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <input type="text" class="form-control" id="email" value="{{ !empty($general_settings->email) ? $general_settings->email : '' }}"
                                                        name="email" placeholder="Enter email address">
                                                        @if ($errors->has('email'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('email') }}</span>
                                                            @endif
                                                </div>
                                                <div class="mb-2 col-12">
                                                    <label for="mobile" class="form-label">Mobile No. <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <input type="text" class="form-control" id="mobile" value="{{ !empty($general_settings->mobile) ? $general_settings->mobile : '' }}"
                                                        name="mobile" placeholder="Enter mobile number">
                                                        @if ($errors->has('mobile'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('mobile') }}</span>
                                                            @endif
                                                </div>
                                                <div class="mb-2 col-12 contact_address">
                                                    <label for="address" class="form-label">Address <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <textarea rows="10" name="address" id="address" class="form-control summernote"
                                                        placeholder="Enter address">{{ !empty($general_settings->address) ? $general_settings->address : '' }}</textarea>
                                                        @if ($errors->has('address'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('address') }}</span>
                                                            @endif
                                                </div>
                                                <div class="mb-2 col-12">
                                                    <label for="map_link" class="form-label">Google Map URL <span
                                                            class="text-danger fw-bold">*</span></label>
                                                    <input type="text" class="form-control" id="map_link" value="{{ !empty($general_settings->map_link) ? $general_settings->map_link : '' }}"
                                                        name="map_link" placeholder="Enter Google Map Embed URL">
                                                        @if ($errors->has('map_link'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('map_link') }}</span>
                                                            @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form2" type="submit">{{ !empty($general_settings) ? 'Update' : 'Submit' }}</button>
                                            @if(empty($general_settings))<button type="reset" class="btn btn-danger rst2"> Cancel </button>@endif
                                        </div>

                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card department-card">
                            <div class="card-body">
                                <div class="mb-3 justify-content-between d-flex align-items-center">
                                    <h4 class="header-title ">Add Social Media Details</h4>
                                </div>
                                <form action="{{ route('genaral.settings.store') }}" method="post" id="form3" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id"
                                        value="{{ !empty($general_settings->id) ? $general_settings->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <label for="facebook_url" class="form-label">Facebook Url</label>
                                            <input type="text" class="form-control" name="facebook_url"
                                                id="facebook_url" placeholder="Facebook URL"
                                                value="{{ !empty($general_settings->facebook_url) ? $general_settings->facebook_url : '' }}">
                                            @if ($errors->has('facebook_url'))
                                                <span class="text-danger"><b>*</b>
                                                    {{ $errors->first('facebook_url') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <label for="linkedin_url" class="form-label">LinkedIn Url</label>
                                            <input type="text" class="form-control" name="linkedin_url"
                                                id="linkedin_url" placeholder="LinkedIn URL"
                                                value="{{ !empty($general_settings->linkedin_url) ? $general_settings->linkedin_url : '' }}">
                                            @if ($errors->has('linkedin_url'))
                                                <span class="text-danger"><b>*</b>{{ $errors->first('linkedin_url') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <label for="instagram_url" class="form-label">Instagram Url</label>
                                            <input type="text" class="form-control" name="instagram_url"
                                                id="instagram_url" placeholder="Instagram URL"
                                                value="{{ !empty($general_settings->instagram_url) ? $general_settings->instagram_url : '' }}">
                                            @if ($errors->has('instagram_url'))
                                                <span class="text-danger"><b>*</b>
                                                    {{ $errors->first('instagram_url') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <label for="twitter_url" class="form-label">X Url</label>
                                            <input type="text" class="form-control" name="twitter_url"
                                                id="twitter_url" placeholder="Twitter URL"
                                                value="{{ !empty($general_settings->twitter_url) ? $general_settings->twitter_url : '' }}">
                                            @if ($errors->has('twitter_url'))
                                                <span class="text-danger"><b>*</b>
                                                    {{ $errors->first('twitter_url') }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form3" type="submit">{{ !empty($general_settings) ? 'Update' : 'Submit' }}</button>
                                            @if(empty($general_settings))<button type="reset" class="btn btn-danger rst3"> Cancel </button>@endif
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div> <!-- end card-body -->
                    </div>


                    <div class="col-8">
                        <div class="mb-1 justify-content-between d-flex align-items-center">
                            <h4 class="header-title ">Support Area</h4>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('genaral.settings.store') }}" method="post" id="form4" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" class="form-control" id="id" name="id"
                                        value="{{ !empty($general_settings->id) ? $general_settings->id : '' }}">
                                    <div class="row">
                                        <div class="mb-2 col-12">
                                            <div class="row">
                                                <!-- Left side (Heading + Description) -->
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2">
                                                            <label for="support_heading" class="form-label required-field">Heading</label>
                                                            <input type="text" class="form-control"
                                                                placeholder="Enter Heading" id="support_heading" name="support_heading"
                                                                value="{{ !empty($general_settings->support_heading) ? $general_settings->support_heading : '' }}" />
                                                                @if ($errors->has('support_heading'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('support_heading') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <label for="support_helpline_no" class="form-label required-field">Helpline No.
                                                            </label><br>
                                                            <input type="text" class="form-control w-100"
                                                                id="support_helpline_no" name="support_helpline_no" value="{{ !empty($general_settings->support_helpline_no) ? $general_settings->support_helpline_no : '' }}"
                                                                placeholder="Enter number">
                                                                @if ($errors->has('support_helpline_no'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('support_helpline_no') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <label for="support_button_name" class="form-label required-field">Button Name
                                                            </label>
                                                            <input type="text" class="form-control"
                                                                id="support_button_name" name="support_button_name" value="{{ !empty($general_settings->support_button_name) ? $general_settings->support_button_name : '' }}"
                                                                placeholder="Enter Name">
                                                                @if ($errors->has('support_button_name'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('support_button_name') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <label for="support_button_url" class="form-label required-field">URL
                                                            </label>
                                                            <input type="text" class="form-control"
                                                                id="support_button_url" name="support_button_url" value="{{ !empty($general_settings->support_button_url) ? $general_settings->support_button_url : '' }}"
                                                                placeholder="Enter URL">
                                                                @if ($errors->has('support_button_url'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('support_button_url') }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Right side (Images) -->
                                                <div class="col-md-6">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-2 support_image_path">
                                                            <label for="support_image_path" class="form-label required-field">Background Image</label>
                                                            <p class="img-note text-gray mb-1">Note: Image Size-W(1900px)*H(578px) <br> Upload only jpg, png & svg files.</p>
                                                            <input type="file" data-plugins="dropify"
                                                                name="support_image_path" id="support_image_path" size="40" accept="image/*"
                                                                data-default-file="{{ !empty($general_settings->support_image_path) && Storage::exists($general_settings->support_image_path) ? url('/') . Storage::url($general_settings->support_image_path) : '' }}" />
                                                                @if ($errors->has('support_image_path'))
                                                                <span class="text-danger"><b>*</b>{{ $errors->first('support_image_path') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="mb-2">
                                                <label for="meta_title" class="form-label required-field">Alt Text</label>
                                                <input type="text" class="form-control" placeholder="Enter Alt Text" name="alt_text_support_image" id="alt_text_support_image" value="{{ !empty($general_settings->alt_text_support_image) ? $general_settings->alt_text_support_image : '' }}">
                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <button class="btn btn-success" name="form4" type="submit">{{ !empty($general_settings) ? 'Update' : 'Submit' }}</button>
                                            @if(empty($general_settings))<button type="reset" class="btn btn-danger rst4"> Cancel </button>@endif
                                        </div>
                                        <!-- Bootstrap Switch -->
                                        <div class="form-check form-switch">
                                            <input class="form-check-input web-section-switch" value="general-support-setting" name="general-support-setting" type="checkbox" id="flexSwitchCheckDefault" {{ in_array('general-support-setting',$WebPermissionArray) ? 'checked' : ''}}>
                                            <label class="form-check-label" for="flexSwitchCheckDefault"
                                                id="switchLabel">
                                            {{ in_array('general-support-setting',$WebPermissionArray) ? 'ON' : 'OFF'}}
                                            </label>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('script')
        <script>
            $(".setting").addClass("menuitem-active");
            $(".general-setting").addClass("menuitem-active");
        </script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/css/intlTelInput.min.css">
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/intlTelInput.min.js"></script>
<script src="{{ URL::asset('admin_panel/controller_js/cn_generalsettings.js') }}"></script>

    @endsection
