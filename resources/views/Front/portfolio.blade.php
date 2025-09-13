@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')

@include ('Front.includes.header')
<style>
    .pbmit-ele-portfolio:hover .pbmit-portfolio-title a {
        color: #00aeef;
    }

    .pbmit-ele-portfolio:hover .pbmit-port-cat a {
        color: #000000;
    }

    .pbmit-element-posts-wrapper {
        min-height: 350px !important;
        align-content: center;
    justify-content: center;
    }

    .pbmit-sortable-list a.pbmit-selected {
        background: #00aeef;
        color: #ffffff !important;
        text-align: center;
    }

    @media (max-width: 991px) {
        .pbmit-sortable-list-ul li {
            margin-bottom: 0 !important;
        }
    }
</style>
@php
    $slider_img = !empty($data->banner_image_path) ? url('/') . Storage::url($data->banner_image_path) : '';
@endphp
<!-- Title Bar -->
<div class="pbmit-title-bar-wrapper" style="background-image: url('{{ $slider_img }}')">
    <div class="container">
        <div class="pbmit-title-bar-content">
            <div class="pbmit-title-bar-content-inner">
                <div class="pbmit-tbar">
                    <div class="pbmit-tbar-inner container">
                        <h1 class="pbmit-tbar-title">
                            {{ !empty($data->banner_heading) ? $data->banner_heading : '' }}

                        </h1>
                    </div>
                </div>
                <div class="pbmit-breadcrumb">
                    <div class="pbmit-breadcrumb-inner">
                        <span>
                            <a title="" href="{{ url('/') }}" class="home"><span>Home</span></a>
                        </span>
                        <span class="sep">
                            <i class="pbmit-base-icon-angle-right"></i>
                        </span>
                        <span><span class="post-root post post-post current-item">
                                {{ !empty($data->banner_heading) ? $data->banner_heading : '' }}
                            </span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Title Bar End-->

