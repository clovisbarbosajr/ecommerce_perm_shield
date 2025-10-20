<?php

use App\Services\ZipCodeBaseService;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CronsController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\TestsController;
use App\Http\Controllers\ActionsController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Admin\IndexController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\AdminsController;
use App\Http\Controllers\Admin\AttributesController;
use App\Http\Controllers\Shop\PaymentController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\CustomerController;
use App\Http\Controllers\Shop\ShippingController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\WarrantyController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Shop\CategoriesController;
use App\Http\Controllers\Shop\NotificationsController;
use App\Http\Controllers\Admin\CategoriesController as AdminCategoriesController;


Route::any('request-recovery-password', [CustomerController::class, 'requestRecoveryView'])->name('request.password.reset');
Route::any('recovery-password', [CustomerController::class, 'recoveryView'])->name('password.reset');
Route::any('recovery-password-action', [CustomerController::class, 'recoveryAction'])->name('password.reset.action');

Route::prefix('crons/')->name('crons.')->controller(CronsController::class)->group(function () {
    Route::prefix('queues/')->name('queues.')->group(function () {
        Route::any('emails', 'sendEmailsJob')->name('emails');
    });
});

// Rota de teste para certificado (sem autenticação para facilitar testes)
Route::get('/test-certificate', function () {
    // Criar dados de exemplo para teste
    $warranty = new \App\Models\WarrantyCoverage();
    $warranty->store_name = 'KING FLOOR SUPPLIES';
    $warranty->date = '2024-01-15';
    $warranty->first_name = 'João';
    $warranty->last_name = 'Silva';
    $warranty->address_line_1 = 'Rua das Flores, 123';
    $warranty->city = 'São Paulo';
    $warranty->state = 'SP';
    $warranty->zipcode = '01234-567';
    
    return view('admin.warranty.certificate', compact('warranty'));
})->name('test.certificate');

// Rota de teste para gerar PDF diretamente
Route::get('/test-certificate-pdf', function () {
    // Criar dados de exemplo para teste
    $warranty = new \App\Models\WarrantyCoverage();
    $warranty->store_name = 'KING FLOOR SUPPLIES';
    $warranty->date = '2024-01-15';
    $warranty->first_name = 'João';
    $warranty->last_name = 'Silva';
    $warranty->address_line_1 = 'Rua das Flores, 123';
    $warranty->city = 'São Paulo';
    $warranty->state = 'SP';
    $warranty->zipcode = '01234-567';
    
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.warranty.certificate', compact('warranty'))
        ->setPaper('a4', 'landscape')
        ->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isPhpEnabled' => true,
            'defaultFont' => 'Arial',
            'dpi' => 300, // Alta resolução
            'enable_font_subsetting' => true,
            'debugKeepTemp' => false,
            'debugCss' => false,
            'debugLayout' => false,
            'debugLayoutLines' => false,
            'debugLayoutBlocks' => false,
            'debugLayoutInline' => false,
            'debugLayoutPaddingBox' => false,
        ]);
    
    return $pdf->stream('certificado-teste.pdf');
})->name('test.certificate.pdf');

