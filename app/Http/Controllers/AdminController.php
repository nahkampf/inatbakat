<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Captcha;
use App\Support\Content;
use App\Support\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string', 'altcha' => Captcha::rule()]);
        unset($credentials['altcha']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Wrong email or password.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function home()
    {
        return view('admin.home', ['orders' => Order::latest()->get()]);
    }

    public function destroyOrder(Order $order)
    {
        $order->delete();

        return back()->with('status', 'Request deleted.');
    }

    public function index(string $type)
    {
        $def = Content::get($type);

        return view('admin.index', [
            'type' => $type,
            'def' => $def,
            'rows' => $type === 'products' ? Product::shopOrder()
                : $def['model']::orderBy($def['order'], in_array($def['order'], ['name', 'slug']) ? 'asc' : 'desc')->orderByDesc('id')->get(),
        ]);
    }

    public function edit(string $type, ?int $id = null)
    {
        $def = Content::get($type);
        abort_if($def['fixed'] && ! $id, 404);

        $row = $id ? $def['model']::findOrFail($id) : new $def['model'];
        if (! $id && $type === 'releases') {
            $row->artist_id = request()->integer('artist_id') ?: null; // "Add release" from an artist
        }

        return view('admin.form', ['type' => $type, 'def' => $def, 'row' => $row]);
    }

    public function save(Request $request, string $type, ?int $id = null)
    {
        $def = Content::get($type);
        abort_if($def['fixed'] && ! $id, 404);
        $row = $id ? $def['model']::findOrFail($id) : new $def['model'];

        $rules = array_map(fn ($f) => $f[2], $def['fields']);
        $data = $request->validate($rules);

        foreach ($def['fields'] as $name => [$label, $input]) {
            if ($input === 'image') {
                unset($data[$name]);
                if ($request->hasFile($name)) {
                    Image::delete($row->$name);
                    $data[$name] = Image::store($request->file($name));
                }
            } elseif ($input === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($input === 'bandcamp') {
                $data[$name] = Content::bandcampId($data[$name] ?? null);
            }
        }

        if ($type === 'artists') {
            $row->slug ??= $this->slug($def['model'], $data['name']);
        }

        $row->fill($data)->save();

        return redirect()->route('admin.index', $type)->with('status', 'Saved.');
    }

    public function destroy(string $type, int $id)
    {
        $def = Content::get($type);
        abort_if($def['fixed'], 404);
        $row = $def['model']::findOrFail($id);
        $image = $row->image;
        $row->delete();
        Image::delete($image);

        return redirect()->route('admin.index', $type)->with('status', 'Deleted.');
    }

    private function slug(string $model, string $name): string
    {
        $base = Str::slug($name) ?: 'item';
        for ($slug = $base, $i = 2; $model::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
