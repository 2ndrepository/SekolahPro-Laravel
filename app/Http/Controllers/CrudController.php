<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Controller dasar CRUD berbasis konfigurasi.
 * Cukup turunkan dan isi cfg(): model, route, kolom tabel, field form, filter, impor/ekspor, dst.
 * Tampilan (crud/index, crud/form, crud/show) digerakkan sepenuhnya oleh konfigurasi tsb.
 */
abstract class CrudController extends Controller
{
    abstract protected function cfg(): array;

    // ------------------------------------------------------------------ konfigurasi

    protected function c(): array
    {
        static $cache = [];
        $key = static::class;
        if (! isset($cache[$key])) {
            $cache[$key] = $this->cfg() + [
                'form' => 'modal', 'width' => 'max-w-2xl', 'singular' => 'data', 'icon' => 'folder', 'subtitle' => null,
                'search' => [], 'with' => [], 'withCount' => [], 'filters' => [], 'columns' => [], 'fields' => [],
                'orderBy' => ['id', 'desc'], 'perm' => null, 'show' => false, 'import' => false, 'export' => true,
                'actions' => [], 'guard' => [], 'empty' => null, 'sortable' => [],
            ];
        }

        return $cache[$key];
    }

    protected function model(): string
    {
        return $this->c()['model'];
    }

    /** Field yang benar-benar punya input (bukan judul seksi). */
    protected function inputFields(): array
    {
        return array_values(array_filter($this->c()['fields'], fn ($f) => isset($f['name'])));
    }

    protected function canManage(): bool
    {
        $c = $this->c();
        $perm = $c['manage'] ?? ($c['perm'] ? "{$c['perm']}.manage" : null);

        return $perm ? auth()->user()->can($perm) : true;
    }

    /** Pilihan untuk field select / filter: [nilai => label]. */
    protected function optionsFor(array $f): array
    {
        if (isset($f['options'])) {
            $o = $f['options'];

            return is_callable($o) ? $o() : $o;
        }
        if (isset($f['relation'])) {
            [$class, $label] = $f['relation'];
            $q = $class::query();
            if (! empty($f['scope'])) {
                ($f['scope'])($q);
            }

            return $q->orderBy($f['order'] ?? $label)->pluck($label, 'id')->all();
        }

        return [];
    }

    // ------------------------------------------------------------------ hook yang bisa ditimpa

    protected function scope(Builder $query, Request $request): void {}

    protected function prepare(array &$data, Request $request, ?Model $model): void {}

    protected function saved(Model $model, Request $request, bool $created): void {}

    protected function cannotDelete(Model $model): ?string
    {
        return null;
    }

    protected function stats(): array
    {
        return [];
    }

    protected function rowActions(Model $row): array
    {
        return [];
    }

    protected function showData(Model $model): array
    {
        return [];
    }

    // ------------------------------------------------------------------ daftar

    protected function buildQuery(Request $request): Builder
    {
        $c = $this->c();
        $query = ($c['model'])::query()->with($c['with']);
        if ($c['withCount']) {
            $query->withCount($c['withCount']);
        }
        $this->scope($query, $request);

        $q = trim((string) $request->query('q'));
        if ($q !== '' && $c['search']) {
            $query->where(function ($w) use ($c, $q) {
                foreach ($c['search'] as $col) {
                    if (str_contains($col, '.')) {
                        [$rel, $field] = explode('.', $col, 2);
                        $w->orWhereHas($rel, fn ($x) => $x->where($field, 'like', "%{$q}%"));
                    } else {
                        $w->orWhere($col, 'like', "%{$q}%");
                    }
                }
            });
        }

        foreach ($c['filters'] as $f) {
            $val = $request->query($f['name']);
            if ($val === null || $val === '') {
                continue;
            }
            if (isset($f['callback'])) {
                ($f['callback'])($query, $val);
            } else {
                $query->where($f['column'] ?? $f['name'], $val);
            }
        }

        $sort = $request->query('sort');
        if ($sort && in_array($sort, $c['sortable'], true)) {
            $query->orderBy($sort, $request->query('dir') === 'desc' ? 'desc' : 'asc');
        } else {
            [$col, $dir] = $c['orderBy'] + [1 => 'asc'];
            $query->orderBy($col, $dir);
            if ($col !== 'id') {
                $query->orderBy('id');
            }
        }

        return $query;
    }

