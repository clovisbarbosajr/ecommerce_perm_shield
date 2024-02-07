let confirmOrder = {
    init: function () {
        confirmOrder.setSubtotal()
        confirmOrder.setShippingValue()
        confirmOrder.setTotal()
        confirmOrder.handleAddresses()
    },
    setSubtotal: function () {
        let total = parseFloat(window.localStorage.getItem('total'))
        let shipping = parseFloat(window.localStorage.getItem('shippingValue'))

        document.querySelector('#subtotal').innerHTML = (total - shipping).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
    },
    setShippingValue: function () {
        let shipping = parseFloat(window.localStorage.getItem('shippingValue'))

        document.querySelector('#shipping').innerHTML = shipping.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
    },
    setTotal: function () {
        let total = parseFloat(window.localStorage.getItem('total'))
        document.querySelector('#total').innerHTML = total.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
    },
    handleAddresses: function () {
        let options = document.querySelector('select[name="select_address"]').length

        if (options == 2) {
            document.querySelector('#new_address_area').classList.remove('hidden')
        }
    }
}
