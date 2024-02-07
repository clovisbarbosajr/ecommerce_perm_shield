const category = {
    init: function () {
        document.querySelector('input[name="category_title"]').addEventListener('blur', this.handleMakeSlug)
    },
    handleMakeSlug: async function (e) {
        let title = e.target.value

        let req = await fetch ('/administrativo/categorias/make-slug',{
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                title
            })
        });

        let response = await req.json()

        document.querySelector('#category_slug').value = response
    }
}
