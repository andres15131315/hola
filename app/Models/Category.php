<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    // Listas blancas
    protected $allowFilter = ['id', 'name'];
    protected $allowIncluded = ['items'];
    protected $allowSort = ['id', 'name'];

    // Relación
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    // Scope filtros
    public function scopeFilter(Builder $query)
    {
        if (empty(request('filter'))) return;
        foreach (request('filter') as $field => $value) {
            if (in_array($field, $this->allowFilter)) {
                $query->where($field, 'LIKE', "%$value%");
            }
        }
    }

    // Scope inclusiones
    public function scopeIncluded(Builder $query)
    {
        if (empty(request('included'))) return;
        $relations = explode(',', request('included'));
        $relations = array_intersect($relations, $this->allowIncluded);
        $query->with($relations);
    }

    // Scope ordenamiento
    public function scopeSort(Builder $query)
    {
        if (empty(request('sort'))) return;
        $sorts = explode(',', request('sort'));
        foreach ($sorts as $sort) {
            $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
            $field = ltrim($sort, '-');
            if (in_array($field, $this->allowSort)) {
                $query->orderBy($field, $direction);
            }
        }
    }

    // Scope paginación
    public function scopeGetOrPaginate(Builder $query)
    {
        return request('perPage') ? $query->paginate(request('perPage')) : $query->get();
    }
}
