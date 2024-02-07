const categories = {
    init: function () {
        categories.getAll()
        document.querySelector('select[name="category"]').addEventListener('change', this.handleRedirect)

        setTimeout(()=>this.handleSelectedCategory(), 500)

    },
    handleSelectedCategory: function () {
        let fullUrl = window.location.href
        let urlParts = fullUrl.split('/')
        let categorySelected = urlParts[4]

        if (urlParts[3] === 'categoria') {
            if (categorySelected) {
                document.querySelector('select[name="category"]').value = categorySelected
            }
        }

    },
    getAll: async function () {
        let req = await fetch('/categoria/get',{
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            }
        });

        let json = await req.json()

        this.handleSelect(json)
    },
    handleSelect: function (options) {
        let selectCategories = document.querySelector('select[name="category"]')

        for (let i = 0; options.length > i; i ++) {
            selectCategories.innerHTML += '<option value='+options[i].category_slug+'>'+options[i].category_title+'</option>'
        }
    },
    handleRedirect: function (e) {
        let optionSelected = e.target.value

        if (optionSelected != '') {
            window.location.href = '/categoria/'+optionSelected
        } else {
            window.location.href = '/'
        }
    }
}
