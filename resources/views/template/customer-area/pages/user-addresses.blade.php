<h1 class="section-title">Meus Endereços</h1>
<div class="box-dark">
    <div class="box-header">
        <h3>Endereços</h3>
    </div>
    <div class="box-body">
        @forelse ($addresses as $address)
            <div class="address-item">
                <h3>{{ $address->address_name }}</h3>
                <p>
                    Rua: {{ $address->street }}<br>
                    Número: {{ $address->number }}<br>
                    Bairro: {{ $address->neighbourhood }}<br>
                    Cidade: {{ $address->city }}<br>
                    Cep: {{ $address->zipcode }}<br>
                </p>
                <a href="{{ route('customer.address', $address->id) }}">Editar Endereço</a>
            </div>
        @empty
            <div class="alert alert-danger">Você não possui nenhum endereço cadastrado.</div>
        @endforelse
    </div>
</div>