Route::prefix('/administrativo')->name('admin.')->group(function () {
    Route::controller(LoginController::class)->name('login.')->group(function(){
        Route::get('/login', 'login')->name('view');
        Route::post('/login', 'loginAction')->name('action');
    });
    // Rotas autenticadas
    //
    Route::middleware(['auth:admin'])->group(function () {
        Route::controller(IndexController::class)->group(function () {
            Route::get('/', 'index')->name('dashboard');
        });

        Route::prefix('attributes/')->controller(AttributesController::class)->name('attributes.')->group(function () {

            Route::get('/', 'index')->name('index');
            Route::get('/{id_attr}/edit', 'editAttr')->name('edit');
            Route::post('/{id_attr}/edit', 'editAttrAction')->name('edit.action');
            Route::get('/{id_attr}/delete', 'deleteAttr')->name('delete');
            Route::get('/create', 'createAttr')->name('create');
            Route::post('/create', 'createAttrAction')->name('create.action');


            Route::prefix('options')->name('options.')->group(function(){

                Route::get('/{id_attr}/delete', 'deleteAttrOption')->name('delete');

                Route::get('/create', 'createAttrOption')->name('create');
                Route::post('/create', 'createAttrOptionAction')->name('create.action');

                Route::get('/{id_attr}/edit', 'editAttrOption')->name('edit');
                Route::post('/{id_attr}/edit', 'editAttrOptionAction')->name('edit.action');
            });


        });

        Route::prefix('admins/')->controller(AdminsController::class)->name('admins.')->group(function () {
            Route::get('/', 'index')->name('list');
            Route::get('/create', 'create')->name('create');
            Route::post('/create', 'createAction')->name('create.action');
            Route::get('/edit/{admin_id}', 'edit')->name('edit');
            Route::post('/edit/{admin_id}', 'editAction')->name('edit.action');
            Route::get('/delete/{admin_id}', 'delete')->name('delete');
        });

        Route::prefix('warranty/')->controller(WarrantyController::class)->name('warranty.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('{warranty_id}', 'view')->name('view');
            Route::get('edit/{warranty_id}', 'edit')->name('edit');
            Route::post('update/{warranty_id}', 'update')->name('update');
            Route::get('delete/{warranty_id}', 'delete')->name('trash');
            Route::get('issue-certificate/{request_id}', 'issueCertificate')->name('issue-certificate');
            Route::get('change-status/{request_id}/{new_status}', 'changeStatus')->name('change-status');
        });

        Route::prefix('produtos/')->controller(ProductsController::class)->name('products.')->group(function(){
            Route::get('', 'index')->name('index');
            Route::get('/novo', 'newProduct')->name('new');
            Route::get('/editar/{id_product}', 'editProduct')->name('edit');

            Route::post('/novo', 'newProductAction')->name('new.action');
            Route::post('/editar/{id_product}', 'editProductAction')->name('edit.action');

            Route::post('/slug', 'makeSlug');
            Route::post('/upload-images/{product_slug}/{id_product}', 'uploadImages');
            Route::get('/delete-image/{id_image}', 'deleteImage')->name('delete.image');

            Route::prefix('specs/')->group(function () {
                Route::post('/{spec_id}/atualizar/value', 'updateValueSpec');
                Route::post('/{spec_id}/atualizar/key', 'updateKeySpec');
                Route::any('/{spec_id}/delete', 'deleteSpec');
            });

            Route::prefix('resources/')->group(function() {
                Route::post('{resource_id}/update', 'updateResource');
                Route::post('{resource_id}/remove', 'removeResource');
                Route::post('new', 'addResource')->name('resources.add');
            });

            Route::prefix('variacao/')->group(function(){
                Route::post('nova', 'newVariation');
                Route::get('remover/{id_variation}', 'removeVariation');
                Route::post('editar/{id_variation}', 'editVariation');
            });

            Route::prefix('opcao')->group(function () {
                Route::post('/nova', 'newVariationOption');
                Route::post('editar/{id_option}', 'editOption');
                Route::post('remover/', 'removeOption');
            });

            // Rotas para soft delete, arquivar e desarquivar
            Route::get('/excluir/{id}', 'softDeleteProduct')->name('softdelete');
            Route::post('/arquivar/{id}', 'archiveProduct')->name('archive');
            Route::post('/desarquivar/{id}', 'unarchiveProduct')->name('unarchive');
        });

        Route::prefix('categorias/')->controller(AdminCategoriesController::class)->name('categories.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::get('/novo', 'newCategory')->name('new');
            Route::get('/editar/{id_category}', 'editCategory')->name('edit');
            Route::get('/deletar/{id_category}', 'deleteCategory')->name('delete');

            Route::post('/novo', 'newCategoryAction')->name('new.action');
            Route::post('/editar/{id_category}', 'editCategoryAction')->name('edit.action');

            Route::post('/make-slug', 'makeSlug');
        });

        Route::prefix('vendas/')->controller(SalesController::class)->name('sales.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::get('/ver/{id_sale}', 'viewSale')->name('view');
            Route::get('/delete/{sale_id}', 'deleteOrder')->name('delete');

            Route::post('/atualizar/pagamento/{id_sale}', 'updatePayment')->name('update.payment');
            Route::post('/atualizar/pedido/{id_sale}', 'updateSale')->name('update.sale');
            Route::post('/atualizar/pagamento/{id_sale}', 'updatePayment')->name('update.payment');
            Route::post('/atualizar/envio/{id_sale}', 'updatePayment')->name('update.shipping');

            Route::prefix('atualizar/')->group(function () {
                Route::post('pagamento', 'updatePaymentStatus');
                Route::post('rastreio', 'updateShippingCode');
                Route::post('venda', 'updateSaleStatus');
            });

        });

        Route::prefix('clientes/')->controller(CustomersController::class)->name('customers.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/ver/{id_customer}', 'viewCustomer')->name('view');
            Route::post('/alterar-senha/{id_customer}', 'updatePassword')->name('update-password');
        });

        Route::prefix('sliders/')->controller(\App\Http\Controllers\Admin\SlidersController::class)->name('sliders.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::post('/reorder', 'reorder')->name('reorder');
            Route::get('/{slider}', 'show')->name('show');
            Route::post('/{slider}/update', 'update')->name('update');
            Route::post('/{slider}/replace-image', 'replaceImage')->name('replace-image');
            Route::post('/{slider}/delete', 'destroy')->name('destroy');
        });

        Route::get('/logout', [LoginController::class, 'logOut'])->name('logout');
    });
});