<!-- Contact Us Content -->
<div class="page-content">
    <section class="section-md pbmit-sortable-yes">
        <div class="container">
            <div class="pbmit-sortable-list">
                <ul class="pbmit-sortable-list-ul">
                    <li><a href="javascript:void(0)" class="pbmit-sortable-link pbmit-selected portfolio-sort "
                            data-id="all_0" data-status="yes" data-sortby="*">All</a></li>
                    @if (!empty($portfolio_categories))
                        @foreach ($portfolio_categories as $k => $value)
                            <li><a href="javascript:void(0)" class="pbmit-sortable-link portfolio-sort"
                                    data-id="pf_{{ !empty($value->id) ? $value->id : '' }}"
                                    data-sortby="pf_{{ !empty($value->category) ? str_replace(' ', '_', $value->category) : '' }}">
                                    {{ !empty($value->category) ? $value->category : '' }}
                                </a></li>
                        @endforeach
                    @endif

                </ul>
            </div>
            <div class="pbmit-element-posts-wrapper row multi-columns-row ">

                @if (!empty($portfolios))
                    <div class="row" id="all-div-art">
                        @foreach ($portfolios as $key => $value)
                            <article class="pbmit-ele-portfolio pbmit-portfolio-style-2 pf_all col-md-4 all-port"
                                id="all-port-div">
                                <div class="row">
                                    <div class="col-md-4 mt-2 mb-2 p-0 p-sm-4">
                                        <a href="{{ url('portfolio-details') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}"
                                            class="d-block text-decoration-none text-dark" style="display:inline-block">
                                            <div class="pbminfotech-post-content">
                                                <div class="pbmit-featured-img-wrapper">
                                                    <div class="pbmit-featured-wrapper">
                                                        @php
                                                            $slider_img = !empty($value->portfolio_image_path)
                                                                ? url('/') . Storage::url($value->portfolio_image_path)
                                                                : '';
                                                        @endphp
                                                        <img src="{{ $slider_img }}" class="img-fluid"
                                                            alt="{{ !empty($value->alt_text_portfolio_image) ? $value->alt_text_portfolio_image : '' }}">
                                                    </div>
                                                </div>
                                                <div class="pbminfotech-box-content" id="pop-{{ $key }}">
                                                    <div class="pbminfotech-titlebox">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}"
                                                                rel="tag">
                                                                {{ !empty($value->category_name) ? $value->category_name : '' }}

                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}">

                                                                {{ !empty($value->portfolio_heading) ? $value->portfolio_heading : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
                <div class="row comm"></div>


            </div>

        </div>
    </section>

</div>
<!-- Contact Us Content End -->

@include ('Front.includes.footer')

<script>
    jQuery(window).on('scroll', function() {
                const $stickyHeader = jQuery('.sticky-header');
                const isScrolled = jQuery(this).scrollTop() > 50;

                if (isScrolled && !$stickyHeader.hasClass('is-visible')) {
                    $stickyHeader
                        .addClass('is-visible')
                        .css({
                            "position": "fixed",
                            "top": "0",
                            "left": "0",
                            "right": "0",
                            "z-index": "999",
                            "background": "#000000",
                            "margin": "0",
                            "width": "100%",
                            "box-shadow": "0 4px 12px rgba(0, 0, 0, 0.25)"
                        })
                        .fadeIn(200);

                    $stickyHeader.find('.pbmit-header-content').css({
                        'background-color': '#000000',
                        'padding': '0 10px'
                    });
                    $stickyHeader.find('.site-navigation ul.navigation > li > a').css('color', '#fff');
                    $stickyHeader.find('.site-branding .pbmit-bottom-left-corner').addClass('force-bottom');
                    $stickyHeader.find('.pbmit-main-header-area > .container-fluid').css('padding', '0');
                } else if (!isScrolled && $stickyHeader.hasClass('is-visible')) {
                    $stickyHeader
                        .removeClass('is-visible')
                        .fadeOut(200);
                }
            });
</script>

<script>
    $(".portfolio").addClass("active");
    var base_url = "{{ url('/') }}";

    $(document).ready(function() {
        setTimeout(function() {
            $('article.all-port .row > div')
                .removeClass('col-md-4')
                .addClass('col-md-12');

        }, 300); // Wait 0.3 seconds
    });
    $('.portfolio-sort').click(function(e) {
        let category_id = $(this).attr('data-id').split('_')[1];
        let data_id = $(this).attr('data-id');
        let data_sortby = $(this).attr('data-sortby');

        $('.portfolio-sort').removeClass('pbmit-selected');
        $(this).addClass('pbmit-selected');

        if (data_sortby != '*') {

            //$('#all-port-div').hide();
            $('.all-port').hide();
            //return false;
        } else {
            $('.dyn-artical').hide()
            ///$('#all-port-div').show();
            $('.all-port').show();
            //$('.pbmit-element-posts-wrapper .row .multi-columns-row').css('min-height','991px');

            return false;

        }
        if (category_id != '') {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token in header
                },
                type: "post",
                url: base_url + "/get-portfolios-by-category-id",
                data: {
                    category_id: category_id,
                    data_id: data_id,
                    data_sortby: data_sortby,
                },
                dataType: "json",
                beforeSend: function() {

                },
                success: function(response) {
                    if (response.status) {
                        let data_id = response.data_id;
                        let data_sortby = response.data_sortby;
                        let html = response.html;

                        // Check if element with class matching data_sortby exists
                        if ($('.' + data_sortby).length > 0) {
                            $('.dyn-artical').hide()
                            //$('.' + data_sortby).html(html);
                            $('.' + data_sortby).show();
                        } else {
                            $('.dyn-artical').hide()
                            $('.comm').before(html);
                            $('.' + data_sortby).show();
                        }
                    } else {
                        //let html = '<div class="alert alert-info text-center h4"> <i class="fa fa-window-close"></i> Sorry! No data found</div>';
                        //$('.comm').append(html); // fallback message
                    }
                }

            });
        }
    });
</script>
<script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
