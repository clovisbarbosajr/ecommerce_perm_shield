const finish_order = {
    init: function () {
        document.querySelector('#userEmail').addEventListener('blur', this.handleBlurEmail)
    },
    handleBlurEmail: async function () {
        finish_order.clearClass()
        let hasAccount = document.querySelector('.models #has-account').cloneNode(true)
        let noAccount = document.querySelector('.models #no-account').cloneNode(true)
        let newFieldsArea = document.querySelector('#newFields')

        if (newFieldsArea.childNodes.length > 0){
            newFieldsArea.innerHTML = ''
        }

        if (document.querySelector('#userEmail').value.length > 0) {

            if (await finish_order.verifyEmail()) {
                toastr.success('Sua conta foi encontrada!')
                document.querySelector('#form-fields').setAttribute('action', '/carrinho/entrar')
                document.querySelector('#form-fields').setAttribute('method', 'POST')
                document.querySelector('#newFields').append(hasAccount)
            } else {
                document.querySelector('#form-fields').setAttribute('action', '/carrinho/registrar')
                document.querySelector('#form-fields').setAttribute('method', 'POST')
                document.querySelector('#newFields').append(noAccount)
            }

            document.querySelector('#finish-button').removeAttribute('disabled')
        } else {
            document.querySelector('#userEmail').classList.add('required')
            document.querySelector('label[for="email"]').classList.add('label-required')
            toastr.warning('Você precisa inserir seu email')
        }
    },
    verifyEmail: async function () {
        let email = document.querySelector('#userEmail').value

        let req = await fetch('/customer/verificar-email', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body:JSON.stringify({
                email
            })
        });

        let response = await req.json()

        if (response.errors) {
            return false
        }

        return true

    },
    clearClass: function () {
        document.querySelector('#userEmail').classList.remove('required')
            document.querySelector('label[for="email"]').classList.remove('label-required')
    },

}
