<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadController extends ApiController
{
    private const LEAD_FIELDS = ['id', 'name', 'email', 'phone', 'status', 'created_at'];

    /**
     * POST /api/leads
     */
    public function store(StoreLeadRequest $request): JsonResponse
    {
        $lead = Lead::create($request->validated());

        return $this->success('Lead created successfully.', [
            'lead' => $lead->only(self::LEAD_FIELDS),
        ], 201);
    }

    /**
     * GET /api/leads
     */
    public function index(Request $request): JsonResponse
    {
        $leads = Lead::query()
            ->orderByDesc('id')
            ->get(self::LEAD_FIELDS);

        return $this->success('Leads fetched successfully.', [
            'leads' => $leads,
        ]);
    }

    /**
     * GET /api/leads/{id}
     */
    public function show(int $id): JsonResponse
    {
        $lead = Lead::query()->findOrFail($id);

        return $this->success('Lead fetched successfully.', [
            'lead' => $lead->only(self::LEAD_FIELDS),
        ]);
    }

    /**
     * PUT /api/leads/{id}
     */
    public function update(UpdateLeadRequest $request, int $id): JsonResponse
    {
        $lead = Lead::query()->findOrFail($id);
        $lead->update($request->validated());

        return $this->success('Lead updated successfully.', [
            'lead' => $lead->only(self::LEAD_FIELDS),
        ]);
    }

    /**
     * DELETE /api/leads/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $lead = Lead::query()->findOrFail($id);
        $lead->delete();

        return $this->success('Lead deleted successfully.', (object)[]);
    }
}

