const slider = {
    init: function () {
        let slider = document.querySelector('.slider')
        this.handleSlider(slider)
    },
    handleSlider: function (slider) {
        let slidersQt = sliders.length
        let sliderN = 0
        slider.style.backgroundImage = 'url('+sliders[0].background+')'
        setInterval(()=>{
            this.changeSlider(slider, sliderN)
            sliderN ++
            if (sliderN == slidersQt) {
                sliderN = 0
            }
        }, 3500)
    },
    changeSlider: function(slider, position) {
        let isMobile = this.checkIsMobile()
        slider.querySelector('.slider-title').innerHTML = sliders[position].title
        slider.querySelector('.slider-description').innerHTML = sliders[position].description

        if (isMobile) {
            slider.style.backgroundImage = 'url('+sliders[position].backgroundMobile+')'
        } else {
            slider.style.backgroundImage = 'url('+sliders[position].background+')'
        }

        if (sliders[position].link) {
            slider.querySelector('.slider-link').innerHTML = sliders[position].link.text
            slider.querySelector('.slider-link').setAttribute('href', sliders[position].link.url)
            slider.querySelector('.slider-link').classList.remove('hidden')
        } else {
            slider.querySelector('.slider-link').classList.add('hidden')
        }
    },
    checkIsMobile: function () {
        if (window.innerWidth > 1080) {
            return false
        }

        return true
    }
}
