<?php
namespace App\Http\Controllers;
use App\Models\{User,Butir,Dosen};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CrudController extends Controller
{
    private function mod(string $m): array {
        $c = config("maapin.$m") ?? abort(404);
        abort_unless(auth()->user()->isAdmin() || !empty($c['own']), 403);
        foreach ($c['fields'] as $k => &$f) {
            if (!auth()->user()->isAdmin() && !empty($f[4])) { unset($c['fields'][$k]); continue; }
            if (($f[3] ?? null) === '@users') $f[3] = User::where('role','dosen')->pluck('name','id')->all();
            if (($f[3] ?? null) === '@butirs') $f[3] = Butir::all()->mapWithKeys(fn($b) => [$b->id => "$b->kode: $b->uraian"])->all();
        }
        return $c;
    }
    private function query(array $c) {
        return $c['model']::query()->when(!empty($c['own']) && !auth()->user()->isAdmin(), fn($q) => $q->where('user_id', auth()->id()));
    }
    public function index(Request $r, string $m) {
        $c = $this->mod($m);
        $fields = collect($c['fields']);
        $cols = $fields->reject(fn($f) => in_array($f[1], ['password','file','url','textarea']));
        $cari = $fields->filter(fn($f) => in_array($f[1], ['text','email','textarea','number']))->keys();
        $filters = $fields->filter(fn($f) => in_array($f[1], ['select','checkbox']));
        $q = $r->string('q')->trim()->value();
        $sort = $cols->has($r->query('sort')) ? $r->query('sort') : 'created_at';
        $dir = $r->query('dir') === 'asc' ? 'asc' : 'desc';
        $per = in_array((int) $r->query('per'), [10,25,50]) ? (int) $r->query('per') : 10;
        $query = $this->query($c)->when($q !== '', fn($x) => $x->where(function ($w) use ($cari, $q) {
            foreach ($cari as $k) $w->orWhere($k, 'like', "%$q%");
        }));
        foreach ($filters as $k => $f) {
            $v = $r->input("f.$k");
            if (is_string($v) && $v !== '') $query->where($k, $v);
        }
        $rows = $query->orderBy($sort, $dir)->orderBy('id', $dir)->paginate($per)->withQueryString();
        if ($rows->isEmpty() && $rows->currentPage() > 1) return redirect($rows->url($rows->lastPage()));
        return view('crud.index', compact('c','m','rows','cols','filters','q','sort','dir','per'));
    }
    public function create(string $m) { $c = $this->mod($m); return view('crud.form', ['c'=>$c,'m'=>$m,'row'=>new $c['model']]); }
    public function edit(string $m, int $id) { $c = $this->mod($m); return view('crud.form', ['c'=>$c,'m'=>$m,'row'=>$this->query($c)->findOrFail($id)]); }
    public function store(Request $r, string $m) { $c = $this->mod($m); return $this->save($r, $m, $c, new $c['model']); }
    public function update(Request $r, string $m, int $id) { $c = $this->mod($m); return $this->save($r, $m, $c, $this->query($c)->findOrFail($id)); }

    private function save(Request $r, string $m, array $c, $row) {
        $admin = auth()->user()->isAdmin();
        $rules = collect($c['fields'])->map(fn($f) => str_replace('{id}', $row->id ?? 'NULL', $f[2]))->all();
        if ($m === 'users' && !$row->exists) $rules['password'] = 'required|min:8';
        $data = $r->validate($rules);
        foreach ($c['fields'] as $k => $f) if ($f[1] === 'checkbox') $data[$k] = $r->boolean($k);
        if (empty($data['password'])) unset($data['password']);
        if (!$admin) {
            if ($m === 'dosen' && !$row->exists) abort_if(Dosen::where('user_id', auth()->id())->exists(), 403, 'Profil dosen Anda sudah ada.');
            $data['user_id'] = auth()->id();
            if ($m === 'dokumen') $data['terverifikasi'] = false;
        } elseif ($m === 'dokumen' && !$row->exists) $data['user_id'] = auth()->id();
        if ($m === 'users' && $row->id === auth()->id()) $data['role'] = 'admin';
        $row->fill($data)->save();
        return redirect()->route('crud.index', $m)->with('ok', 'Data disimpan.');
    }
    public function destroy(string $m, int $id) {
        $row = $this->query($this->mod($m))->findOrFail($id);
        abort_if($m === 'users' && $row->id === auth()->id(), 403, 'Tidak bisa menghapus akun sendiri.');
        if ($m === 'butir') Storage::delete(\App\Models\Dokumen::where('butir_id',$id)->pluck('file')->filter()->all());
        if ($row->file) Storage::delete($row->file);
        $row->delete();
        return back()->with('ok', 'Data dihapus.');
    }
}
