const menu = {
    init: function () {
        document.querySelector('.menu-title').addEventListener('click', this.toggleMenu)
        let currentSection = this.checkSection()
        this.selectSection(currentSection)
    },
    toggleMenu: function () {
        document.querySelector('.menu-body').classList.toggle('hidden')
    },
    closeMenu: function () {
        document.querySelector('.menu-body').classList.add('hidden')
    },
    changeSection: function (obj) {
        let target = obj.getAttribute('data-target')
        this.selectSection(target)

        history.pushState({}, null, '/area-cliente/'+target)
    },
    checkSection: function () {
        let fullUrl = window.location.href
        let urlParts = fullUrl.split('/')
        let section = urlParts[4]

        if (section === undefined) {
            return 'inicio'
        }
        
        return section
    },
    selectSection: function (section) {

        if (section != 'pedido') {
            document.getElementById('inicio').classList.add('hidden')
            document.getElementById('meus-dados').classList.add('hidden')
            document.getElementById('meus-enderecos').classList.add('hidden')
            document.getElementById('meus-pedidos').classList.add('hidden')

            document.getElementById(section).classList.remove('hidden')
        }


        this.closeMenu()
    }
}
