
<div
    style="width:100%; min-height:150%; background-color: rgb(243, 243, 243); display: flex; align-items: center; flex-direction:column; font-family: sans-serif; ">

    {{-- <img style="margin-top: 45px;" width="195" height="95" src="https://permshield.com/wp-content/uploads/2019/08/logo-permsite.png" alt="Permshield" border="0" style="outline:none;text-decoration:none" class="CToWUd"> --}}

    <div style="margin-top: 20px; width: 600px; border-radius: 40px; background-color: #fff; ">

        <div style="border-radius: 40px 0px; background-color: #1b1f49; padding: 15px;">
            <div style="text-align: center;">

            </div>
        </div>

        <img width="150px" src="{{ asset('template/images/logos/logo-light.png') }}" alt="">

        <div style="padding: 40px;">
            <h1 style="font-size: 19px; text-align:center;">New sample request</h1>
            <p style="margin-top: 15px; text-align: justify;">Hello, admin!</p>
            <p style="margin-top: 15px; text-align: justify;">A new sample request has been created by the website</p>

            <p>
                <strong>Request ID: {{ $saleData->id }}</strong>
            </p>
            <p>
                <strong>Customer Name:</strong> {{ $customerData->customer_name }}
            </p>
            <p>
                <strong>Customer Email:</strong> {{ $customerData->email }}
            </p>


            <div style="display: flex; flex-direction: column; align-items: flex-end;">
                {{-- <div>Frete: <strong>{{ formatMoney($sale->value_shipping, true) }}</strong></div> --}}
                {{-- <div>Valor Total: <strong>{{ formatMoney($sale->value_total, true) }}</strong></div> --}}
            </div>

            <hr style="margin-bottom: 35px;">

            <div style="display: flex; width: 100%;">
                <div style="flex: 1; align-items: center; justify-content: center;">
                    <a href="{{ route('admin.sales.view', $saleData->id) }}"
                        style="background-color: #1b1f49; color: #fff; padding: 25px; margin-bottom: 25px;">View Full
                        Request</a>
                </div>

            </div>
        </div>

    </div>
</div>
