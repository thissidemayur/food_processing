<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(): View
    {
        $suppliers = Supplier::latest()->paginate(20);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request)
    {
    }
    public function show(Supplier $supplier): View
    {
        return view('admin.suppliers.show', compact('supplier'));
    }
    public function edit(Supplier $supplier): View
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }
    public function update(Request $request, Supplier $supplier)
    {
    }
    public function destroy(Supplier $supplier)
    {
    }
}