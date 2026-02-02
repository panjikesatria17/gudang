<?php

namespace App\Http\Controllers\Printer;

use App\Http\Controllers\Controller;
use App\Models\Printer;
use Illuminate\Http\Request;

class PrinterController extends Controller
{
    public function index()
    {
        $printers = Printer::where('tenant_id', auth()->user()->tenant_id)->paginate(20);
        return view('printers.index', compact('printers'));
    }

    public function create()
    {
        return view('printers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'driver' => 'required|string',
            'host' => 'nullable|string',
            'port' => 'nullable|integer',
            'paper_width' => 'in:58,80',
            'is_default' => 'boolean',
        ]);

        $data['tenant_id'] = auth()->user()->tenant_id;
        $printer = Printer::create($data);

        if (!empty($data['is_default'])) {
            // unset other defaults
            Printer::where('tenant_id', $printer->tenant_id)->where('id','!=',$printer->id)->update(['is_default' => false]);
        }

        return redirect()->route('printers.show', $printer);
    }

    public function show(Printer $printer)
    {
        $this->authorize('view', $printer);
        return view('printers.show', compact('printer'));
    }
}
