const customP = {
    init: function (){
        document.querySelector('input[name="product_name"]').addEventListener('change', this.handleSlug)
        this.handleTags()
        let slug = document.querySelector('input[name="slug"]').value
        let id = document.querySelector('input[name="prod_id"]').value

        var myDropzone = new Dropzone("div#kt_dropzonejs_example_1", {
            url: "/administrativo/produtos/upload-images/"+slug+'/'+id, // Set the url for your upload script location
            paramName: "file", // The name that will be used to transfer the file
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
              },
            maxFiles: 10,
            maxFilesize: 100, // MB
            addRemoveLinks: true,
            accept: function(file, done) {
                if (file.name == "wow.jpg") {
                    done("Naha, you don't.");
                } else {
                    done();
                }
            }
        });
    },
    handleTags: function() {

        var inputs = document.querySelectorAll(".tag-form")

        inputs.forEach(item => {
            new Tagify(item)
        });
    },
    handleSlug: async function (e) {
        let product_name = e.target.value

        let req = await fetch('/administrativo/produtos/slug', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                product_name
            })
        })

        let slug = await req.json()

        document.querySelector('input[name="slug"]').value = slug
    },
    removeVariation: async function (obj) {
        let mainDiv = obj.parentNode.parentNode.parentNode.parentNode
        let variationId = obj.parentNode.querySelector('input[name="variations_title"]').getAttribute('data-variation-id')
        await fetch ('/administrativo/produtos/variacao/remover/'+variationId)

        mainDiv.remove()
    },
    updateVariationTitle: async function (obj) {
        let title = obj.value
        let variationId = obj.getAttribute('data-variation-id')

        await fetch ('/administrativo/produtos/variacao/editar/'+variationId,{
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
    },
    updateVariationOptionTitle: async function (obj) {
        let title = obj.value
        let optionId = obj.getAttribute('data-variation-option-id')

        await fetch ('/administrativo/produtos/opcao/editar/'+optionId,{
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
    },
    addNewVariation: function () {
        let variationArea = document.querySelector('#new_variations_area')
        let variationRow = document.querySelector('.models #variation-row').cloneNode(true)
        variationArea.appendChild(variationRow)
    },
    handleNewVariation: async function (obj) {
        let productId = obj.getAttribute('data-product-id')
        let variationId = obj.getAttribute('data-variation-id')
        let title = obj.value

        if (variationId) {
            // Atualiza
        } else {
            // Cria

            if (title) {
                let req = await fetch('/administrativo/produtos/variacao/nova',{
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        productId,
                        title
                    })
                })

                let response = await req.json()

                // Define data-variation-id
                obj.setAttribute('data-variation-id', response.id)

            } else {
                alert('Você precisa inserir um nome para a variação')
            }


        }

    },
    addNewOption: function (obj) {
        let optionsArea = obj.parentNode.parentNode.parentNode.parentNode.querySelector('.new_options_area')
        let idVariation = obj.parentNode.querySelector('input').getAttribute('data-variation-id')
        let optionRow = document.querySelector('.models #option_row').cloneNode(true)

        if (idVariation) {
            optionRow.querySelector('input').setAttribute('data-variation-id', idVariation)
            optionsArea.appendChild(optionRow)
        } else {
            alert('para inserir uma nova opção, você deve cadastrar uma variação.')
        }
    },
    handleNewOption: function (obj) {
        let idVariation = obj.getAttribute('data-variation-id')
        let optionId = obj.getAttribute('data-variation-option-id')
        let title = obj.value

        if (optionId) {
            // VERIFICAR SE FUNFA CORRETAMENTE
            this.updateVariationOptionTitle(obj)
        } else {
            // Cria nova option
            this.createNewOption(title, idVariation, obj)
        }
    },
    createNewOption: async function (title, idVariation, obj) {
        // inserir option no db
        let req = await fetch('/administrativo/produtos/opcao/nova/?r='+Math.random(0, 50), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Cache-Control' : 'no-store'
            },
            body: JSON.stringify({
                title,
                idVariation
            })
        });

        let response = await req.json()

        if (!response.errors) {
            obj.setAttribute('data-variation-option-id', response.optionId)
        } else {
            alert(response.message)
        }
    },
    deleteVariationOption: async function (obj) {
        let optionId = obj.parentNode.querySelector('input').getAttribute('data-variation-option-id')
        let rowToDelete = obj.parentNode

        if (optionId) {
            await fetch('/administrativo/produtos/opcao/remover',{
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    optionId
                })
            })
        }

        rowToDelete.remove()
    },
    updateSpec: async function (obj) {
        let spec_type = obj.getAttribute('data-specField')

        if (spec_type == 'value') {
            customP.updateSpecValue(obj)
        } else if (spec_type == 'key') {
            customP.updateSpecKey(obj)
        }
    },
    updateSpecValue: async function (obj) {
        let id = obj.getAttribute('data-spec-id')
        let value = obj.value
        let id_product = document.querySelector('#id_product').value

        let req = await fetch('/administrativo/produtos/specs/'+id+'/atualizar/value', {
            method:"POST",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                value, id_product
            })
        })

        let response = await req.json()

        if (id == 'null') {
            obj.setAttribute('data-spec-id', response.id)
            let otherInput = obj.parentNode.parentNode.querySelectorAll('.col-5')[0].querySelector('input')
            let trashbutton = obj.parentNode.parentNode.querySelector('.col-2').querySelector('button')

            otherInput.setAttribute('data-spec-id', response.id)
            trashbutton.setAttribute('data-spec-id', response.id)
        }

        toastr.success('The specification has been updated successfully!')
    },
    updateSpecKey: async function (obj) {
        let id = obj.getAttribute('data-spec-id')
        let value = obj.value
        let id_product = document.querySelector('#id_product').value

        let req = await fetch('/administrativo/produtos/specs/'+id+'/atualizar/key', {
            method:"POST",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                value, id_product
            })
        })

        let response = await req.json()

        if (id == 'null') {
            obj.setAttribute('data-spec-id', response.id)
            let otherInput = obj.parentNode.parentNode.querySelectorAll('.col-5')[1].querySelector('input')
            let trashbutton = obj.parentNode.parentNode.querySelector('.col-2').querySelector('button')
            otherInput.setAttribute('data-spec-id', response.id)
            trashbutton.setAttribute('data-spec-id', response.id)
        }

        toastr.success('The specification has been updated successfully!')
    },
    removeSpec: async function (obj) {
        let rowMother = obj.parentNode.parentNode
        let id = obj.getAttribute('data-spec-id')


        await fetch('/administrativo/produtos/specs/'+id+'/delete', {
            method:"GET",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            }
        })

        rowMother.remove()
        toastr.success('The specification was successfully removed!')
    },
    handleNewSpec: function () {
        let specsArea = document.querySelector('#specs-area')
        let specsRow = document.querySelector('.models #spec-model-row').cloneNode(true)
        specsArea.appendChild(specsRow)
    },
    updateResource: async function (obj) {
        let id = obj.getAttribute('data-resource-id')
        let title = obj.value

        let req = await fetch('/administrativo/produtos/resources/'+id+'/update', {
            method:"POST",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                title
            })
        })

        let response = await req.json()

        if (id == 'null') {
            obj.setAttribute('data-spec-id', response.id)
            let otherInput = obj.parentNode.parentNode.querySelectorAll('.col-5')[1].querySelector('input')
            let trashbutton = obj.parentNode.parentNode.querySelector('.col-2').querySelector('button')
            otherInput.setAttribute('data-spec-id', response.id)
            trashbutton.setAttribute('data-spec-id', response.id)
        }

        toastr.success('The resource has been updated successfully!')
    },
    deleteResource: async function (obj) {
        let id = obj.getAttribute('data-resource-id')

        let req = await fetch('/administrativo/produtos/resources/'+id+'/remove', {
            method:"POST",
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            // body: JSON.stringify({
            //     title
            // })
        })

        let row = obj.parentNode.parentNode
        row.remove()

        toastr.success('The resource has been deleted successfully!')

    }
}

// Inicializar funcionalidades customizadas após carregamento do DOM
document.addEventListener('DOMContentLoaded', function() {
    customP.init();
});
