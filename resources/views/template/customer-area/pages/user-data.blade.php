<h1 class="section-title">Meus Dados</h1>
<div class="box-dark">
    <div class="box-header">
        <h3>Dados</h3>
    </div>
    <div class="box-body">
        <form action="{{ route('customer.update') }}" method="POST" class="form-area">
            <div class="form-item">
                <label for="address_name">Nome Completo <span class="danger">*</span></label>
                <input type="text" name="name" id="addressName" required value={{$userData->customer_name}}>
            </div>
            <div class="form-item">
                <label for="address_name">E-mail <span class="danger">*</span></label>
                <input type="text" name="address_name" disabled id="addressName" required value={{$userData->email}}>
            </div>
            <div class="form-item">
                <label for="address_name">CPF <span class="danger">*</span></label>
                <input type="text" name="cpf" id="addressName" required value={{ $userData->customer_cpf }}>
            </div>
            <div class="form-item">
                <label for="address_name">Gênero <span class="danger">*</span></label>
                <select name="gender" id="">
                    <option value="">Selecionar</option>
                    <option value="MASC" {{ ($userData->customer_gender == 'MASC'?'selected':'') }}>Masculino</option>
                    <option value="FEM" {{ ($userData->customer_gender == 'FEM'?'selected':'') }}>Feminino</option>
                </select>
            </div>
            <button class="finish-button" id="create_address">Atualizar Cadastro</button>
            @csrf
        </form>
    </div>
</div>

<div class="box-dark">
    <div class="box-header">
        <h3>Atualizar Senha</h3>
    </div>
    <div class="box-body">
        <form action="{{ route('customer.update.password') }}" method="POST" class="form-area">
            <div class="form-item">
                <label for="password">Nova Senha </label>
                <input type="password" name="password">
            </div>

            <button class="finish-button">Atualizar Senha</button>
            @csrf
        </form>
    </div>
</div>
