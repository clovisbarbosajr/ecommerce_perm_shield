@extends('admin.main')

@section('main')

<!--begin::Products-->
<div class="card card-flush">
    <!--begin::Card body-->
    <div class="card-body pt-0">
        <!--begin::Table-->

        @if ($errors->any())
        <div class="alert alert-success mt-5">
            @foreach ($errors->all() as $error)
                {{ $error }}
            @endforeach
        </div>
        @endif

        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_products_table">
            <!--begin::Table head-->
            <thead>
                <!--begin::Table row-->
                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                    <th class="min-w-200px">Name</th>
                    <th class="text-center min-w-70px">Email</th>
                    <th class="text-center min-w-70px">Permissions</th>
                    <th class="text-center min-w-70px">Options</th>

                </tr>
                <!--end::Table row-->
            </thead>
            <!--end::Table head-->
            <!--begin::Table body-->
            <tbody class="fw-bold text-gray-600">
                @forelse ($admins as $admin)
                    <tr>

                        <td class="">
                            @if (App\Services\PermissionService::checkHasPermission('admin_edit'))
                                <a href="{{ route('admin.admins.edit', $admin->id) }}">{{ $admin->name }}</a>
                            @else
                                {{ $admin->name }}
                            @endif
                        </td>
                        <td class="text-center">{{ $admin->email }}</td>
                        <td class="text-center">Permissions</td>
                        <td class="text-center">
                            @if (App\Services\PermissionService::checkHasPermission('admin_delete'))
                                <a onclick="return confirm('Are you sure you want to remove this administrator?')" href="{{ route('admin.admins.delete', $admin->id) }}" class="btn btn-danger">Remove</a>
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

@push('css')

@endpush
