let storage = {
    init: function () {
        let zipcode = (window.localStorage.getItem('zipcode'))?window.localStorage.getItem('zipcode'):null
        let shippingMethod = (window.localStorage.getItem('shippingMethod'))?window.localStorage.getItem('shippingMethod'):null
        let shippingValue = (window.localStorage.getItem('shippingValue'))?window.localStorage.getItem('shippingValue'):null

        if (shippingMethod) {
            setTimeout(() => {
                storage.selectShippingMethod(shippingMethod)
            }, 1200)
        }
        if (zipcode) {
            storage.handleZipcode(zipcode)
        }
        if (shippingValue) {
            cart.setShippingValue(shippingValue)
        }
    },
    handleZipcode: function (zipcode) {
        document.querySelector('input[name="zipcode"]').value = zipcode
        document.querySelector('#btn-calculate').click()
    },
    handleShippingValue: function (value) {
        window.localStorage.setItem('shippingValue', value)
        cart.setShippingValue(value)
    },
    handleShippingMethod: function (shippingMethod) {
        window.localStorage.setItem('shippingMethod', shippingMethod)
    },
    selectShippingMethod: function (shippingMethod){

        document.querySelector('#'+shippingMethod).checked = true
    },
    setCartTotal: function (total){
        window.localStorage.setItem('total', total.toFixed(2))
    }
}
