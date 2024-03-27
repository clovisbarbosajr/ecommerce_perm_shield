const cart = {
    init: function () {
        // document.querySelector('#add_to_cart_button').addEventListener('click', this.addToCart)
        // document.querySelector('#btn-close-modal').addEventListener('click', this.closeModal)
    },
    addToCart: async function (id = null) {
        let idProduct = id
        let productData = await (await cart.getProductData(idProduct)).json()
        let productVariations = []
        let qty = 1     //document.querySelector('input[name="qty"]').value
        let variations = []

        for(let i=0;i<productVariations.length;i++) {
            variations[i] = productVariations[i].value
        }
        // preloader.show()
        let req = await fetch('/carrinho/add', {
            method:'POST',
            headers:{
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body:JSON.stringify({
                id_product:idProduct,
                product_qty: qty,
                product_price: productData.price,
                product_name:productData.product_title,
                variations:variations
            })
        })

        if (await req.ok === false) {
            // preloader.hide()
            cart.handleErrors()

            return false
        }

        const response = await req.json()

        console.log(response)
            if (typeof response.error != undefined && response.error === true) {
                toastr.warning(response.message)
            }

        cart.mountCartSection()

        // let newSubtotal = await cart.getCartSubtotal()

        // newSubtotal = await newSubtotal.json()
        // document.querySelector('#cart-subtotal').innerHTML = 'R$'+newSubtotal;
        // cart.alertNewShippingValue()
        // preloader.hide()

    },
    mountCartSection: async function () {
        const req = await fetch('/carrinho/getAll')
        const response = await req.json()

        let products = []

        for (let i in response) {
            let productData = await (await cart.getProductData(response[i].id)).json()
            products[i] = productData
        }

        let cartList = document.querySelector('#cart-section-list')

        let listItem = ''

        for (let i in products) {

            let file = (products[i].images.length > 0) ? base_site_storage+''+products[i].images[0]['file'] : '';

            listItem += '<li><div class="media-left"><div class="cart-img"> <a href="#"> <img style="width: 100%;" class="media-object img-responsive" src="'+file+'" alt="..."> </a> </div></div><div class="media-body"><h6 class="media-heading">'+products[i].product_title+'</h6><span class="price">&nbsp;</span> <span class="qty">QTY: 01</span></div></li>'
        }

        listItem += '<a href="'+cart_url+'" class="btn" style="background-color: #1b1f49 !important; color: #fff!important;">VIEW SAMPLES</a>'

        cartList.innerHTML = listItem

        let cartSection = document.querySelector('#cart-section')
        cartSection.classList.add('open')
    },
    getProductData: async function (id_product) {
        return await fetch('/produto/dados-produto/'+id_product)
    },
    getCartSubtotal: async function () {
        return await fetch('/carrinho/subtotal');
    },
    handleErrors: function () {
        let labels = document.querySelectorAll('.product-variation')
        let selects = document.querySelectorAll('label[for="product-variation"]')

        for (let i = 0; labels.length > i; i++) {
            labels[i].classList.add('required')
        }

        return false
    },
    clearVariationsErrors: function (obj){
        obj.classList.remove('required')
    },
    alertNewShippingValue: function () {
        document.querySelector('#alert-added-in-cart-modal').classList.remove('hidden')

        var intervalModal = setInterval(() => {
            let initialTime = parseInt(document.querySelector('#countdown').innerHTML);

            let currentTime = initialTime -= 1

            document.querySelector('#countdown').innerHTML = currentTime

            if (currentTime == 0) {
                cart.closeModal(intervalModal)
            }
        }, 1000)
    },
    closeModal: function (intervalModal) {
        document.querySelector('#countdown').innerHTML = 10
        clearInterval(intervalModal)
        document.querySelector('#alert-added-in-cart-modal').classList.add('hidden')
    },
    incrementProductQty: function (obj) {
        let parent = obj.parentNode
        let inputQt = parent.childNodes[3]
        let rowId = parent.childNodes[7].value

        inputQt.value ++

        cart.updateQuantity(rowId, inputQt.value)
        cart.updateCart(rowId, obj)

    },
    decrementProductQty: function (obj) {
        let parent = obj.parentNode
        let inputQt = parent.childNodes[3]
        let rowId = parent.childNodes[7].value

        if (inputQt.value > 0) {
            inputQt.value --
        }

        if (inputQt.value == 0) {
            cart.removeProductFromCart(parent)
        } else {
            cart.updateQuantity(rowId, inputQt.value)
            cart.updateCart(rowId, obj)
        }
    },
    removeProductFromCart: function (obj) {
        let rowId = obj.parentNode.parentNode.childNodes[3].childNodes[9].childNodes[7].value
        let bigParent = obj.parentNode.parentNode

        cart.updateQuantity(rowId, 0)
        cart.updateCart(rowId, obj)
        bigParent.remove()

        cart.verifyCart()
    },
    updateQuantity: async function (rowId, quantity) {
        let req = await fetch ('/carrinho/updateQuantity', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body:JSON.stringify({
                rowId,
                quantity
            })
        })
    },
    updateCart: function (rowId, obj) {
        cart.updateCartItem(rowId, obj)
        cart.getCartSubtotal();
    },
    getCartSubtotal: async function () {
        let req = await fetch('/carrinho/subtotal')
        let subtotal = await req.json();

        document.querySelector('#cart-subtotal').innerHTML = 'R$'+subtotal.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})

    },
    updateCartItem: async function (rowId, obj){
        let subtotalText = obj.parentNode.parentNode.childNodes[11]

        if (subtotalText) {
            let req = await fetch('/carrinho/getInfo',{
                method: 'POST',
                headers:{
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body:JSON.stringify({
                    rowId
                })
            })

            let json = await req.json()

            subtotalText.innerHTML = parseFloat(json.subtotal).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
        }

        cart.setCartTotal()
    },
    verifyCart: () => {
        if (document.querySelector('.cart-area').childElementCount === 0) {
            document.location.reload(true);
        }
    },
    shippingCalculate: async function () {
        // preloader.show()
        cart.cleanShippingArea()
        let alertError = document.querySelector('.shipping-methods-models .shipping-errors').cloneNode(true)
        let zipcodeInput = document.querySelector('input[name="zipcode"]')
        let zipcode = zipcodeInput.value

        window.localStorage.setItem('zipcode', zipcode)

        if (zipcode) {
            zipcodeInput.classList.remove('required')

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

            if (json[0].error != 0) {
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

            document.querySelector('.shipping-methods').classList.remove('hidden')

        } else {
            toastr.warning('Você precisa preencher o seu cep para o cálculo do frete.')
            zipcodeInput.classList.add('required')
        }
        preloader.hide()
    },
    selectShippingMethod: function (target) {
        storage.handleShippingValue(target.value)
        storage.handleShippingMethod(target.getAttribute('data-shipping-method'))
    },
    setShippingValue: function (value) {
        document.querySelector('#shippingValue').innerHTML = parseFloat(value).toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})

        cart.setCartTotal()
    },
    setCartTotal: async function () {
        let req = await fetch('/carrinho/subtotalUn')
        let subtotal = await req.json();

        let total = (parseFloat(subtotal) + parseFloat(window.localStorage.getItem('shippingValue')))


        document.querySelector('.total-area .total').innerHTML = total.toLocaleString('pt-br',{style: 'currency', currency: 'BRL'})
        storage.setCartTotal(total)
    },
    cleanShippingArea: function () {
        let e = document.querySelector('.shipping-methods')
        let child = e.lastElementChild

        while (child) {
            e.removeChild(child)
            child = e.lastElementChild
        }
    }
 }
