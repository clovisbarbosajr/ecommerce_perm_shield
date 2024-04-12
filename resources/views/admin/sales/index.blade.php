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
                    <th class="">ID</th>
                    <th class="">Client</th>
                    <th class="">Status</th>
                    {{-- <th class="">Valor Compra</th>
                    <th class="">Valor Frete</th>
                    <th class="">Status do pagamento</th> --}}
                    <th class=" min-w-70px">Options</th>
                </tr>
                <!--end::Table row-->
            </thead>
            <!--end::Table head-->
            <!--begin::Table body-->
            <tbody class="fw-bold text-gray-600">
                @forelse ($sales as $sale)
                    <tr>
                        <td>#{{ $sale->id }}</td>
                        <td>{{ $sale->customerData->customer_name }}</td>
                        <td>

                            @if ($sale->payment_status === 1)
                                    @switch($sale->sale_status)
                                        @case(0)
                                            <b style="color: orange;">Waiting Confirmation</b>
                                        @break

                                        @case(1)
                                            <b style="color: #142d7e;">Preparing package</b>
                                        @break

                                        @case(2)
                                            <b style="color: #23b100;">Shipping</b>
                                        @break

                                        @default
                                    @endswitch
                                @else
                                    <small style="color: orange;">Waiting Confirmation</small>
                                @endif

                        </td>
                        {{-- <td>{{ formatMoney($sale->value_purchase, true) }}</td>
                        <td>{{ formatMoney($sale->value_shipping, true) }}</td>
                        <td>
                            @switch($sale->payment_status)
                                @case(0)
                                    <span class="badge badge-light-warning fs-8 fw-bolder">Aguardando Pagamento</span>
                                    @break
                                @case(1)
                                <span class="badge badge-light-success fs-8 fw-bolder">Pagamento Recebido</span>
                                    @break
                                @case(2)
                                    <span class="badge badge-light-danger fs-8 fw-bolder">Não Aprovado</span>
                                    @break
                                @case(3)
                                    <span class="badge badge-light-info fs-8 fw-bolder">Estornado</span>
                                    @break
                                @default
                                    Não encontrado
                                    @break
                            @endswitch
                        </td> --}}
                        <td>
                            @if (App\Services\PermissionService::checkHasPermission('samples_requests_view') || App\Services\PermissionService::checkHasPermission('samples_requests_edit'))
                                <a href="{{ route('admin.sales.view', $sale->id) }}">View</a>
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
<script src="{{ asset('admin/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('admin/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('admin/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script src="{{ asset('admin/js/custom/apps/ecommerce/catalog/products.js') }}"></script>
<script src="{{ asset('admin/js/widgets.bundle.js') }}"></script>
<script src="{{ asset('admin/js/custom/widgets.js') }}"></script>
<script src="{{ asset('admin/js/custom/apps/chat/chat.js') }}"></script>
<script src="{{ asset('admin/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
<script src="{{ asset('admin/js/custom/utilities/modals/create-app.js') }}"></script>
<script src="{{ asset('admin/js/custom/utilities/modals/users-search.js') }}"></script>
@endpush

@push('css')

@endpush
