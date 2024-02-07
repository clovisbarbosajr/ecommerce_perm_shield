const payments  = {
    init: function () {
        document.querySelector('#pay_cc').addEventListener('click', this.paymentWithCreditCard)
        document.querySelector('#btn-pay').addEventListener('click', this.pay)
        document.querySelector('#close-modal').addEventListener('click', this.paymentWithCreditCard)
        document.querySelector('#pay_pix').addEventListener('click', this.handlePixModal)
        document.querySelector('#close-pix').addEventListener('click', this.handlePixModal)
        payments.handleCard()
    },
    paymentWithCreditCard: function (e) {
        e.preventDefault()
        document.querySelector('.payment-modal').classList.toggle('hidden')
    },
    pay: function (e) {
        preloader.show()
        e.preventDefault()
        var checkout = new DirectCheckout('68D5B81E5DE91E447F04DECDC3888F986B6D63F505499DC33DBF6B53DFA5888B');

        var cardData = {
            cardNumber: document.querySelector('input[name="card_number"]').value,
            holderName: document.querySelector('input[name="card_holder"]').value,
            securityCode: document.querySelector('input[name="card_cvv"]').value,
            expirationMonth: document.querySelector('select[name="card_month"]').value,
            expirationYear: document.querySelector('select[name="card_year"]').value
        };

        if (checkout.isValidCardNumber(cardData.cardNumber)) {
            if (checkout.isValidSecurityCode(cardData.cardNumber, cardData.securityCode)) {
                if (checkout.isValidExpireDate(cardData.expirationMonth, cardData.expirationYear)) {
                    payments.cardTokenize()
                } else {
                    // Data invalida
                    document.querySelector('.month-input').classList.add('required')
                    document.querySelector('.year-input').classList.add('required')
                }
            } else {
                // Cvv invalido
                document.querySelector('.cvv-input').classList.add('required')
            }
        } else {
            // Numero do cartao invalido
            document.querySelector('.card-number-input').classList.add('required')
        }
    },
    cardTokenize: function () {
        var checkout = new DirectCheckout('68D5B81E5DE91E447F04DECDC3888F986B6D63F505499DC33DBF6B53DFA5888B'); /* Em sandbox utilizar o construtor new DirectCheckout('SEU TOKEN PUBLICO', false); */
        var cardData = {
            cardNumber: document.querySelector('input[name="card_number"]').value,
            holderName: document.querySelector('input[name="card_holder"]').value,
            securityCode: document.querySelector('input[name="card_cvv"]').value,
            expirationMonth: document.querySelector('select[name="card_month"]').value,
            expirationYear: document.querySelector('select[name="card_year"]').value
        };

        checkout.getCardHash(cardData, function(cardHash) {
            // console.log(cardHash);
            payments.makePayment(cardData, cardHash)
        }, function(error) {
            console.log(error)
            /* Erro - A variável error conterá o erro ocorrido ao obter o hash */
        });
    },
    makePayment: async function (cardData, cardHash) {
        // ajax para /pedido/pagamento/150/cartao
        const orderId = document.querySelector('#ord-id').value
        const installments = document.querySelector('select[name="installments"]').value

        let req = await fetch('/pedido/pagamento/cartao',{
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                cardData, cardHash, orderId, installments
            })
        })

        let json = await req.json()

        if (json.error === false) {
            window.location.href = json.redirectTo
            preloader.hide()
        }

    },
    handleCard: function () {
        document.querySelector('.card-number-input').oninput = () =>{
            document.querySelector('.card-number-box').innerText = document.querySelector('.card-number-input').value;
        }

        document.querySelector('.card-holder-input').oninput = () =>{
            document.querySelector('.card-holder-name').innerText = document.querySelector('.card-holder-input').value;
        }

        document.querySelector('.month-input').oninput = () =>{
            document.querySelector('.exp-month').innerText = document.querySelector('.month-input').value;
        }

        document.querySelector('.year-input').oninput = () =>{
            document.querySelector('.exp-year').innerText = document.querySelector('.year-input').value;
        }

        document.querySelector('.cvv-input').onmouseenter = () =>{
            document.querySelector('.front').style.transform = 'perspective(1000px) rotateY(-180deg)';
            document.querySelector('.back').style.transform = 'perspective(1000px) rotateY(0deg)';
        }

        document.querySelector('.cvv-input').onmouseleave = () =>{
            document.querySelector('.front').style.transform = 'perspective(1000px) rotateY(0deg)';
            document.querySelector('.back').style.transform = 'perspective(1000px) rotateY(180deg)';
        }

        document.querySelector('.cvv-input').oninput = () =>{
            document.querySelector('.cvv-box').innerText = document.querySelector('.cvv-input').value;
        }
    },
    handlePixModal: function () {
        document.querySelector('.pix-modal-cover').classList.toggle('hidden')
    }
}