Route::get('/{product_slug?}', [\App\Http\Controllers\Shop\HomeController::class, 'index'])->name('home');
Route::prefix('/actions/')->controller(ActionsController::class)->name('actions.')->group(function () {
    // Throttle: máximo 3 requisições por minuto por IP
    Route::post('send-contact-form', 'sendContactForm')->middleware('throttle:3,1')->name('sendContactForm');
    Route::post('send-warranty-form', 'sendWarrantyForm')->name('sendWarrantyForm');
});

Route::prefix('/pages/')->controller(PagesController::class)->name('pages.')->group(function () {
    Route::any('{page_slug?}', 'index')->name('all');
});

Route::prefix('/categoria/')->controller(CategoriesController::class)->name('category.')->group(function () {
    Route::post('/get', 'getCategories');
    Route::get('/{slug}', 'index')->name('list');
});

Route::prefix('/produto/')->name('product.')->controller(ProductController::class)->group(function () {
    Route::get('/', 'allProducts')->name('all');
    Route::get('{slug}', 'index')->name('single');

    Route::get('/dados-produto/{id_product}','getProductData');
});
Route::prefix('/carrinho/')->name('cart.')->controller(CartController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/remove/{row_id}', 'removeToCart')->name('remove');

    Route::post('/add', 'addToCart'); // Acess via ajax
    Route::post('/updateQuantity', 'updateQuantity');
    Route::post('/getInfo', 'getInfo');

    Route::get('/clear', 'destroyCart');
    Route::get('/subtotal', 'getSubtotal');
    Route::get('/subtotalUn', 'getSubtotalUnformated');

    Route::get('/finalizar-pedido', 'finishOrder')->name('finish-order');

    Route::post('/entrar', 'login');
    Route::post('/registrar', 'register');
    Route::any('/getAll', 'getCart');

    Route::get('get-zipcode-data/{zipcode}', 'getDataByZipcode');

    Route::middleware(['auth:customer'])->group(function () {
        Route::get('/confirmar-envio', 'confirmShipping')->name('confirm-shipping');
        Route::post('/postNewAddress', 'postNewAddress');
        Route::post('/fetchAddress', 'getAddressData');
        Route::post('/fechar', 'closeCart');
    });
});

Route::prefix('/area-cliente')->controller(CustomerController::class)->name('customer.')->group(function () {
    Route::get('/acessar', 'vLogin')->name('login');
    Route::post('/acessar', 'login')->name('login.action');
    Route::post('/register', 'register')->name('register');
    Route::post('recuperar', 'recovery')->name('recovery');
    Route::middleware(['auth:customer'])->group(function () {
        Route::get('/sair', 'logOut')->name('logout');
        Route::get('/{page?}', 'index')->name('home');
        Route::get('/pedido/{id}', 'myOrder')->name('order');
        Route::post('produto/avaliar/{id_product}/{id_rating?}', 'createOrUpdateProductRate')->name('product_rating');
        Route::post('/atualizar/', 'customerUpdate')->name('update');
        Route::post('/atualizarSenha/', 'passwordUpdate')->name('update.password');
        Route::prefix('/endereco')->group(function (){
            Route::get('/{id}', 'address')->name('address');
            Route::post('/{id}', 'addressUpdate')->name('address.update');
        });
    });
});

Route::prefix('/pedido/pagamento')->name('payment.')->controller(PaymentController::class)->middleware(['auth:customer'])->group(function () {
    Route::get('/{id_sale}', 'selectPaymentType')->name('methods');
    Route::get('/{id_sale}/pix', 'pix')->name('pix');
    Route::get('/{id_sale}/boleto', 'getBillet')->name('billet');
    Route::post('/cartao', 'payWithCreditCard');

    Route::post('/{id_sale}/comprovante', 'sendReceipt')->name('send.receipt');
});

Route::get('/obrigado', [PaymentController::class, 'greats'])->name('payment.greats');

Route::prefix('/shipping/')->controller(ShippingController::class)->group(function(){
    Route::post('/calculate', 'calculate');

    Route::post('/get-address', 'getAddressByCep');
});

Route::prefix('/customer')->controller(CustomerController::class)->group(function (){
    Route::post('verificar-email', 'verifyEmail');
});

Route::prefix('/notifications')->name('notifications.')->controller(NotificationsController::class)->group(function () {
    Route::post('/juno/billet', 'junoBillet')->name('juno.billet');
});

Route::prefix('/address/')->controller(HomeController::class)->group(function() {
    Route::get('/view', 'address');
});

Route::fallback(function () {
    return view('shop.404');
});

Route::any('/email-test', [TestsController::class, 'emailTest']);

// Warranty Notes (AJAX)
Route::prefix('admin/warranty/{warranty_id}/notes')->controller(\App\Http\Controllers\Admin\WarrantyNoteController::class)->group(function() {
    Route::get('/', 'list');
    Route::post('/', 'store');
    Route::delete('/{note_id}', 'destroy'); // Adicionada rota para deletar nota
});


