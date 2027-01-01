<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Override;

class PaginationResource extends ResourceCollection
{
    public function __construct(
        protected $data
    ){
        parent::__construct($data);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $array = [
            'message' => 'Successfully retreived data',
            'data' => method_exists($this->data, 'items') ? $this->data->items() : $this->data,
            'meta' => [
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
                'per_page' => $this->perPage(),
                'total' => $this->total(),
            ]
        ];

        return $array;
    }
}
