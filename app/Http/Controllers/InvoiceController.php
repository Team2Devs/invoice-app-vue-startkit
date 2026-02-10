<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Customer;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use App\Http\Resources\InvoiceResource;
use App\Http\Requests\FormInvoiceRequest;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('invoices/index', [
            'collection' => InvoiceResource::collection(
                Invoice::orderBy('id', 'DESC')->get(),
            )
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $counters = 'INV0000-';
        $last_invoice = Invoice::orderBy('id', 'DESC')->first();
        if ($last_invoice) {
            $last_invoice = $last_invoice->id + 1;
        } else {
            $last_invoice = 1;
        }
        $invoice = new Invoice([
            'number' => $counters . $last_invoice,
            'date' => date('Y-m-d'),
            'note' => 'Defaut Terms and Conditions',
            'reference' => '-',
            'discount' => 0,
        ]);
        $customers = Customer::orderBy('id', 'DESC')->get();
        $products = Product::orderBy('id', 'DESC')->get();
        return Inertia::render('invoices/form', [
            'invoice' => new InvoiceResource($invoice),
            'customers' => $customers,
            'products' => $products,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FormInvoiceRequest $request)
    {
        $invoice = Invoice::create($request->validated());

        $invoice_items = $request->invoice_items;
        foreach (json_decode($invoice_items) as $item) {
            $itemdata['invoice_id'] = $invoice->id;
            $itemdata['product_id'] = $item->product_id;
            $itemdata['quantity'] = $item->quantity;
            $itemdata['price'] = $item->price;
            InvoiceItem::create($itemdata);
        }
        return to_route('invoices.index')->with('message', 'Invoice Added !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $customers = Customer::orderBy('id', 'DESC')->get();
        $products = Product::orderBy('id', 'DESC')->get();
        return Inertia::render('invoices/form', [
            'invoice' => new InvoiceResource($invoice),
            'customers' => $customers,
            'products' => $products,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FormInvoiceRequest $request, Invoice $invoice)
    {

        $invoice->update($request->validated());

        InvoiceItem::where('invoice_id', $invoice->id)->delete();
        $invoice_items = $request->invoice_items;
        foreach (json_decode($invoice_items) as $item) {
            $itemdata['invoice_id'] = $invoice->id;
            $itemdata['product_id'] = $item->product_id;
            $itemdata['quantity'] = $item->quantity;
            $itemdata['price'] = $item->price;
            InvoiceItem::create($itemdata);
        }

        return to_route('invoices.index')->with('message', 'Invoice Updated !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->invoice_items()->delete();
        $invoice->delete();
        return to_route('invoices.index')->with('message', 'Invoice Deleted !');
    }
}
