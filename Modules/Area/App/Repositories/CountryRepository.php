<?php

namespace Modules\Area\App\Repositories;

use App\Traits\SoftDeletableTrait;
use Illuminate\Support\Facades\DB;
use Modules\Area\App\Models\Country;
use Prettus\Repository\Eloquent\BaseRepository;

class CountryRepository extends BaseRepository
{
    use SoftDeletableTrait;

    public $retrievedData = [
        'countries.id',
        'code',
        'phone_code',
        'status',
    ];
    public function model()
    {
        return Country::class;
    }
    public function getAll()
    {
        return $this->model
            ->select($this->retrievedData)
            ->filter(request()->all())
            ->orderBy('created_at', 'asc');
    }
    public function getAllActive($locale)
    {
        return DB::table('countries')
        ->select([
            'countries.id',
            'countries.status',
            'countries.created_at',
            'countries.updated_at',
            'country_translations.name',
            'country_translations.nationality',
            'countries.code',
            'countries.phone_code',
            'country_translations.locale',
        ])
        ->where('status', Country::STATUS_ACTIVE)
        ->join('country_translations', function ($join) use ($locale) {
            $join->on('country_translations.country_id', '=', 'countries.id')
                ->where('country_translations.locale', '=', $locale);
        })
        ->orderBy('countries.created_at', 'asc');
    }



}
