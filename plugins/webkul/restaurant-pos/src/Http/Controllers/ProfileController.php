<?php

namespace Webkul\RestaurantPos\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Webkul\RestaurantPos\Http\Requests\SaveProfileRequest;
use Webkul\RestaurantPos\Http\Resources\ProfileResource;
use Webkul\RestaurantPos\Models\Profile;

class ProfileController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Profile::class);

        return ProfileResource::collection(Profile::query()->orderBy('name')->paginate());
    }

    public function store(SaveProfileRequest $request): ProfileResource
    {
        $this->authorize('create', Profile::class);

        return new ProfileResource(Profile::query()->create($request->validated()));
    }

    public function show(Profile $profile): ProfileResource
    {
        $this->authorize('view', $profile);

        return new ProfileResource($profile);
    }

    public function update(SaveProfileRequest $request, Profile $profile): ProfileResource
    {
        $this->authorize('update', $profile);

        $profile->update($request->validated());

        return new ProfileResource($profile->refresh());
    }
}