    public function index(Request $request)
    {
        $c = $this->c();
        $items = $this->buildQuery($request)->paginate((int) setting('per_page', 15))->withQueryString();

        $filters = array_map(fn ($f) => $f + ['opts' => $this->optionsFor($f)], $c['filters']);
        $options = [];
        foreach ($this->inputFields() as $f) {
            if ($f['type'] === 'select') {
                $options[$f['name']] = $this->optionsFor($f);
            }
        }

        $rows = [];
        $rowActions = [];
        foreach ($items as $item) {
            $rows[$item->getKey()] = $this->formValues($item);
            $rowActions[$item->getKey()] = $this->rowActions($item);
        }

        return view('crud.index', [
            'cfg' => $c, 'items' => $items, 'q' => trim((string) $request->query('q')), 'filters' => $filters,
            'options' => $options, 'rows' => $rows, 'rowActions' => $rowActions, 'defaults' => $this->defaults(),
            'canManage' => $this->canManage(), 'stats' => $this->stats(), 'hasFile' => (bool) collect($this->inputFields())->whereIn('type', ['image', 'file'])->count(),
            'sort' => $request->query('sort'), 'dir' => $request->query('dir'),
        ]);
    }

    protected function defaults(): array
    {
        $d = [];
        foreach ($this->inputFields() as $f) {
            $d[$f['name']] = $f['default'] ?? ($f['type'] === 'checkbox' ? false : '');
        }

        return $d;
    }

    /** Nilai awal form untuk satu baris (dipakai Alpine saat mengubah data). */
    protected function formValues(Model $m): array
    {
        $v = [];
        foreach ($this->inputFields() as $f) {
            $n = $f['name'];
            $val = $m->{$n};
            switch ($f['type']) {
                case 'date':
                    $v[$n] = $val ? Carbon::parse($val)->format('Y-m-d') : '';
                    break;
                case 'checkbox':
                    $v[$n] = (bool) $val;
                    break;
                case 'image':
                case 'file':
                    $v[$n] = '';
                    $v['_file_'.$n] = $val ? (! empty($f['private']) ? basename((string) $val) : upload_url($val)) : '';
                    break;
                case 'password':
                    $v[$n] = '';
                    break;
                default:
                    $v[$n] = $val === null ? '' : (is_scalar($val) ? (string) $val : '');
            }
        }

        return $v;
    }

    // ------------------------------------------------------------------ form halaman penuh

    public function create()
    {
        if ($this->c()['form'] !== 'page') {
            return redirect()->route($this->c()['route'].'.index');
        }

        return $this->formPage(null);
    }

    public function edit(int $id)
    {
        if ($this->c()['form'] !== 'page') {
            return redirect()->route($this->c()['route'].'.index');
        }

        return $this->formPage($this->model()::findOrFail($id));
    }

    protected function formPage(?Model $model)
    {
        $options = [];
        foreach ($this->inputFields() as $f) {
            if ($f['type'] === 'select') {
                $options[$f['name']] = $this->optionsFor($f);
            }
        }
        $values = $model ? $this->formValues($model) : $this->defaults();

        return view('crud.form', ['cfg' => $this->c(), 'model' => $model, 'options' => $options, 'values' => array_merge($values, old())]);
    }

    // ------------------------------------------------------------------ simpan

