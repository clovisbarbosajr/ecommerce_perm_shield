<!--begin::Aside-->
<div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
    <!--begin::Brand-->
    <div class="aside-logo flex-column-auto" id="kt_aside_logo">
        <!--begin::Logo-->
        <a href="{{ route('admin.dashboard') }}">
            <img alt="Logo" src="{{ asset('template/images/logos/logo-reduzida.png') }}" class="h-30px logo" />
        </a>
        <!--end::Logo-->
        <!--begin::Aside toggler-->
        <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="aside-minimize">
            <!--begin::Svg Icon | path: icons/duotune/arrows/arr074.svg-->
            <span class="svg-icon svg-icon-1 rotate-180">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M11.2657 11.4343L15.45 7.25C15.8642 6.83579 15.8642 6.16421 15.45 5.75C15.0358 5.33579 14.3642 5.33579 13.95 5.75L8.40712 11.2929C8.01659 11.6834 8.01659 12.3166 8.40712 12.7071L13.95 18.25C14.3642 18.6642 15.0358 18.6642 15.45 18.25C15.8642 17.8358 15.8642 17.1642 15.45 16.75L11.2657 12.5657C10.9533 12.2533 10.9533 11.7467 11.2657 11.4343Z" fill="currentColor" />
                </svg>
            </span>
            <!--end::Svg Icon-->
        </div>
        <!--end::Aside toggler-->
    </div>
    <!--end::Brand-->
    <!--begin::Aside menu-->
    <div class="aside-menu flex-column-fluid">
        <!--begin::Aside Menu-->
        <div class="hover-scroll-overlay-y my-2 py-5 py-lg-8" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
            <!--begin::Menu-->
            <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true">
                <div class="menu-item here">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link {{ (Route::is('admin.dashboard'))?'active':'' }}">
                        <span class="menu-icon">
                            <i class="bi bi-grid fs-3"></i>
                        </span>
                        <span class="menu-title">Dashboard</span>
                    </a>

                </div>

                @if (App\Services\PermissionService::checkHasPermission('samples_view') || App\Services\PermissionService::checkHasPermission('samples_create'))

                    <div class="menu-item">
                        <div class="menu-content pt-8 pb-2">
                            <span class="menu-section text-muted text-uppercase fs-8 ls-1">Products</span>
                        </div>
                    </div>
                    @if (App\Services\PermissionService::checkHasPermission('samples_create'))
                        <div class="menu-item">
                            <a class="menu-link {{ (Route::is('admin.products.edit') || Route::is('admin.products.new'))?'active':'' }}" href="{{ route('admin.products.new') }}">
                                <span class="menu-icon">
                                    <i class="bi bi-folder-plus fs-3"></i>
                                </span>
                                <span class="menu-title">Add Product</span>
                            </a>
                        </div>
                    @endif

                    @if (App\Services\PermissionService::checkHasPermission('samples_view'))
                        <div class="menu-item">
                            <a class="menu-link {{ (Route::is('admin.products.index'))?'active':'' }}" href="{{ route('admin.products.index') }}">
                                <span class="menu-icon">
                                    <i class="bi bi-layers fs-3"></i>
                                </span>
                                <span class="menu-title">List Products</span>
                            </a>
                        </div>
                    @endif

                @endif

                @if (App\Services\PermissionService::checkHasPermission('attributes_view') || App\Services\PermissionService::checkHasPermission('attributes_create'))

                    <div class="menu-item">
                        <div class="menu-content pt-8 pb-2">
                            <span class="menu-section text-muted text-uppercase fs-8 ls-1">Products Attributes</span>
                        </div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ (Route::is('admin.attributes.*'))?'active':'' }}" href="{{ route('admin.attributes.index') }}">
                            <span class="menu-icon">
                                <i class="bi bi-layers fs-3"></i>
                            </span>
                            <span class="menu-title">List Attributes</span>
                        </a>
                    </div>

                @endif

                <div class="menu-item">
                    <div class="menu-content pt-8 pb-2">
                        <span class="menu-section text-muted text-uppercase fs-8 ls-1">Customers</span>
                    </div>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ (Route::is('admin.customers.*'))?'active':'' }}" href="{{ route('admin.customers.index') }}">
                        <span class="menu-icon">
                            <i class="bi bi-layers fs-3"></i>
                        </span>
                        <span class="menu-title">My Customers</span>
                    </a>
                </div>

                @if (App\Services\PermissionService::checkHasPermission('categories_view') || App\Services\PermissionService::checkHasPermission('categories_create'))
                    <div class="menu-item">
                        <div class="menu-content pt-8 pb-2">
                            <span class="menu-section text-muted text-uppercase fs-8 ls-1">Categories</span>
                        </div>
                    </div>
                    @if (App\Services\PermissionService::checkHasPermission('categories_create'))
                        <div class="menu-item">
                            <a class="menu-link {{ (Route::is('admin.categories.new') ||Route::is('admin.categories.edit'))?'active':'' }}" href="{{ route('admin.categories.new') }}">
                                <span class="menu-icon">
                                    <i class="bi bi-tags fs-3"></i>
                                </span>
                                <span class="menu-title">Add Category</span>
                            </a>
                        </div>
                    @endif
                    @if (App\Services\PermissionService::checkHasPermission('categories_view'))
                        <div class="menu-item">
                            <a class="menu-link {{ (Route::is('admin.categories.index'))?'active':'' }}" href="{{ route('admin.categories.index') }}">
                                <span class="menu-icon">
                                    <i class="bi bi-layers fs-3"></i>
                                </span>
                                <span class="menu-title">List Categories</span>
                            </a>
                        </div>
                    @endif
                @endif

                <div class="menu-item">
                    <div class="menu-content pt-8 pb-2">
                        <span class="menu-section text-muted text-uppercase fs-8 ls-1">Website</span>
                    </div>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ (Route::is('admin.sliders.*'))?'active':'' }}" href="{{ route('admin.sliders.index') }}">
                        <span class="menu-icon">
                            <i class="bi bi-images fs-3"></i>
                        </span>
                        <span class="menu-title">Homepage Sliders</span>
                    </a>
                </div>

                @if (App\Services\PermissionService::checkHasPermission('samples_requests_view') || App\Services\PermissionService::checkHasPermission('samples_requests_edit'))
                    <div class="menu-item">
                        <div class="menu-content pt-8 pb-2">
                            <span class="menu-section text-muted text-uppercase fs-8 ls-1">Requests</span>
                        </div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ (Route::is('admin.sales.*'))?'active':'' }}" href="{{ route('admin.sales.index') }}">
                            <span class="menu-icon">
                                <i class="bi bi-card-checklist fs-3"></i>
                            </span>
                            <span class="menu-title">Sample Requests</span>
                        </a>
                    </div>
                @endif

                {{-- <div class="menu-item">
                    <div class="menu-content pt-8 pb-2">
                        <span class="menu-section text-muted text-uppercase fs-8 ls-1">Clients</span>
                    </div>
                </div>

                <div class="menu-item">
                    <a class="menu-link {{ (Route::is('admin.customers.*'))?'active':'' }}" href="{{ route('admin.customers.index') }}">
                        <span class="menu-icon">
                            <i class="bi bi-people fs-3"></i>
                        </span>
                        <span class="menu-title">My Clients</span>
                    </a>
                </div> --}}

                @if (App\Services\PermissionService::checkHasPermission('warranty_view'))

                    <div class="menu-item">
                        <div class="menu-content pt-8 pb-2">
                            <span class="menu-section text-muted text-uppercase fs-8 ls-1">Warranty</span>
                        </div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ (Route::is('admin.warranty.*'))?'active':'' }}" href="{{ route('admin.warranty.index') }}">
                            <span class="menu-icon">
                                <i class="bi bi-people fs-3"></i>
                            </span>
                            <span class="menu-title">Warranty Requests</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <div class="menu-content">
                            <div class="separator mx-1 my-4"></div>
                        </div>
                    </div>
                </div>
            @endif

            @if (App\Services\PermissionService::checkHasPermission('admin_view') || App\Services\PermissionService::checkHasPermission('admin_create') || App\Services\PermissionService::checkHasPermission('admin_edit') || App\Services\PermissionService::checkHasPermission('admin_delete'))

                <div class="menu-item">
                    <div class="menu-content pt-8 pb-2">
                        <span class="menu-section text-muted text-uppercase fs-8 ls-1">Admins</span>
                    </div>
                </div>
                @if (App\Services\PermissionService::checkHasPermission('admin_view') || App\Services\PermissionService::checkHasPermission('admin_delete') || App\Services\PermissionService::checkHasPermission('admin_edit'))

                    <div class="menu-item">
                        <a class="menu-link {{ (Route::is('admin.admins.list'))?'active':'' }}" href="{{ route('admin.admins.list') }}">
                            <span class="menu-icon">
                                <i class="bi bi-people fs-3"></i>
                            </span>
                            <span class="menu-title">List Admins</span>
                        </a>
                    </div>
                @endif

                @if (App\Services\PermissionService::checkHasPermission('admin_create'))
                    <div class="menu-item">
                        <a class="menu-link {{ (Route::is('admin.admins.create'))?'active':'' }}" href="{{ route('admin.admins.create') }}">
                            <span class="menu-icon">
                                <i class="bi bi-people fs-3"></i>
                            </span>
                            <span class="menu-title">Create Admin</span>
                        </a>
                    </div>
                @endif
            @endif;

            <!--end::Menu-->
        </div>
    </div>
    <!--end::Aside menu-->
    <!--begin::Footer-->
    <div class="aside-footer flex-column-auto pt-5 pb-7 px-5" id="kt_aside_footer">
        <a href="https://bckcode.com.br" class="btn btn-custom btn-primary w-100" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click" title="">
            <span class="btn-label">Dev By  BCKCode</span>
            <!--begin::Svg Icon | path: icons/duotune/general/gen005.svg-->
            <span class="svg-icon btn-icon svg-icon-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM12.5 18C12.5 17.4 12.6 17.5 12 17.5H8.5C7.9 17.5 8 17.4 8 18C8 18.6 7.9 18.5 8.5 18.5L12 18C12.6 18 12.5 18.6 12.5 18ZM16.5 13C16.5 12.4 16.6 12.5 16 12.5H8.5C7.9 12.5 8 12.4 8 13C8 13.6 7.9 13.5 8.5 13.5H15.5C16.1 13.5 16.5 13.6 16.5 13ZM12.5 8C12.5 7.4 12.6 7.5 12 7.5H8C7.4 7.5 7.5 7.4 7.5 8C7.5 8.6 7.4 8.5 8 8.5H12C12.6 8.5 12.5 8.6 12.5 8Z" fill="currentColor" />
                    <rect x="7" y="17" width="6" height="2" rx="1" fill="currentColor" />
                    <rect x="7" y="12" width="10" height="2" rx="1" fill="currentColor" />
                    <rect x="7" y="7" width="6" height="2" rx="1" fill="currentColor" />
                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor" />
                </svg>
            </span>
            <!--end::Svg Icon-->
        </a>
    </div>
    <!--end::Footer-->
</div>
<!--end::Aside-->
