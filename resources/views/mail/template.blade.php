<div style="width:100%; min-height:150%; background-color: rgb(243, 243, 243); display: flex; align-items: center; flex-direction:column; font-family: sans-serif; ">

    {{-- <img style="margin-top: 45px;" width="195" height="95" src="https://permshield.com/wp-content/uploads/2019/08/logo-permsite.png" alt="Permshield" border="0" style="outline:none;text-decoration:none" class="CToWUd"> --}}

    <div style="margin-top: 20px; width: 600px; border-radius: 40px; background-color: #fff; ">

        <div style="border-radius: 40px 0px;background-color: #1b1f49; color: #fff; display: flex; flex-direction: column; justify-content: space-around; padding: 15px;">
            <div style="display: flex; flex: 1; flex-direction: column; align-items: center; justify-content: center;">
                <img width="150px" src="{{asset('template/images/logos/logo-light.png')}}" alt="">
            </div>
            <div style="display: flex; flex: 1; align-items: center; justify-content: center;">
                Thanks for shopping with us!
            </div>
        </div>

        <div style="padding: 40px;">
            @yield('content')
        </div>

    </div>
</div>