    protected function rulesFor(array $f, ?Model $model): array
    {
        if (isset($f['rules'])) {
            $rules = is_array($f['rules']) ? $f['rules'] : explode('|', $f['rules']);
        } else {
            $isRequired = ! empty($f['required']) || (! empty($f['create_required']) && ! $model);
            $rules = [$isRequired ? 'required' : 'nullable'];
            $rules = array_merge($rules, match ($f['type']) {
                'number' => ['numeric', 'min:'.($f['min'] ?? 0)],
                'date' => ['date'],
                'time' => ['date_format:H:i'],
                'email' => ['email', 'max:150'],
                'url' => ['url', 'max:300'],
                'checkbox' => ['boolean'],
                'textarea', 'richtext' => ['string'],
                'image' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.($f['max'] ?? 2048)],
                'file' => ['file', 'mimes:'.($f['mimes'] ?? 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png'), 'max:'.($f['max'] ?? 10240)],
                'select' => [],
                'slug' => ['alpha_dash', 'max:180'],
                'password' => ['string', 'min:6'],
                default => ['string', 'max:'.($f['maxlength'] ?? 255)],
            });
            if ($f['type'] === 'select') {
                if (isset($f['relation'])) {
                    $rules[] = Rule::exists((new $f['relation'][0])->getTable(), 'id');
                } else {
                    $rules[] = Rule::in(array_map('strval', array_keys($this->optionsFor($f))));
                }
            }
        }
        if (! empty($f['unique'])) {
            $rules[] = Rule::unique((new ($this->model()))->getTable(), $f['column'] ?? $f['name'])->ignore($model?->getKey());
        }

        return $rules;
    }

    protected function validated(Request $request, ?Model $model = null): array
    {
        $rules = [];
        $names = [];
        foreach ($this->inputFields() as $f) {
            $rules[$f['name']] = $this->rulesFor($f, $model);
            $names[$f['name']] = mb_strtolower($f['label']);
        }
        $data = $request->validate($rules, [], $names);

        foreach ($this->inputFields() as $f) {
            $n = $f['name'];
            switch ($f['type']) {
                case 'checkbox':
                    $data[$n] = $request->boolean($n);
                    break;
                case 'image':
                case 'file':
                    unset($data[$n]);
                    break;
                case 'richtext':
                    $data[$n] = clean_html($data[$n] ?? '');
                    break;
                case 'password':
                    if (blank($data[$n] ?? null)) {
                        unset($data[$n]);
                    }
                    break;
            }
        }

        return $data;
    }

    protected function applySlugs(array &$data, ?Model $model): void
    {
        foreach ($this->inputFields() as $f) {
            if ($f['type'] !== 'slug') {
                continue;
            }
            $n = $f['name'];
            $slug = Str::slug($data[$n] ?? '') ?: Str::slug((string) ($data[$f['from']] ?? '')) ?: Str::random(8);
            $base = $slug;
            $i = 2;
            $table = (new ($this->model()))->getTable();
            while (DB::table($table)->where($n, $slug)->when($model, fn ($q) => $q->where('id', '!=', $model->getKey()))->exists()) {
                $slug = $base.'-'.$i++;
            }
            $data[$n] = $slug;
        }
    }

    protected function handleFiles(array &$data, Request $request, ?Model $model): void
    {
        $c = $this->c();
        foreach ($this->inputFields() as $f) {
            if (! in_array($f['type'], ['image', 'file'], true)) {
                continue;
            }
            $n = $f['name'];
            $dir = $f['dir'] ?? ($c['upload'] ?? $c['route']);
            $private = ! empty($f['private']);
            $old = $model?->{$n};

            if ($request->hasFile($n)) {
                if ($f['type'] === 'image') {
                    $data[$n] = upload_image($request->file($n), $dir);
                } else {
                    [$path, $orig, $size, $ext] = $private ? store_private($request->file($n), $dir) : upload_file($request->file($n), $dir);
                    $data[$n] = $path;
                    foreach (($f['meta'] ?? []) as $col => $what) {
                        $data[$col] = match ($what) { 'size' => $size, 'ext' => $ext, 'name' => $orig, default => null };
                    }
                }
                if ($old) {
                    $private ? delete_private($old) : delete_upload($old);
                }
            } elseif ($model && $request->boolean('remove_'.$n) && empty($f['required'])) {
                $private ? delete_private($old) : delete_upload($old);
                $data[$n] = null;
            }
        }
    }

    public function store(Request $request)
    {
        $c = $this->c();
        $data = $this->validated($request);
        $model = DB::transaction(function () use (&$data, $request) {
            $this->applySlugs($data, null);
            $this->prepare($data, $request, null);
            $this->handleFiles($data, $request, null);
            $m = $this->model()::create($data);
            $this->saved($m, $request, true);

            return $m;
        });

        $msg = ucfirst($c['singular']).' berhasil ditambahkan.';

        return $c['form'] === 'page' ? redirect()->route($c['route'].'.index')->with('success', $msg) : back()->with('success', $msg);
    }

    public function update(Request $request, int $id)
    {
        $c = $this->c();
        $model = $this->model()::findOrFail($id);
        $data = $this->validated($request, $model);
        DB::transaction(function () use (&$data, $request, $model) {
            $this->applySlugs($data, $model);
            $this->prepare($data, $request, $model);
            $this->handleFiles($data, $request, $model);
            $model->update($data);
            $this->saved($model, $request, false);
        });

        $msg = ucfirst($c['singular']).' berhasil diperbarui.';

        return $c['form'] === 'page' ? redirect()->route($c['route'].'.index')->with('success', $msg) : back()->with('success', $msg);
    }

    public function destroy(int $id)
    {
        $c = $this->c();
        $model = $this->model()::findOrFail($id);

        foreach ($c['guard'] as $relation => $label) {
            if ($model->{$relation}()->exists()) {
                return back()->with('error', ucfirst($c['singular'])." tidak dapat dihapus karena masih dipakai oleh {$label}.");
            }
        }
        if ($msg = $this->cannotDelete($model)) {
            return back()->with('error', $msg);
        }

        try {
            DB::transaction(function () use ($model) {
                $this->deleting($model);
                $model->delete();
            });
        } catch (QueryException) {
            return back()->with('error', ucfirst($c['singular']).' tidak dapat dihapus karena masih terhubung dengan data lain.');
        }

        foreach ($this->inputFields() as $f) {
            if (in_array($f['type'], ['image', 'file'], true) && $model->{$f['name']}) {
                ! empty($f['private']) ? delete_private($model->{$f['name']}) : delete_upload($model->{$f['name']});
            }
        }

        return back()->with('success', ucfirst($c['singular']).' berhasil dihapus.');
    }

    protected function deleting(Model $model): void {}

    // ------------------------------------------------------------------ detail

    public function show(int $id)
    {
        $c = $this->c();
        abort_unless($c['show'], 404);
        $model = $this->model()::with($c['with'])->findOrFail($id);

        return view($c['showView'] ?? 'crud.show', ['cfg' => $c, 'item' => $model, 'canManage' => $this->canManage(), 'rowActions' => $this->rowActions($model), 'fields' => $this->inputFields(), 'options' => $this->allOptions()] + $this->showData($model));
    }

    protected function allOptions(): array
    {
        $o = [];
        foreach ($this->inputFields() as $f) {
            if ($f['type'] === 'select') {
                $o[$f['name']] = $this->optionsFor($f);
            }
        }

        return $o;
    }

    // ------------------------------------------------------------------ ekspor / impor CSV

    /** Field yang ikut ekspor / impor: semua field input selain berkas & password. */
    protected function ioFields(): array
    {
        $only = $this->c()['import']['fields'] ?? null;

        return array_values(array_filter($this->inputFields(), fn ($f) => ! in_array($f['type'], ['image', 'file', 'password'], true) && ($only === null || in_array($f['name'], $only, true))));
    }

    protected function csvCell(Model $row, array $f, array $options): mixed
    {
        $val = $row->{$f['name']};
        if ($f['type'] === 'date') {
            return $val ? Carbon::parse($val)->format('Y-m-d') : '';
        }
        if ($f['type'] === 'checkbox') {
            return $val ? 'Ya' : 'Tidak';
        }
        if ($f['type'] === 'richtext') {
            return excerpt($val, 500);
        }
        if ($f['type'] === 'select') {
            return $options[$f['name']][$val] ?? $val;
        }

        return $val;
    }

    public function export(Request $request)
    {
        $c = $this->c();
        abort_unless($c['export'], 404);
        $fields = $this->ioFields();
        $options = $this->allOptions();
        activity('export', 'Mengekspor data '.$c['singular'].' (CSV)');
        $query = $this->buildQuery($request);

        return response()->streamDownload(function () use ($query, $fields, $options) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_map(fn ($f) => $f['label'], $fields), ';');
            foreach ($query->lazyById(500) as $row) {
                fputcsv($out, array_map(fn ($f) => $this->csvCell($row, $f, $options), $fields), ';');
            }
            fclose($out);
        }, $c['route'].'-'.date('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function template()
    {
        $c = $this->c();
        abort_unless($c['import'], 404);
        $fields = $this->ioFields();
        $example = $c['import']['example'] ?? [];

        return response()->streamDownload(function () use ($fields, $example) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_map(fn ($f) => $f['label'], $fields), ';');
            if ($example) {
                fputcsv($out, array_map(fn ($f) => $example[$f['name']] ?? '', $fields), ';');
            }
            fclose($out);
        }, 'template-'.$c['route'].'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request)
    {
        $c = $this->c();
        abort_unless($c['import'], 404);
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:4096']], [], ['file' => 'berkas CSV']);

        $fields = $this->ioFields();
        $options = $this->allOptions();
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $first = fgets($handle);
        $delim = substr_count((string) $first, ';') >= substr_count((string) $first, ',') ? ';' : ',';
        rewind($handle);
        $header = fgetcsv($handle, 0, $delim);
        if (! $header) {
            return back()->with('error', 'Berkas CSV kosong.');
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);

        // petakan kolom CSV -> field (berdasarkan label atau nama field)
        $map = [];
        foreach ($header as $i => $h) {
            $key = mb_strtolower(trim((string) $h));
            foreach ($fields as $f) {
                if ($key === mb_strtolower($f['label']) || $key === mb_strtolower($f['name'])) {
                    $map[$i] = $f;
                }
            }
        }
        if (! $map) {
            return back()->with('error', 'Judul kolom CSV tidak dikenali. Gunakan template yang disediakan.');
        }

        $ok = 0;
        $errors = [];
        $line = 1;
        DB::transaction(function () use ($handle, $delim, $map, $options, &$ok, &$errors, &$line) {
            while (($row = fgetcsv($handle, 0, $delim)) !== false && $line < 2001) {
                $line++;
                if (! array_filter($row, fn ($x) => trim((string) $x) !== '')) {
                    continue;
                }
                $data = [];
                foreach ($map as $i => $f) {
                    $data[$f['name']] = $this->parseCsvValue(trim((string) ($row[$i] ?? '')), $f, $options);
                }
                $rules = [];
                foreach ($map as $f) {
                    $r = $this->rulesFor($f, null);
                    $rules[$f['name']] = $r;
                }
                $v = Validator::make($data, $rules);
                if ($v->fails()) {
                    $errors[] = "Baris {$line}: ".$v->errors()->first();

                    continue;
                }
                $this->applySlugs($data, null);
                $this->prepare($data, request(), null);
                $m = $this->model()::create($data);
                $this->saved($m, request(), true);
                $ok++;
            }
        });
        fclose($handle);

        activity('import', "Impor {$ok} data ".$c['singular'].' dari CSV');
        $msg = "{$ok} data berhasil diimpor".($errors ? ', '.count($errors).' baris dilewati.' : '.');

        return back()->with($ok > 0 ? 'success' : 'error', $msg)->with('import_errors', array_slice($errors, 0, 8));
    }

    protected function parseCsvValue(string $v, array $f, array $options): mixed
    {
        if ($v === '') {
            return null;
        }

        return match ($f['type']) {
            'date' => $this->parseDate($v),
            'checkbox' => in_array(mb_strtolower($v), ['1', 'ya', 'y', 'true', 'aktif', 'yes'], true),
            'select' => $this->matchOption($v, $options[$f['name']] ?? []),
            default => $v,
        };
    }

    private function parseDate(string $v): ?string
    {
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'd.m.Y'] as $fmt) {
            try {
                $d = Carbon::createFromFormat($fmt, $v);
                if ($d && $d->format($fmt) === $v) {
                    return $d->format('Y-m-d');
                }
            } catch (\Throwable) {
            }
        }

        return $v;
    }

    private function matchOption(string $v, array $opts): mixed
    {
        foreach ($opts as $key => $label) {
            if (mb_strtolower((string) $key) === mb_strtolower($v) || mb_strtolower((string) $label) === mb_strtolower($v)) {
                return $key;
            }
        }

        return $v;
    }
}
