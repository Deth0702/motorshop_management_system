<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MotorcycleController extends Controller
{
        // ទំព័រ Front-end (សម្រាប់អតិថិជនទូទៅមើល ដោយមិនបាច់ Login)
    public function welcome()
    {
        // យកត្រឹមតែ 4 គ្រឿងក្នុងមួយប្រេនសម្រាប់បង្ហាញនៅទំព័រដើម
        $hondas = Motorcycle::where('brand', 'Honda')->take(4)->get();
        $yamahas = Motorcycle::where('brand', 'Yamaha')->take(4)->get();
        $kawasakis = Motorcycle::where('brand', 'Kawasaki')->take(4)->get();

        return view('welcome', compact('hondas', 'yamahas', 'kawasakis'));
    }

    // ទំព័រ Admin Dashboard (សម្រាប់គ្រប់គ្រងស្តុក ទាមទារ Login)
    public function index(Request $request)
    {
        $search = $request->query('search');

        $motorcycles = Motorcycle::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('brand', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('motorcycles.index', compact('motorcycles', 'search'));
    }

    // បន្ថែមម៉ូតូថ្មី
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'brand'       => 'required|string|max:100',
            'price'       => 'required|numeric|min:0|max:999999',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'color'       => 'nullable|string|max:50',
            'engine_cc'   => 'nullable|integer|min:0|max:3000',
            'description' => 'nullable|string|max:2000',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = Str::uuid() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        Motorcycle::create([
            'name' => $request->name,
            'brand' => $request->brand,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
            'color' => $request->color,
            'engine_cc' => $request->engine_cc,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'បន្ថែមម៉ូតូចូលស្តុកជោគជ័យ!');
    }

    // កែប្រែព័ត៌មានម៉ូតូ
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'brand'       => 'required|string|max:100',
            'price'       => 'required|numeric|min:0|max:999999',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'color'       => 'nullable|string|max:50',
            'engine_cc'   => 'nullable|integer|min:0|max:3000',
            'description' => 'nullable|string|max:2000',
        ]);

        $motorcycle = Motorcycle::findOrFail($id);
        $imageName = $motorcycle->image;

        if ($request->hasFile('image')) {
            if ($imageName && file_exists(public_path('images/' . $imageName))) {
                unlink(public_path('images/' . $imageName));
            }
            $imageName = Str::uuid() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
        }

        $motorcycle->update([
            'name' => $request->name,
            'brand' => $request->brand,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imageName,
            'color' => $request->color,
            'engine_cc' => $request->engine_cc,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'កែប្រែព័ត៌មានម៉ូតូជោគជ័យ!');
    }

    // លុបម៉ូតូ
    public function destroy($id)
    {
        $motorcycle = Motorcycle::find($id);

        if (! $motorcycle) {
            return redirect()->route('motorcycles.index')
                ->with('success', 'ម៉ូតូនេះត្រូវបានលុបរួចហើយ!');
        }

        if ($motoImage = $motorcycle->image) {
            if (file_exists(public_path('images/' . $motoImage))) {
                unlink(public_path('images/' . $motoImage));
            }
        }
        $motorcycle->delete();

        return redirect()->back()->with('success', 'លុបម៉ូតូចេញពីស្តុកជោគជ័យ!');
    }
    // ទំព័រ Admin Dashboard បង្ហាញម៉ូតូតាម Brand ដូចទំព័រដើម
    public function dashboard()
    {
        $hondas = Motorcycle::where('brand', 'LIKE', '%Honda%')->get();
        $yamahas = Motorcycle::where('brand', 'LIKE', '%Yamaha%')->get();
        $kawasakis = Motorcycle::where('brand', 'LIKE', '%Kawasaki%')->get(); // ត្រូវមានบรรទាត់នេះ
        $motorcycles = Motorcycle::all();

        return view('dashboard', compact('motorcycles', 'hondas', 'yamahas', 'kawasakis'));
    }
    public function showByBrand($brand)
    {
        // ទាញយកម៉ូតូទាំងអស់តាមប្រេន
        $motorcycles = Motorcycle::where('brand', $brand)->orderBy('name')->paginate(12);               
        return view('motorcycles.brand', compact('motorcycles', 'brand'));
    }
        // ស្វែងរកម៉ូតូ សម្រាប់អតិថិជន
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $motorcycles = Motorcycle::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'LIKE', "%{$q}%")
                        ->orWhere('brand', 'LIKE', "%{$q}%");
                });
            })
            ->orderBy('brand')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('motorcycles.search', compact('motorcycles', 'q'));
    }
        // ទំព័រលម្អិតម៉ូតូ សម្រាប់អតិថិជន
    public function show($id)
    {
        $motorcycle = Motorcycle::findOrFail($id);

        // ម៉ូតូផ្សេងទៀតក្នុងប្រេនដូចគ្នា (រហូតដល់ ៤ គ្រឿង)
        $related = Motorcycle::where('brand', $motorcycle->brand)
            ->where('id', '!=', $motorcycle->id)
            ->take(4)
            ->get();

        return view('motorcycles.show', compact('motorcycle', 'related'));
    }
}
