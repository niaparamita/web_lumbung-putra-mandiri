<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CurrencyController extends Controller
{
    public function index()
    {
        return view('admin.currencies.index', [
            'currencies' => Currency::orderBy('sort_order')->orderBy('code')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.currencies.form', ['currency' => new Currency(['unit' => 1, 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        Currency::create($this->validated($request));
        return redirect()->route('admin.currencies.index')->with('success', 'Mata uang ditambahkan.');
    }

    public function edit(Currency $currency)
    {
        return view('admin.currencies.form', compact('currency'));
    }

    public function update(Request $request, Currency $currency)
    {
        $currency->update($this->validated($request, $currency));
        return redirect()->route('admin.currencies.index')->with('success', 'Mata uang diperbarui.');
    }

    public function destroy(Currency $currency)
    {
        $currency->delete();
        return redirect()->route('admin.currencies.index')->with('success', 'Mata uang dihapus.');
    }

    /** Update kurs semua mata uang sekaligus (pekerjaan harian admin). */
    public function updateRates(Request $request)
    {
        $data = $request->validate([
            'rates' => ['required', 'array'],
            'rates.*.buy_rate' => ['required', 'numeric', 'min:0'],
            'rates.*.sell_rate' => ['nullable', 'numeric', 'min:0', 'gte:rates.*.buy_rate'],
            'rates.*.is_active' => ['sometimes', 'boolean'],
        ], [], [
            'rates.*.buy_rate' => 'kurs beli',
            'rates.*.sell_rate' => 'kurs jual',
        ]);

        foreach ($data['rates'] as $id => $rate) {
            $currency = Currency::find($id);
            if ($currency) {
                // Kurs jual kosong = sama dengan kurs beli (satu kolom "Kurs" di website)
                $rate['sell_rate'] = $rate['sell_rate'] ?? $rate['buy_rate'];
                $currency->fill($rate);
                $currency->touch(); // simpan + perbarui waktu update walau angka sama
            }
        }

        return redirect()->route('admin.currencies.index')->with('success', 'Kurs berhasil diperbarui.');
    }

    private function validated(Request $request, ?Currency $currency = null): array
    {
        $request->merge(['code' => strtoupper((string) $request->input('code'))]);

        $data = $request->validate([
            'code' => ['required', 'alpha', 'size:3', Rule::unique('currencies')->ignore($currency)],
            'name' => ['required', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'flag' => ['nullable', 'string', 'max:16'],
            'unit' => ['required', 'integer', 'min:1'],
            'buy_rate' => ['required', 'numeric', 'min:0'],
            'sell_rate' => ['nullable', 'numeric', 'min:0', 'gte:buy_rate'],
            'description' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [], [
            'code' => 'kode', 'name' => 'nama', 'country' => 'negara', 'flag' => 'bendera',
            'buy_rate' => 'kurs beli', 'sell_rate' => 'kurs jual', 'sort_order' => 'urutan',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['sell_rate'] = $data['sell_rate'] ?? $data['buy_rate'];

        return $data;
    }
}
