<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberRequest;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MemberController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return MemberResource::collection(Member::orderBy('name')->get());
    }

    public function store(MemberRequest $request): JsonResponse
    {
        $member = Member::create($request->validated());
        return (new MemberResource($member))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Member $member): MemberResource
    {
        return new MemberResource($member);
    }

    public function update(MemberRequest $request, Member $member): MemberResource
    {
        $member->update($request->validated());
        return new MemberResource($member);
    }

    public function destroy(Member $member): JsonResponse
    {
        $member->delete();
        return response()->json(['message' => 'Member deleted'], 200);
    }
}
