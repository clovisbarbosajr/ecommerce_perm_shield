@extends('admin.main')

@section('main')
    <!--begin::Products-->
    <div class="card card-flush">
        <!--begin::Card body-->
        <div class="card-body py-20">
            <!-- begin::Wrapper-->
            <div class="mw-lg-950px mx-auto w-100">
                <!-- begin::Header-->
                <div class="d-flex justify-content-between flex-column flex-sm-row mb-19">
                    <h4 class="fw-bolder text-gray-800 fs-2qx pe-5 pb-7">Warranty Request #{{ $warranty->id }}</h4>
                    <!--end::Logo-->
                    <div class="text-sm-end">
                        <!--begin::Logo-->
                        <a href="#" class="d-block mw-150px ms-sm-auto">
                            <img alt="Logo" src="{{ asset('template/images/logos/logo-permsite.png') }}" class="w-100" />
                        </a>
                        <!--end::Logo-->
                        <!--begin::Text-->
                        <div class="text-sm-end fw-semibold fs-4 text-dark mt-7">
                            <div>Store Name</div>
                            <div><b>{{ $warranty->store_name }}</b></div>
                        </div>
                        <!--end::Text-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="pb-12">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-column gap-7 gap-md-10">
                        <!--begin::Message-->
                        <div class="fw-bold fs-2">{{ $warranty->first_name }} {{ $warranty->last_name }}
                            <span class="fs-6">({{ $warranty->email }})</span>,
                            <br />
                            <span class="text-muted fs-5">Here are the warranty claim details.</span>
                        </div>
                        <!--begin::Message-->
                        <!--begin::Separator-->
                        <div class="separator"></div>
                        <!--begin::Separator-->
                        <!--begin::Order details-->
                        <div class="d-flex flex-column flex-sm-row gap-7 gap-md-10 fw-bold">
                            <div class="flex-root d-flex flex-column">
                                <span class="text-muted">Request ID</span>
                                <span class="fs-5">#PSWR-{{ $warranty->id }}</span>
                            </div>
                            <div class="flex-root d-flex flex-column">
                                <span class="text-muted">Date of Purchase</span>
                                <span class="fs-5">{{ Carbon\Carbon::create($warranty->date)->diffForHumans() }}</span>
                            </div>
                            <div class="flex-root d-flex flex-column">
                                <span class="text-muted">Date Warranty Request</span>
                                <span
                                    class="fs-5">{{ Carbon\Carbon::create($warranty->created_at)->diffForHumans() }}</span>
                            </div>
                            <div class="flex-root d-flex flex-column">
                                <span class="text-muted">Invoice File</span>
                                <span class="fs-5">
                                    <a target="_blank" href="{{ asset('storage/'.$warranty->invoice_file) }}">View Invoice</a>
                                </span>
                            </div>
                        </div>
                        <!--end::Order details-->
                        <!--begin::Billing & shipping-->
                        <div class="d-flex flex-column flex-sm-row gap-7 gap-md-10 fw-bold">
                            <div class="flex-root d-flex flex-column">
                                <span class="text-muted">Address</span>
                                <span class="fs-6">{{ $warranty->address_line_1 }},
                                    <br />{{ $warranty->address_line_2 }},
                                    <br />{{ $warranty->state }},
                                    <br />{{ $warranty->zipcode }}.</span>
                            </div>
                        </div>
                        <!--end::Billing & shipping-->
                        <!--begin:Order summary-->
                        <div class="d-flex justify-content-between flex-column">
                            <!--begin::Table-->
                            <div class="table-responsive border-bottom mb-9">
                                <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                                    <thead>
                                        <tr class="border-bottom fs-6 fw-bold text-muted">
                                            <th class="min-w-175px pb-2">Product</th>
                                            <th class="min-w-70px text-end pb-2">Product Id</th>
                                            <th class="min-w-80px text-end pb-2">QTY</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        <!--begin::Products-->

                                        @foreach ($warranty->products as $product)
                                            <tr>
                                                <!--begin::Product-->
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <!--begin::Thumbnail-->
                                                        <a href="{{ route('product.single', $product->product_slug) }}"
                                                            class="symbol symbol-50px">
                                                            @if (count($product->images) > 0)
                                                                <span class="symbol-label"
                                                                style="background-image:url({{ asset('storage/'.$product->images[0]->file) }});"></span>
                                                            @else
                                                                <span class="symbol-label"
                                                                style="background-image:url(assets/media//stock/ecommerce/1.gif);"></span>
                                                            @endif
                                                        </a>
                                                        <!--end::Thumbnail-->
                                                        <!--begin::Title-->
                                                        <div class="ms-5">
                                                            <div class="fw-bold"><a href="{{ route('product.single', $product->product_slug) }}">{{ $product->product_title }}</a></div>
                                                            <div class="fs-7 text-muted">{{ $product->category->category_title }}</div>
                                                        </div>
                                                        <!--end::Title-->
                                                    </div>
                                                </td>
                                                <!--end::Product-->
                                                <!--begin::SKU-->
                                                <td class="text-end">#{{ $product->id }}</td>
                                                <!--end::SKU-->
                                                <!--begin::Quantity-->
                                                <td class="text-end">{{ $warranty->quantity }}</td>
                                                <!--end::Quantity-->
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                            <!--end::Table-->
                        </div>
                        <!--end:Order summary-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Body-->
                <!-- begin::Footer-->
                <div class="d-flex flex-stack flex-wrap mt-lg-20 pt-13">
                    @if (App\Services\PermissionService::checkHasPermission('warranty_change_status'))
                        <!-- begin::Actions-->
                        <div class="my-1 me-5">
                            <a href="{{ route('admin.warranty.change-status', ['new_status' => 'in-proccess', 'request_id' => $warranty->id]) }}" type="button" class="btn btn-warning my-1 me-12">Mark to In Proccess</a>
                            <a href="{{ route('admin.warranty.change-status', ['new_status' => 'finished', 'request_id' => $warranty->id]) }}" type="button" class="btn btn-success my-1 me-12">Mark to Finished</a>
                            <a href="{{ route('admin.warranty.change-status', ['new_status' => 'rejected', 'request_id' => $warranty->id]) }}" type="button" class="btn btn-danger my-1 me-12">Mark to rejected</a>
                        </div>
                        <!-- end::Actions-->
                    @endif
                    @if ($warranty->status == 'finished' && App\Services\PermissionService::checkHasPermission('warranty_view_certificate'))
                        <!-- begin::Action-->
                        <a target="_blank" href="{{ route('admin.warranty.issue-certificate', $warranty->id) }}" class="btn btn-primary my-1">
                            View Certificate
                        </a>
                        <!-- end::Action-->
                    @endif

                    @if ($warranty->status !== 'finished' && App\Services\PermissionService::checkHasPermission('warranty_issue_certificate'))
                        <!-- begin::Action-->
                        <a target="_blank" href="{{ route('admin.warranty.issue-certificate', $warranty->id) }}" class="btn btn-primary my-1">
                            Issue Certificate
                        </a>
                        <!-- end::Action-->
                    @endif
                    {{-- <a target="_blank" onclick="return confirm('Are you sure you want to delete this certificate?')" href="{{route('admin.warranty.trash', [$warranty->id])  }}"class="btn btn-danger my-1">
                        Delete
                    </a> --}}
                </div>
                <!-- end::Footer-->
            </div>
            <!-- end::Wrapper-->
        </div>
    </div>
    <!--end::Products-->
@endsection

@push('js')
@endpush

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush
