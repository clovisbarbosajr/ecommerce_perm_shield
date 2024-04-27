<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductAttr;
use Illuminate\Http\Request;
use App\Models\ProductAttrOption;
use App\Services\PermissionService;
use App\Http\Controllers\Controller;

class AttributesController extends Controller
{
    public function index(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_view');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'attrs' => ProductAttr::all()
        ];

        return view('admin.attributes.index', $data);
    }

    public function createAttr(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        return view('admin.attributes.newAttribute');
    }
    public function createAttrAction(Request $request)
    {

        $hasPermission = PermissionService::checkHasPermission('attributes_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = $request->only(['title']);
        ProductAttr::create($data);

        return redirect()->route('admin.attributes.index')->withSuccess('Attribute created!');

    }

    public function editAttr(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'attr' => ProductAttr::find($request->id_attr)
        ];

        return view('admin.attributes.editAttribute', $data);
    }

    public function editAttrAction(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $attr = ProductAttr::find($request->id_attr);

        $attr->title = $request->title;
        $attr->save();

        return redirect()->route('admin.attributes.index')->withSuccess('Attribute created!');

    }



    public function deleteAttr(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_delete');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $attr = ProductAttr::find($request->id_attr);

        $attr->delete();

        return redirect()->back()->withSuccess('Attribute removed!');

    }

    // Options

    public function createAttrOption()
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = [
            'attrs' => ProductAttr::all()
        ];
        return view('admin.attributes.newAttributeOption', $data);
    }

    public function createAttrOptionAction(Request $request)
    {

        $hasPermission = PermissionService::checkHasPermission('attributes_create');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $data = $request->only('attr_id', 'title');

        ProductAttrOption::create($data);

        return redirect()->route('admin.attributes.index')->withSuccess('Option created!');

    }

    public function editAttrOption(Request $request)
    {

        $hasPermission = PermissionService::checkHasPermission('attributes_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');


        $data = [
            'attrs' => ProductAttr::all(),
            'option' => ProductAttrOption::find($request->id_attr)
        ];

        return view('admin.attributes.editAttributeOption', $data);
    }
    public function editAttrOptionAction(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_edit');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $option = ProductAttrOption::find($request->id_attr);

        $option->attr_id = $request->attr_id;
        $option->title = $request->title;
        $option->save();

        return redirect()->route('admin.attributes.index')->withSuccess('Option edited!');
    }

    public function deleteAttrOption(Request $request)
    {
        $hasPermission = PermissionService::checkHasPermission('attributes_delete');

        if (!$hasPermission) return redirect()->back()->withErrors('You are not allowed to do that.');

        $attr = ProductAttrOption::find($request->id_attr);

        $attr->delete();

        return redirect()->back()->withSuccess('Option removed!');
    }
}
