@extends('frontend.layouts.master')
@section('title')
    Financial Report
@endsection
@section('css')
    <style>
        .financial_reports { padding: 80px 0 100px; }
        .financial_reports .report_list { display: flex; flex-wrap: wrap; gap: 30px; margin: 0; padding: 0; list-style: none; }
        .financial_reports .report_item { width: 260px; max-width: 100%; text-align: center; padding: 35px 25px 30px; border: 1px solid #E6E6E6; border-radius: 20px; background-color: #ffffff; transition: all 0.3s ease; }
        .financial_reports .report_item:hover { box-shadow: 0 0 20px rgb(0 0 0 / 10%); transform: translateY(-4px); }
        .financial_reports .report_icon { display: inline-block; margin-bottom: 20px; line-height: 1; }
        .financial_reports .report_icon i { font-size: 80px; color: #D93025; }
        .financial_reports .report_title { font-size: 20px; line-height: 1.3; font-family: 'KarlaBold'; color: #231F20; margin: 0 0 18px; }
        .financial_reports .report_title a { color: #231F20; }
        .financial_reports .report_title a:hover { color: #EACE14; }
        .financial_reports .report_btn { display: inline-block; padding: 9px 24px; border-radius: 30px; background-color: #EACE14; color: #231F20; font-family: 'KarlaBold'; font-size: 15px; transition: all 0.3s ease; }
        .financial_reports .report_btn:hover { background-color: #231F20; color: #ffffff; }
        .financial_reports .report_btn i { margin-right: 6px; }
        .financial_reports .report_pending { display: inline-block; font-size: 14px; color: #777777; }
        @media screen and (max-width: 767px) {
            .financial_reports { padding: 50px 0 60px; }
            .financial_reports .report_list { justify-content: center; }
        }
    </style>
@endsection
@section('section')
    <section class="inner_banner p0"
        style="background-image: url({{ asset('assets/frontend/images/contactbanner.jpg') }});background-position: left center;background-size: cover;">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="inner_caption">
                        <h1 class=" wow fadeInLeft" data-wow-delay="0.2s">Financial Report</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="inner_page cms_page financial_reports">
        <div class="container">
            <div class="title_1 text-left wow fadeInRight" data-wow-delay="0.2s">
                <div class="title_main">Investors</div>
            </div>
            <ul class="report_list">
                @foreach ($reports as $report)
                    <li class="report_item wow fadeInUp" data-wow-delay="0.2s">
                        @if ($report['available'])
                            <a class="report_icon" href="{{ $report['url'] }}" target="_blank" rel="noopener"
                                title="{{ $report['title'] }}">
                                <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                            </a>
                            <h2 class="report_title">
                                <a href="{{ $report['url'] }}" target="_blank" rel="noopener">{{ $report['title'] }}</a>
                            </h2>
                            <a class="report_btn" href="{{ $report['url'] }}" target="_blank" rel="noopener">
                                <i class="fa fa-eye" aria-hidden="true"></i>View Report
                            </a>
                        @else
                            <span class="report_icon">
                                <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                            </span>
                            <h2 class="report_title">{{ $report['title'] }}</h2>
                            <span class="report_pending">Report will be available soon.</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection