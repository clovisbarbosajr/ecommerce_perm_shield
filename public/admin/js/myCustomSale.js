const cSale = {
    init: function () {
        // document.querySelector('select[name="payment_status"]').addEventListener('change', this.handlePaymentStatus)
        document.querySelector('input[name="shipping_code"]').addEventListener('blur', this.handleShippingCode)
        document.querySelector('select[name="sale_status"]').addEventListener('change', this.handleSaleStatus)
    },
    handlePaymentStatus: function (e) {
        let data = {
            idSale : document.querySelector('input[name="id_sale"]').value,
            status: e.target.value
        }
        cSale.myAjax('/administrativo/vendas/atualizar/pagamento', data)
    },
    handleShippingCode: function (e) {
        let data = {
            idSale : document.querySelector('input[name="id_sale"]').value,
            shippingCode: e.target.value
        }
        cSale.myAjax('/administrativo/vendas/atualizar/rastreio',data)

        toastr.success('The tracking code has been updated!')
    },
    handleSaleStatus: function (e) {
        let data = {
            idSale : document.querySelector('input[name="id_sale"]').value,
            status: e.target.value
        }
        cSale.myAjax('/administrativo/vendas/atualizar/venda',data)
        toastr.success('The order status has been updated!')
    },
    myAjax: async function (url, data) {
        const req = await fetch (url,{
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify([
                data
            ])
        })

        return await req.json()
    }
}
