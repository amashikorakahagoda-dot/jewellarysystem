<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class VendorController extends Controller
{
    // Display the vendor list (supports both HTML and JSON)
    public function index(Request $request)
    {
        $search = $request->query('search');
        $filter = $request->query('filter');
        $query = Vendor::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        if ($filter === 'recent_orders') {
            $query->orderBy('last_order', 'desc');
        } elseif ($filter === 'items_supplied') {
            $query->orderBy('items_supplied', 'desc');
        }

        $vendors = $query->paginate(10);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'vendors' => $vendors->items(),
                'from' => $vendors->firstItem(),
                'to' => $vendors->lastItem(),
                'total' => $vendors->total(),
                'current_page' => $vendors->currentPage(),
                'last_page' => $vendors->lastPage(),
                'search' => $search,
                'filter' => $filter,
            ]);
        }

        return view('vendors.index', compact('vendors', 'search', 'filter'));
    }

    // Store a new vendor
    public function store(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'contact_person' => 'required|string|max:255',
                'email' => 'required|email|unique:vendors,email',
                'phone' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $vendor = Vendor::create([
                'name' => $request->name,
                'contact_person' => $request->contact_person,
                'email' => $request->email,
                'phone' => $request->phone,
                'items_supplied' => 0,
                'last_order' => null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vendor added successfully.'
            ], 200, [], JSON_PRETTY_PRINT);
            
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Vendor store error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while adding the vendor: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Show the edit form (for HTML, if needed)
    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('vendors.edit', compact('vendor'));
    }

    // Update a vendor
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $vendor = Vendor::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'contact_person' => 'required|string|max:255',
                'email' => 'required|email|unique:vendors,email,' . $id,
                'phone' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

            $vendor->update([
                'name' => $request->name,
                'contact_person' => $request->contact_person,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vendor updated successfully.'
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Vendor update error: ' . $e->getMessage(), [
                'id' => $id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the vendor: ' . $e->getMessage(),
            ], 500);
        }
    }

    // Delete a vendor
    public function destroy(Request $request, $id): JsonResponse
    {
        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->delete();

            return response()->json([
                'success' => true,
                'message' => 'Vendor deleted successfully.',
            ], 200, [], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            \Log::error('Vendor delete error: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the vendor: ' . $e->getMessage(),
            ], 500);
        }
    }
}