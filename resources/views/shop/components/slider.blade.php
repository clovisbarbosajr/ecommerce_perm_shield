<section class="slider">
    <div class="slider-content">
        <h2 class="slider-title"></h2>
        <p class="slider-description">
        </p>
        <a href="" class="slider-link hidden">Ver Agora!</a>
    </div>
</section>

@push('css')
    <link rel="stylesheet" href="{{ asset('shop/css/slider.css') }}">
@endpush
@push('js')
    <script>
        const sliders = [
            {
                title: 'Titulo do primeiro slider',
                description: 'Uma breve descrição, para descrever as indescritiveis descrições do produto descrito.',
                background: "{{ asset('shop/images/slider/bgmain-1.png') }}",
                backgroundMobile: 'https://images.unsplash.com/photo-1612012460576-5d51b5b04b00?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxzZWFyY2h8Mnx8d2FsbHBhcGVyJTIwZm9yJTIwbW9iaWxlfGVufDB8fDB8fA%3D%3D&w=1000&q=80',
                link: {
                    text: 'Ver agora',
                    url: '/teste'
                }
            },

            {
                title: 'Titulo do segundo slider',
                description: 'Uma breve descrição, para descrever as indescritiveis descrições do produto descrito.',
                background: "https://cdn.pixabay.com/photo/2018/01/14/23/12/nature-3082832__480.jpg",
                backgroundMobile: "https://mobimg.b-cdn.net/v3/fetch/83/83b001d629f121eea6797b62cdcb4c68.jpeg",
                // link: {
                //     text: 'Ver agora',
                //     url: '/teste'
                // }
            },

            {
                title: 'Titulo do terceiro slider',
                description: 'Uma breve descrição, para descrever as indescritiveis descrições do produto descrito.',
                background: "{{ asset('shop/images/slider/bg-02.jpg') }}",
                backgroundMobile: "https://wallpapers.com/images/high/black-and-green-mobile-cwasr5qzvbxhbdci.jpg",
                link: {
                    text: 'Ver Depois',
                    url: '/teste'
                }
            },

            {
                title: 'Titulo do quarto slider',
                description: 'Uma breve descrição, para descrever as indescritiveis descrições do produto descrito.',
                background: "https://wallpapercave.com/wp/wp5529238.jpg",
                backgroundMobile: 'data:image/jpeg;base64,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',
                link: {
                    text: 'Ver agora',
                    url: '/teste'
                }
            },

            {
                title: 'Titulo do quinto slider',
                description: 'Uma breve descrição, para descrever as indescritiveis descrições do produto descrito.',
                background: "https://images.pexels.com/photos/1563356/pexels-photo-1563356.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=500",
                link: {
                    text: 'Ver agora',
                    url: '/teste'
                }
            }
        ]
    </script>
    <script src="{{ asset('shop/js/slider.js') }}"></script>
    <script>
        slider.init()
    </script>
@endpush
