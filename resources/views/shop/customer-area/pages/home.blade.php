<h1 class="section-title">Visão Geral</h1>
<p class="hello">Olá </p>
<p class="section-desc">Aqui é possível ver um resumo das suas atividades e atualizar suas informações. Escolha um dos links abaixo para visualizar ou editar suas informações.</p>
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
                @forelse ($lastOrders as $lastOrder)
                    <tr>
                        <td>{{ $lastOrder->id }}</td>
                        <td>{{ formatMoney($lastOrder->value_total, true) }}</td>
                        <td>
                            <a href="{{route('customer.order', $lastOrder->id)}}">Ver</a>
                        </td>
                    </tr>
                @empty
                    <div class="alert alert-danger">Você ainda não fez nenhuma compra :( <a href="{{ route('home') }}">Ir as compras!</a></div>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
