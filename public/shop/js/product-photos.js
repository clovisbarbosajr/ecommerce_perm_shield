const product_photos = {
    init: function () {
        cart.init()
    },
    changeImage: function (obj) {
        let nextImage = obj.src
        let currentImage = document.querySelector('#main-image img')
        currentImage.setAttribute('src', nextImage)
    },
}
