@section('meta_title')
    Dashboard | Furnish My Nest
@endsection
@extends('Admin.Layouts.layout')
@section('css')
    <style>
        .card {
            display: block;
            min-width: 0;
            word-wrap: break-word;
            background-color: var(--ct-card-bg);
            background-clip: border-box;
            border: 0 solid var(--ct-card-border-color);
            border-radius: 0.25rem;

        }

        /* .morris-donut-example svg text tspan {
            font-size: 10px !important;
        } */

        .content {
            padding-top: 25px;
        }

        .random {
            display: none;
        }

        .content-page {
            padding: 0 12px 40px 12px;
        }
    </style>
@endsection
@section('content')
    <div class="content-page">
        <div class="content">
            <div class="container-fluid dashboard-cards">
                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <a href="{{ url('admin/contact') }}">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-4"> Contact Enquiries</h4>
                                    <div class="widget-chart-1">
                                        <div class="widget-chart-box-1 float-start" dir="ltr">
                                            <i class="mdi mdi-account text-info"></i>
                                        </div>
                                        <div class="widget-detail-1 text-end">
                                            <h2 class="fw-normal pt-2 mb-1"> {{ !empty($contact_count) ? $contact_count : 0 }}
                                            </h2>
                                            <p class="text-muted mb-1">Total Enquiries</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <a href="{{ url('admin/applicant') }}">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-4"> Career Applicant</h4>
                                    <div class="widget-chart-1">
                                        <div class="widget-chart-box-1 float-start" dir="ltr">
                                            <i class="mdi mdi-account-check-outline text-primary"></i>
                                        </div>
                                        <div class="widget-detail-1 text-end">
                                            <h2 class="fw-normal pt-2 mb-1"> {{ !empty($careerEq_count) ? $careerEq_count : 0 }}
                                            </h2>
                                            <p class="text-muted mb-1">Total Applicant</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <a href="{{ url('admin/careers') }}">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-4">Careers</h4>
                                    <div class="widget-chart-1">
                                        <div class="widget-chart-box-1 float-start" dir="ltr">
                                            {{-- <i class="mdi mdi-account text-info"></i> --}}
                                            <i class="mdi mdi-briefcase-outline text-secondary"></i>
                                        </div>
                                        <div class="widget-detail-1 text-end">
                                            <h2 class="fw-normal pt-2 mb-1"> {{ !empty($career_count) ? $career_count : 0 }}
                                            </h2>
                                            <p class="text-muted mb-1">Total Careers</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <a href="{{ url('admin/portfolio') }}">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-4"> Portfolios</h4>
                                    <div class="widget-chart-1">
                                        <div class="widget-chart-box-1 float-start" dir="ltr">
                                            <i class="mdi mdi-folder-account-outline"></i>
                                        </div>
                                        <div class="widget-detail-1 text-end">
                                            <h2 class="fw-normal pt-2 mb-1">
                                                {{ !empty($portfolio_count) ? $portfolio_count : 0 }} </h2>
                                            <p class="text-muted mb-1">Total Portfolios</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <a href="{{ url('admin/services') }}">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-4"> Services</h4>
                                    <div class="widget-chart-1">
                                        <div class="widget-chart-box-1 float-start" dir="ltr">
                                            <i class="mdi mdi-tools text-secondary"></i>
                                        </div>
                                        <div class="widget-detail-1 text-end">
                                            <h2 class="fw-normal pt-2 mb-1">{{ !empty($service_count) ? $service_count : 0 }}
                                            </h2>
                                            <p class="text-muted mb-1">Total Services</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <a href="{{ url('admin/blogs') }}">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mt-0 mb-4">Blogs</h4>
                                    <div class="widget-chart-1">
                                        <div class="widget-chart-box-1 float-start" dir="ltr">
                                            <i class="mdi mdi-file-document-edit text-warning"></i>
                                        </div>
                                        <div class="widget-detail-1 text-end">
                                            <h2 class="fw-normal pt-2 mb-1"> {{ !empty($blog_count) ? $blog_count : 0 }} </h2>
                                            <p class="text-muted mb-1">Total Blogs</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>


                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var pieCanvas = document.getElementById('support-ticket-pie-chart').getContext('2d');
        var support_counts = JSON.parse($("#support-ticket-pie-chart").attr('data-counts'));
        var pieData = {
            labels: ['Resolved', 'Pending', 'Closed'],
            datasets: [{
                data: support_counts,
                backgroundColor: ["#ff8acc", "#5b69bc", "#f1b53d"],
                hoverBackgroundColor: ["#ff8acc", "#5b69bc", "#f1b53d"],
                hoverBorderColor: "#fff",
            }]
        };
        var myPieChart = new Chart(pieCanvas, {
            type: 'pie',
            data: pieData,
            options: {
                maintainAspectRatio: false,
            }
        });
    </script>

    <script>
        var doughnutCanvas = document.getElementById('requisition-doughnut-chart').getContext('2d');
        var requisition_counts = JSON.parse($("#requisition-doughnut-chart").attr('data-counts'));
        var doughnutData = {
            labels: ['Completed', 'Pending', 'Rejected'],
            datasets: [{
                data: requisition_counts,
                backgroundColor: ["#ff8acc", "#5b69bc", "#f1b53d"],
                hoverBackgroundColor: ["#ff8acc", "#5b69bc", "#f1b53d"],
                hoverBorderColor: "#fff",
            }]
        };
        var myPieChart = new Chart(doughnutCanvas, {
            type: 'doughnut',
            data: doughnutData,
            options: {
                maintainAspectRatio: false,
            }
        });
    </script>
@endsection
