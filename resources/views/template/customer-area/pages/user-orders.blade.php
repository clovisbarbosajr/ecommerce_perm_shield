<h1 class="section-title">Meus pedidos</h1>
<div class="box-dark">
    <div class="box-header">
        <h3>Pedidos Recentes</h3>
        <a href="">Ver Todos</a>
    </div>
    <div class="box-body">
        <table>
            <thead>
                <tr>
                    <th>Pedido# </th>
                    <th>Total do pedido</th>
                    <th>Detalhes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($allOrders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ formatMoney($order->value_total, true) }}</td>
                        <td>
                            <a href="{{route('customer.order', $order->id)}}">Ver</a>
                        </td>
                    </tr>
                @empty
                    <div class="alert alert-danger">Você ainda não fez nenhuma compra :( <a href="{{ route('home') }}">Ir as compras!</a></div>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
