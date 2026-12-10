<?php
namespace App\Services;

use App\Models\Memo;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Validator;

class MemoService
{
    public function search(string $keyword = ''): Collection
    {
        return Memo::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', '%'.$keyword.'%')
                        ->orWhere('content', 'like', '%'.$keyword.'%');
                });
            })
            ->orderByDesc('id')->limit(20)->get();
    }

    public function create(array $input): Memo
    {
        $data = Validator::make($input, [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
        ])->validate();

        return Memo::create($data);
    }
}
