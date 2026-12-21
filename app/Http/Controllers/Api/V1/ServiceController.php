<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ServiceResource;
use App\Models\ContentItem;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        $services = ContentItem::published()
            ->where('type', 'service')
            ->get();

        return ServiceResource::collection($services);
    }
}
