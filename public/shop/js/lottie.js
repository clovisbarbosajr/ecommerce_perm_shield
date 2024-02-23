var animation = bodymovin.loadAnimation({
    container: document.getElementById('loader'), // Required
    path: '/shop/lotties/preloader.json', // Required
    renderer: 'svg', // Required
    loop: true, // Optional
    autoplay: true, // Optional
    name: "preloader", // Name for future reference. Optional.
  })

  const preloader = {
      show: () => {
        animation.play()
        document.querySelector('.preloader').classList.remove('hidden')

        return true
      },
      hide : () => {
            animation.pause()
            document.querySelector('.preloader').classList.add('hidden')
        return true
      }
  }

