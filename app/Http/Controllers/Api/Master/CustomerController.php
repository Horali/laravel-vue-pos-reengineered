<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\CustomerRequest;
use App\Models\Customer;
use App\Support\ImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private const FOLDER = 'customers';

    /** All customers for the cashier dropdown, ordered by name. */
    public function all(): JsonResponse
    {
        return response()->json(['data' => Customer::orderBy('name')->get()]);
    }

    public function index(Request $request)
    {
        $search = (string) $request->query('search', '');

        return Customer::where(fn ($query) => $query
            ->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(10);
    }

    public function store(CustomerRequest $request): JsonResponse
    {
        $data = $request->safe()->except('photo');
        $data['image_name'] = $request->hasFile('photo') ? ImageUpload::store($request->file('photo'), self::FOLDER) : null;

        return response()->json(Customer::create($data), 201);
    }

    public function show(Customer $customer): Customer
    {
        return $customer;
    }

    public function update(CustomerRequest $request, Customer $customer): Customer
    {
        $data = $request->safe()->except('photo');
        $data['image_name'] = ImageUpload::replace($request->file('photo'), self::FOLDER, $customer->image_name);

        $customer->update($data);

        return $customer;
    }

    /** Soft delete: old orders keep their customer. The walk-in customer is the cashier default, so it stays. */
    public function destroy(Customer $customer): JsonResponse
    {
        if ($customer->id === Customer::WALK_IN_ID) {
            return response()->json(['message' => 'Customer Walk-in tidak bisa dihapus.'], 422);
        }

        $customer->delete();

        return response()->json(['message' => 'Customer dihapus.']);
    }
}
