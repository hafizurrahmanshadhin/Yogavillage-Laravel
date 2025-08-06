@extends('backend.app')
@section('title', 'Ads')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">
                            Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted">
                        Ads </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card"
                        style="border: 1px solid #ccc; border-radius: 8px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin: 10px; background-color: #fff;">
                        <div>
                            <img src="{{ asset($data->image) }}" alt=""
                                style="max-width: 100%; height: 400px; border-radius: 8px;">
                        </div>

                        <h3 style="margin-top: 15px; font-size: 1.5rem; color: #333;">{{ $data->title }}</h3>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Category:</b> <span style="color: #555;">{{ $data->category->name ?? 'N/A' }}</span>
                        </p>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Description:</b> <span style="color: #555;">{{ $data->description }}</span>
                        </p>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Location:</b> <span style="color: #555;">{{ $data->location }}</span>
                        </p>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Gender:</b> <span style="color: #555;">{{ $data->gender }}</span>
                        </p>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Price:</b> <span style="color: #555;">${{ number_format($data->price, 2) }}</span>
                        </p>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Email:</b> <span style="color: #555;">{{ $data->email }}</span>
                        </p>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Number:</b> <span style="color: #555;">{{ $data->number }}</span>
                        </p>

                        <p style="font-size: 1rem; margin: 5px 0;">
                            <b>Created At:</b> <span style="color: #555;">{{ $data->created_at->diffForHumans() }}</span>
                        </p>
                        <div class="text-end">
                            <a href="{{ route('admin.ad.index') }}" class="btn btn-danger btn-lg">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
