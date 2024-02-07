const confirm_address = {
    init:function () {

        document.querySelector('#select_address').addEventListener('change', this.handleChangeSelectAddress)
        document.querySelector('#btn-close-modal').addEventListener('click', this.closeModal)
        document.querySelector('#create_address').addEventListener('click', this.addAddress)
        document.querySelector('#next-step-pay').addEventListener('click', this.handleSubmit)
    },
    handleChangeSelectAddress: function (e) {
        let option = e.target.value
        confirm_address.handleAddressArea(option)
    },
    addAddress: async function (e) {
        e.preventDefault()
        let addressName = document.querySelector('input[name="address_name"]').value
        let zipcode = document.querySelector('input[name="zipcode"]').value
        let street = document.querySelector('input[name="street"]').value
        let number = document.querySelector('input[name="number"]').value
        let neig = document.querySelector('input[name="neighbohood"]').value
        let city = document.querySelector('input[name="city"]').value
        let state = document.querySelector('input[name="state"]').value
        let phone = document.querySelector('input[name="primaryPhone"]').value
        if (addressName && zipcode && street && number && neig && city && state && phone) {
            let req = await fetch('/carrinho/postNewAddress',{
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body:JSON.stringify({
                    address_name: document.querySelector('input[name="address_name"]').value,
                    zipcode: document.querySelector('input[name="zipcode"]').value,
                    street: document.querySelector('input[name="street"]').value,
                    number: document.querySelector('input[name="number"]').value,
                    complement: document.querySelector('input[name="complement"]').value,
                    neighbohood: document.querySelector('input[name="neighbohood"]').value,
                    city: document.querySelector('input[name="city"]').value,
                    state: document.querySelector('input[name="state"]').value,
                    primaryPhone: document.querySelector('input[name="primaryPhone"]').value,
                    secondaryPhone: document.querySelector('input[name="secondaryPhone"]').value
                })
            });

            let response = await req.json()
            confirm_address.handleNewAddress(response)
            confirm_address.handleAddressArea(response.id)
        } else {
            toastr.warning('Você precisa preencher todos os campos com asterisco!')
        }
    },
    handleNewAddress: function (address) {
        let selectAddress = document.querySelector('#select_address')
        let html = selectAddress.innerHTML

        html += "<option value='"+address.id+"'>"+address.address_name+"</option>"

        selectAddress.innerHTML = html

        selectAddress.value = address.id
        confirm_address.clearAndCloseFormNewAddress()
    },
    handleAddressArea: async function (option) {
        if (option == '0') {
            document.querySelector('#box_address').classList.add('hidden')
            document.querySelector('#new_address_area').classList.add('hidden')
            toastr.warning('Precisa selecionar um endereço')
        } else if (option > 0){
            // TODO 1 - Requisitar o endereço pelo id
            let addressData = await confirm_address.fetchNewAddressData(option)

            if (addressData) {
                window.localStorage.setItem('newxZipCode', addressData.zipcode)
                confirm_address.handleAddressBox(addressData)
                let oldCep = window.localStorage.getItem('zipcode')
                document.querySelector('#next-step-pay').removeAttribute('disabled')
                if (oldCep != addressData.zipcode) {
                    document.querySelector('#next-step-pay').setAttribute('disabled', 'disabled')
                    // TODO 2 - Recalcular o frete com base no cep salvo!
                    let shipping = await confirm_address.shippingCalculate(addressData.zipcode)

                    if (shipping) {
                        // TODO 3 - Aviso de alteração no valor do frete
                        confirm_address.alertNewShippingValue(shipping)
                    }
                }

            } else {
                toastr.warning('Aconteceu algum erro e não foi possível selecionar o seu endereço. Tente selecionar outro')
            }

        } else if (option === 'NEW_ADDRESS') {
            document.querySelector('#box_address').classList.add('hidden')
            document.querySelector('#new_address_area').classList.remove('hidden')
        }
    },
    fetchNewAddressData: async function (addressId) {
        if (addressId) {
            let req = await fetch ('/carrinho/fetchAddress',{
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    addressId
                })
            });

            let response = await req.json();
            return response

        } else {
            toastr.warning('Você precisa selecionar um endereço')
            document.querySelector('#next-step-pay').setAttribute('disabled', 'disabled')
            return false
        }
    },
    handleAddressBox: function (address) {
        let addressBox = document.querySelector('#box_address')

        addressBox.querySelector('#addressName').innerHTML = address.address_name
        addressBox.querySelector('#street').innerHTML = address.street
        addressBox.querySelector('#number').innerHTML = address.number
        addressBox.querySelector('#neig').innerHTML = address.neighbourhood
        addressBox.querySelector('#zipcode').innerHTML = address.zipcode

        addressBox.classList.remove('hidden')
        document.querySelector('#new_address_area').classList.add('hidden')
    },
    shippingCalculate: async function (zipcode) {
        if (zipcode) {
            let req = await fetch('/shipping/calculate', {
                method: 'POST',
                headers:{
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body:JSON.stringify({
                    zipcode
                })
            });

            let json = await req.json();
            return json
        } else{
            toastr.warning('O endereço não possui um cep')
        }
    },
    alertNewShippingValue: function (json) {
        confirm_address.cleanShippingArea()

        if (json[0].error.code != '-888') {
            let alertError = document.querySelector('.shipping-methods-models .shipping-errors').cloneNode(true)
            if (json[0].error.message) {

                alertError.innerHTML = json[0].error.message
                document.querySelector('.shipping-methods').append(alertError)
            }

            json.map((item, index) => {
                let shippingOption = document.querySelector('.shipping-methods-models label').cloneNode(true)

                shippingOption.setAttribute('for', item.name)
                shippingOption.querySelector('input').setAttribute('id', item.name)
                shippingOption.querySelector('input').setAttribute('data-shipping-method', item.name)
                shippingOption.querySelector('input').setAttribute('value', item.price)
                shippingOption.querySelector('#title-price').innerHTML = item.name+' - '+item.price.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
                if (item.code != '0001') {
                    shippingOption.querySelector('#mid').innerHTML = `Média de ${item.deadline} dias úteis após a postagem.`
                    shippingOption.querySelector('#max').innerHTML = `Média de ${item.deadline+3} dias úteis após a postagem.`
                } else {
                    shippingOption.querySelector('#mid').innerHTML = `Chegará no mesmo dia!`
                    shippingOption.querySelector('#max').innerHTML = `Em alguns casos, pode chegar no dia seguinte.`
                }

                document.querySelector('.shipping-methods').append(shippingOption)
            })

            document.querySelector('#shipping-modal').classList.remove('hidden')
        } else {
            toastr.warning('Este cep não foi encontrado. Selecione um novo endereço.')
        }
    },
    closeModal: function () {
        document.querySelector('#shipping-modal').classList.add('hidden')
    },
    clearAndCloseFormNewAddress: function () {
        document.querySelector('input[name="address_name"]').value = ''
        document.querySelector('input[name="zipcode"]').value = ''
        document.querySelector('input[name="street"]').value = ''
        document.querySelector('input[name="number"]').value = ''
        document.querySelector('input[name="complement"]').value = ''
        document.querySelector('input[name="neighbohood"]').value = ''
        document.querySelector('input[name="city"]').value = ''
        document.querySelector('input[name="state"]').value = ''
        document.querySelector('input[name="primaryPhone"]').value = ''
        document.querySelector('input[name="secondaryPhone"]').value = ''

        document.querySelector('#new_address_area').classList.add('hidden')
    },
    selectShippingMethod: function (target) {
        window.localStorage.setItem('shippingValue', target.value)
        window.localStorage.setItem('zipcode', window.localStorage.getItem('newxZipCode')) // ALTERAR AQUI
        storage.handleShippingMethod(target.getAttribute('data-shipping-method'))

        document.querySelector('#shipping').innerHTML = parseFloat(target.value).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
        document.querySelector('.new-shipping-price').innerHTML = parseFloat(target.value).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})

        confirm_address.setCartTotal()

        document.querySelector('#btn-close-modal').removeAttribute('disabled')
        document.querySelector('#shippingValue').classList.remove('hidden')
        document.querySelector('#next-step-pay').removeAttribute('disabled')
    },
    cleanShippingArea: function () {
        let e = document.querySelector('.shipping-methods')

        let child = e.lastElementChild

        while (child) {
            e.removeChild(child)
            child = e.lastElementChild
        }
    },
    findCep: async function (target) {
        let zipcode = target.value

        if (zipcode) {
            let req = await fetch('/shipping/get-address',{
                method: 'POST',
                headers:{
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body:JSON.stringify({
                    zipcode
                })
            })
            let response = await req.json()

            if (response.street) {
                document.querySelector('input[name="street"]').value = response.street
                document.querySelector('input[name="neighbohood"]').value = response.district
                document.querySelector('input[name="city"]').value = response.city
                document.querySelector('input[name="state"]').value = response.uf

                document.querySelector('input[name="number"]').focus()
            } else {
                toastr.warning('Erro ao consultar CEP')
            }

        } else {
            toastr.warning('Você precisa preencher o cep')
        }


    },
    handleSubmit: async function (e) {
        preloader.show()
        e.preventDefault()

        let shippingValue = window.localStorage.getItem('shippingValue')
        let shippingMethod = window.localStorage.getItem('shippingMethod')
        let addressId = document.querySelector('select[name="select_address"]').value
        let total = window.localStorage.getItem('total')
// Finaliza com uma requisição ajax onde:
        let req = await fetch ('/carrinho/fechar', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body:JSON.stringify({
                shippingValue,
                shippingMethod,
                addressId,
                total
            })
        });

        let saleId = await req.json()


        setTimeout(()=>window.location.href = '/pedido/pagamento/'+saleId, 1500)
        // preloader.hide()
    },
    setCartTotal: async function () {
        let req = await fetch('/carrinho/subtotalUn')
        let subtotal = await req.json();

        let total = (parseFloat(subtotal) + parseFloat(window.localStorage.getItem('shippingValue')))


        document.querySelector('.total-area .total').innerHTML = total.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
        storage.setCartTotal(total)
    },
}
