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
                    <th class="text-center">ID</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Customer Name</th>
                    <th class="text-center">Store</th>
                    <th class="text-center">Certificate</th>
                    <th class="text-center">Date Created</th>
                    <th class="text-center"></th>
                </tr>
                <!--end::Table row-->
            </thead>
            <!--end::Table head-->
            <!--begin::Table body-->
            <tbody class="fw-bold text-gray-600">
                @forelse ($warranties as $warranty)

                    <tr>
                        <td class="text-center">{{ $warranty->id }}</td>
                        <td class="text-center">
                            @switch($warranty->status)
                                @case('waiting')
                                    <span class="badge badge-warning">{{ $warranty->status }}</span>
                                    @break
                                @case('in-proccess')
                                    <span class="badge badge-primary">{{ $warranty->status }}</span>
                                    @break
                                @case('finished')
                                    <span class="badge badge-success">{{ $warranty->status }}</span>
                                    @break
                                @case('rejected')
                                    <span class="badge badge-danger">{{ $warranty->status }}</span>
                                    @break
                                @default

                            @endswitch
                        </td>
                        <td class="text-center">{{ $warranty->first_name }}</td>
                        <td class="text-center">{{ $warranty->store_name }}</td>
                        <td class="text-center">
                            @if ($warranty->certificate_file != null && App\Services\PermissionService::checkHasPermission('warranty_view_certificate'))

                                <a href="{{ asset('storage/'.$warranty->certificate_file) }}" target="_blank">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </a>

                            @else
                                <i class="fa-regular fa-file-pdf"></i>
                            @endif
                        </td>
                        <td class="text-center">{{ $warranty->created_at }}</td>
                        <td class="text-center">
                            @if (App\Services\PermissionService::checkHasPermission('warranty_view'))
                                <a href="{{route('admin.warranty.view', [$warranty->id])  }}"><i class="fa-solid fa-eye"></i></a>
                                <a onclick="return confirm('Are you sure you want to delete this certificate?')" href="{{route('admin.warranty.trash', [$warranty->id])  }}"><i class="fa-solid fa-trash"></i></a>
                            @endif
                        </td>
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

@push('js')

@endpush

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush
