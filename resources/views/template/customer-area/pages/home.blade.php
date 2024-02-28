<h1 class="section-title">Your Orders</h1>
<p class="hello">Hello, {{ Auth::user()->customer_name }}!</p>
<p class="section-desc">Here you can see a summary of your sample orders!</p>
<div class="box-dark">
    <div class="box-header">
        {{-- <h3>Pedidos Recentes</h3>
        <a href="">Ver Todos</a> --}}
    </div>
    <div class="box-body">
        <table>
            <thead>
                <tr>
                    <th class="text-center">Order # </th>
                    <th class="text-center">Total Value</th>
                    <th class="text-center">Detalhes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($allOrders as $lastOrder)
                    <tr style="border: .3px #cccccc65 solid;">
                        <td>{{ $lastOrder->id }}</td>
                        <td>U$ {{ formatMoney($lastOrder->value_total, true) }}</td>
                        <td>
                            <a href="{{route('customer.order', $lastOrder->id)}}">View</a>
                        </td>
                    </tr>
                @empty
                    <div class="alert alert-danger">You haven't placed any sample orders yet :( <a href="{{ route('home') }}">Order now!</a></div>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
