@extends('admin.main')

@section('main')

    <!--begin::Products-->
    <div class="card card-flush">
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <!--begin::Table-->
            <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_products_table">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                        <th class="min-w-200px">Title</th>
                        <th class="text-end min-w-70px">Options</th>
                    </tr>
                    <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="fw-bold text-gray-600">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="text-start pe-0">
                                <a href="#"><span class="fw-bolder">{{ $category->category_title }}</span></a>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-active-light-primary"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Options
                                    <span class="svg-icon svg-icon-5 m-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                                fill="currentColor" />
                                        </svg>
                                    </span>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                                    data-kt-menu="true">
                                    @if (App\Services\PermissionService::checkHasPermission('categories_edit'))
                                        <div class="menu-item px-3">
                                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                                class="menu-link px-3">Edit</a>
                                        </div>
                                    @endif
                                    @if (App\Services\PermissionService::checkHasPermission('categories_delete'))
                                        <div class="menu-item px-3 text-red">
                                            <a href="{{ route('admin.categories.delete', $category->id) }}"
                                                class="menu-link px-3"
                                                onclick='return confirm("Are you sure you want to remove the category: {{ $category->category_title }}")'>Delete</a>
                                        </div>
                                    @endif
                                    {{-- <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-ecommerce-product-filter="delete_row">Delete</a>
                                </div> --}}
                                </div>
                            </td>

                            @foreach ($category->childs as $item)
                        <tr>
                            <td class="text-start pe-0" style="padding: 25px;">
                                <a href="#"><span class="fw-bolder">--- {{ $item->category_title }}</span></a>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-active-light-primary"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Options
                                    <span class="svg-icon svg-icon-5 m-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                                fill="currentColor" />
                                        </svg>
                                    </span>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                                    data-kt-menu="true">
                                    @if (App\Services\PermissionService::checkHasPermission('categories_edit'))
                                        <div class="menu-item px-3">
                                            <a href="{{ route('admin.categories.edit', $item->id) }}"
                                                class="menu-link px-3">Edit</a>
                                        </div>
                                    @endif
                                    @if (App\Services\PermissionService::checkHasPermission('categories_delete'))
                                        <div class="menu-item px-3 text-red">
                                            <a href="{{ route('admin.categories.delete', $item->id) }}"
                                                class="menu-link px-3" onclick='return confirm("Are you sure you want to remove the category: {{ $item->category_title }}")'>Delete</a>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    </tr>
                @empty
                    @endforelse

                </tbody>
                <!--end::Table body-->
            </table>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Products-->

@endsection

@push('css')
@endpush
