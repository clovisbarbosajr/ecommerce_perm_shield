<div style="width:100%; min-height:150%; background-color: rgb(243, 243, 243); display: flex; align-items: center; flex-direction:column; font-family: sans-serif; ">

    {{-- <img style="margin-top: 45px;" width="195" height="95" src="https://permshield.com/wp-content/uploads/2019/08/logo-permsite.png" alt="Permshield" border="0" style="outline:none;text-decoration:none" class="CToWUd"> --}}

    <div style="margin-top: 20px; width: 600px; border-radius: 40px; background-color: #fff; ">

        <div style="border-radius: 40px 0px; background-color: #1b1f49; padding: 15px;">
            <div style="text-align: center;">

            </div>
        </div>

        <img width="150px" src="{{asset('template/images/logos/logo-light.png')}}" alt="">

        <div style="padding: 40px;">

            <p>Hello, {{ $customer->customer_name }}!</p>
            <p>Your Order #{{ $id }} has been updated!</p>
            <p>Access your account to see the order details.</p>
            <a style="" href="{{ route('customer.order', $id) }}" target="_blank">See Order</a>

        </div>

    </div>
</div>

