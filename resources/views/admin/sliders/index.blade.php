@extends('admin.main')

@section('main')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Manage Sliders</h1>
        <p class="text-muted">Create and manage homepage sliders</p>
    </div>
    <div>
        <button class="btn btn-primary" id="btnNovoSlider" data-bs-toggle="modal" data-bs-target="#modalSlider">
            <i class="fas fa-plus"></i> New Slider
        </button>
    </div>
</div>

<!-- Grid de Sliders -->
<div class="row" id="slidersGrid">
    @forelse($sliders as $slider)
        <div class="col-md-6 col-lg-4 mb-4 slider-card" data-id="{{ $slider->id }}">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary"></span>
                    <div class="drag-handle" style="cursor: move;">
                        <i class="fas fa-grip-vertical text-muted"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($slider->image)
                            <img src="{{ asset('storage/' . $slider->image) }}" alt="Slider Image"
                                 class="img-fluid rounded" style="max-height: 150px; width: 100%; object-fit: cover;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                 style="height: 150px;">
                                <i class="fas fa-image text-muted fa-2x"></i>
                            </div>
                        @endif
                    </div>

                    <div class="mb-2">
                        <strong>Small Text:</strong>
                        <p class="text-muted mb-1">{{ Str::limit($slider->small_text, 50) }}</p>
                    </div>

                    <div class="mb-2">
                        <strong>Big Text:</strong>
                        <p class="text-muted mb-1">{{ Str::limit($slider->big_text, 50) }}</p>
                    </div>

                    <div class="mb-2">
                        <strong>Action:</strong>
                        <p class="text-muted mb-1">{{ Str::limit($slider->action, 30) }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Target:</strong>
                        <span class="badge bg-{{ $slider->target === '_blank' ? 'warning' : 'info' }}">
                            {{ $slider->target === '_blank' ? 'New Tab' : 'Same Tab' }}
                        </span>
                    </div>

                    <div class="mb-2">
                        <strong>Button Text:</strong>
                        <p class="text-muted mb-1">{{ Str::limit($slider->button_text, 50) }}</p>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="btn-group w-100" role="group">
                        <button type="button" class="btn btn-outline-primary btn-sm"
                                onclick="editarSlider({{ $slider->id }})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm"
                                onclick="excluirSlider({{ $slider->id }})">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h5>No sliders found</h5>
                <p>Create your first slider to get started!</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalSlider">
                    <i class="fas fa-plus"></i> Create First Slider
                </button>
            </div>
        </div>
    @endforelse
</div>

<!-- Modal Novo/Editar Slider -->
<div class="modal fade" id="modalSlider" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formSlider" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="modalSliderLabel">New Slider</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Small Text <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="small_text" placeholder="Enter small text (e.g., WATERPROOF. KID PROOF. PET PROOF.)" required>
              <div class="invalid-feedback">This field is required</div>
            </div>
            <div class="col-md-12">
              <label class="form-label">Big Text <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="big_text" placeholder="Enter main title (e.g., Meet Permshield)" required>
              <div class="invalid-feedback">This field is required</div>
            </div>
            <div class="col-md-12">
              <label class="form-label">Action URL <span class="text-danger">*</span></label>
              <input type="url" class="form-control" name="action" placeholder="https://example.com/products" required>
              <div class="invalid-feedback">This field is required</div>
            </div>
            <div class="col-md-12">
              <label class="form-label">Target <span class="text-danger">*</span></label>
              <select class="form-select" name="target" required>
                <option value="">Select target</option>
                <option value="_self">Same tab</option>
                <option value="_blank">New tab</option>
              </select>
              <div class="invalid-feedback">This field is required</div>
            </div>
            <div class="col-md-12">
              <label class="form-label">Button Text <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="button_text" placeholder="Enter button text (e.g., Shop Now)" required>
              <div class="invalid-feedback">This field is required</div>
            </div>

            <!-- Campo de imagem para novo slider -->
            <div class="col-md-12" id="campoImagemNovo">
              <label class="form-label">Slider Image <span class="text-danger">*</span></label>
              <input type="file" class="form-control" name="image" id="inputImageSlider" accept="image/*" required>
              <div class="form-text">Accepted formats: JPG, PNG, GIF. Max size: 2MB</div>
              <div class="mt-2">
                <img id="previewImageSlider" src="#" alt="Preview" class="img-thumbnail d-none" style="max-height: 180px; max-width: 100%;">
              </div>
            </div>

            <!-- Campo para exibir imagem atual em modo de edição -->
            <div class="col-md-12" id="exibicaoImagemAtual" style="display: none;">
              <label class="form-label">Current Image</label>
              <div class="mt-2">
                <img id="imagemAtual" src="#" alt="Current image" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
              </div>
              <div class="mt-3">
                <button type="button" class="btn btn-outline-warning btn-sm" id="btnReplaceImage">
                  <i class="fas fa-image"></i> Replace Image
                </button>
              </div>
            </div>

            <!-- Campo para substituir imagem em modo de edição -->
            <div class="col-md-12" id="campoSubstituirImagem" style="display: none;">
              <label class="form-label">New Image <span class="text-danger">*</span></label>
              <input type="file" class="form-control" name="replace_image" id="inputReplaceImage" accept="image/*" required>
              <div class="form-text">Accepted formats: JPG, PNG, GIF. Max size: 2MB</div>
              <div class="mt-2">
                <img id="previewReplaceImage" src="#" alt="Preview" class="img-thumbnail d-none" style="max-height: 180px; max-width: 100%;">
              </div>
              <div class="mt-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btnCancelReplaceImage">
                  <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-outline-success btn-sm" id="btnConfirmReplaceImage">
                  <i class="fas fa-check"></i> Replace Image
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="modalConfirmDelete" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this slider?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="btnConfirmDelete">Delete</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('js')
<!-- SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Scripts para Sliders -->
<script>
// Variáveis globais
let currentSliderId = null;
let isEditMode = false;

// Função para editar slider
function editarSlider(sliderId) {
    console.log('Editing slider:', sliderId);
    currentSliderId = sliderId;
    isEditMode = true;

    $.get(`/administrativo/sliders/${sliderId}`)
        .done(function(data) {
            console.log('Slider data received:', data);

            // Preencher campos do formulário
            $('#formSlider [name="small_text"]').val(data.small_text);
            $('#formSlider [name="big_text"]').val(data.big_text);
            $('#formSlider [name="action"]').val(data.action);
            $('#formSlider [name="target"]').val(data.target);
            $('#formSlider [name="button_text"]').val(data.button_text);

            // Configurar visualização da imagem
            if (data.image) {
                $('#imagemAtual').attr('src', `/storage/${data.image}`);
                $('#previewImageSlider').attr('src', `/storage/${data.image}`).removeClass('d-none');
            } else {
                $('#imagemAtual').attr('src', '#');
                $('#previewImageSlider').addClass('d-none').attr('src', '#');
            }

            // Configurar interface para edição
            $('#modalSliderLabel').text('Edit Slider');
            $('#campoImagemNovo').hide();
            $('#exibicaoImagemAtual').show();
            $('#campoSubstituirImagem').hide();
            $('#inputImageSlider').prop('required', false);

            // Limpar campos de substituição
            $('#inputReplaceImage').val('');
            $('#previewReplaceImage').addClass('d-none').attr('src', '#');

            // Abrir modal
            $('#modalSlider').modal('show');
        })
        .fail(function(xhr, status, error) {
            console.error('Error loading slider data:', xhr.status, error);
            Swal.fire({
                title: 'Error!',
                text: 'Error loading slider data: ' + xhr.status,
                icon: 'error'
            });
        });
}

// Função para excluir slider
function excluirSlider(sliderId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/administrativo/sliders/${sliderId}/delete`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(resp) {
                    if (resp.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'Slider has been deleted.',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Error deleting slider: ' + (resp.error || 'Unknown error'),
                            icon: 'error'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Delete error:', xhr.status, error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Error deleting slider: ' + xhr.status + ' - ' + error,
                        icon: 'error'
                    });
                }
            });
        }
    });
}

// Função para substituir imagem
function replaceSliderImage(sliderId, imageFile) {
    const formData = new FormData();
    formData.append('replace_image', imageFile);

    return $.ajax({
        url: `/administrativo/sliders/${sliderId}/replace-image`,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
}

// Event handlers
$(document).ready(function() {
    console.log('DOM ready - initializing sliders');

    // Reset do formulário quando modal abre para novo slider
    $('#modalSlider').on('show.bs.modal', function() {
        if (!isEditMode) {
            console.log('Resetting form for new slider');
            $('#formSlider')[0].reset();
            $('#previewImageSlider').addClass('d-none').attr('src', '#');
            $('#modalSliderLabel').text('New Slider');
            $('.is-invalid').removeClass('is-invalid');

            // Mostrar campo de imagem para novo slider
            $('#campoImagemNovo').show();
            $('#exibicaoImagemAtual').hide();
            $('#campoSubstituirImagem').hide();
            $('#inputImageSlider').prop('required', true);
        }
    });

    // Limpar estado quando modal fecha
    $('#modalSlider').on('hidden.bs.modal', function() {
        console.log('Modal closed - clearing state');
        currentSliderId = null;
        isEditMode = false;
        $('#formSlider')[0].reset();
        $('#previewImageSlider').addClass('d-none').attr('src', '#');
        $('#previewReplaceImage').addClass('d-none').attr('src', '#');
        $('.is-invalid').removeClass('is-invalid');
    });

    // Preview da imagem para novo slider
    $('#inputImageSlider').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImageSlider').attr('src', e.target.result).removeClass('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            $('#previewImageSlider').addClass('d-none').attr('src', '#');
        }
    });

    // Preview da imagem de substituição
    $('#inputReplaceImage').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#previewReplaceImage').attr('src', e.target.result).removeClass('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            $('#previewReplaceImage').addClass('d-none').attr('src', '#');
        }
    });

    // Botão para mostrar campo de substituição de imagem
    $('#btnReplaceImage').on('click', function() {
        $('#exibicaoImagemAtual').hide();
        $('#campoSubstituirImagem').show();
        $('#inputReplaceImage').prop('required', true);
    });

    // Botão para cancelar substituição de imagem
    $('#btnCancelReplaceImage').on('click', function() {
        $('#campoSubstituirImagem').hide();
        $('#exibicaoImagemAtual').show();
        $('#inputReplaceImage').val('');
        $('#previewReplaceImage').addClass('d-none').attr('src', '#');
        $('#inputReplaceImage').prop('required', false);
    });

    // Botão para confirmar substituição de imagem
    $('#btnConfirmReplaceImage').on('click', function() {
        const file = $('#inputReplaceImage')[0].files[0];

        if (!file) {
            Swal.fire({
                title: 'Image Required',
                text: 'Please select a new image',
                icon: 'warning'
            });
            return;
        }

        // Loading
        const $btn = $(this);
        const originalText = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i> Replacing...').prop('disabled', true);

        // Substituir imagem
        replaceSliderImage(currentSliderId, file)
            .done(function(resp) {
                if (resp.success) {
                    // Atualizar interface
                    if (resp.slider && resp.slider.image) {
                        $('#imagemAtual').attr('src', `/storage/${resp.slider.image}`);

                        // Atualizar imagem no card de listagem
                        const cardImage = $(`.slider-card[data-id="${currentSliderId}"] .text-center.mb-3 img`);
                        if (cardImage.length) {
                            cardImage.attr('src', `/storage/${resp.slider.image}`);
                        }
                    }

                    // Voltar para exibição da imagem atual
                    $('#campoSubstituirImagem').hide();
                    $('#exibicaoImagemAtual').show();
                    $('#inputReplaceImage').val('');
                    $('#previewReplaceImage').addClass('d-none').attr('src', '#');
                    $('#inputReplaceImage').prop('required', false);

                    Swal.fire({
                        title: 'Success!',
                        text: 'Image replaced successfully!',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: resp.error || 'Failed to replace image',
                        icon: 'error'
                    });
                }
            })
            .fail(function(xhr, status, error) {
                console.error('Image replacement error:', xhr.status, error);
                let errorMessage = 'Error replacing image';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                }
                Swal.fire({
                    title: 'Error!',
                    text: errorMessage,
                    icon: 'error'
                });
            })
            .always(function() {
                $btn.html(originalText).prop('disabled', false);
            });
    });

    // Submissão do formulário
    $('#formSlider').on('submit', function(e) {
        e.preventDefault();
        console.log('Form submitted');

        const formData = new FormData(this);
        const $form = $(this);
        const $submitBtn = $form.find('button[type="submit"]');

        // Validação
        let isValid = true;
        $form.find('[required]').each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            Swal.fire({
                title: 'Required fields',
                text: 'Please fill in all required fields',
                icon: 'warning'
            });
            return;
        }

        // Loading
        const originalText = $submitBtn.html();
        $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Saving...').prop('disabled', true);

        // Determinar URL e método
        const url = isEditMode ? `/administrativo/sliders/${currentSliderId}/update` : '/administrativo/sliders';
        const method = 'POST';

        // Submissão do formulário
        $.ajax({
            url: url,
            method: method,
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(resp) {
                if (resp.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Slider saved successfully!',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        $('#modalSlider').modal('hide');
                        setTimeout(() => window.location.reload(), 500);
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Error saving slider: ' + (resp.error || 'Unknown error'),
                        icon: 'error'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Form submission error:', xhr.status, error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Error saving slider: ' + xhr.status + ' - ' + error,
                    icon: 'error'
                });
            },
            complete: function() {
                $submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Reordenação com SortableJS
    const grid = document.getElementById('slidersGrid');
    if (grid) {
        new Sortable(grid, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function() {
                const order = [];
                $('.slider-card').each(function() {
                    order.push($(this).data('id'));
                });

                $.ajax({
                    url: "{{ route('admin.sliders.reorder') }}",
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Content-Type': 'application/json'
                    },
                    data: JSON.stringify({order: order}),
                    success: function(resp) {
                        if (resp.success) {
                            console.log('Order updated successfully');
                        }
                    }
                });
            }
        });
    }

    console.log('Sliders initialized successfully');
});
</script>
@endpush
